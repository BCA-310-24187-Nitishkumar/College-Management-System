<?php
session_start();

function sanitize_text_value($value)
{
    return trim(strip_tags((string) $value));
}

function echo_safe($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function render_error($message)
{
    return '<div class="alert alert-danger" role="alert">' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</div>';
}

$errors = [];
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailRaw = $_POST['email'] ?? '';
    $passwordRaw = $_POST['password'] ?? '';
    $messageRaw = $_POST['message'] ?? '';

    $email = filter_var($emailRaw, FILTER_SANITIZE_EMAIL);
    $password = $passwordRaw;
    $message = sanitize_text_value($messageRaw);

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters long.';
    } elseif (!preg_match('/[A-Z]/', $password) || !preg_match('/\d/', $password)) {
        $errors[] = 'Password must include at least one uppercase letter and one number.';
    }

    if ($message === '') {
        $errors[] = 'Message is required.';
    } elseif (strlen($message) > 300) {
        $errors[] = 'Message must not exceed 300 characters.';
    } elseif (!preg_match('/^[\p{L}\p{N}\s.,!?\-\'()]{3,300}$/u', $message)) {
        $errors[] = 'Message contains invalid characters.';
    }

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $safeEmail = filter_var($email, FILTER_VALIDATE_EMAIL);
        $safeMessage = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

        // Example only: in a real app, use PDO/MySQLi prepared statements here.
        $successMessage = 'Validation passed. Your data is secure and ready to be saved.';
        $_SESSION['last_submission'] = [
            'email' => $safeEmail,
            'message' => $safeMessage,
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Form Validation</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f7fb; margin: 0; padding: 40px; }
        .container { max-width: 520px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 4px 14px rgba(0,0,0,.08); }
        .alert { padding: 12px; margin-bottom: 16px; border-radius: 6px; }
        .alert-danger { background: #fff1f0; color: #a42828; border: 1px solid #f5c2c7; }
        .alert-success { background: #eefbf1; color: #1f7a3d; border: 1px solid #c7f0cf; }
        label { display: block; margin-bottom: 6px; font-weight: 600; }
        input, textarea, button { width: 100%; padding: 10px; margin-bottom: 12px; border-radius: 6px; border: 1px solid #ccd3de; }
        button { background: #0d6efd; color: #fff; border: none; cursor: pointer; }
        button:hover { background: #0b5ed7; }
        small { display: block; color: #666; margin-top: -6px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Secure Contact Form</h2>

        <?php if (!empty($errors)) : ?>
            <?php foreach ($errors as $error) : ?>
                <?= render_error($error) ?>
            <?php endforeach; ?>
        <?php elseif ($successMessage !== '') : ?>
            <div class="alert alert-success" role="alert">
                <?= echo_safe($successMessage) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= isset($email) ? echo_safe($email) : '' ?>" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <small>Use at least 8 characters with one uppercase letter and one number.</small>

            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" maxlength="300" required><?= isset($message) ? echo_safe($message) : '' ?></textarea>

            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>
