 <?php

ini_set('display_errors', 1);
error_reporting(E_ALL);
include('classes/code.php');
session_start();

// عرض فقط المصورين النشطين
$sql = "SELECT * FROM photographers WHERE is_active = 1";
$result = mysqli_query($con, $sql);

// نموذج البحث عن المصورين
$searchResults = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search_photographer'])) {
    $name = trim($_POST['search_photographer']);
$searchResults = Users::searchPhotographersByName($name, $con); // يجب إضافة الدالة في كلاس users
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>📷 المصورين</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Bootstrap RTL -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600&display=swap" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="../assets/bootstrap/bootstrap-icons.css">

  <!-- تنسيقات navbar + popup -->
  <style>
    body {
      background-color: #FDFAF6;
      font-family: 'Tajawal', 'Cairo', sans-serif;
    }
    .navbar {
      background-color: #FBFBFB;
      border-bottom: 1px solid #a6c49f;
    }
    .nav-link {
      color: #BF3131;
      font-weight: 700;
      margin-right: 10px;
      font-size: 1.2rem;
      position: relative;
    }
    .nav-link:hover {
      color: #8c1f1f;
    }
    .nav-item.dropdown {
      position: relative;
    }
    .nav-item.dropdown .dropdown-menu {
      display: none;
      position: absolute;
      top: 100%;
      right: 0;
      background-color: #fff;
      min-width: 180px;
      border: 1px solid #ccc;
      border-radius: 5px;
      z-index: 1000;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
      padding: 0;
    }
    .nav-item.dropdown:hover .dropdown-menu {
      display: block;
    }
    .dropdown-menu li {
      list-style: none;
    }
    .dropdown-menu .dropdown-item {
      display: block;
      padding: 10px 15px;
      color: #000;
      text-decoration: none;
      font-weight: 500;
      transition: background-color 0.3s, color 0.3s;
    }
    .dropdown-menu .dropdown-item:hover {
      background-color: #f8f8f8;
      color: #BF3131;
    }
    .btn-login {
      background-color: transparent;
      color: #BF3131;
      border: 2px solid #BF3131;
      transition: 0.3s;
    }
    .btn-login:hover {
      background-color: #BF3131;
      color: #fff;
    }
    .btn-signup {
      background-color: #BF3131;
      color: #fff;
      border: none;
      transition: 0.3s;
    }
    .btn-signup:hover {
      background-color: #8c1f1f;
      color: #fff;
    }
    .popup-box {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.4);
      z-index: 999;
      animation: fadeIn 0.4s ease forwards;
    }
    @keyframes fadeIn {
      from {opacity: 0;}
      to {opacity: 1;}
    }
    .popup-content {
      background-color: #FDFAF6;
      border: 3px solid #d6e7c8;
      color: #444;
      max-width: 600px;
      margin: 5% auto;
      padding: 30px;
      border-radius: 15px;
      position: relative;
      box-shadow: 0 0 20px rgba(0,0,0,0.2);
      text-align: center;
      font-size: 1.25rem;
      animation: popFade 0.4s ease forwards;
    }
    @keyframes popFade {
      from {
        transform: scale(0.9);
        opacity: 0;
      }
      to {
        transform: scale(1);
        opacity: 1;
      }
    }
    .popup-content h2 {
      color: #BF3131;
      font-weight: 700;
      margin-bottom: 15px;
      font-size: 1.8rem;
    }
    .popup-content a {
      text-decoration: none;
      font-weight: bold;
    }
    .popup-content i {
      color: #BF3131;
      margin-left: 5px;
    }
    .close-btn {
      position: absolute;
      top: 10px;
      right: 20px;
      color: #BF3131;
      font-size: 1.5rem;
      cursor: pointer;
    }
    iframe {
      border-radius: 15px;
      margin-top: 20px;
      width: 100%;
      height: 300px;
    }
  </style>

  <!-- تنسيقات المصورين -->
  <style>
    body {
      font-family: 'Cairo', sans-serif;
      background-color: #fff;
      padding: 0;
      margin: 0;
    }
    h2 {
      color: #BF3131;
      font-weight: bold;
      text-align: center;
      margin-top: 30px;
      margin-bottom: 40px;
      font-size: 28px;
    }
    .photographer-card {
      background: #fff;
      border: 1px solid #BF3131;
      border-radius: 16px;
      padding: 20px 15px;
      box-shadow: 0 4px 12px rgba(191, 49, 49, 0.2);
      transition: 0.3s ease-in-out;
      text-align: center;
      height: 100%;
    }
    .photographer-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 28px rgba(191, 49, 49, 0.4);
    }
    .photographer-img {
      width: 150px;
      height: 150px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid #BF3131;
      margin-bottom: 15px;
    }
    .photographer-name {
      font-size: 18px;
      font-weight: bold;
      color: #BF3131;
      margin-bottom: 10px;
    }
    .view-profile-btn {
      background-color: #D6E7C8;
      color: #333;
      border: none;
      padding: 10px 18px;
      border-radius: 10px;
      text-decoration: none;
      font-size: 14px;
      display: inline-block;
      transition: 0.3s;
    }
    .view-profile-btn:hover {
      background-color: #bfdab2;
      color: #000;
    }
    .row-cols-custom {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 20px;
    }
    @media (min-width: 992px) {
      .row-cols-custom {
        grid-template-columns: repeat(4, 1fr);
      }
    }
    @media (max-width: 768px) {
      .photographer-img {
        width: 120px;
        height: 120px;
      }
      .photographer-name {
        font-size: 16px;
      }
      .photographer-card {
        padding: 15px;
      }
    }
  </style>
