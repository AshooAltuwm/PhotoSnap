<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
 include('classes/code.php');
 if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['act'] == 'update_user') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password']; // ممكن تكون فاضية

    Users::updateBasicInfo($con, $id, $name, $email, $password);

    $_SESSION['name'] = $name;
    $_SESSION['email'] = $email;
    $_SESSION['update_success'] = true;

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>الصفحة الرئيسية</title>

  <!-- ربط ملف Bootstrap المحلي -->
  <link rel="stylesheet" href="../css/bootstrap.css">
   
  <!-- ربط ملف Bootstrap  fonts المحلي -->
  <link rel="stylesheet" href="../assets/bootstrap/fonts">

  <!-- ربط ملف Bootstrap Icons المحلي -->
  <link rel="stylesheet" href="../assets/bootstrap/bootstrap-icons.css">
   <link rel="stylesheet" href="../css/bootstrap2.css">
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</head>
 <body>
  <style>
    body {
      background-color: #FDFAF6;
      font-family: 'Tajawal', sans-serif;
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
    button:hover svg {
  fill: #a31d1d !important;
}
  </style>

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
          <li class="nav-item"><a class="nav-link" href="Photographers_photo.php">المصورين</a></li>
          <li class="nav-item"><a class="nav-link" href="#" onclick="openPopup('aboutPopup')">معلومات عنا</a></li>
          <li class="nav-item"><a class="nav-link" href="#" onclick="openPopup('contactPopup')">تواصل معنا</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#"> اعمالنا  </a>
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
 <div class="d-flex gap-2 align-items-center">
<?php if (isset($_SESSION['id'])): ?>
  
  <!-- زر أيقونة المستخدم + الاسم -->
  <button class="btn p-0 border-0 bg-transparent d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#userModal" title="معلوماتي">
    <svg xmlns="http://www.w3.org/2000/svg" width="38" height="38" viewBox="0 0 24 24" fill="none">
      <circle cx="12" cy="12" r="12" fill="#D6E7C8"/>
      <path fill="#BF3131" d="M12 12.9c1.71 0 3.09-1.38 3.09-3.09S13.71 6.72 12 6.72s-3.09 1.38-3.09 3.09S10.29 12.9 12 12.9Zm0 1.03c-2.04 0-6.12 1.03-6.12 3.09v1.03h12.24v-1.03c0-2.06-4.08-3.09-6.12-3.09Z"/>
    </svg>
    <span style="margin-right: 8px; font-weight: bold; color: #333; font-size: 0.92rem;">
       <?= htmlspecialchars($_SESSION['name']) ?>
    </span>
  </button>

  <!-- زر تسجيل الخروج -->
  <a href="../php/logout.php" class="btn btn-danger">تسجيل الخروج</a>

  <!-- نافذة تعديل بيانات المستخدم -->
  <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form method="POST" class="modal-content" style="border-radius: 15px; border: 2px solid #BF3131;">
        <div class="modal-header" style="background-color: #BF3131; color: #fff; border-top-left-radius: 13px; border-top-right-radius: 13px;">
          <h5 class="modal-title" id="userModalLabel">معلومات حسابك</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" style="background-color: #ffffff;">
          <?php
            $user = Users::getUserById($con, $_SESSION['id']);
          ?>
          <?php if (isset($_SESSION['update_success'])): ?>
            <div class="alert alert-success text-center" role="alert" style="font-weight: bold;">
              ✅ تم حفظ التعديلات بنجاح!
            </div>
            <?php unset($_SESSION['update_success']); ?>
          <?php endif; ?>

          <input type="hidden" name="act" value="update_user">
          <input type="hidden" name="id" value="<?= $_SESSION['id'] ?>">

          <div class="mb-3">
            <label class="form-label">الاسم</label>
            <input type="text" name="name" class="form-control" value="<?= $user['name'] ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control" value="<?= $user['email'] ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">كلمة المرور الجديدة</label>
            <input type="password" name="password" class="form-control" placeholder="أدخل كلمة مرور جديدة">
            <div class="form-text text-muted">اترك الحقل فارغًا إن لم ترغب في تغييره</div>
          </div>
        </div>
        <div class="modal-footer" style="background-color: #f9f9f9;">
          <button type="submit" class="btn" style="background-color: #BF3131; color: #fff; font-weight: bold;">حفظ التعديلات</button>
              <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 1): // إذا كان مصور ?>
                        <a href="../php/show_profile.php" class="btn btn-secondary mt-3 w-100">العودة إلى الملف الشخصي</a>
                        <a href="#" class="btn btn-secondary mt-3 w-100" onclick="showDeactivateModal(event)"><i class="bi bi-power"></i> ايقاف حسابي</a>

