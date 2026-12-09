 <?php
declare(strict_types=1);

require_once __DIR__ . '/formvalidation.php';

$errors = [];
$isValid = false;
$clean = [
    'full_name'      => '',
    'email'          => '',
    'phone'          => '',
    'passport_or_id' => '',
    'password'       => '',
    'confirm_pass'   => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$clean, $errors] = validatePassengerForm($_POST);
    if (empty($errors)) {
        $isValid = true;
    }
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passenger Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 460px;
            margin: 40px auto;
            padding: 0 16px;
        }
        .field {
            margin-bottom: 14px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 4px;
        }
        input {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }
        .error {
            color: #b00020;
            font-size: 0.9em;
            margin-top: 4px;
        }
        .success {
            background: #e6f4ea;
            color: #137333;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 16px;
        }
        button {
            padding: 10px 18px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h1>Passenger Registration</h1>

    <?php if ($isValid): ?>
        <?php $passwordHash = password_hash($clean['password'], PASSWORD_DEFAULT); ?>
        <div class="success">
            <strong>Registration Validated!</strong>
            <p><strong>Name:</strong> <?= e($clean['full_name']) ?></p>
            <p><strong>Email:</strong> <?= e($clean['email']) ?></p>
            <p><strong>Phone:</strong> <?= e($clean['phone']) ?></p>
            <p><strong>Passport / ID:</strong> <?= e($clean['passport_or_id']) ?></p>
            <p><strong>Password Hash:</strong> <?= e($passwordHash) ?></p>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= e($_SERVER['PHP_SELF'] ?? 'passengerRegistration.php') ?>" novalidate>
        <div class="field">
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" value="<?= e($clean['full_name']) ?>">
            <?php if (!empty($errors['full_name'])): ?>
                <div class="error"><?= e($errors['full_name']) ?></div>
            <?php endif; ?>
        </div>

        <div class="field">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="<?= e($clean['email']) ?>">
            <?php if (!empty($errors['email'])): ?>
                <div class="error"><?= e($errors['email']) ?></div>
            <?php endif; ?>
        </div>

        <div class="field">
            <label for="phone">Phone Number</label>
            <input type="text" id="phone" name="phone" value="<?= e($clean['phone']) ?>">
            <?php if (!empty($errors['phone'])): ?>
                <div class="error"><?= e($errors['phone']) ?></div>
            <?php endif; ?>
        </div>

        <div class="field">
            <label for="passport_or_id">Passport or National ID</label>
            <input type="text" id="passport_or_id" name="passport_or_id" value="<?= e($clean['passport_or_id']) ?>">
            <?php if (!empty($errors['passport_or_id'])): ?>
                <div class="error"><?= e($errors['passport_or_id']) ?></div>
            <?php endif; ?>
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password">
            <?php if (!empty($errors['password'])): ?>
                <div class="error"><?= e($errors['password']) ?></div>
            <?php endif; ?>
        </div>

        <div class="field">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password">
            <?php if (!empty($errors['confirm_password'])): ?>
                <div class="error"><?= e($errors['confirm_password']) ?></div>
            <?php endif; ?>
        </div>

        <button type="submit">Register</button>
    </form>
</body>
</html>