</head>
<body>

<!-- شريط التنقل -->
<nav class="navbar navbar-expand-lg">
  <div class="container d-flex justify-content-between align-items-center">
     <a class="navbar-brand mb-3 d-flex align-items-center justify-content-end">
  PhotoSnap
  <img src="../images/photosnap.jpg" style="width:60px; height:60x; margin-left:8px;">
</a>
    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
      <ul class="navbar-nav mb-4 mb-lg-3">
        <li class="nav-item"><a class="nav-link" href="../php/index.php">الصفحة الرئيسية</a></li>
        <li class="nav-item"><a class="nav-link" href="
        
        
        
        
        
        
        
        ">المصورين</a></li>
        <li class="nav-item"><a class="nav-link" href="#" onclick="openPopup('aboutPopup')">معلومات عنا</a></li>
        <li class="nav-item"><a class="nav-link" href="#" onclick="openPopup('contactPopup')">تواصل معنا</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#">  اعمالنا   </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="graduation.php">تخرج</a></li>
            <li><a class="dropdown-item" href="birthday.php">أعياد ميلاد</a></li>
            <li><a class="dropdown-item" href="wedding.php">زفاف</a></li>
            <li><a class="dropdown-item" href="events.php">فعاليات</a></li>
            <li><a class="dropdown-item" href="food.php">طعام</a></li>
            <li><a class="dropdown-item" href="fashion.php">أزياء</a></li>
          </ul>
        </li>
      </ul>
    </div>
       
<div class="d-flex gap-2">
  <?php if (isset($_SESSION['id'])): ?>
  <a href="../php/logout.php" class="btn btn-danger">تسجيل الخروج</a>
  <?php else: ?>
  <a href="../php/login.php" class="btn btn-login">تسجيل الدخول</a>
  <a href="../php/register.php" class="btn btn-signup">إنشاء حساب جديد</a>
  <?php endif; ?>
</div>
  </div>
 
</nav>

<!-- مربع "معلومات عنا" -->
<div id="aboutPopup" class="popup-box">
  <div class="popup-content">
    <span class="close-btn" onclick="closePopup('aboutPopup')">&times;</span>
    <h2>من نحن</h2>
    <hr style="border: none; height: 2px; background: linear-gradient(to right, #d6e7c8, #BF3131, #d6e7c8); margin: 10px 0 20px 0;">
    <p>نحن منصة ليبيا مبتكرة<br> نقدم مجموعة مختارة بعناية من المصورين المحترفين لتقديم جميع خدمات التصوير للعملاء.</p>
    <p>نسهم في تسهيل حجز خدمات التصوير في ليبيا عن طريق موقع إلكتروني.</p>
    <p>وأيضا يمكن للعملاء من الوصول إلى مصورين وطلب جلسات التصوير بطريقة سهلة وسريعة وموتوقة.</p>
    <hr style="border: none; height: 2px; background: linear-gradient(to right, #d6e7c8, #BF3131, #d6e7c8); margin: 20px 0 10px 0;">
  </div>
</div>