<!-- مودال تأكيد إيقاف الحساب -->
<div id="deactivateModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.25);z-index:9999;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:18px;box-shadow:0 8px 32px rgba(191,49,49,0.18);padding:32px 24px 24px 24px;max-width:350px;width:95%;text-align:center;position:relative;">
    <div style="font-size:40px;color:#BF3131;margin-bottom:10px;"><i class="bi bi-power"></i></div>
    <h5 style="color:#BF3131;font-weight:bold;margin-bottom:10px;">تأكيد إيقاف الحساب</h5>
    <p style="color:#444;font-size:1.08rem;margin-bottom:22px;">هل أنت متأكد أنك تريد إيقاف حسابك مؤقتًا؟<br>لن تظهر بياناتك في الموقع حتى تسترجع الحساب.</p>
    <div style="display:flex;gap:10px;">
      <a href="../php/deactivate_account.php" class="btn" style="background:#BF3131;color:#fff;font-weight:bold;width:50%;border-radius:10px;">تأكيد</a>
      <button onclick="closeDeactivateModal()" class="btn btn-light" style="width:50%;border-radius:10px;border:1px solid #BF3131;color:#BF3131;font-weight:bold;">إلغاء</button>
    </div>
  </div>
</div>
<script>
function showDeactivateModal(e) {
  e.preventDefault();
  document.getElementById('deactivateModal').style.display = 'flex';
  document.body.style.overflow = 'hidden';
}
function closeDeactivateModal() {
  document.getElementById('deactivateModal').style.display = 'none';
  document.body.style.overflow = '';
}
</script>
                    <?php endif; ?>
                     <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 4): // إذا كان  مدير ?>
                        <a href="../php/sidebar.php" class="btn btn-secondary mt-3 w-100">        العودة الي لوحة التحكم</a>
                    <?php endif; ?>
                     <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 3): // إذا كان   مشرف ?>
                        <a href="../php/sidebar.php" class="btn btn-secondary mt-3 w-100">        العودة الي لوحة التحكم</a>
                    <?php endif; ?>
        </div>
      </form>
    </div>
  </div>
<?php else: ?>
  <a href="../php/login.php" class="btn btn-login">تسجيل الدخول</a>
  <a href="../php/register.php" class="btn btn-signup">إنشاء حساب جديد</a>
<?php endif; ?>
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
</body>
<!--------------------------------------------------------------------------------------------------------------------------------------------------------->









 <section style="background-color: white; padding: 60px 0; border-bottom: 4px solid #D6E7C8;">
  <div class="container-fluid">
    <div class="row align-items-center">

      <!-- النصوص - يسار -->
      <div class="col-lg-6 d-flex align-items-center" style="min-height: 450px;">
        <div style="padding-left: 50px; max-width: 550px; width: 100%;">

          <!-- اسم الموقع + الشعار - بالأعلى -->
          <div style="display: flex; align-items: center; margin-bottom: 40px;">
            <h1 style="color: #BF3131; font-size: 36px; margin: 0; font-weight: bold;"> PhotoSnap  </h1>
            <img src="../images/photosnap.jpg" alt="شعار الموقع" style="width: 120px; height: 120px; margin-left: 50px;">
          </div>

          <!-- الكلام - في منتصف العمود -->
          <div style="display: flex; align-items: center; height: 100%;">
            <p style="font-size: 22px; font-family: 'Cairo', sans-serif; color: #333; margin: 0; text-align: start;">
              منصتنا <span style="color: #BF3131; font-weight: bold;"> PhotoSnap</span> تجمع أفضل المصورين في مكان واحد، احجز جلسة تصوير بسهولة، شاهد أعمالهم، وتواصل معهم بكل احترافية.
            </p>
          </div>

        </div>
      </div>

      <!-- الصورة - يمين -->
      <div class="col-lg-6 text-end pe-0">
        <img src="../photo/one.png" alt="صورة المصور" class="img-fluid" style="max-width: 500px; width: 100%; border-radius: 20px;">
      </div>

    </div>
  </div>
