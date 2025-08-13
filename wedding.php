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
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>زفاف</title>
  <link rel="stylesheet" href="../css/bootstrap.css">
  <style>
   /* إعدادات عامة للجسم */
body {
  background-color: #FDFAF6; /* لون خلفية فاتح هاديء */
  font-family: 'Tajawal', sans-serif; /* خط مخصص للنص */
  color: #333; /* لون النص الأساسي */
  margin: 0; /* إزالة الهوامش الافتراضية */
  padding-top: 10px; /* ترك مساحة أعلى لتثبيت النافبار */
}

/* شريط التنقل (النافبار) */
.navbar {
  background-color: #FBFBFB; /* لون خلفية النافبار */
  border-bottom: 1px solid #a6c49f; /* خط رفيع أسفل النافبار */
  position: sticky; /* تثبيت النافبار عند التمرير */
  top: 0; /* تثبيت أعلى الصفحة */
  z-index: 1000; /* وضع النافبار فوق العناصر الأخرى */
}

/* اسم العلامة التجارية في النافبار */
.navbar-brand {
  color: #000; /* لون النص أسود */
  font-weight: 700; /* سمك الخط عريض */
  font-size: 1.5rem; /* حجم الخط */
  display: flex; /* استخدام Flexbox لترتيب المحتوى */
  align-items: center; /* محاذاة العناصر عمودياً */
  transition: color 0.3s; /* تأثير تغير اللون بسلاسة */
}

/* تأثير التمرير على اسم العلامة التجارية */
.navbar-brand:hover {
  color: #BF3131; /* تغيير اللون عند التمرير */
}

/* صورة الشعار داخل اسم العلامة */
.navbar-brand img {
  width: 35px; /* عرض الصورة */
  height: 35px; /* ارتفاع الصورة */
  object-fit: cover; /* تغطية كاملة داخل العنصر */
  border-radius: 50%; /* جعل الصورة دائرية */
  margin-left: 8px; /* مسافة بين النص والصورة */
}

/* روابط التنقل في النافبار */
.nav-link {
  color: #BF3131; /* لون النص */
  font-weight: 600; /* سمك الخط */
  margin-right: 20px; /* مسافة بين الروابط */
  font-size: 1.35rem; /* حجم الخط */
}

/* تأثير التمرير على روابط التنقل */
.nav-link:hover {
  color: #8c1f1f; /* لون مختلف عند التمرير */
}

/* قائمة منسدلة في النافبار - مخفية افتراضياً */
.nav-item.dropdown .dropdown-menu {
  display: none; /* إخفاء القائمة */
  position: absolute; /* تحديد موقع نسبي للنافبار */
  top: 100%; /* أسفل العنصر الأب */
  right: 0; /* محاذاة اليمين */
  background-color: #fff; /* خلفية بيضاء */
  border: 1px solid #ccc; /* إطار رمادي */
  border-radius: 5px; /* حواف مستديرة */
  min-width: 180px; /* الحد الأدنى للعرض */
  z-index: 1000; /* فوق العناصر الأخرى */
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15); /* ظل خفيف */
}

/* عرض القائمة المنسدلة عند التمرير على العنصر الأب */
.nav-item.dropdown:hover .dropdown-menu {
  display: block; /* إظهار القائمة */
}

/* عناصر القائمة المنسدلة */
.dropdown-menu .dropdown-item {
  padding: 10px 15px; /* مسافة داخلية */
  font-weight: 600; /* سمك الخط */
  font-size: 1rem; /* حجم الخط */
  color: #000; /* لون النص */
  transition: 0.3s; /* تأثير انتقالي */
}

/* تأثير التمرير على عناصر القائمة المنسدلة */
.dropdown-menu .dropdown-item:hover {
  background-color: #f8f8f8; /* خلفية رمادية فاتحة */
  color: #BF3131; /* لون النص يتغير */
}

/* زر تسجيل الدخول */
.btn-login {
  background-color: transparent; /* خلفية شفافة */
  color: #BF3131; /* لون النص */
  border: 2px solid #BF3131; /* إطار أحمر */
  font-weight: 100; /* سمك خط خفيف */
  font-size: 1.1rem; /* حجم الخط */
  transition: 0.3s; /* تأثير انتقالي */
}

/* تأثير التمرير على زر تسجيل الدخول */
.btn-login:hover {
  background-color: #BF3131; /* خلفية حمراء */
  color: #fff; /* لون النص أبيض */
}

/* زر إنشاء حساب */
.btn-signup {
  background-color: #BF3131; /* خلفية حمراء */
  color: #fff; /* لون النص أبيض */
  font-weight: 100; /* سمك خط خفيف */
  font-size: 1.1rem; /* حجم الخط */
  transition: 0.3s; /* تأثير انتقالي */
}

