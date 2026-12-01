<?php
require_once __DIR__ . "/../../controllers/AdminRegistrationControl.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>RideFlow - Admin Registration</title>
    <link rel="stylesheet" href="../css/register.css">
</head>
<body>
    <header>
        <h1>RideFlow Administration</h1>
    </header>
    <hr>

    <main>
        <h2>Register New Administrator Account</h2>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
            <fieldset>
                <legend>Core Account Credentials (users table)</legend>
                <p>
                    <label for="name">Full Name:</label><br>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($ctrl->name); ?>">
                    <span class="error"><?php echo htmlspecialchars($ctrl->nameErr); ?></span>
                </p>
                <p>
                    <label for="email">Email Address (Unique):</label><br>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($ctrl->email); ?>">
                    <span class="error"><?php echo htmlspecialchars($ctrl->emailErr); ?></span>
                </p>
                <p>
                    <label for="password">Password:</label><br>
                    <input type="password" id="password" name="password" minlength="8">
                    <span class="error"><?php echo htmlspecialchars($ctrl->passwordErr); ?></span>
                </p>
                <p>
                    <label for="phone">Phone Number:</label><br>
                    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($ctrl->phone); ?>">
                    <span class="error"><?php echo htmlspecialchars($ctrl->phoneErr); ?></span>
                </p>
                <p>
                    <label for="role">User Role:</label><br>
                    <select id="role" name="role">
                        <?php foreach ($ctrl->roles as $val => $label): ?>
                            <option value="<?php echo htmlspecialchars($val); ?>" <?php if ($ctrl->role === $val) echo "selected"; ?>>
                                <?php echo htmlspecialchars($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="error"><?php echo htmlspecialchars($ctrl->roleErr); ?></span>
                </p>
                <p>
                    <label for="status">Account Status:</label><br>
                    <select id="status" name="status">
                        <?php foreach ($ctrl->statuses as $val => $label): ?>
                            <option value="<?php echo htmlspecialchars($val); ?>" <?php if ($ctrl->status === $val) echo "selected"; ?>>
                                <?php echo htmlspecialchars($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="error"><?php echo htmlspecialchars($ctrl->statusErr); ?></span>
                </p>
            </fieldset>

            <fieldset>
                <legend>Administrative Attributes (dispatcher_profiles / admin extension)</legend>
                <p>
                    <label for="employee_id">1. Employee ID (Unique):</label><br>
                    <input type="text" id="employee_id" name="employee_id" placeholder="ADM-1001" value="<?php echo htmlspecialchars($ctrl->employeeId); ?>">
                    <span class="error"><?php echo htmlspecialchars($ctrl->employeeIdErr); ?></span>
                </p>
                <p>
                    <label for="department">2. Department:</label><br>
                    <select id="department" name="department">
                        <option value="">-- Select Department --</option>
                        <?php foreach ($ctrl->departments as $val => $label): ?>
                            <option value="<?php echo htmlspecialchars($val); ?>" <?php if ($ctrl->department === $val) echo "selected"; ?>>
                                <?php echo htmlspecialchars($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="error"><?php echo htmlspecialchars($ctrl->departmentErr); ?></span>
                </p>
                <p>
                    <label for="shift">3. Work Shift:</label><br>
                    <select id="shift" name="shift">
                        <?php foreach ($ctrl->shifts as $val => $label): ?>
                            <option value="<?php echo htmlspecialchars($val); ?>" <?php if ($ctrl->shift === $val) echo "selected"; ?>>
                                <?php echo htmlspecialchars($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="error"><?php echo htmlspecialchars($ctrl->shiftErr); ?></span>
                </p>
                <p>
                    <label for="experience">4. Experience Level (Years):</label><br>
                    <input type="number" id="experience" name="experience" min="0" max="40" value="<?php echo htmlspecialchars($ctrl->experience); ?>">
                    <span class="error"><?php echo htmlspecialchars($ctrl->experienceErr); ?></span>
                </p>
                <p>
                    <label for="office_location">5. Office Location/Station:</label><br>
                    <input type="text" id="office_location" name="office_location" placeholder="HQ - Central Operations" value="<?php echo htmlspecialchars($ctrl->officeLocation); ?>">
                    <span class="error"><?php echo htmlspecialchars($ctrl->officeLocationErr); ?></span>
                </p>
                <p>
                    <label for="access_level">6. Security Clearance Level:</label><br>
                    <select id="access_level" name="access_level">
                        <?php foreach ($ctrl->accessLevels as $val => $label): ?>
                            <option value="<?php echo htmlspecialchars($val); ?>" <?php if ($ctrl->accessLevel === $val) echo "selected"; ?>>
                                <?php echo htmlspecialchars($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="error"><?php echo htmlspecialchars($ctrl->accessLevelErr); ?></span>
                </p>
            </fieldset>

            <p>
                <button type="submit">Create Admin Account</button>
                <button type="reset">Clear Form</button>
            </p>
        </form>

        <?php if ($ctrl->isValid && $ctrl->createdAdmin !== null): ?>
            <div class="summary">
                <h3>Admin Account Validated</h3>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($ctrl->createdAdmin->name); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($ctrl->createdAdmin->email); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($ctrl->createdAdmin->phone); ?></p>
                <p><strong>Role:</strong> <?php echo htmlspecialchars($ctrl->createdAdmin->role); ?></p>
                <p><strong>Status:</strong> <?php echo htmlspecialchars($ctrl->createdAdmin->status); ?></p>
                <p><strong>Employee ID:</strong> <?php echo htmlspecialchars($ctrl->createdAdmin->employeeId); ?></p>
                <p><strong>Department:</strong> <?php echo htmlspecialchars($ctrl->createdAdmin->department); ?></p>
                <p><strong>Shift:</strong> <?php echo htmlspecialchars($ctrl->createdAdmin->shift); ?></p>
                <p><strong>Experience:</strong> <?php echo htmlspecialchars((string) $ctrl->createdAdmin->experience); ?> years</p>
                <p><strong>Office Location:</strong> <?php echo htmlspecialchars($ctrl->createdAdmin->officeLocation); ?></p>
                <p><strong>Access Level:</strong> <?php echo htmlspecialchars($ctrl->createdAdmin->accessLevel); ?></p>
            </div>
        <?php endif; ?>
    </main>

    <hr>
    <footer>
        <p>&copy; 2026 RideFlow System Admin Panel</p>
    </footer>
</body>
</html>