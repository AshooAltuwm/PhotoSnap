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
  <title>تخرج</title>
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
 <img src="../images/photosnap.jpg" alt="شعار الموقع"style="width:70px;height:70px!important;">
</a>

    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
      <ul class="navbar-nav mb-4 mb-lg-2">
        <li class="nav-item"><a class="nav-link" href="../php/index.php">الصفحة الرئيسية</a></li>
        <li class="nav-item"><a class="nav-link" href="../php/Photographers_photo.php">المصورين</a></li>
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


<!--------------------------------------------------------------------------------------------------------->
  <style>
    body {
      background-color: #FDFAF6;
      font-family: 'Tajawal', sans-serif;
    }

    .section-title {
      color: #BF3131;
      font-weight: bold;
      text-align: center;
      margin-top: 40px;
      margin-bottom: 10px;
      font-size: 2.2rem;
    }

    .description {
      text-align: center;
      font-size: 1.3rem;
      font-weight: 500;
      color: #444;
      margin-bottom: 10px;
    }

    .sub-description {
      text-align: center;
      font-size: 1.1rem;
      color: #666;
      margin-bottom: 30px;
    }

    .gallery {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      padding: 20px;
    }

    .gallery img {
      width: 100%;
      border-radius: 15px;
      transition: transform 0.3s;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .gallery img:hover {
      transform: scale(1.05);
    }

    /* قسم الفيديو */
    .video-section {
      padding: 50px 20px;
      background-color: #fff;
      border: 3px solid #BF3131;
      border-radius: 20px;
      margin: 40px auto 60px auto;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .video-title {
      color:rgb(143, 167, 125);
      font-size: 28px;
      font-weight: bold;
      margin-bottom: 15px;
    }

    .video-desc {
      font-size: 20px;
      color: #333;
      line-height: 1.8;
      font-weight: 500;
    }

    .video-side video {
      width: 450px;
      height: 450px;
      border-radius: 50%;
      object-fit: cover;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease-in-out;
    }

    .video-side video:hover {
      transform: scale(1.03);
    }

    @media (max-width: 768px) {
      .video-desc {
        font-size: 18px;
        text-align: center;
      }

      .video-title {
        text-align: center;
      }

      .video-side {
        text-align: center;
      }

      .video-side video {
        width: 300px;
        height: 300px;
      }
    }

    
  </style>
</head>
<body>
  <h1 class="section-title">أروع لقطات للفرحة التخرج</h1>
  <p class="description">“نهاية تعب… وبداية حلم”</p>
  <p class="sub-description">
    ما نوثق بس صورة، نوثق لحظة نجاح ما تنعاد، فيها دموع فرح، تعب سنين، ولمسة فنية نعتز فيها.
  </p>
  <!-- الصور -->
  <div class="gallery container">
    <img src="../images/photo_2025-03-22_01-28-27.jpg" alt="تخرج 1">
    <img src="../images/photo_2025-03-22_02-51-21.jpg" alt="تخرج 2">
    <img src="../images/photo_2025-03-22_03-37-01.jpg" alt="تخرج 3">
    <img src="../images/photo_2025-03-22_04-09-33.jpg" alt="تخرج 4">
    <img src="../images/photo_2025-03-22_01-54-11.jpg" alt="تخرج 5">
    <img src="../images/photo_2025-03-22_04-09-31.jpg" alt="تخرج 6">
    <img src="../images/photo_2025-03-22_03-37-17.jpg" alt="تخرج 7">
    <img src="../images/photo_2025-05-18_21-28-55.jpg" alt="تخرج 8">
  </div>
  <!-- قسم الفيديو -->
  <section class="container video-section">
    <div class="row align-items-center gy-4">
      <div class="col-md-6 video-side text-center">
        <video controls poster="">
          <source src="../videos/IMG_5539.MP4" type="video/mp4">
        
        </video>
      </div>
      <div class="col-md-6">
        <h2 class="video-title">لقطات من جلساتنا</h2>
        <p class="video-desc"> عيونهم تشوف التفاصيل وعدساتهم تخلّدها
   احتراف في كل لقطة وإبداع في كل زاوية
خلك جاهز للحظة والباقي علينا
 لقطتك تبدأ من هنا. </p>
      </div>
    </div>
  </section>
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