<!-- مربع "تواصل معنا" -->
<div id="contactPopup" class="popup-box">
  <div class="popup-content">
    <span class="close-btn" onclick="closePopup('contactPopup')">&times;</span>
    <h2>تواصل معنا</h2>
    <p>يسعدنا تواصلك معنا لأي استفسار أو تعاون. فريقنا جاهز دائمًا لخدمتك!</p>
    <p><i class="bi bi-envelope-fill"></i> <a href="mailto:almajory.mie@gmail.com" style="color:#BF3131;">almajory.mie@gmail.com</a></p>
    <p><i class="bi bi-telephone-fill"></i> <a href="tel:0931211150" style="color:#BF3131;">0931211150</a></p>
    <p><i class="bi bi-geo-alt-fill"></i> موقعنا:</p>
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3380.0906431486515!2d20.099229099999995!3d32.0938358!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x13831d005638faaf%3A0x615687dc66121464!2z2KfZhNmF2LnZh9ivINin2YTYudin2YTZiiDZhNiq2YLZhtmK2KfYqiDYp9mE2YfZhtiv2LPZitipIC0g2KfZhNmF2KfYrNmI2LHZig!5e0!3m2!1sar!2sly!4v1748159426130!5m2!1sar!2sly" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>
</div>

<script>
  function openPopup(id) {
    document.getElementById(id).style.display = "block";
  }
  function closePopup(id) {
    document.getElementById(id).style.display = "none";
  }
</script>

<div class="container py-4">
  <h2>📷 اكتشف نخبة المصورين المبدعين</h2>
  <form method="POST" class="search-photographer-form mb-5 text-center">
    <div class="search-box-wrapper d-flex flex-column align-items-center justify-content-center">
      <label for="search_photographer" class="search-label mb-3" style="font-size:1.4rem; color:#BF3131; font-weight:bold;">ابحث عن مصور</label>
      <div class="search-input-group d-flex flex-row align-items-center justify-content-center" style="gap:18px;">
        <input type="text" id="search_photographer" name="search_photographer" class="form-control search-input" placeholder="اكتب اسم المصور..." required style="font-size:1.05rem; padding:10px 14px; border-radius:10px; border:2px solid #BF3131; width:220px; max-width:90vw; box-shadow:0 2px 8px rgba(191,49,49,0.08);">
        <button type="submit" class="btn btn-success search-btn" style="font-size:1rem; padding:8px 18px; border-radius:10px; font-weight:bold; box-shadow:0 2px 8px rgba(191,49,49,0.08);">بحث</button>
      </div>
    </div>
  </form>
  <div class="row-cols-custom">
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search_photographer'])) {
      if (!empty($searchResults)) {
        foreach ($searchResults as $row) {
          ?>
          <div>
              <div class="photographer-card">
          <img src="img/<?= htmlspecialchars($row['photo']) ?>" class="photographer-img" alt="صورة المصور">
          <div class="photographer-name"><?= htmlspecialchars($row['name']) ?></div>
          <a href="Photographers_file.php?id=<?= $row['id'] ?>" class="view-profile-btn">عرض الملف الشخصي</a>
            </div>
          </div>
          <?php
        }
      } else {
        echo '<div class="alert alert-warning text-center w-100">لا يوجد مصور بهذا الاسم.</div>';
      }
    } else {
      while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <div>
          <div class="photographer-card">
            <img src="img/<?= htmlspecialchars($row['photo']) ?>" class="photographer-img" alt="صورة المصور">
            <div class="photographer-name"><?= htmlspecialchars($row['name']) ?></div>
            <a href="Photographers_file.php?id=<?= $row['id'] ?>" class="view-profile-btn">عرض الملف الشخصي</a>
          </div>
        </div>
        <?php
      }
    }
    ?>
  </div>
</div>

