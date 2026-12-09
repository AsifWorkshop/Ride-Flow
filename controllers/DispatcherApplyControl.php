<?php
class DispatcherApplication
{
    public string $name;
    public string $email;
    public string $phone;
    public string $password;
    public string $employeeId;
    public string $department;
    public string $shift;
    public int $experience;
    public bool $termsAccepted;

    public function __construct(
        string $name,
        string $email,
        string $phone,
        string $password,
        string $employeeId,
        string $department,
        string $shift,
        int $experience,
        bool $termsAccepted
    ) {
        $this->name          = $name;
        $this->email         = $email;
        $this->phone         = $phone;
        $this->password      = $password;
        $this->employeeId    = $employeeId;
        $this->department    = $department;
        $this->shift         = $shift;
        $this->experience    = $experience;
        $this->termsAccepted = $termsAccepted;
    }
}

class DispatcherApplyControl
{
    public array $departments = [
        "Central Dispatch"               => "Central Dispatch",
        "Emergency & Safety Response"    => "Emergency & Safety Response",
        "Fleet Monitoring & Logistics"   => "Fleet Monitoring & Logistics",
    ];

    public array $shifts = [
        "morning" => "Morning Shift (06:00 AM - 02:00 PM)",
        "evening" => "Evening Shift (02:00 PM - 10:00 PM)",
        "night"   => "Night Shift (10:00 PM - 06:00 AM)",
    ];

    public string $name = "";
    public string $email = "";
    public string $phone = "";
    public string $employeeId = "";
    public string $department = "";
    public string $shift = "";
    public string $experience = "";
    public bool $termsAccepted = false;

    public string $nameErr = "";
    public string $emailErr = "";
    public string $phoneErr = "";
    public string $passwordErr = "";
    public string $confirmPasswordErr = "";
    public string $employeeIdErr = "";
    public string $departmentErr = "";
    public string $shiftErr = "";
    public string $experienceErr = "";
    public string $termsErr = "";

    public ?DispatcherApplication $application = null;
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

        $this->name          = $this->cleanInput($_POST["name"] ?? "");
        $this->email         = $this->cleanInput($_POST["email"] ?? "");
        $this->phone         = $this->cleanInput($_POST["phone"] ?? "");
        $rawPassword         = $_POST["password"] ?? "";
        $rawConfirmPassword  = $_POST["confirm_password"] ?? "";
        $this->employeeId    = strtoupper($this->cleanInput($_POST["employee_id"] ?? ""));
        $this->department    = $this->cleanInput($_POST["department"] ?? "");
        $this->shift         = $this->cleanInput($_POST["shift"] ?? "");
        $this->experience    = $this->cleanInput($_POST["experience"] ?? "");
        $this->termsAccepted = isset($_POST["terms"]);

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

        if ($this->phone === "") {
            $this->phoneErr = "Phone number is required";
        } elseif (!preg_match("/^\+?[0-9\s\-]{7,20}$/", $this->phone)) {
            $this->phoneErr = "Invalid phone number";
        }

        if ($rawPassword === "") {
            $this->passwordErr = "Password is required";
        } elseif (strlen($rawPassword) < 8) {
            $this->passwordErr = "Password must be at least 8 characters";
        }

        if ($rawConfirmPassword === "") {
            $this->confirmPasswordErr = "Please confirm your password";
        } elseif ($rawPassword !== $rawConfirmPassword) {
            $this->confirmPasswordErr = "Passwords do not match";
        }

        if ($this->employeeId === "") {
            $this->employeeIdErr = "Employee ID is required";
        } elseif (!preg_match("/^[A-Z]{2,6}(-[A-Z]{2,6})?-\d{2,6}$/", $this->employeeId)) {
            $this->employeeIdErr = "Employee ID must follow a format like EMP-DISP-104";
        }

        if ($this->department === "") {
            $this->departmentErr = "Please select a department";
        } elseif (!array_key_exists($this->department, $this->departments)) {
            $this->departmentErr = "Invalid department selected";
        }

        if ($this->shift === "") {
            $this->shiftErr = "Please select a shift";
        } elseif (!array_key_exists($this->shift, $this->shifts)) {
            $this->shiftErr = "Invalid shift selected";
        }

        $expInt = filter_var($this->experience, FILTER_VALIDATE_INT, [
            "options" => ["min_range" => 0, "max_range" => 40],
        ]);
        if ($this->experience === "") {
            $this->experienceErr = "Experience is required";
        } elseif ($expInt === false) {
            $this->experienceErr = "Experience must be a whole number between 0 and 40";
        }

        if (!$this->termsAccepted) {
            $this->termsErr = "You must accept the operational guidelines to apply";
        }

        if (
            $this->nameErr === "" &&
            $this->emailErr === "" &&
            $this->phoneErr === "" &&
            $this->passwordErr === "" &&
            $this->confirmPasswordErr === "" &&
            $this->employeeIdErr === "" &&
            $this->departmentErr === "" &&
            $this->shiftErr === "" &&
            $this->experienceErr === "" &&
            $this->termsErr === ""
        ) {
            $this->application = new DispatcherApplication(
                $this->name,
                $this->email,
                $this->phone,
                $rawPassword,
                $this->employeeId,
                $this->department,
                $this->shift,
                (int) $expInt,
                $this->termsAccepted
            );
            $this->isValid = true;
        }
    }
}

$ctrl = new DispatcherApplyControl();
$ctrl->handleRequest();