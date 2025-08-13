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
  <title>أعياد ميلاد</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../css/bootstrap.css">
  <style>
    /* إعدادات الجسم الأساسية */
body {
  background-color: #FDFAF6; /* خلفية بلون بيج فاتح */
  font-family: 'Tajawal', sans-serif; /* خط عربي أنيق */
  padding-top: 60px; /* ترك مساحة أعلى للـ navbar المثبت */
}

/* تصميم شريط التنقل */
.navbar {
  background-color: #FBFBFB; /* لون الخلفية */
  border-bottom: 1px solid #a6c49f; /* خط فاصل سفلي */
}

/* تثبيت الشريط بالأعلى مع ترتيب ظهور فوق العناصر */
.navbar.fixed-top {
  z-index: 1030;
}

/* تصميم اسم الموقع في الشريط */
.navbar-brand {
  color: #000; /* لون النص */
  font-weight: 700; /* ثخانة الخط */
  font-size: 1.5rem;
  display: flex;
  align-items: center; /* محاذاة الصورة مع النص */
  transition: color 0.3s; /* تأثير انتقالي عند المرور */
}

/* تغيير لون الاسم عند تمرير الماوس */
.navbar-brand:hover {
  color: #BF3131;
}

/* تنسيق صورة الشعار داخل الـ navbar */
.navbar-brand img {
  width: 35px;
  height: 35px;
  object-fit: cover;
  border-radius: 50%; /* دائرة */
  margin-left: 8px; /* تباعد عن النص */
}

/* روابط التنقل */
.nav-link {
  color: #BF3131;
  font-weight: 600;
  margin-right: 20px;
  font-size: 1.4rem;
}

/* تغيير لون الروابط عند المرور */
.nav-link:hover {
  color: #8c1f1f;
}

/* قائمة العناصر المنسدلة */
.dropdown-menu {
  text-align: right;
 /* لأن الصفحة RTL */
}
.dropdown-menu .dropdown-item:hover {
    background-color: #f8f8f8;
    color: #BF3131;
  }

  .btn-login, .btn-signup {
    font-weight: 100;
    font-size: 1.1rem;
  }
/* جعل القائمة المنسدلة تظهر عند المرور بالماوس */
.nav-item.dropdown:hover .dropdown-menu {
  display: block;
  margin-top: 0; /* يمنع القفزة */
}

/* عناصر القائمة المنسدلة */
.dropdown-menu .dropdown-item {
   display: block;
    padding: 10px 15px;
    color: #000;
    text-decoration: none;
    font-weight: 600;
    font-size: 1rem;
    transition: background-color 0.3s, color 0.3
}

/* أزرار تسجيل الدخول والتسجيل */
.btn-login, .btn-signup {
  font-weight: 100;
  font-size: 1.1rem;
}

/* زر تسجيل الدخول (حدود فقط) */
.btn-login {
  background-color: transparent;
  color: #BF3131;
  border: 2px solid #BF3131;
}

/* تأثير تمرير زر تسجيل الدخول */
.btn-login:hover {
  background-color: #BF3131;
  color: #fff;
}

/* زر إنشاء حساب */
.btn-signup {
  background-color: #BF3131;
  color: #fff;
  border: none;
}

/* تأثير تمرير زر التسجيل */
.btn-signup:hover {
  background-color: #8c1f1f;
}

/* خلفية النوافذ المنبثقة */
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


/* محتوى النوافذ المنبثقة */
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

/* عنوان النافذة */
.popup-content h2 {
  color: #BF3131;
  font-weight: bold;
  margin-bottom: 15px;
}

/* الروابط داخل النافذة */
.popup-content a {
  text-decoration: none;
  color: #BF3131;
  font-weight: bold;
}

/* زر الإغلاق */
.close-btn {
  position: absolute;
  top: 10px;
  right: 20px;
  font-size: 2rem;
  color: #BF3131;
  cursor: pointer;
}

/* عناوين الأقسام */
h2 {
  color: #BF3131;
  font-weight: bold;
}

/* فقرة النص */
p.custom-text {
  font-size: 18px;
  color: #333;
  max-width: 700px;
  margin: auto;
  font-weight: 500;
  text-align: center;
}

/* تذييل الصفحة */
footer.footer-custom {
  background-color: #E1F0DA;
  padding: 20px 0;
  margin-top: 60px;
}

/* اسم الموقع في التذييل */
.footer-site {
  font-weight: bold;
  color: #BF3131;
  font-size: 18px;
}

/* روابط التواصل */
.footer-contact a {
  text-decoration: none;
  color: #333;
  font-weight: 500;
}

/* حقوق النشر */
.footer-rights {
  font-size: 14px;
  color: #555;
}

