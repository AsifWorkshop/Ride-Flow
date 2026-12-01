<?php
require_once __DIR__ . "/../../controllers/DispatcherApplyControl.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>RideFlow - Dispatcher Job Application</title>
    <link rel="stylesheet" href="../css/apply.css">
</head>
<body>
    <header>
        <h1>RideFlow Operations - Dispatcher Job Application</h1>
        <p>Join our central operations team to manage live fleet routing, driver dispatching, and emergency responses.</p>
        <nav>
            <a href="../../commonui/view/landing.html">Home</a> |
            <a href="../../commonui/view/login.html">Sign In</a> |
            <a href="apply.html">Apply as Dispatcher</a>
        </nav>
    </header>
    <hr>

    <main>
        <section>
            <h2>Application & Onboarding Form</h2>
            <p><strong>Note:</strong> All dispatcher applications undergo manual administrative review. Your account status will remain <code>pending</code> until approved by a System Administrator.</p>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                <!-- SECTION 1: PERSONAL & ACCOUNT CREDENTIALS -->
                <fieldset>
                    <legend>1. Account & Contact Credentials (`users` table)</legend>
                    <p>
                        <label for="name">Full Name:</label><br>
                        <input type="text" id="name" name="name" placeholder="e.g. ROKSANA PARVIN MUNNI" value="<?php echo htmlspecialchars($ctrl->name); ?>">
                        <span class="error"><?php echo htmlspecialchars($ctrl->nameErr); ?></span>
                    </p>
                    <p>
                        <label for="email">Email Address (Login Identifier):</label><br>
                        <input type="email" id="email" name="email" placeholder="munni@rideflow.com" value="<?php echo htmlspecialchars($ctrl->email); ?>">
                        <span class="error"><?php echo htmlspecialchars($ctrl->emailErr); ?></span>
                    </p>
                    <p>
                        <label for="phone">Phone Number:</label><br>
                        <input type="tel" id="phone" name="phone" placeholder="+8801700000000" value="<?php echo htmlspecialchars($ctrl->phone); ?>">
                        <span class="error"><?php echo htmlspecialchars($ctrl->phoneErr); ?></span>
                    </p>
                    <p>
                        <label for="password">Account Password:</label><br>
                        <input type="password" id="password" name="password" minlength="8">
                        <span class="error"><?php echo htmlspecialchars($ctrl->passwordErr); ?></span>
                    </p>
                    <p>
                        <label for="confirm_password">Confirm Password:</label><br>
                        <input type="password" id="confirm_password" name="confirm_password" minlength="8">
                        <span class="error"><?php echo htmlspecialchars($ctrl->confirmPasswordErr); ?></span>
                    </p>
                </fieldset>

                <br>

                <!-- SECTION 2: PROFESSIONAL DISPATCHER PROFILE -->
                <fieldset>
                    <legend>2. Professional Profile (`dispatcher_profiles` table)</legend>
                    <p>
                        <label for="employee_id">Requested / Proposed Employee ID:</label><br>
                        <input type="text" id="employee_id" name="employee_id" placeholder="e.g. EMP-DISP-104" value="<?php echo htmlspecialchars($ctrl->employeeId); ?>">
                        <span class="error"><?php echo htmlspecialchars($ctrl->employeeIdErr); ?></span>
                    </p>
                    <p>
                        <label for="department">Preferred Department / Operations Unit:</label><br>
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
                        <label for="shift">Shift Preference:</label><br>
                        <select id="shift" name="shift">
                            <option value="">-- Select Shift --</option>
                            <?php foreach ($ctrl->shifts as $val => $label): ?>
                                <option value="<?php echo htmlspecialchars($val); ?>" <?php if ($ctrl->shift === $val) echo "selected"; ?>>
                                    <?php echo htmlspecialchars($label); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="error"><?php echo htmlspecialchars($ctrl->shiftErr); ?></span>
                    </p>
                    <p>
                        <label for="experience">Years of Dispatch / Logistics Experience:</label><br>
                        <input type="number" id="experience" name="experience" min="0" max="40" placeholder="e.g. 3" value="<?php echo htmlspecialchars($ctrl->experience); ?>">
                        <span class="error"><?php echo htmlspecialchars($ctrl->experienceErr); ?></span>
                    </p>
                </fieldset>

                <br>

                <!-- SECTION 3: TERMS & SUBMISSION -->
                <fieldset>
                    <legend>3. Declaration & Terms</legend>
                    <p>
                        <input type="checkbox" id="terms" name="terms" value="1" <?php if ($ctrl->termsAccepted) echo "checked"; ?>>
                        <label for="terms">I certify that all details provided are accurate and agree to follow RideFlow Operational Guidelines.</label>
                        <span class="error"><?php echo htmlspecialchars($ctrl->termsErr); ?></span>
                    </p>
                    <p>
                        <button type="submit">Submit Application for Review</button>
                        <button type="reset">Clear Form</button>
                    </p>
                </fieldset>
            </form>

            <?php if ($ctrl->isValid && $ctrl->application !== null): ?>
                <div class="summary">
                    <h3>Application Submitted for Review</h3>
                    <p><strong>Full Name:</strong> <?php echo htmlspecialchars($ctrl->application->name); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($ctrl->application->email); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($ctrl->application->phone); ?></p>
                    <p><strong>Proposed Employee ID:</strong> <?php echo htmlspecialchars($ctrl->application->employeeId); ?></p>
                    <p><strong>Department:</strong> <?php echo htmlspecialchars($ctrl->application->department); ?></p>
                    <p><strong>Shift Preference:</strong> <?php echo htmlspecialchars($ctrl->application->shift); ?></p>
                    <p><strong>Experience:</strong> <?php echo htmlspecialchars((string) $ctrl->application->experience); ?> years</p>
                    <p><strong>Status:</strong> pending</p>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <hr>
    <footer>
        <p>&copy; 2026 RideFlow Central Operations - Human Resources & Recruitment</p>
    </footer>
</body>
</html>