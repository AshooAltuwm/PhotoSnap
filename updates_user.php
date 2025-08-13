<?php
session_start();
include('classes/code.php');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['act'] == 'update_user') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password']; // ممكن تكون فاضية

    Users::updateBasicInfo($con, $id, $email, $name, $password);

    $_SESSION['name'] = $name;
    $_SESSION['email'] = $email;

    echo '
    <!DOCTYPE html>
    <html lang="ar" dir="rtl">
    <head>
        <meta charset="UTF-8">
        <title>تم التحديث</title>
        <meta http-equiv="refresh" content="3;url=index.php">
        <style>
            body {
                background-color: #F3F4F6;
                display: flex;
                align-items: center;
                justify-content: center;
                height: 100vh;
                font-family: "Cairo", sans-serif;
            }
            .success-box {
                background-color: #fff;
                border: 2px solid #D6E7C8;
                padding: 40px;
                border-radius: 20px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                text-align: center;
                color: #2e7d32;
            }
            .success-box h2 {
                margin-bottom: 10px;
                font-size: 24px;
            }
            .success-box p {
                font-size: 18px;
            }
        </style>
    </head>
    <body>
        <div class="success-box">
            <h2>✅ تم حفظ التعديلات بنجاح!</h2>
            <p>سيتم تحويلك إلى الصفحة الرئيسية خلال لحظات...</p>
        </div>
    </body>
    </html>
    ';
    exit;
}
?>