/* تحسين العرض على الشاشات الصغيرة */
@media (max-width: 768px) {
  .navbar-nav {
    text-align: right;
  }

  .nav-link {
    margin-right: 0;
  }

  .navbar-collapse {
    background-color: #FBFBFB;
    padding: 10px;
  }

  .d-flex.gap-2 {
    flex-direction: column; /* جعل الأزرار عمودية */
    align-items: stretch;
    gap: 10px;
    margin-top: 10px;
  }

  .popup-content {
    font-size: 1rem;
    padding: 20px;
  }
}

  </style>
</head>

<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
         <a class="navbar-brand mb-3">
      PhotoSnap
 <img src="../images/photosnap.jpg"  style="width:45px;height:50px!important;">
</a>

    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="../php/index.php"> الصفحة الرئيسية</a></li>
        <li class="nav-item"><a class="nav-link" href="../php/Photographers_photo.php">المصورين</a></li>
        <li class="nav-item"><a class="nav-link" href="#" onclick="openPopup('aboutPopup')">معلومات عنا</a></li>
        <li class="nav-item"><a class="nav-link" href="#" onclick="openPopup('contactPopup')">تواصل معنا</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"> اعمالنا </a>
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

<!-- Popups -->
<div id="aboutPopup" class="popup-box">
  <div class="popup-content">
    <span class="close-btn" onclick="closePopup('aboutPopup')">&times;</span>
    <h2>من نحن</h2>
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
  </div>
</div>

<div id="contactPopup" class="popup-box">
  <div class="popup-content">
    <span class="close-btn" onclick="closePopup('contactPopup')">&times;</span>
    <h2>تواصل معنا</h2>
       <p>يسعدنا تواصلك معنا لأي استفسار أو تعاون. فريقنا جاهز دائمًا لخدمتك!</p>
    <p><a href="mailto:info@example.com">info@example.com</a></p>
  </div>
</div>

<!-- Gallery Section -->
<section class="container my-5">
  <h2 class="text-center mb-3">التقاط اجواء الحفلات في أعياد ميلاد</h2>
  <p class="custom-text mb-4">
    نحن لا نوثق فقط لحظة ميلاد، بل نحتفل بها من خلال عدسة تنقل الفرحة.  
  </p>
  <div class="row g-3"> 
    
    <div class="col-6 col-md-4 col-lg-3"><img src="../images/photo_2025-05-19_18-13-50.jpg" class="img-fluid rounded shadow-sm" alt="صورة 1"></div>
    <div class="col-6 col-md-4 col-lg-3"><img src="../images/photo_2025-05-19_18-11-05.jpg" class="img-fluid rounded shadow-sm" alt="صورة 2"></div>
    <div class="col-6 col-md-4 col-lg-3"><img src="../images/photo_2025-05-19_18-10-57.jpg" class="img-fluid rounded shadow-sm" alt="صورة 3"></div>
    <div class="col-6 col-md-4 col-lg-3"><img src="../images/photo_2025-05-19_18-10-23.jpg" class="img-fluid rounded shadow-sm" alt="صورة 4"></div>
    <div class="col-6 col-md-4 col-lg-3"><img src="../images/photo_2025-05-19_18-11-18.jpg" class="img-fluid rounded shadow-sm" alt="صورة 5"></div>
    <div class="col-6 col-md-4 col-lg-3"><img src="../images/photo_2025-05-19_18-11-22.jpg" class="img-fluid rounded shadow-sm" alt="صورة 6"></div>
    <div class="col-6 col-md-4 col-lg-3"><img src="../images/photo_2025-05-19_18-11-25.jpg" class="img-fluid rounded shadow-sm" alt="صورة 7"></div>
    <div class="col-6 col-md-4 col-lg-3"><img src="../images/photo_2025-05-19_18-11-30.jpg" class="img-fluid rounded shadow-sm" alt="صورة 8"></div>
    <div class="col-6 col-md-4 col-lg-3"><img src="../images/photo_2025-05-19_18-11-36.jpg" class="img-fluid rounded shadow-sm" alt="صورة 9"></div>
    <div class="col-6 col-md-4 col-lg-3"><img src="../images/photo_2025-05-19_18-11-44.jpg" class="img-fluid rounded shadow-sm" alt="صورة 10"></div>
    <div class="col-6 col-md-4 col-lg-3"><img src="../images/photo_2025-05-19_18-12-58.jpg" class="img-fluid rounded shadow-sm" alt="صورة 11"></div>
    <div class="col-6 col-md-4 col-lg-3"><img src="../images/photo_2025-05-19_18-13-30.jpg" class="img-fluid rounded shadow-sm" alt="صورة 12"></div>
    <!-- كرري نفس العنصر حسب الصور -->
  </div>
</section>

<!-- Footer -->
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
