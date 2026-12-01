<?php
class AdminRegistrationModel
{
    public string $name;
    public string $email;
    public string $password;
    public string $phone;
    public string $role;
    public string $status;
    public string $employeeId;
    public string $department;
    public string $shift;
    public int $experience;
    public string $officeLocation;
    public string $accessLevel;

    public function __construct(
        string $name,
        string $email,
        string $password,
        string $phone,
        string $role,
        string $status,
        string $employeeId,
        string $department,
        string $shift,
        int $experience,
        string $officeLocation,
        string $accessLevel
    ) {
        $this->name           = $name;
        $this->email          = $email;
        $this->password       = $password;
        $this->phone          = $phone;
        $this->role           = $role;
        $this->status         = $status;
        $this->employeeId     = $employeeId;
        $this->department     = $department;
        $this->shift          = $shift;
        $this->experience     = $experience;
        $this->officeLocation = $officeLocation;
        $this->accessLevel    = $accessLevel;
    }
}

class AdminRegistrationControl
{
    public array $roles = [
        "admin" => "Admin",
    ];

    public array $statuses = [
        "active"    => "Active",
        "pending"   => "Pending",
        "suspended" => "Suspended",
    ];

    public array $departments = [
        "operations" => "Operations Management",
        "security"   => "Safety & Emergency Response",
        "support"    => "Customer Support & Disputes",
        "it_admin"   => "System Administration",
    ];

    public array $shifts = [
        "morning" => "Morning Shift (06:00 - 14:00)",
        "evening" => "Evening Shift (14:00 - 22:00)",
        "night"   => "Night Shift (22:00 - 06:00)",
    ];

    public array $accessLevels = [
        "level_1" => "Level 1 - Read Only",
        "level_2" => "Level 2 - Dispatcher Ops",
        "level_3" => "Level 3 - Super Admin",
    ];

    public string $name = "";
    public string $email = "";
    public string $phone = "";
    public string $role = "admin";
    public string $status = "active";
    public string $employeeId = "";
    public string $department = "";
    public string $shift = "morning";
    public string $experience = "";
    public string $officeLocation = "";
    public string $accessLevel = "level_1";

    public string $nameErr = "";
    public string $emailErr = "";
    public string $passwordErr = "";
    public string $phoneErr = "";
    public string $roleErr = "";
    public string $statusErr = "";
    public string $employeeIdErr = "";
    public string $departmentErr = "";
    public string $shiftErr = "";
    public string $experienceErr = "";
    public string $officeLocationErr = "";
    public string $accessLevelErr = "";

    public ?AdminRegistrationModel $createdAdmin = null;
    public bool $isValid = false;

    private function cleanInput(string $data): string
    {
        return stripslashes(trim($data));
    }

    public function handleRequest(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            return;
        }

        $this->name           = $this->cleanInput($_POST["name"] ?? "");
        $this->email          = $this->cleanInput($_POST["email"] ?? "");
        $rawPassword          = $_POST["password"] ?? "";
        $this->phone          = $this->cleanInput($_POST["phone"] ?? "");
        $this->role           = $this->cleanInput($_POST["role"] ?? "");
        $this->status         = $this->cleanInput($_POST["status"] ?? "");
        $this->employeeId     = strtoupper($this->cleanInput($_POST["employee_id"] ?? ""));
        $this->department     = $this->cleanInput($_POST["department"] ?? "");
        $this->shift          = $this->cleanInput($_POST["shift"] ?? "");
        $this->experience     = $this->cleanInput($_POST["experience"] ?? "");
        $this->officeLocation = $this->cleanInput($_POST["office_location"] ?? "");
        $this->accessLevel    = $this->cleanInput($_POST["access_level"] ?? "");

        if ($this->name === "") {
            $this->nameErr = "Full name is required";
        } elseif (!preg_match("/^[a-zA-Z-' ]+$/", $this->name)) {
            $this->nameErr = "Only letters, spaces, hyphens, and apostrophes are allowed";
        }

        if ($this->email === "") {
            $this->emailErr = "Email address is required";
        } elseif (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $this->emailErr = "Invalid email format";
        }

        if ($rawPassword === "") {
            $this->passwordErr = "Password is required";
        } elseif (strlen($rawPassword) < 8) {
            $this->passwordErr = "Password must be at least 8 characters";
        }

        if ($this->phone === "") {
            $this->phoneErr = "Phone number is required";
        } elseif (!preg_match("/^\+?[0-9\s\-]{7,20}$/", $this->phone)) {
            $this->phoneErr = "Invalid phone number";
        }

        if ($this->role === "") {
            $this->roleErr = "User role is required";
        } elseif (!array_key_exists($this->role, $this->roles)) {
            $this->roleErr = "Invalid user role";
        }

        if ($this->status === "") {
            $this->statusErr = "Account status is required";
        } elseif (!array_key_exists($this->status, $this->statuses)) {
            $this->statusErr = "Invalid account status";
        }

        if ($this->employeeId === "") {
            $this->employeeIdErr = "Employee ID is required";
        } elseif (!preg_match("/^[A-Z]{2,5}-\d{3,6}$/", $this->employeeId)) {
            $this->employeeIdErr = "Employee ID must follow format like ADM-1001";
        }

        if ($this->department === "") {
            $this->departmentErr = "Department is required";
        } elseif (!array_key_exists($this->department, $this->departments)) {
            $this->departmentErr = "Invalid department";
        }

        if ($this->shift === "") {
            $this->shiftErr = "Work shift is required";
        } elseif (!array_key_exists($this->shift, $this->shifts)) {
            $this->shiftErr = "Invalid work shift";
        }

        $expInt = filter_var($this->experience, FILTER_VALIDATE_INT, [
            "options" => ["min_range" => 0, "max_range" => 40],
        ]);
        if ($this->experience === "") {
            $this->experienceErr = "Experience level is required";
        } elseif ($expInt === false) {
            $this->experienceErr = "Experience must be a number between 0 and 40";
        }

        if ($this->officeLocation === "") {
            $this->officeLocationErr = "Office location/station is required";
        } elseif (!preg_match("/^[a-zA-Z0-9\s,\-\/()]+$/", $this->officeLocation)) {
            $this->officeLocationErr = "Invalid characters in office location";
        }

        if ($this->accessLevel === "") {
            $this->accessLevelErr = "Security clearance level is required";
        } elseif (!array_key_exists($this->accessLevel, $this->accessLevels)) {
            $this->accessLevelErr = "Invalid security clearance level";
        }

        if (
            $this->nameErr === "" &&
            $this->emailErr === "" &&
            $this->passwordErr === "" &&
            $this->phoneErr === "" &&
            $this->roleErr === "" &&
            $this->statusErr === "" &&
            $this->employeeIdErr === "" &&
            $this->departmentErr === "" &&
            $this->shiftErr === "" &&
            $this->experienceErr === "" &&
            $this->officeLocationErr === "" &&
            $this->accessLevelErr === ""
        ) {
            $this->createdAdmin = new AdminRegistrationModel(
                $this->name,
                $this->email,
                $rawPassword,
                $this->phone,
                $this->role,
                $this->status,
                $this->employeeId,
                $this->department,
                $this->shift,
                (int) $expInt,
                $this->officeLocation,
                $this->accessLevel
            );
            $this->isValid = true;
        }
    }
}

$ctrl = new AdminRegistrationControl();
$ctrl->handleRequest();