</section>

<!--------------------------------------------------------------------------------------------------------------------------------------------------------->
 <!-- قسم الصور المائلة مع عرض كامل -->
 <!-- قسم الصور المائلة مع عرض كامل -->
<section class="tilted-grid-section full-width-section">
  <div class="text-center mb-5">
    <h2 class="custom-title">
      لدينا أفضل <span class="red-word">الصور</span>
    </h2>
    <p class="small-description">
      هہنـا بعض الصور التي تم التقاطها م̷ـــن قبل مصورين اسم الموقع. يساعد الصمورين لانتاج افضل صور ممكنة
    </p>
  </div>

  <div class="tilted-grid" id="tiltedGrid">
    <!-- الصور هنا نفسها -->
    <img src="../photo/photo_2025-05-08_20-58-56.jpg" />
    <img src="../photo/photo_2025-05-08_21-04-03.jpg" />
    <img src="../photo/photo_2025-05-08_20-59-26.jpg" />
    <img src="../photo/photo_2025-05-08_20-59-50.jpg" />
    <img src="../photo/photo_2025-05-08_21-03-00.jpg" />
    <img src="../photo/photo_2025-05-08_21-01-55.jpg" />
    <img src="../photo/photo_2025-05-08_21-02-04.jpg" />
    <img src="../photo/photo_2025-05-08_21-02-20.jpg" />
    <img src="../photo/photo_2025-05-08_20-59-59.jpg" />
    <img src="../photo/photo_2025-05-08_21-02-35.jpg" />
    <img src="../photo/photo_2025-05-08_21-02-52.jpg" />
    <img src="../photo/photo_2025-05-08_21-03-25.jpg" />
    <img src="../photo/photo_2025-05-08_21-03-37.jpg" />
    <img src="../photo/photo_2025-05-08_21-04-24.jpg" />
    <img src="../photo/photo_2025-05-08_21-03-45.jpg" />
    <img src="../photo/photo_2025-05-08_21-14-08.jpg" />
    <img src="../photo/photo_2025-05-08_21-04-34.jpg" />
    <img src="../photo/photo_2025-05-08_21-16-06.jpg" />
    <img src="../photo/photo_2025-05-08_21-05-59.jpg" />
    <img src="../photo/photo_2025-05-08_21-06-21.jpg" />
  </div>

  <!-- نافذة العرض الكامل -->
  <div id="imageModal" class="image-modal">
    <span class="close-modal" onclick="closeModal()">&times;</span>
    <img class="modal-content" id="modalImage">
  </div>
</section>

<style>
  .full-width-section {
    width: 100vw;
    margin-left: calc(-50vw + 50%);
    padding: 60px 0;
    background: #fdfdfd;
    overflow: hidden;
  }

  .custom-title {
    font-size: 2rem;
    font-weight: bold;
    color: #000;
  }

  .custom-title .red-word {
    color: #BF3131;
  }

  .small-description {
    color: #000;
    font-size: 0.95rem;
    margin-top: 10px;
  }

  .tilted-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    perspective: 1000px;
    transform-style: preserve-3d;
    padding: 0 20px;
  }

  .tilted-grid img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 14px;
    transform: rotateZ(-6deg);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    cursor: pointer;
  }

  .tilted-grid img:hover {
    transform: rotateZ(0deg) scale(1.05);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
  }

  /* نافذة العرض الكامل */
  .image-modal {
    display: none;
    position: fixed;
    z-index: 9999;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.9);
    align-items: center;
    justify-content: center;
  }

  .modal-content {
    max-width: 90%;
    max-height: 80vh;
    border-radius: 10px;
    box-shadow: 0 0 20px #000;
  }

  .close-modal {
    position: absolute;
    top: 25px;
    right: 40px;
    font-size: 40px;
    color: white;
    cursor: pointer;
    font-weight: bold;
  }
