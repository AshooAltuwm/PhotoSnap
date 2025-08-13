<?php
include('classes/code.php');
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $con->prepare("UPDATE users SET is_active = 1 WHERE id = ?");
    $stmt->execute([$id]);
    // إعادة تفعيل الحساب في photographers أيضًا
    $stmt2 = $con->prepare("UPDATE photographers SET is_active = 1 WHERE id = ?");
    $stmt2->execute([$id]);
    header("Location: login.php?reactivated=1");
    exit;
}
?>
