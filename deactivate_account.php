<?php
session_start();
include('classes/code.php');
if (isset($_SESSION['id'])) {
    $id = $_SESSION['id'];
    // تحديث حالة الحساب إلى موقوف في users
    $stmt = $con->prepare("UPDATE users SET is_active = 0 WHERE id = ?");
    $stmt->execute([$id]);
    // تحديث حالة الحساب إلى موقوف في photographers (إن وجد)
    $stmt2 = $con->prepare("UPDATE photographers SET is_active = 0 WHERE id = ?");
    $stmt2->execute([$id]);
    // تسجيل الخروج
    session_destroy();
    header("Location: login.php?deactivated=1");
    exit;
}
?>
