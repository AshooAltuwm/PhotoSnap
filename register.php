 <?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
include('classes/code.php');
$success = false;
$error = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['act'] == "insert_user") {
$obj = new Users("", $_POST['name'], $_POST['email'], $_POST['phone'], $_POST['password'], $_POST['role'], $con);
$result = $obj->insert_user();
if ($result == 1 || $result == 2) {
$_SESSION['name'] = $_POST['name'];
$_SESSION['email'] = $_POST['email'];
$_SESSION['phone'] = $_POST['phone'];
$_SESSION['role'] = $_POST['role'];
$stmt = $con->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $_POST['email']);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows > 0) {
$row = $res->fetch_assoc();
$_SESSION['id'] = $row['id'];
}
if ($result == 1) {
header("Location: profile.php");
} else {
header("Location: index.php");
}
exit;
} else {
$error = true;
}
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إنشاء حساب جديد</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../css/bootstrap.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            overflow: hidden;
            font-family: 'Cairo', Tahoma, Arial, sans-serif;
            font-size: 0.92rem;
        }
        .register-wrapper {
            width: 400px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            border-radius: 13px;
            background-color: #fefefe;
            transition: transform 0.4s ease;
            padding: 30px 25px 20px 25px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .register-wrapper:hover {
            transform: scale(1.012);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.13);
        }
        .form-container {
            width: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        h2 {
            color: #a31d1d;
            margin-bottom: 18px;
            font-weight: bold;
            text-align: center;
            font-size: 1.25rem;
            letter-spacing: 0.5px;
        }
        label {
            font-weight: 600;
            color: #444;
            margin-top: 7px;
            font-size: 0.97rem;
        }
        input.form-control, select.form-control {
            border: 2px solid #8b6e4e;
            border-radius: 7px;
            padding: 8px;
            font-size: 0.93rem;
            transition: all 0.3s ease;
        }
        input.form-control:focus, select.form-control:focus {
            border-color: #bf3131;
            box-shadow: 0 0 6px #bf3131a0;
            outline: none;
        }
        .btn-danger {
            background-color: #bf3131;
            border: none;
            font-weight: bold;
            font-size: 0.98rem;
            border-radius: 8px;
            transition: background-color 0.3s ease;
            padding: 9px;
            width: 100%;
            margin-top: 18px;
        }
        .btn-danger:hover {
            background-color: #a31d1d;
        }
        .bs-black {
            text-align: center;
            margin-top: 12px;
            font-size: 0.87rem;
            color: #8b6e4e;
            font-weight: 600;
        }
        .bs-black a {
            color: #8b6e4e;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .bs-black a:hover {
            color: #bf3131;
            text-decoration: underline;
        }
        .error-message {
            color: #bf3131;
            font-weight: bold;
            margin-bottom: 15px;
            text-align: center;
            font-size: 1rem;
            animation: shake 0.3s ease 2;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-4px); }
            75% { transform: translateX(4px); }
        }
        @media (max-width: 500px) {
            .register-wrapper {
                width: 97%;
                padding: 18px 5px 10px 5px;
            }
        }
    </style>
</head>
<body>
<div class="register-wrapper">
    <div class="form-container">
        <h2>إنشاء حساب جديد</h2>
        <?php if ($error): ?>
            <div class="error-message">حدث خطأ أثناء إنشاء الحساب!</div>
        <?php endif; ?>
        <form action="" method="POST">
            <label for="name">الاسم الكامل</label>
            <input type="text" name="name" class="form-control" required>

            <label for="email">البريد الإلكتروني</label>
            <input type="email" name="email" id="email" class="form-control" required>

            <label for="phone">رقم الهاتف</label>
            <input type="text" name="phone" id="phone" class="form-control" required>

            <label for="password">كلمة المرور</label>
            <input type="password" name="password" id="password" class="form-control" required>

            <label for="role">الدور</label>
            <select name="role" id="role" class="form-control">
                <option value="1">مصور</option>
                <option value="2">مستخدم</option>
            </select>

            <input type="hidden" name="act" value="insert_user">
            <button type="submit" class="btn btn-danger">إنشاء حساب</button>
        </form>
        <div class="bs-black">
            لديك حساب؟ <a href="login.php">سجّل الدخول</a>
        </div>
    </div>
</div>
</body>
</html>