</style>

<script>
  const grid = document.getElementById("tiltedGrid");
  const modal = document.getElementById("imageModal");
  const modalImg = document.getElementById("modalImage");

  grid.querySelectorAll("img").forEach((img) => {
    img.onclick = function () {
      modal.style.display = "flex";
      modalImg.src = this.src;
    };
  });

  function closeModal() {
    modal.style.display = "none";
  }
</script>



<!--------------------------------------------------------------------------------------------------------------------------------------------------------->
  <section class="why-join-section">
  <div class="container">
    <div class="text-content">
      <h2><i class="bi bi-question-circle-fill"></i> لماذا تنضم لـ <span class="site-name">( PhotoSnap  )</span> ؟</h2>
      <ul>
        <li><i class="bi bi-shield-check"></i> يوفر وسيلة سهلة وموثوقة للعملاء للبحث عن خدمات التصوير.</li>
        <li><i class="bi bi-clock-history"></i> الوقت ملكك وحدك، اختر جلسة التصوير بالوقت المناسب لك.</li>
        <li><i class="bi bi-hammer"></i> تم بناء ( PhotoSnap) لمساعدة ودعم المصورين.</li>
        <li><i class="bi bi-emoji-smile"></i> نقدم ضمان الرضا أو الاستبدال المجاني، مما يضمن حصولك على أفضل تجربة.</li>
      </ul>
    </div>
    <div class="image-side">
      <img src="../photo/photo_2025-05-09_17-47-51.jpg" alt="Why Join" />
    </div>
  </div>
</section>

<style>
  .why-join-section {
    background-color: #E1F0DA;
    padding: 50px 20px;
    font-family: 'Cairo', sans-serif;
  }

  .why-join-section .container {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 30px;
  }

  .text-content {
    flex: 1 1 60%;
  }

  .why-join-section h2 {
    font-size: 32px;
    margin-bottom: 20px;
    font-weight: bold;
    color: #222;
  }

  .why-join-section h2 i {
    color: #BF3131;
    margin-left: 10px;
  }

  .site-name {
    color: #BF3131;
    font-weight: bold;
  }

  .why-join-section ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .why-join-section ul li {
    font-size: 20px;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    color: #333;
    font-weight: 500;
  }

  .why-join-section ul li i {
    font-size: 22px;
    color: #BF3131;
    margin-left: 10px;
  }

  .image-side {
    flex: 1 1 35%;
    display: flex;
    justify-content: center;
  }

  .image-side img {
    width: 300px;
    height: 300px;
    border-radius: 50%;
    object-fit: cover;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    transition: transform 0.3s ease;
  }

  .image-side img:hover {
    transform: scale(1.05);
  }
</style>

<!------------------------------------------------------------------------------------------------>
 

<!--------------------------------------------------------------------------------------------------------------->
 <!-- HTML SECTION -->