/* تأثير التمرير على زر إنشاء حساب */
.btn-signup:hover {
  background-color: #8c1f1f; /* خلفية أغمق */
}

/* التعديلات الخاصة بالأجهزة ذات الشاشات الصغيرة */
@media (max-width: 768px) {
  /* جعل محتوى النافبار عمودياً */
  .navbar .d-flex {
    flex-direction: column; /* ترتيب عمودي */
    align-items: center; /* محاذاة مركزيّة */
    gap: 10px; /* مسافة بين العناصر */
    margin-top: 10px; /* هامش علوي */
  }
.container {
  display: flex;
  flex-direction: column;      /* لترتيب العناصر عمودياً */
  justify-content: center;     /* للتمركز عمودياً (رأسي) */
  align-items: center;         /* للتمركز أفقياً */
  height: 300px;               /* ارتفاع محدد علشان التمركز العمودي يشتغل */
  text-align: center;          /* لجعل النصوص في الوسط أفقيًا */
  padding: 20px;               /* إضافة تباعد من الداخل إذا تحب */
}

   
}

   /* النافذة المنبثقة الخلفية */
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

    /* محتوى النافذة المنبثقة */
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

    /* عنوان النافذة المنبثقة */
    .popup-content h2 {
      color: #BF3131; /* لون أحمر */
      font-weight: 700; /* سمك خط عريض */
      margin-bottom: 15px; /* مسافة تحت العنوان */
    }

    /* روابط داخل النافذة المنبثقة */
    .popup-content a {
      text-decoration: none; /* إزالة التسطير */
      font-weight: bold; /* سمك خط عريض */
      color: #BF3131; /* لون أحمر */
    }

    /* زر إغلاق النافذة المنبثقة */
    .close-btn {
      position: absolute; /* موضع ثابت */
      top: 10px; /* مسافة من الأعلى */
      right: 20px; /* مسافة من اليمين */
      color: #BF3131; /* لون أحمر */
      font-size: 2.5rem; /* حجم كبير */
      cursor: pointer; /* شكل المؤشر عند التمرير */
      user-select: none;
    }
/* عناوين الأقسام */
h2 {
  color: #BF3131; /* لون أحمر */
  margin-top: 40px; /* هامش علوي */
  font-weight: bold; /* سمك الخط */
}

/* وصف تحت العناوين */
p.description {
  font-size: 1.1rem; /* حجم الخط */
  color: #555; /* لون رمادي متوسط */
}

/* تنسيق المعرض أو السلايدر */
.carousel {
  max-width: 750px; /* أقصى عرض */
  margin: 30px auto; /* تمركز أفقياً مع هامش عمودي */
}

/* صور وفيديوهات داخل المعرض */
img, video {
  border-radius: 15px; /* حواف مستديرة */
  width: 100%; /* ملء العرض */
  height: auto; /* ارتفاع تلقائي للحفاظ على النسبة */
  object-fit: cover; /* تغطية المحتوى بشكل متناسق */
}

/* حاوية خاصة للفيديو */
.video-wrapper {
  margin-bottom: 30px; /* مسافة تحت الفيديو */
}

/* فيديو داخل الحاوية */
.video-wrapper video {
  max-height: 450px; /* أقصى ارتفاع */
  transition: transform 0.3s ease, box-shadow 0.3s ease; /* تأثيرات انتقال سلسة */
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08); /* ظل خفيف */
}

/* تأثير التمرير على الفيديو */
.video-wrapper video:hover {
  transform: scale(1.02); /* تكبير بسيط */
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15); /* ظل أقوى */
}

     
  </style>
</head>
<body>

<!-- الشريط العلوي -->
<nav class="navbar navbar-expand-lg">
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

<!-- مربع معلومات عنا -->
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

<!-- مربع تواصل معنا -->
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
    document.getElementById(id).style.display = 'block';
  }
  function closePopup(id) {
    document.getElementById(id).style.display = 'none';
  }
</script>
<!-- قسم الزفاف -->
   <div class="container text-center mb-4">
  <h2>لحظات زفاف لا تُنسى</h2>
  <p class="description">
    نخلّد أجمل لحظات العمر في صور تنبض بالحب والجمال. الزفاف مش بس يوم، هو ذكرى تعيش للأبد، وها الصور تحكيها بأجمل شكل.
  </p>
