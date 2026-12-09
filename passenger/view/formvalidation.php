 <?php
declare(strict_types=1);

function validatePassengerForm(array $input): array
{
    $clean = [
        'full_name'      => trim((string)($input['full_name'] ?? '')),
        'email'          => trim((string)($input['email'] ?? '')),
        'phone'          => trim((string)($input['phone'] ?? '')),
        'passport_or_id' => strtoupper(trim((string)($input['passport_or_id'] ?? ''))),
        'password'       => (string)($input['password'] ?? ''),
        'confirm_pass'   => (string)($input['confirm_password'] ?? ''),
    ];

    $errors = [];

    // Full name
    if ($clean['full_name'] === '') {
        $errors['full_name'] = 'Full name is required.';
    } elseif (!preg_match("/^[\p{L}\s'\-]{2,100}$/u", $clean['full_name'])) {
        $errors['full_name'] = 'Full name must be 2 to 100 letters, spaces, hyphens, or apostrophes.';
    }

    // Email
    if ($clean['email'] === '') {
        $errors['email'] = 'Email address is required.';
    } elseif (!filter_var($clean['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Phone
    if ($clean['phone'] === '') {
        $errors['phone'] = 'Phone number is required.';
    } elseif (!preg_match('/^\+?[0-9\s\-]{7,20}$/', $clean['phone'])) {
        $errors['phone'] = 'Please enter a valid phone number.';
    }

    // Passport or National ID
    if ($clean['passport_or_id'] === '') {
        $errors['passport_or_id'] = 'Passport or ID number is required.';
    } elseif (!preg_match('/^[A-Z0-9]{6,20}$/', $clean['passport_or_id'])) {
        $errors['passport_or_id'] = 'Passport or ID must be 6 to 20 letters or numbers.';
    }

    // Password
    if ($clean['password'] === '') {
        $errors['password'] = 'Password is required.';
    } elseif (strlen($clean['password']) < 8) {
        $errors['password'] = 'Password must be at least 8 characters long.';
    } elseif (!preg_match('/[A-Za-z]/', $clean['password']) || !preg_match('/[0-9]/', $clean['password'])) {
        $errors['password'] = 'Password must include at least one letter and one number.';
    }

    // Confirm password
    if ($clean['confirm_pass'] === '') {
        $errors['confirm_password'] = 'Please confirm your password.';
    } elseif ($clean['password'] !== $clean['confirm_pass']) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    return [$clean, $errors];
}