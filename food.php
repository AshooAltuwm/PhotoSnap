 <?php

ini_set('display_errors', 1);
error_reporting(E_ALL);
include('classes/code.php');
session_start();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>صفحة الطعام</title>
  <link rel="stylesheet" href="../css/bootstrap.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    /* تنسيقات الصفحة الأصلية */
    body {
      font-family: 'Cairo', sans-serif;
      background-color: #fff;
      margin: 0;
      padding: 0;
      color: #333;
    }
    .container {
      max-width: 1200px;
      margin: auto;
      padding: 40px 20px;
    }
    h1 {
      font-size: 3em;
      color: #BF3131;
      text-align: center;
      margin-bottom: 10px;
    }
    .desc {
      text-align: center;
      font-size: 1.2em;
      color: #555;
      margin-bottom: 40px;
    }
    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      grid-auto-rows: 200px;
      gap: 15px;
      margin-bottom: 50px;
    }
    .img {
      background-size: cover;
      background-position: center;
      border-radius: 12px;
      transition: transform 0.4s ease;
      cursor: pointer;
    }
    .img:hover {
      transform: scale(1.05);
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }
    .tall {
      grid-row: span 2;
    }
    .square {
      grid-row: span 1;
    }
    .video-section-title {
      text-align: center;
      font-size: 2.5em;
      color: #BF3131;
      margin: 70px 0 30px;
    }
    .videos-horizontal-square {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 40px;
    }
    .video-card-square {
      background-color: #fff8f8;
      border: 3px solid #E1F0DA;
      border-radius: 20px;
      padding: 20px;
      box-shadow: 0 8px 20px rgba(191, 49, 49, 0.15);
      width: 100%;
      max-width: 500px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    .video-card-square:hover {
      transform: scale(1.04);
      box-shadow: 0 14px 30px rgba(191, 49, 49, 0.3);
    }
    .video-card-square video {
      width: 100%;
      aspect-ratio: 16 / 9;
      border-radius: 15px;
      object-fit: cover;
      box-shadow: 0 5px 15px rgba(191, 49, 49, 0.2);
      transition: transform 0.4s ease;
    }
    .video-card-square:hover video {
      transform: scale(1.05);
    }
    .video-text {
      text-align: center;
      margin-top: 15px;
      max-width: 100%;
    }
    .video-text h4 {
      font-size: 1.6em;
      color: #BF3131;
      margin-bottom: 8px;
    }
    .video-text p {
      font-size: 1.1em;
      color: #555;
    }
    @media (max-width: 768px) {
      .videos-horizontal-square {
        flex-direction: column;
        align-items: center;
      }
    }
    /* نهاية تنسيقات الصفحة الأصلية */

    /* تنسيقات شريط التنقل ومربعات popup - معزولة */
    .custom-navbar {
      background-color: #FBFBFB;
      border-bottom: 1px solid #a6c49f;
      font-family: 'Tajawal', sans-serif;
    }
    .custom-navbar .nav-link {
      color: #BF3131;
      font-weight: 700;
      margin-right: 10px;
      font-size: 1.2rem;
      position: relative;
    }
    .custom-navbar .nav-link:hover {
      color: #8c1f1f;
    }
    .custom-navbar .nav-item.dropdown {
      position: relative;
    }
    .custom-navbar .nav-item.dropdown .dropdown-menu {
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
    .custom-navbar .nav-item.dropdown:hover .dropdown-menu {
      display: block;
    }
    .custom-navbar .dropdown-menu li {
      list-style: none;
    }
    .custom-navbar .dropdown-menu .dropdown-item {
      display: block;
      padding: 10px 15px;
      color: #000;
      text-decoration: none;
      font-weight: 500;
      transition: background-color 0.3s, color 0.3s;
    }
    .custom-navbar .dropdown-menu .dropdown-item:hover {
      background-color: #f8f8f8;
      color: #BF3131;
    }
    .custom-navbar .btn-login {
      background-color: transparent;
      color: #BF3131;
      border: 2px solid #BF3131;
      transition: 0.3s;
    }
    .custom-navbar .btn-login:hover {
      background-color: #BF3131;
      color: #fff;
    }
    .custom-navbar .btn-signup {
      background-color: #BF3131;
      color: #fff;
      border: none;
      transition: 0.3s;
    }
    .custom-navbar .btn-signup:hover {
      background-color: #8c1f1f;
      color: #fff;
    }
    .custom-popup-box {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.4);
      z-index: 9999;
      animation: fadeIn 0.4s ease forwards;
    }
    @keyframes fadeIn {
      from {opacity: 0;}
      to {opacity: 1;}
    }
    .custom-popup-content {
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
    .custom-popup-content h2 {
      color: #BF3131;
      font-weight: 700;
      margin-bottom: 15px;
      font-size: 1.8rem;
    }
    .custom-popup-content a {
      text-decoration: none;
      font-weight: bold;
    }
    .custom-popup-content i {
      color: #BF3131;
      margin-left: 5px;
    }
    .custom-close-btn {
      position: absolute;
      top: 10px;
      right: 20px;
      color: #BF3131;
      font-size: 1.5rem;
      cursor: pointer;
    }
    .custom-popup-content iframe {
      border-radius: 15px;
      margin-top: 20px;
      width: 100%;
      height: 300px;
    }
  </style>
</head>
<body>
  <!-- شريط التنقل الجديد -->
  <nav class="navbar navbar-expand-lg custom-navbar">
    <div class="container d-flex justify-content-between align-items-center">
               <a class="navbar-brand mb-3">
      PhotoSnap
 <img src="../images/photosnap.jpg"  style="width:45px;height:50px!important;">
</a>

      <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
        <ul class="navbar-nav mb-4 mb-lg-3">
          <li class="nav-item"><a class="nav-link" href="../php/index.php">الصفحة الرئيسية</a></li>
          <li class="nav-item"><a class="nav-link" href="Photographers_photo.php">المصورين</a></li>
          <li class="nav-item"><a class="nav-link" href="#" onclick="openCustomPopup('aboutPopup')">معلومات عنا</a></li>
          <li class="nav-item"><a class="nav-link" href="#" onclick="openCustomPopup('contactPopup')">تواصل معنا</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#"> اعمالنا </a>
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

  <!-- مربعات popup الجديدة -->
  <div id="aboutPopup" class="custom-popup-box">
    <div class="custom-popup-content">
      <span class="custom-close-btn" onclick="closeCustomPopup('aboutPopup')">&times;</span>
      <h2>من نحن</h2>
      <hr style="border: none; height: 2px; background: linear-gradient(to right, #d6e7c8, #BF3131, #d6e7c8); margin: 10px 0 20px 0;">
      <p>نحن منصة ليبيا مبتكرة<br> نقدم مجموعة مختارة بعناية من المصورين المحترفين لتقديم جميع خدمات التصوير للعملاء.</p>
      <p>نسهم في تسهيل حجز خدمات التصوير في ليبيا عن طريق موقع إلكتروني.</p>
      <p>وأيضا يمكن للعملاء من الوصول إلى مصورين وطلب جلسات التصوير بطريقة سهلة وسريعة وموتوقة.</p>
      <hr style="border: none; height: 2px; background: linear-gradient(to right, #d6e7c8, #BF3131, #d6e7c8); margin: 20px 0 10px 0;">
    </div>
  </div>
  <div id="contactPopup" class="custom-popup-box">
    <div class="custom-popup-content">
      <span class="custom-close-btn" onclick="closeCustomPopup('contactPopup')">&times;</span>
      <h2>تواصل معنا</h2>
      <p>يسعدنا تواصلك معنا لأي استفسار أو تعاون. فريقنا جاهز دائمًا لخدمتك!</p>
      <p><i class="bi bi-envelope-fill"></i> <a href="mailto:almajory.mie@gmail.com" style="color:#BF3131;">almajory.mie@gmail.com</a></p>
      <p><i class="bi bi-telephone-fill"></i> <a href="tel:0931211150" style="color:#BF3131;">0931211150</a></p>
      <p><i class="bi bi-geo-alt-fill"></i> موقعنا:</p>
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3380.0906431486515!2d20.099229099999995!3d32.0938358!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x13831d005638faaf%3A0x615687dc66121464!2z2KfZhNmF2LnZh9ivINin2YTYudin2YTZiiDZhNiq2YLZhtmK2KfYqiDYp9mE2YfZhtiv2LPZitipIC0g2KfZhNmF2KfYrNmI2LHZig!5e0!3m2!1sar!2sly!4v1748159426130!5m2!1sar!2sly" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </div>
  <script>
    function openCustomPopup(id) {
      document.getElementById(id).style.display = "block";
    }
    function closeCustomPopup(id) {
      document.getElementById(id).style.display = "none";
    }
  </script>

  <div class="container">
    <h1>نكهات لا تُنسى</h1>
    <p class="desc">استمتع بتجربة طعام تجمع بين الأصالة والابتكار. صور تحكي طعم، وفيديوهات تشع إحساس.</p>
    <!-- شبكة الصور -->
    <div class="gallery-grid">
      <div class="img tall" style="background-image: url('../images/photo_2025-03-22_04-18-29.jpg');"></div>
      <div class="img square" style="background-image: url('../images/photo_2025-03-22_01-54-09.jpg');"></div>
      <div class="img square" style="background-image: url('../images/photo_2025-03-22_03-26-31.jpg');"></div>
      <div class="img tall" style="background-image: url('../images/photo_2025-05-23_17-41-31.jpg');"></div>
      <div class="img square" style="background-image: url('../images/photo_2025-03-22_04-18-29 (2).jpg');"></div>
      <div class="img square" style="background-image: url('../images/photo_2025-03-22_03-26-30.jpg');"></div>
      <div class="img square" style="background-image: url('../images/photo_2025-05-23_17-47-38.jpg');"></div>
      <div class="img square" style="background-image: url('../images/photo_2025-05-23_17-49-28.jpg');"></div>
      <div class="img square" style="background-image: url('../images/photo_2025-05-23_17-48-52.jpg');"></div>
      <div class="img square" style="background-image: url('../images/photo_2025-05-23_17-50-09.jpg');"></div>
    </div>
    <!-- عنوان الفيديوهات -->
    <h2 class="video-section-title">لحظات من قلب المطبخ</h2>
    <div class="videos-horizontal-square">
      <div class="video-card-square">
        <video controls>
          <source src="../videos/IMG_5727.MP4" type="video/mp4" />
          المتصفح لا يدعم الفيديو
        </video>
        <div class="video-text">
          <h4>التحضير بخطوات راقية</h4>
          <p>شاهد كيف نصنع نكهة فريدة من البداية للنهاية.</p>
        </div>
      </div>
      <div class="video-card-square">
        <video controls>
          <source src="../videos/IMG_5729.MP4" type="video/mp4" />
          المتصفح لا يدعم الفيديو
        </video>
        <div class="video-text">
          <h4>الإبداع في التقديم</h4>
          <p>لقطات فنية تُظهر جمال التقديم ولمسة الطهاة.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- JavaScript لتأثيرات الصور -->
  <script>
    // تكبير الصور عند التمرير
    const imgs = document.querySelectorAll('.img');
    imgs.forEach(img => {
      img.addEventListener('mouseenter', () => img.style.zIndex = 2);
      img.addEventListener('mouseleave', () => img.style.zIndex = 1);
    });
  </script>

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