</div>
    <div id="slide" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-indicators">
        <!-- نقاط التنقل -->
        <button type="button" data-bs-target="#slide" data-bs-slide-to="0" class="active" aria-current="true" aria-label="صورة 1"></button>
        <button type="button" data-bs-target="#slide" data-bs-slide-to="1" aria-label="صورة 2"></button>
        <button type="button" data-bs-target="#slide" data-bs-slide-to="2" aria-label="صورة 3"></button>
        <button type="button" data-bs-target="#slide" data-bs-slide-to="3" aria-label="صورة 4"></button>
        <button type="button" data-bs-target="#slide" data-bs-slide-to="4" aria-label="صورة 5"></button>
        <button type="button" data-bs-target="#slide" data-bs-slide-to="5" aria-label="صورة 6"></button>
        <button type="button" data-bs-target="#slide" data-bs-slide-to="6" aria-label="صورة 7"></button>
        <button type="button" data-bs-target="#slide" data-bs-slide-to="7" aria-label="صورة 8"></button>
        <button type="button" data-bs-target="#slide" data-bs-slide-to="8" aria-label="صورة 9"></button>
        <button type="button" data-bs-target="#slide" data-bs-slide-to="9" aria-label="صورة 10"></button>
      </div>
        
       
  <div id="slide" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="../images/photo_2025-05-19_20-45-33.jpg" class="d-block w-100" alt="زفاف 1">
      </div>
      <div class="carousel-item">
        <img src="../images/photo_2025-05-19_20-45-55.jpg" class="d-block w-100" alt="زفاف 2">
      </div>
        <div class="carousel-item ">
          <img src="../images/photo_2025-05-19_20-46-00.jpg" class="d-block w-100" alt="زفاف 3">
        </div>
        <div class="carousel-item">
          <img src="../images/photo_2025-05-19_20-46-25.jpg" class="d-block w-100" alt="زفاف 4">
        </div>
        <div class="carousel-item">
          <img src="../images/photo_2025-05-19_20-45-51.jpg" class="d-block w-100" alt="زفاف 5">
        </div>
        <div class="carousel-item">
          <img src="../images/photo_2025-03-22_04-18-20.jpg" class="d-block w-100" alt="زفاف 6">
        </div>
        <div class="carousel-item">
          <img src="../images/photo_2025-05-19_20-45-40.jpg" class="d-block w-100" alt="زفاف 7">
        </div>
        <div class="carousel-item">
          <img src="../images/photo_2025-03-22_04-02-17.jpg" class="d-block w-100" alt="زفاف 8">
        </div>
        <div class="carousel-item">
          <img src="../images/photo_2025-05-19_21-04-17.jpg" class="d-block w-100" alt="زفاف 9">
        </div>
        <div class="carousel-item">
          <img src="../images/photo_2025-05-19_21-13-59.jpg" class="d-block w-100" alt="زفاف 10">
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#slide" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">السابق</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#slide" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">التالي</span>
      </button>
    </div>
  </div>
   

    <div id="slide" class="carousel slide" data-bs-ride="carousel">
      <!-- نفس كود السلايدر كامل بدون تغيير -->
      <!-- ... السلايدر اللي عندك ... -->
    </div>

 <!-- فاصل مزخرف -->
<hr class="my-4" style="border-top: 3px dashed rgb(138, 160, 121); width: 80%; margin: auto;">

<!-- قسم الفيديوهات -->
 <div class="container my-3 py-5" style="
  background: linear-gradient(145deg, #ffffff, #E1F0DA);
  border-radius: 30px;
  box-shadow: 0 12px 30px rgba(0,0,0,0.06);
  padding: 3rem 2rem;
">
  <h2 class="text-center mb-3" style="color: #BF3131; font-size: 2.2rem; font-weight: 700; letter-spacing: 1px;">
    مقاطع من أجمل اللحظات
  </h2>
  <p class="text-center mb-4" style="font-size: 1.2rem; color: #666; max-width: 700px; margin: auto;">
    لحظات نابضة بالحياة نخلّدها بالصوت والحركة، لتبقى ذكرى خالدة تنبض بالمشاعر والجمال.
  </p>

  <div class="row g-4 justify-content-center">
    <!-- الفيديو الأول -->
    <div class="col-md-6 video-wrapper">
      <video controls src="../videos/IMG_5565.MP4"></video>
    </div>
    <!-- الفيديو الثاني -->
    <div class="col-md-6 video-wrapper">
      <video controls src="../videos/o0B2IGxdQwOhdVJ7NB65XSASiqZPLYU5kioEE.mp4"></video>
    </div>
    <!-- الفيديو الثالث في المنتصف -->
    <div class="col-md-8 video-wrapper">
      <video controls src="../videos/IMG_5694.MP4"></video>
    </div>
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