<footer class="modern-footer">
  <div class="modern-footer-content">
    <div class="footer-logo-side">
      <img src="../images/photosnap.jpg" alt="شعار الموقع" class="footer-main-logo" />
      <div>
        <span class="footer-main-title">PhotoSnap</span>
        <p class="footer-main-desc">
          نوثق لحظاتك بأجمل صورة.<br>
          إبداع واحترافية في التصوير الفوتوغرافي والفيديو.
        </p>
      </div>
    </div>
    <div class="footer-links-side">
      <h4>تواصل معنا</h4>
      <ul>
        <li>
          <i class="bi bi-envelope-fill"></i>
          <a href="mailto:almajory.mie@gmail.com">almajory.mie@gmail.com</a>
        </li>
        <li>
          <i class="bi bi-telephone-fill"></i>
          <a href="tel:0931211150">0931211150</a>
        </li>
        <li>
          <i class="bi bi-facebook"></i>
          <a href="https://www.facebook.com/share/14EYiR9zZr4/" target="_blank">فيسبوك</a>
        </li>
      </ul>
    </div>
  </div>
  <div class="modern-footer-bottom">
    جميع الحقوق محفوظة © 2025  
  </div>
  <style>
    .search-photographer-form {
      background: linear-gradient(90deg, #e1f0da 60%, #d6e7c8 100%);
      border-radius: 18px;
      box-shadow: 0 4px 18px rgba(191,49,49,0.10);
      padding: 32px 0 18px 0;
      margin-bottom: 40px;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
    }
    .search-label {
      font-size: 1.4rem;
      color: #BF3131;
      font-weight: bold;
      letter-spacing: 1px;
    }
    .search-input {
      font-size: 1.05rem;
      padding: 10px 14px;
      border-radius: 10px;
      border: 2px solid #BF3131;
      width: 220px;
      max-width: 90vw;
      box-shadow: 0 2px 8px rgba(191,49,49,0.08);
      transition: border-color 0.2s;
    }
    .search-input:focus {
      border-color: #8c1f1f;
      outline: none;
    }
    .search-btn {
      font-size: 1rem;
      padding: 8px 18px;
      border-radius: 10px;
      font-weight: bold;
      box-shadow: 0 2px 8px rgba(191,49,49,0.08);
      background-color: #BF3131;
      border: none;
      color: #fff;
      transition: background 0.2s, color 0.2s;
    }
    .search-btn:hover {
      background-color: #8c1f1f;
      color: #fff;
    }
    @media (max-width: 600px) {
      .search-input {
        width: 90vw;
        font-size: 1.1rem;
        padding: 12px 10px;
      }
      .search-btn {
        font-size: 1rem;
        padding: 12px 18px;
      }
      .search-photographer-form {
        padding: 18px 0 10px 0;
      }
    }
    .modern-footer {
      background: linear-gradient(120deg, #e1f0da 60%, #d6e7c8 100%);
      color: #222;
      border-top-left-radius: 30px;
      border-top-right-radius: 30px;
      box-shadow: 0 -4px 18px rgba(0,0,0,0.08);
      margin-top: 50px;
      padding: 0;
      overflow: hidden;
    }
    .modern-footer-content {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 40px;
      max-width: 1100px;
      margin: 0 auto;
      padding: 40px 30px 20px 30px;
      flex-wrap: wrap;
    }
    .footer-logo-side {
      display: flex;
      align-items: center;
      gap: 22px;
      flex: 1 1 350px;
      min-width: 260px;
    }
    .footer-main-logo {
      width: 80px;
      height: 80px;
      border-radius: 18px;
      border: 3px solid #BF3131;
      box-shadow: 0 4px 18px rgba(191,49,49,0.10);
      background: #fff;
      object-fit: cover;
      transition: transform 0.3s;
    }
    .footer-main-logo:hover {
      transform: scale(1.07) rotate(-3deg);
    }
    .footer-main-title {
      font-size: 2.2rem;
      color: #BF3131;
      font-weight: bold;
      letter-spacing: 1px;
      display: block;
      margin-bottom: 7px;
    }
    .footer-main-desc {
      font-size: 1.1rem;
      color: #444;
      line-height: 1.7;
      margin: 0;
    }
    .footer-links-side {
      flex: 1 1 220px;
      min-width: 220px;
      text-align: right;
    }
    .footer-links-side h4 {
      font-size: 1.18rem;
      color: #333;
      margin-bottom: 12px;
      font-weight: bold;
      letter-spacing: 0.5px;
    }
    .footer-links-side ul {
      list-style: none;
      padding: 0;
      margin: 0 0 10px 0;
    }
    .footer-links-side li {
      font-size: 1rem;
      margin-bottom: 8px;
      display: flex;
      align-items: center;
      gap: 7px;
      color: #444;
    }
    .footer-links-side i {
      color: #BF3131;
      font-size: 1.2rem;
    }
    .footer-links-side a {
      color: #BF3131;
      text-decoration: none;
      transition: color 0.2s;
    }
    .footer-links-side a:hover {
      color: #8c1f1f;
      text-decoration: underline;
    }
    .footer-social-icons {
      margin-top: 12px;
      display: flex;
      gap: 16px;
      justify-content: flex-end;
    }
    .footer-social-icons a {
      color: #BF3131;
      font-size: 1.7rem;
      transition: color 0.2s, transform 0.2s;
    }
    .footer-social-icons a:hover {
      color: #8c1f1f;
      transform: scale(1.15);
    }
    .modern-footer-bottom {
      text-align: center;
      background: #d6e7c8;
      color: #555;
      font-size: 1.08rem;
      letter-spacing: 0.5px;
      padding: 18px 0 8px 0;
      border-top: 1px solid #c3d8b3;
      margin-top: 18px;
    }
    @media (max-width: 800px) {
      .modern-footer-content {
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 25px;
        padding: 30px 10px 10px 10px;
      }
      .footer-links-side {
        text-align: center;
      }
      .footer-logo-side {
        justify-content: center;
      }
        .footer-social-icons {
        justify-content: center;
      }
    }
  </style>
</footer>
<script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>