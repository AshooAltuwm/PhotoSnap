 <?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('classes/code.php');

session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}
 if (!isset($_SESSION['id'])) {
    die("يجب اختيار مصور أولاً. hr<a ef='photographers.php'>العودة لقائمة المصورين</a>");
}
// ...existing code...
if (isset($_GET['id'])) {
    $_SESSION['id'] = $_GET['id'];
    header("Location: book_now.php");
    exit;
}
// ...existing code...
$photographer_id = $_SESSION['id'];
$user_id = $_SESSION['id'];

// جلب الباقات الخاصة بالمصور
$packages = bookings::get_Photographer_Packages($con, $photographer_id);

// جلب آخر حالة حجز للعميل (إن وجدت)
$status = null;
$stmt = $con->prepare("SELECT status FROM bookings WHERE user_id = ? ORDER BY id DESC LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result_status = $stmt->get_result();
if ($row = $result_status->fetch_assoc()) {
    $status = $row['status'];
}

// عرض رسالة حالة الحجز
if ($status == 'pending') {
    echo '<div class="alert alert-warning" role="alert">طلبك قيد الانتظار، يرجى انتظار موافقة المصور.</div>';
} elseif ($status == 'approved') {
    echo '<div class="alert alert-success" role="alert">تمت الموافقة على حجزك من قبل المصور.</div>';
} elseif ($status == 'rejected') {
    echo '<div class="alert alert-danger" role="alert">عذراً، لم تتم الموافقة على الحجز.</div>';
}

// معالجة الحجز الجديد
$show_success_modal = false;
if (isset($_POST['act']) && $_POST['act'] === "insert_booking") {
    $obj = new bookings(
        "",
        $_POST['user_name'],
        $_POST['phone_number'],
        $_POST['booking_date'],
        $_POST['booking_time'],
        $_POST['location'],
        $_POST['additional_note'],
        $user_id,
        $_POST['package_id'],
        '', // status
        $con
    );
    $result = $obj->insert_booking();

    if ($result === "success") {
        $show_success_modal = true;
    } else {
        echo '<div class="alert alert-danger" role="alert">' . $result . '</div>';
    }
}
?>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>احجز الآن</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/bootstrap.css">
  <link rel="stylesheet" href="../assets/bootstrap/fonts">
  <link rel="stylesheet" href="../assets/bootstrap/bootstrap-icons.css">
  <link rel="stylesheet" href="../css/bootstrap2.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function openPopup(id) {
      var popup = document.getElementById(id);
      if (popup) {
        popup.style.display = "block";
        document.body.style.overflow = "hidden";
      }
    }
    function closePopup(id) {
      var popup = document.getElementById(id);
      if (popup) {
        popup.style.display = "none";
        document.body.style.overflow = "";
      }
    }
    // إغلاق النافذة عند الضغط على زر الإغلاق فقط
    // أو عند الضغط على خلفية سوداء خارج المحتوى
    document.addEventListener('click', function(e) {
      var about = document.getElementById('aboutPopup');
      var contact = document.getElementById('contactPopup');
      // إغلاق "معلومات عنا" إذا ضغط على زر الإغلاق فقط
      if (about && about.style.display === 'block' && e.target.classList.contains('close-btn')) {
        closePopup('aboutPopup');
      }
      // إغلاق "تواصل معنا" إذا ضغط على زر الإغلاق فقط
      if (contact && contact.style.display === 'block' && e.target.classList.contains('close-btn')) {
        closePopup('contactPopup');
      }
      // إغلاق عند الضغط على خلفية سوداء خارج المحتوى
      if (about && about.style.display === 'block' && e.target === about) {
        closePopup('aboutPopup');
      }
      if (contact && contact.style.display === 'block' && e.target === contact) {
        closePopup('contactPopup');
      }
    });
  </script>
  <style>
    body { background-color: #ffffff; font-family: 'Cairo', sans-serif; }
    h2 { font-size: 2.5rem; font-weight: bold; color: #BF3131; }
    .btn-primary { background-color: #BF3131; border-color: #BF3131; }
    .btn-primary:hover { background-color: #a42a2a; }
    .modal-content { border-radius: 15px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15); }
    .navbar { background-color: #FBFBFB; border-bottom: 1px solid #a6c49f; }
    .nav-link {
      color: #BF3131;
      font-weight: 700;
      margin-right: 10px;
      font-size: 1.55rem; /* تكبير حجم الروابط */
      position: relative;
      transition: font-size 0.2s;
    }
    .nav-link:hover {
      color: #8c1f1f;
      /* تم إلغاء التكبير عند المرور */
    }
    .navbar-brand {
      font-size: 1.15rem !important; /* تصغير اسم الموقع */
      font-weight: bold;
      color: #BF3131;
    }
    .nav-item.dropdown { position: relative; }
    .nav-item.dropdown .dropdown-menu { display: none; position: absolute; top: 100%; right: 0; background-color: #fff; min-width: 180px; border: 1px solid #ccc; border-radius: 5px; z-index: 1000; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15); padding: 0; }
    .nav-item.dropdown:hover .dropdown-menu { display: block; }
    .dropdown-menu li { list-style: none; }
    .dropdown-menu .dropdown-item { display: block; padding: 10px 15px; color: #000; text-decoration: none; font-weight: 500; transition: background-color 0.3s, color 0.3s; }
    .dropdown-menu .dropdown-item:hover { background-color: #f8f8f8; color: #BF3131; }
    .btn-login { background-color: transparent; color: #BF3131; border: 2px solid #BF3131; transition: 0.3s; }
    .btn-login:hover { background-color: #BF3131; color: #fff; }
    .btn-signup { background-color: #BF3131; color: #fff; border: none; transition: 0.3s; }
    .btn-signup:hover { background-color: #8c1f1f; color: #fff; }
    .popup-box { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.4); z-index: 999; animation: fadeIn 0.4s ease forwards; }
    @keyframes fadeIn { from {opacity: 0;} to {opacity: 1;} }
    .popup-content { background-color: #FDFAF6; border: 3px solid #d6e7c8; color: #444; max-width: 600px; margin: 5% auto; padding: 30px; border-radius: 15px; position: relative; box-shadow: 0 0 20px rgba(0,0,0,0.2); text-align: center; font-size: 1.25rem; animation: popFade 0.4s ease forwards; }
    @keyframes popFade { from { transform: scale(0.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    .popup-content h2 { color: #BF3131; font-weight: 700; margin-bottom: 15px; font-size: 1.8rem; }
    .popup-content a { text-decoration: none; font-weight: bold; }
    .popup-content i { color: #BF3131; margin-left: 5px; }
    .close-btn { position: absolute; top: 10px; right: 20px; color: #BF3131; font-size: 1.5rem; cursor: pointer; }
    iframe { border-radius: 15px; margin-top: 20px; width: 100%; height: 300px; }
    button:hover svg { fill: #a31d1d !important; }
  </style>

  <script>
    function openPopup(id) {
      var popup = document.getElementById(id);
      if (popup) {
        popup.style.display = "block";
        document.body.style.overflow = "hidden";
      }
    }
    function closePopup(id) {
      var popup = document.getElementById(id);
      if (popup) {
        popup.style.display = "none";
        document.body.style.overflow = "";
      }
    }
    document.addEventListener('click', function(e) {
      var about = document.getElementById('aboutPopup');
      var contact = document.getElementById('contactPopup');
      if (about && about.style.display === 'block' && e.target.classList.contains('close-btn')) {
        closePopup('aboutPopup');
      }
      if (contact && contact.style.display === 'block' && e.target.classList.contains('close-btn')) {
        closePopup('contactPopup');
      }
      if (about && about.style.display === 'block' && e.target === about) {
        closePopup('aboutPopup');
      }
      if (contact && contact.style.display === 'block' && e.target === contact) {
        closePopup('contactPopup');
      }
    });
  </script>
</head>
<body>
  <!-- شريط التنقل أعلى الصفحة -->
  <nav class="navbar navbar-expand-lg">
    <div class="container d-flex justify-content-between align-items-center">
      <a class="navbar-brand mb-3 d-flex align-items-center justify-content-end">
        PhotoSnap
        <img src="../images/photosnap.jpg" style="width:60px; height:60px; margin-left:8px;">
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
  <!-- نهاية شريط التنقل -->
<?php if ($show_success_modal): ?>
  <div class="modal fade" id="bookingSuccessModal" tabindex="-1" aria-labelledby="bookingSuccessModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border-radius:15px;">
        <div class="modal-header" style="background:#BF3131;"></div>
        <div class="modal-body text-center">
          <span style="font-size:2rem; color:#BF3131;">✔️</span>
          <div class="mt-3" style="font-size:1.7rem; font-weight:bold; color:#BF3131;">تم الحجز</div>
          <div class="mt-3" style="font-size:1.2rem;">
            تم إرسال طلب الحجز بنجاح! يرجى انتظار رد المصور.
          </div>
        </div>
        <div class="modal-footer justify-content-center">
          <button type="button" class="btn btn-primary" data-bs-dismiss="modal">حسناً</button>
        </div>
      </div>
    </div>
  </div>
  <script>
    $(document).ready(function(){
      $('#bookingSuccessModal').modal('show');
      // امسح بيانات POST من العنوان حتى لا تتكرر الرسالة بعد إعادة التحميل
      if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
      }
    });
  </script>
<?php endif; ?>

<div class="container py-5">
  <div class="text-center mb-4">
    <h2>احجز الآن</h2>
    <h5 style="font-size:1.25rem; font-weight:bold; color:#222;">يرجى تعبئة البيانات لإتمام عملية الحجز</h5>
  </div>

  <form method="POST" id="bookingForm" class="row g-4">
    <div class="col-md-6">
      <input type="text" name="user_name" class="form-control" placeholder="اسم المستخدم" required>
    </div>
    <div class="col-md-6">
      <input type="tel" name="phone_number" class="form-control" placeholder="رقم الهاتف" required>
    </div>
    <div class="col-md-6">
      <input type="date" name="booking_date" class="form-control" required>
    </div>
    <div class="col-md-6">
      <input type="time" name="booking_time" class="form-control" required>
    </div>
    <div class="col-md-6">
      <select name="package_id" class="form-select" required>
        <option value="">اختر باقة</option>
        <?php foreach ($packages as $package): ?>
          <option value="<?= htmlspecialchars($package['id']) ?>">
            <?= htmlspecialchars($package['title']) ?> - 
            <?= htmlspecialchars($package['price']) ?> د.ل - 
            صور: <?= htmlspecialchars($package['photos_count']) ?> - 
            فيديو: <?= htmlspecialchars($package['videos_count']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-6">
      <input type="text" name="location" class="form-control" placeholder="مكان التصوير" required>
    </div>
    <div class="col-12">
      <textarea name="additional_note" class="form-control" rows="3" placeholder="ملاحظات إضافية"></textarea>
    </div>
    <input type="hidden" name="act" value="insert_booking">
    <div class="col-12 text-center">
      <button type="submit" class="btn btn-primary">إرسال الحجز</button>
    </div>
  </form>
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
</body>
</html>