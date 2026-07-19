<?php
session_start();
include_once 'database.php';
$message = '';
if (isset($_POST['submit'])) {
  $email = sanitize_text($_POST['email'] ?? '');
  $passwordRaw = sanitize_text($_POST['password'] ?? '');

  if (!is_required($email) || !is_required($passwordRaw)) {
    $message = validation_error('Email and password are required.');
  } elseif (!is_valid_email($email)) {
    $message = validation_error('Please enter a valid email address.');
  } else {
  $password = md5($passwordRaw);

  $stmt = db_prepare("SELECT * FROM `user` WHERE `email` = ? AND `password` = ?");
  if ($stmt) {
    $stmt->bind_param('ss', $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();
  } else {
    $result = false;
  }

  if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $_SESSION['role'] = $row['role'];
    $_SESSION['user'] = $row['fname'] . ' ' . $row['lname'];

    $role_table = db_safe_table_name(strtolower($_SESSION['role']));
    $allowed_tables = ['student', 'parent', 'teacher'];

    if (in_array($role_table, $allowed_tables, true)) {
      $stmt2 = db_prepare("SELECT * FROM `{$role_table}` WHERE `email` = ?");
      if ($stmt2) {
        $stmt2->bind_param('s', $email);
        $stmt2->execute();
        $result2 = $stmt2->get_result();
      } else {
        $result2 = false;
      }

      if ($result2 && $result2->num_rows > 0) {
        $row2 = $result2->fetch_assoc();
        $_SESSION['user'] = $row2['fname'] . ' ' . $row2['lname'];
        if ($_SESSION['role'] === 'Student') {
          $_SESSION['uid'] = $row2['sid'];
        } elseif ($_SESSION['role'] === 'Parent') {
          $_SESSION['uid'] = $row2['pid'];
        } elseif ($_SESSION['role'] === 'Teacher') {
          $_SESSION['uid'] = $row2['tid'];
        }
      }
    }

    header('Location:./');
    exit;
  } else {
    $message = validation_error('Incorrect email or password.');
  }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Login</title>
  <link rel="icon" href="../img/favicon2.png">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/vendors/font-awesome/css/font-awesome.min.css">
  <style>
    :root {
      font-family: 'Inter', sans-serif;
      color: #ffffff;
      background: #000;
    }
    * {
      box-sizing: border-box;
    }
    body {
      margin: 0;
      min-height: 100vh;
      background: linear-gradient(180deg, rgba(0,0,0,0.6), rgba(0,0,0,0.95)), url('assets/images/image.webp') center/cover no-repeat fixed;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #f4f4f4;
    }
    .login-page {
      position: relative;
      width: 100%;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
    }
    .login-page::before {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(0,0,0,0.28);
      pointer-events: none;
    }
    .login-card {
      position: relative;
      width: min(440px, 100%);
      padding: 36px 32px;
      border-radius: 25px;
      background: rgba(255, 230, 110, 0.18);
      border: 1px solid rgba(255, 240, 170, 0.22);
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);
      box-shadow: 0 24px 70px rgba(0,0,0,0.55);
      z-index: 1;
    }
    .login-card::after {
      content: '';
      position: absolute;
      inset: 0;
      border-radius: inherit;
      pointer-events: none;
      box-shadow: inset 0 0 0 1px rgba(255,255,255,0.06);
    }
    .brand {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 14px;
      margin-bottom: 28px;
    }
    .brand-icon {
      display: inline-flex;
      width: 52px;
      height: 52px;
      border-radius: 16px;
      align-items: center;
      justify-content: center;
      background: rgba(255,255,255,0.09);
      color: #32d18a;
      font-size: 1.4rem;
      border: 1px solid rgba(255,255,255,0.14);
    }
    .brand-title {
      margin: 0;
      font-size: 1.4rem;
      letter-spacing: 0.02em;
      font-weight: 700;
    }
    .brand-subtitle {
      margin: 4px 0 0;
      font-size: 0.94rem;
      color: rgba(255,255,255,0.72);
    }
    .login-card h2 {
      margin: 0 0 28px;
      font-size: 2rem;
      text-align: center;
      letter-spacing: -0.03em;
      color: #ffffff;
    }
    .alert-message {
      margin: 0 0 18px;
      padding: 14px 16px;
      background: rgba(255, 88, 88, 0.14);
      border-radius: 14px;
      border: 1px solid rgba(255, 88, 88, 0.22);
      color: #ffb8b8;
      font-size: 0.95rem;
    }
    .field {
      margin-bottom: 18px;
    }
    .field label {
      display: block;
      margin-bottom: 10px;
      color: rgba(255,255,255,0.74);
      font-size: 0.95rem;
    }
    .field input {
      width: 100%;
      padding: 14px 16px;
      border-radius: 16px;
      border: 1px solid rgba(255,255,255,0.14);
      background: rgba(255,255,255,0.06);
      color: #f7f7f7;
      font-size: 1rem;
      outline: none;
      transition: border-color 0.2s ease, transform 0.2s ease, background 0.2s ease;
    }
    .field input::placeholder {
      color: rgba(255,255,255,0.48);
    }
    .field input:focus {
      border-color: #2edc81;
      background: rgba(255,255,255,0.1);
      transform: translateY(-1px);
    }
    .helper-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 18px;
      color: rgba(255,255,255,0.7);
      font-size: 0.95rem;
    }
    .helper-row a {
      color: #9bf7c6;
      text-decoration: none;
      font-weight: 600;
    }
    .helper-row a:hover {
      text-decoration: underline;
    }
    .actions {
      display: grid;
      gap: 14px;
      margin-top: 8px;
    }
    .primary-btn {
      width: 100%;
      padding: 14px 18px;
      border: none;
      border-radius: 16px;
      background: linear-gradient(135deg, #33d287, #0e8f6f);
      color: #fff;
      font-size: 1rem;
      font-weight: 700;
      cursor: pointer;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      box-shadow: 0 16px 30px rgba(20, 158, 106, 0.27);
    }
    .primary-btn:hover {
      transform: translateY(-1px);
      box-shadow: 0 22px 36px rgba(20, 158, 106, 0.33);
    }
    .secondary-btn {
      width: 100%;
      padding: 14px 18px;
      border: 1px solid rgba(255,255,255,0.18);
      border-radius: 16px;
      background: rgba(255,255,255,0.04);
      color: #e6f7e9;
      font-size: 0.98rem;
      cursor: pointer;
      transition: background 0.2s ease, transform 0.2s ease;
    }
    .secondary-btn:hover {
      background: rgba(255,255,255,0.08);
      transform: translateY(-1px);
    }
    .footer-note {
      margin-top: 24px;
      text-align: center;
      font-size: 0.88rem;
      color: rgba(255,255,255,0.62);
    }
    @media (max-width: 520px) {
      .login-card {
        padding: 28px 22px;
        border-radius: 22px;
      }
      .login-card h2 {
        font-size: 1.65rem;
      }
      .helper-row {
        flex-direction: column;
        align-items: flex-start;
      }
    }
  </style>
</head>
<body>
  <div class="login-page">
    <div class="login-card">
      <div class="brand">
        <span class="brand-icon"><i class="fa fa-university"></i></span>
        <div>
          <p class="brand-title">Campus Portal</p>
          <p class="brand-subtitle">College Management System</p>
        </div>
      </div>
      <h2>Secure Login</h2>
      <?php echo $message; ?>
      <form method="post" autocomplete="off">
        <div class="field">
          <label for="email">Email address</label>
          <input id="email" name="email" type="email" placeholder="Enter your email" required>
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input id="password" name="password" type="password" placeholder="Enter your password" required>
        </div>
        <div class="helper-row">
          <a href="#">Forgot password?</a>
          <span>Premium glass UI</span>
        </div>
        <div class="actions">
          <button type="submit" name="submit" value="submit" class="primary-btn">Sign In</button>
          <button type="button" class="secondary-btn" onclick="window.location.href='login.php'">Need Help?</button>
        </div>
      </form>
      <p class="footer-note">© <?php echo date('Y'); ?> College Management System</p>
    </div>
  </div>
</body>
</html>
