<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
include('classes/code.php');

$error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'] ?? '';
  $password = $_POST['password'] ?? '';

  // تحقق من حالة الحساب قبل محاولة تسجيل الدخول
  $stmt = $con->prepare("SELECT * FROM users WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();
  $user = $result->fetch_assoc();
  if ($user && isset($user['is_active']) && $user['is_active'] == 0) {
    echo '<div id="deactivatedModal" style="display:flex;align-items:center;justify-content:center;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.25);z-index:9999;">'
      .'<div style="background:#fff;border-radius:18px;box-shadow:0 8px 32px rgba(191,49,49,0.18);padding:36px 28px 28px 28px;max-width:350px;width:95%;text-align:center;position:relative;">'
      .'<div style="font-size:48px;color:#BF3131;margin-bottom:10px;"><i class="bi bi-exclamation-triangle-fill"></i></div>'
      .'<h4 style="color:#BF3131;font-weight:bold;margin-bottom:10px;">حسابك موقوف مؤقتًا</h4>'
      .'<p style="color:#444;font-size:1.08rem;margin-bottom:22px;">لا يمكنك استخدام الموقع حاليًا.<br>يمكنك استرجاع حسابك بسهولة بالضغط على الزر بالأسفل.</p>'
      .'<a href="reactivate_account.php?id=' . $user['id'] . '" class="btn" style="background:#BF3131;color:#fff;font-weight:bold;font-size:1.1rem;padding:10px 0;width:100%;border-radius:10px;transition:background 0.2s;">استرجاع الحساب</a>'
      .'</div>'
      .'</div>';
    echo '<link rel="stylesheet" href="../assets/bootstrap/bootstrap-icons.css">';
    echo '<script>document.body.style.overflow = "hidden";</script>';
    exit;
  }

  $obj = new Users(
    "",   // ID
    "",   // name
    $email,
    "",   // phone
    $password,
    "",   // role
    $con
  );

  $loginResult = $obj->login();

  if ($loginResult == 1) {
    // المصور: الجلسة محفوظة في login()
    header("Location: show_profile.php");
    exit;
  } elseif ($loginResult == 2) {
    // مستخدم عادي
    header("Location: index.php");
    exit;
  } elseif ($loginResult == 3 || $loginResult == 4) {
    // مشرف أو مدير: الجلسة محفوظة في login()
    header("Location: sidebar.php");
    exit;
  } else {
    $error = true;
  }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <title>تسجيل الدخول</title>
  <link rel="stylesheet" href="../css/bootstrap.css" />
  <style>
    body {
      background: #f4f4f4;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-container {
      background: #fff;
      padding: 40px 30px;
      border-radius: 16px;
      box-shadow: 0 0 20px #0001;
      width: 400px;
      margin: 60px auto;
      text-align: center;
    }
    .login-container h2 {
      margin-bottom: 25px;
      font-weight: bold;
      color: #222;
    }
    .form-group label {
      float: right;
      margin-bottom: 8px;
      font-weight: 500;
      color: #444;
    }
    .form-control {
      border-radius: 8px;
      padding: 10px;
      font-size: 1rem;
      margin-bottom: 10px;
      border: 1px solid #ddd;
      text-align: right;
    }
    .btn-block {
      width: 100%;
      padding: 10px;
      font-size: 1.1rem;
      border-radius: 8px;
      margin-top: 10px;
    }
    .btn-warning {
  background-color: #bf3131 !important;
  border-color: #bf3131 !important;
  color: #fff !important;
}
    .error-message {
      color: #bf3131;
      font-weight: bold;
      margin-bottom: 20px;
      text-align: center;
      font-size: 1.1rem;
      animation: shake 0.3s ease 2;
    }
    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      25% { transform: translateX(-5px); }
      75% { transform: translateX(5px); }
    }
    .footer-text {
      margin-top: 25px;
      text-align: center;
      font-size: 0.95rem;
      color: #444;
    }
    .footer-text a {
      color: #8b6e4e;
      font-weight: 600;
      text-decoration: none;
      transition: color 0.3s ease;
    }
    .footer-text a:hover {
      color: #bf3131;
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>تسجيل الدخول</h2>
    <?php if ($error): ?>
      <div class="error-message">بيانات الدخول غير صحيحة!</div>
    <?php endif; ?>
    <form action="" method="POST">
      <div class="form-group mt-3">
        <label for="email_or_phone">البريد الإلكتروني أو رقم الهاتف</label>
        <input type="text" name="email" class="form-control" required />
      </div>
      <div class="form-group mt-4">
        <label for="password">كلمة المرور</label>
        <input id="password" type="password" name="password" class="form-control" required />
      </div>
     
      <button type="submit" name="login" class="btn btn-warning btn-block">تسجيل الدخول</button>
    </form>
    <div class="footer-text">
      <p>لا تمتلك حساب؟ <a href="register.php">إنشاء حساب جديد</a></p>
    </div>
  </div>
</body>
</html>