<section dir="ltr" class="ai-edit md:py-14 pt-14 pb-8 bg-white">
  <div class="container">
    <div class="ai-edit-inner">
      <div class="flex mb-16">
        <div dir="rtl" class="w-full text-center">
          <h2 class="font-poppins text-4xl font-semibold mb-4">
            لقطتك صارت 
            <span class="text-primary-500">       أسهل </span>
          </h2>
            <h5 > نحن لا نقدم فقط خدمة حجز، بل نبني جسرًا بين الإبداع والاحتراف. </h5>
           
           <h5 >  فكل صورة تُلتقط من خلال منصتنا، هي لحظة نوثقها، وقصة نشاركها  </h5>
        </div>
      </div>

      <div class="flex justify-center">
        <div class="w-full lg:w-10/12">
          <div class="edited-container">
            <!-- التبويبات -->
            <div dir="rtl" class="edited-tabs bg-gray-50 py-6 px-2 md:px-8">
              <div class="grid grid-cols-4 gap-2 text-center">
                <button type="button" class="tab-btn active" data-before="../photo/photo_2025-05-18_00-39-48.jpg" data-after="../photo/photo_2025-05-18_00-37-37.jpg">    اعياد ميلاد</button>
                <button type="button" class="tab-btn" data-before="../photo/photo_2025-.jpg" data-after="../photo/photo_2025-07-03_23-10-16.jpg">تخرج  </button>
                <button type="button" class="tab-btn" data-before="../photo/photo_2025-05-17_23-49-05.jpg" data-after="../photo/photo_2025-05-17_23-44-30.jpg"> زفاف</button>
                <button type="button" class="tab-btn" data-before="../photo/photo_2025-05-18_00-12-26.jpg" data-after="../photo/photo_2025-05-18_00-09-24.jpg">أطعمة</button>
              </div>
            </div>

            <!-- تأثير السحب بين صورتين -->
            <div class="edited-content md:h-[600px] bg-gray-50 relative overflow-hidden select-none" id="slider-container">
              <img id="before-img" src="../photo/photo_2025-05-18_00-39-48.jpg" alt="before" class="w-full h-full object-cover absolute top-0 left-0">
              <div id="after-img-wrapper" style="width: 50%; overflow: hidden; position: absolute; top: 0; left: 0; height: 100%;">
                <img id="after-img" src="../photo/photo_2025-05-18_00-37-37.jpg" alt="after" class="w-full h-full object-cover">
              </div>
              <!-- المقبض -->
              <div id="slider-handle" style="
                position: absolute;
                top: 0;
                left: 50%;
                transform: translateX(-50%);
                height: 100%;
                width: 4px;
                background: rgba(191, 49, 49, 0.8);
                cursor: ew-resize;
                z-index: 10;
              ">
                <div style="
                  position: absolute;
                  top: 50%;
                  left: 50%;
                  transform: translate(-50%, -50%);
                  width: 30px;
                  height: 30px;
                  border-radius: 50%;
                  background: #bf3131;
                  box-shadow: 0 0 10px rgba(191,49,49,0.8);
                "></div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CSS STYLING -->
<style>
  .tab-btn {
    border-radius: 9999px;
    padding: 10px 20px;
    font-size: 16px;
    transition: all 0.3s ease;
    background-color: #f5f5f5;
    color: #666;
    border: 2px solid transparent;
  }

  .tab-btn:hover {
    background-color: #D6E7C8;
    color: #BF3131;
    border-color: #BF3131;
  }

  .tab-btn.active {
    background-color: #BF3131;
    color: #fff !important;
    border-color: #BF3131;
  }
</style>

<!-- JavaScript -->
<script>
  const tabs = document.querySelectorAll(".tab-btn");
  const beforeImg = document.getElementById("before-img");
  const afterImg = document.getElementById("after-img");
  const afterWrapper = document.getElementById("after-img-wrapper");
  const sliderHandle = document.getElementById("slider-handle");
  const sliderContainer = document.getElementById("slider-container");
  // تغيير الصور عند الضغط على تبويب
  tabs.forEach(tab => {
    tab.addEventListener("click", () => {
      const beforeSrc = tab.getAttribute("data-before");
      const afterSrc = tab.getAttribute("data-after");

      beforeImg.src = beforeSrc;
      afterImg.src = afterSrc;

      tabs.forEach(btn => btn.classList.remove("active"));
      tab.classList.add("active");

      // إعادة الضبط للنص
      afterWrapper.style.width = '50%';
      sliderHandle.style.left = '50%';
    });
  });

  // التحكم في السحب
  let isDragging = false;

  sliderHandle.addEventListener('mousedown', () => {
    isDragging = true;
    document.body.style.userSelect = 'none';
  });

  window.addEventListener('mouseup', () => {
    isDragging = false;
    document.body.style.userSelect = '';
  });

  window.addEventListener('mousemove', e => {
    if (!isDragging) return;
    const rect = sliderContainer.getBoundingClientRect();
    let offsetX = e.clientX - rect.left;

    if (offsetX < 0) offsetX = 0;
    if (offsetX > rect.width) offsetX = rect.width;

    afterWrapper.style.width = offsetX + 'px';
    sliderHandle.style.left = offsetX + 'px';
  });

  // دعم اللمس
  sliderHandle.addEventListener('touchstart', () => isDragging = true);
  window.addEventListener('touchend', () => isDragging = false);
  window.addEventListener('touchmove', e => {
    if (!isDragging) return;
    const touch = e.touches[0];
    const rect = sliderContainer.getBoundingClientRect();
    let offsetX = touch.clientX - rect.left;

    if (offsetX < 0) offsetX = 0;
    if (offsetX > rect.width) offsetX = rect.width;

    afterWrapper.style.width = offsetX + 'px';
    sliderHandle.style.left = offsetX + 'px';
  });
