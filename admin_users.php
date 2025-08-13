 <?php
session_start();
$error = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8" />
<title>تسجيل دخول المدير</title>
<link rel="stylesheet" href="../css/bootstrap.css" />
<style>
  body {
    background-color: #fff;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
  }
  .login-wrapper {
    width: 420px;
    padding: 40px 35px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    border-radius: 12px;
    background-color: #ffffff;
    border: 3px solid #bf3131; /* اللون البارز للحواف */
  }
  h2 {
    text-align: center;
    margin-bottom: 30px;
    font-weight: 700;
    color: #bf3131;
    letter-spacing: 1.2px;
  }
  .form-group {
    position: relative;
    margin-bottom: 25px;
  }
  label {
    font-weight: 600;
    color: #444444;
    display: block;
    margin-bottom: 8px;
    font-size: 1rem;
  }
  input.form-control {
    width: 100%;
    padding: 10px 38px 10px 12px;
    font-size: 1rem;
    border: 2px solid #bf3131;
    border-radius: 8px;
    outline: none;
    transition: border-color 0.3s ease;
  }
  input.form-control:focus {
    border-color: #8b1f1f;
    box-shadow: 0 0 8px #bf3131aa;
  }
  .form-group svg {
    position: absolute;
    top: 38px;
    right: 12px;
    width: 18px;
    height: 18px;
    fill: #bf3131;
    opacity: 0.75;
    pointer-events: none;
  }
  .btn-danger {
    background-color: #bf3131;
    border: none;
    padding: 12px;
    font-weight: 700;
    font-size: 1.1rem;
    width: 100%;
    border-radius: 10px;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }
  .btn-danger:hover {
    background-color: #8b1f1f;
  }
  .error-message {
    background-color: #ffdede;
    color: #bf3131;
    padding: 10px 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: center;
    font-weight: 700;
    animation: shake 0.3s ease 2;
  }
  @keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
  }
  @media (max-width: 480px) {
    .login-wrapper {
      width: 90%;
      padding: 30px 20px;
    }
  }
</style>
</head>
<body>
  <div class="login-wrapper" role="main" aria-label="نموذج تسجيل دخول المدير">
    <h2>تسجيل دخول المدير</h2>
    <?php if ($error): ?>
      <div class="error-message" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form action="admin_login_process.php" method="POST" novalidate>
      <div class="form-group">
        <label for="email_or_phone_number">البريد الإلكتروني أو رقم الهاتف</label>
        <input id="email_or_phone_number" type="text" name="email_or_phone_number" class="form-control" required aria-required="true" />
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
      </div>
      <div class="form-group">
        <label for="password">كلمة المرور</label>
        <input id="password" type="password" name="password" class="form-control" required aria-required="true" />
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 17a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm6-7h-1V7a5 5 0 0 0-10 0v3H6c-1.1 0-2 .9-2 2v7c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2v-7c0-1.1-.9-2-2-2z"/></svg>
      </div>
      <button type="submit" class="btn btn-danger">تسجيل الدخول</button>
    </form>
  </div>
</body>
</html>