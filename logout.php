 <?php
session_start();
session_destroy();
header("Location: index.php"); // رجعيه للصفحة الرئيسية
exit;