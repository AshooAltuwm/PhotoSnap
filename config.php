
<?php
$servername = "localhost"; // الخادم المحلي
$username = "root"; // اسم المستخدم في MAMP
$password = "root"; // كلمة المرور في MAMP (افتراضيًا فارغة)
$dbname = "photography"; // اسم قاعدة البيانات التي أنشأتيها

// إنشاء الاتصال
$conn = new mysqli($servername, $username, $password, $dbname);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error); // في حالة الفشل في الاتصال
} else {
    echo "تم الاتصال بقاعدة البيانات بنجاح!"; // في حالة نجاح الاتصال
}
?>