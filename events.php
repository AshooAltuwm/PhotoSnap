  <?php

ini_set('display_errors', 1);
error_reporting(E_ALL);
include('classes/code.php');
session_start();
?>
 <!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>الفعاليات في المدينة</title>
  <link rel="stylesheet" href="../css/bootstrap.css">
  <style>
  body {
    background-color: #FDFAF6;
    font-family: 'Tajawal', sans-serif;
  }

  .navbar {
    background-color: #FBFBFB;
    border-bottom: 1px solid #a6c49f;
  }

  .navbar-brand {
    color: #000; /* لون الشعار الأساسي أسود */
    font-weight: 700;
    font-size: 1.5rem;
    display: flex;
    align-items: center;
    transition: color 0.3s;
  }

  .navbar-brand:hover {
    color: #BF3131; /* يتغير إلى أحمر عند المرور */
  }

  .navbar-brand img {
    width: 35px;
    height: 35px;
    object-fit: cover;
    border-radius: 50%;
    margin-left: 8px;
  }

  .nav-link {
    color: #BF3131;
    font-weight: 600;
    margin-right: 20px;
    font-size: 1.35rem;
    position: relative;
  }

  .nav-link:hover {
    color: #8c1f1f;
  }

  .nav-item.dropdown .nav-link {
    font-weight: 700;
    font-size: 1.35rem;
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

  .dropdown-menu .dropdown-item {
    display: block;
    padding: 10px 15px;
    color: #000;
    text-decoration: none;
    font-weight: 600;
    font-size: 1rem;
    transition: background-color 0.3s, color 0.3s;
  }

  .dropdown-menu .dropdown-item:hover {
    background-color: #f8f8f8;
    color: #BF3131;
  }

  .btn-login, .btn-signup {
    font-weight: 100;
    font-size: 1.1rem;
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
    from { opacity: 0; }
    to { opacity: 1; }
  }

  .popup-content {
    background-color: #FDFAF6;
    border: 3px solid #d6e7c8;
    color: #444;
    max-width: 600px;
    margin: 10% auto;
    padding: 30px;
    border-radius: 15px;
    position: relative;
    box-shadow: 0 0 20px rgba(0,0,0,0.2);
    text-align: center;
    font-size: 1.5rem;
    animation: popFade 0.4s ease forwards;
  }

  @keyframes popFade {
    from { transform: scale(0.9); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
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
    color: #BF3131;
  }

  .close-btn {
    position: absolute;
    top: 10px;
    right: 20px;
    color: #BF3131;
    font-size: 2.5rem;
    cursor: pointer;
  }

  @media (max-width: 768px) {
    .navbar .d-flex {
      flex-direction: column;
      align-items: center;
      gap: 10px;
      margin-top: 10px;
    }

    .navbar-collapse {
      margin-top: 10px;
    }
  }
</style>

<!-- شريط التنقل -->
<nav class="navbar navbar-expand-lg mb-1">
  <div class="container d-flex justify-content-between align-items-center">
                   <a class="navbar-brand mb-3">
      PhotoSnap
 <img src="../images/photosnap.jpg"  style="width:45px;height:50px!important;">
</a>

    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
      <ul class="navbar-nav mb-4 mb-lg-2">
        <li class="nav-item"><a class="nav-link" href="../php/index.php">الصفحة الرئيسية</a></li>
        <li class="nav-item"><a class="nav-link" href="Photographers_photo.php">المصورين</a></li>
        <li class="nav-item"><a class="nav-link" href="#" onclick="openPopup('aboutPopup')">معلومات عنا</a></li>
        <li class="nav-item"><a class="nav-link" href="#" onclick="openPopup('contactPopup')">تواصل معنا</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#"> اعمالنا</a>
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
    <p>
      نحن منصة ليبيا مبتكرة<br>
      نقدم مجموعة مختارة بعناية من المصورين المحترفين<br>
      لتقديم جميع خدمات التصوير للعملاء.
    </p>
    <p>
      نسهم في تسهيل حجز خدمات التصوير في ليبيا<br>
      عن طريق موقع إلكتروني.
    </p>
    <p>
      وأيضا يمكن العملاء من الوصول إلى مصورين<br>
      وطلب جلسات التصوير بطريقة سهلة وسريعة وموتوقة.
    </p>
    <hr style="border: none; height: 2px; background: linear-gradient(to right, #d6e7c8, #BF3131, #d6e7c8); margin: 20px 0 10px 0;">
  </div>
</div>

<!-- مربع "تواصل معنا" -->
<div id="contactPopup" class="popup-box">
  <div class="popup-content">
    <span class="close-btn" onclick="closePopup('contactPopup')">&times;</span>
    <h2>تواصل معنا</h2>
    <p>يسعدنا تواصلك معنا لأي استفسار أو تعاون. فريقنا جاهز دائمًا لخدمتك!</p>
    <p><i class="bi bi-envelope-fill"></i> <a href="mailto:info@yourwebsite.com">info@yourwebsite.com</a></p>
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

  <!------------------------------------------------------------------------------------------------>
  <style>
    body {
      background-color: #fff;
      font-family: 'Cairo', sans-serif;
    }

    .section-title {
      color: #BF3131;
      font-size: 2.5rem;
      font-weight: bold;
      margin-bottom: 1rem;
    }

    .section-desc {
      color: #333;
      font-size: 1.5rem;
      margin-bottom: 2rem;
    }

    .gallery-container, .videos-container {
      border: 2px solid #D6E7C8;
      border-radius: 1.5rem;
      padding: 1.5rem;
      background-color: #ffffff;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
      margin-bottom: 3rem;
      transition: 0.3s;
    }

    .event-img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 1rem;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .event-img:hover {
      transform: scale(1.05);
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
    }

    .videos-title {
      color: #BF3131;
      font-size: 2rem;
      font-weight: bold;
      margin-bottom: 1.5rem;
    }
 
  </style>
</head>
<body class="p-4">
  <div class="container text-center">
    <h1 class="section-title">الفعاليات في المدينة</h1>
    <p class="section-desc">
      كل مناسبة نعيشها، وكل لحظة تستاهل توثيقها.”
“مو بس نلتقط صورة… نوقف الزمن.
    </p>

    <!-- صور الفعاليات -->
    <div class="gallery-container">
      <div class="row g-4">
        <!-- 16 صورة -->
        <div class="col-6 col-md-3"><img src="../images/photo_2025-05-20_18-21-17.jpg" class="event-img"></div>
        <div class="col-6 col-md-3"><img src="../images/photo_2025-05-20_18-47-20.jpg" class="event-img"></div>
        <div class="col-6 col-md-3"><img src="../images/photo_2025-05-20_18-21-28.jpg" class="event-img"></div>
        <div class="col-6 col-md-3"><img src="../images/photo_2025-05-20_18-21-45.jpg" class="event-img"></div>
        <div class="col-6 col-md-3"><img src="../images/photo_2025-05-20_18-38-47.jpg" class="event-img"></div>
        <div class="col-6 col-md-3"><img src="../images/photo_2025-05-20_18-21-10.jpg" class="event-img"></div>
        <div class="col-6 col-md-3"><img src="../images/photo_2025-05-20_18-22-55.jpg" class="event-img"></div>
        <div class="col-6 col-md-3"><img src="../images/photo_2025-05-20_18-21-02.jpg" class="event-img"></div>
        <div class="col-6 col-md-3"><img src="../images/photo_2025-05-20_18-34-34.jpg" class="event-img"></div>
        <div class="col-6 col-md-3"><img src="../images/photo_2025-05-20_18-38-30.jpg" class="event-img"></div>
        <div class="col-6 col-md-3"><img src="../images/photo_2025-05-20_18-22-30.jpg" class="event-img"></div>
        <div class="col-6 col-md-3"><img src="../images/photo_2025-05-20_18-34-04.jpg" class="event-img"></div>
        <div class="col-6 col-md-3"><img src="../images/photo_2025-05-20_18-21-24.jpg" class="event-img"></div>
        <div class="col-6 col-md-3"><img src="../images/photo_2025-05-20_18-23-48.jpg" class="event-img"></div>
        <div class="col-6 col-md-3"><img src="../images/c.jpg" class="event-img"></div>
        <div class="col-6 col-md-3"><img src="../images/photo_2025-05-20_18-41-45.jpg" class="event-img"></div>
      </div>
    </div>

   
    <!-- حاوية الفيديوهات -->

 <!-- عنوان قسم الفيديوهات -->
<h2 class="videos-title text-center mb-4" style="color: #BF3131; font-weight: bold;">لقطات مميزة من الفعاليات</h2>

<!-- حاوية الفيديوهات -->
<div class="videos-container">
  <div class="row g-4 justify-content-center">
    
    <!-- الفيديو الأول -->
    <div class="col-12 col-md-6 col-lg-5">
      <div class="video-box" style="aspect-ratio: 12 / 16;">
        <video src="../videos/oABKJQuIDJfP1BqUQEfDAagdxFWuCoBEs9qRtW.mp4" controls></video>
      </div>
    </div>

    <!-- الفيديو الثاني -->
    <div class="col-12 col-md-6 col-lg-5">
      <div class="video-box" style="aspect-ratio: 12 / 16;">
        <video src="../videos/o4WCYIiBMIBA85QAX6hofQix0KEBIPBgkDIUjA.mp4" controls></video>
      </div>
    </div>

  </div>
</div>
</div>
<!-- تنسيقات CSS -->
<style>
.video-box {
  border-radius: 1rem;
  overflow: hidden;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  background-color: #f9f9f9;
  display: flex;
  align-items: center;
  justify-content: center;
}

.video-box:hover {
  transform: scale(1.03);
  box-shadow: 0 8px 18px rgba(0, 0, 0, 0.2);
}

.video-box video {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  border-radius: 0.5rem;
}
</style>
  <style>
/* التذييل */
    footer.footer-custom {
      background-color: #E1F0DA;
      padding: 20px 0;
      margin-top: 60px;
    }

    .footer-site {
      font-weight: bold;
      color: #BF3131;
      font-size: 18px;
    }

    .footer-contact a {
      text-decoration: none;
      color: #333;
      font-weight: 500;
    }

    .footer-rights {
      font-size: 14px;
      color: #555;
    }
    </style>
  <!-- التذييل -->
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