</script>
  
<!--------------------------------------------------------------------------------------------------------------------------------------------------------->
    
 <style>
  @keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
  }

  @keyframes slideIn {
    from { transform: translateY(30px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
  }

  body {
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #fefaf7;
    color: #333;
  }

  section {
    padding: 50px 15px 30px;
  }

  h2.section-title {
    text-align: center;
    font-size: 2.5rem;
    margin-bottom: 60px;
    margin-top: 20px;
    animation: fadeIn 1s ease-in-out;
  }

  .content-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: nowrap;
    gap: 30px;
    margin-bottom: 50px;
    animation: slideIn 1s ease-in-out;
    background: #F4F2DE;
    border-radius: 15px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.07);
    padding: 25px 30px;
  }

  .reverse-row {
    flex-direction: row-reverse;
  }

  .media-container {
    flex: 1;
    text-align: center;
    max-width: 40%;
  }

  .media-container img,
  .media-container video {
    width: 450px;
    height: 450px;
    border-radius: 50%;
    object-fit: cover;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    border: 4px solid #eee;
    transition: transform 0.3s ease;
  }

  .media-container img:hover,
  .media-container video:hover {
    transform: scale(1.05);
  }

  .text-container {
    flex: 1.2;
    padding: 0 10px;
  }

  .text-container h3 {
    font-size: 2rem;
    margin-bottom: 15px;
    color: #BF3131;
  }

  .text-container p {
    font-size: 1.4rem;
    line-height: 1.8;
    color: #555;
    margin: 0;
  }

  @media (max-width: 900px) {
    .content-row,
    .reverse-row {
      flex-direction: column;
      text-align: center;
    }

    .media-container,
    .text-container {
      max-width: 100%;
    }

    .media-container img,
    .media-container video {
      width: 280px;
      height: 280px;
    }
  }
</style>

<section>
  <h2 class="section-title">خدماتنا</h2>

  <!-- قسم التصوير الفوتوغرافي -->
  <div class="content-row">
    <div class="media-container">
      <img src="../photo/photo_2025-05-08_22-43-12.jpg" alt="صورة فوتوغرافية" />
    </div>
    <div class="text-container">
      <h3>التصوير الفوتوغرافي</h3>
      <p>
        هو أكثر من مجرد التقاط صورة؛ إنه فن يوثّق اللحظة ويجمّد الزمن في إطار واحد.
        بعدسة المصور، تتحول المشاعر والتفاصيل الصغيرة إلى قصص مرئية تُروى بلا كلمات.
        إنه وسيلة للتعبير عن الجمال والإبداع، ويمنحنا القدرة على رؤية العالم من منظور مختلف.
      </p>
    </div>
  </div>

  <!-- قسم تصوير الفيديو -->
  <div class="content-row reverse-row">
    <div class="media-container">
      <video controls>
        <source src="../videos/IMG_7216.MP4" type="video/mp4" />
      </video>
    </div>
    <div class="text-container">
      <h3>تصوير الفيديو</h3>
      <p>
        هو فن صناعة اللحظة الحيّة. يدمج بين الصوت، الحركة، والإضاءة ليخلق تجربة بصرية نابضة بالحياة.
        من خلاله، تتحول الذكريات إلى مشاهد متحركة تُعبّر عن الفرح، الشغف، والحياة بكل تفاصيلها.
        الفيديو يروي القصة كما لو كنتِ تعيشينها من جديد.
      </p>
    </div>
  </div>
</section>

<!--------------------------------------------------------------------------------------------------------------------------------------------------------->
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
 
<script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>