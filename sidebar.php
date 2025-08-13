<?php

session_start();
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 3 && $_SESSION['role'] != 4)) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <title>لوحة تحكم المدير</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="../css/bootstrap.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      direction: rtl;
      background: linear-gradient(to bottom, #ffffff, #E1F0DA);
      min-height: 100vh;
    }

    /* العنوان العلوي */
    .page-header {
      padding: 20px 30px;
      text-align: center;
      border-bottom: 1px solid #ddd;
      margin-bottom: 30px;
    }

    .page-header h1 {
      font-size: 2.2rem;
      font-weight: bold;
      color: #000;
      margin: 0;
      letter-spacing: 1px;
    }

    .sidebar {
      padding: 10px 20px;
      display: flex;
      flex-direction: column;
      gap: 10px;
      max-width: 800px;
      margin: 0 auto 50px auto;
    }

    .nav-link {
      display: flex;
      align-items: center;
      padding: 15px 25px;
      text-decoration: none;
      color: #333;
      font-weight: 600;
      font-size: 1.1rem;
      background-color: #fff;
      border-radius: 8px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
      width: 100%;
      box-sizing: border-box;
    }

    .nav-link i {
      font-size: 1.5rem;
      margin-left: 15px;
      color: #666;
      flex-shrink: 0;
    }

    .nav-link:hover {
      background-color: #D6E7C8;
      box-shadow: 0 6px 15px rgba(0,0,0,0.15);
      transform: translateX(-8px);
      color: #BF3131;
    }

    @media (max-width: 768px) {
      .page-header h1 {
        font-size: 1.5rem;
      }

      .nav-link {
        font-size: 1rem;
        padding: 12px 20px;
      }

      .nav-link i {
        font-size: 1.3rem;
        margin-left: 10px;
      }
    }
  </style>
</head>
<body>

  <!-- العنوان -->
  <div class="page-header">
    <h1>لوحة التحكم الرئيسية</h1>
  </div>

  <!-- القائمة الجانبية -->
 <!-- ...existing HTML... -->
 <nav class="sidebar">
  <?php if ($_SESSION['role'] == 4): // المدير فقط ?>
    <a href="users_management.php" class="nav-link"><i class="bi bi-people-fill text-primary"></i> إدارة المستخدمين</a>
    <a href="manage_roles.php" class="nav-link"><i class="bi bi-person-gear text-secondary"></i> صلاحيات المشرفين</a>
  <?php endif; ?>

  <?php if ($_SESSION['role'] == 3 || $_SESSION['role'] == 4): // مشرف أو مدير ?>
    <a href="review_works.php" class="nav-link"><i class="bi bi-image text-success"></i> مراجعة الأعمال</a>
    <a href="delete_content.php" class="nav-link"><i class="bi bi-trash-fill text-danger"></i> حذف التعليقات</a>
    <a href="bookings_list.php" class="nav-link"><i class="bi bi-calendar2-check text-warning"></i> مراجعة الحجوزات</a>
    <a href="packages_list.php" class="nav-link"><i class="bi bi-tags text-info"></i> مراجعة الباقات</a>
  <?php endif; ?>
  <a href="index.php" class="nav-link"><i class="bi bi-house-door-fill text-dark"></i> الصفحة الرئيسية</a>
</nav>

</body>
</html>