 <?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('classes/code.php'); // تأكدي أن هذا الملف يحتوي على $con (اتصال قاعدة البيانات)

// التحقق من تسجيل الدخول
if (!isset($_SESSION['account_type']) || !isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// استقبال البيانات من النموذج
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$user_id = $_SESSION['id'];



// التحقق من صحة البيانات
$errors = [];
if (empty($name)) {
    $errors[] = "الاسم مطلوب.";
}
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "البريد الإلكتروني غير صالح.";
}

// إذا لم توجد أخطاء، يتم التحديث
if (count($errors) === 0) {
    $stmt = $con->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
    $stmt->bind_param("ssi", $name, $email, $user_id);

    if ($stmt->execute()) {
        // تحديث بيانات الجلسة
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;

        // إعادة التوجيه مع رسالة نجاح
        header("Location: index.php?update=success");
        exit();
    } else {
        $errorMsg = "حدث خطأ أثناء تحديث البيانات. الرجاء المحاولة لاحقًا.";
    }

    $stmt->close();
} else {
    // جمع الأخطاء في متغير
    $errorMsg = implode("<br>", $errors);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل البيانات</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
</head>
<body style="background:#f8f8f8; font-family: 'Tajawal', sans-serif;">
    <div class="container mt-5">
        <div class="alert alert-danger text-center">
            <?php echo $errorMsg ?? "حدث خطأ غير متوقع."; ?>
        </div>
        <div class="text-center mt-3">
            <a href="index.php" class="btn btn-primary">العودة إلى الصفحة الرئيسية</a>
        </div>
    </div>
</body>
</html>