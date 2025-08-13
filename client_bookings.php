<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
include('classes/code.php');

if (!isset($_SESSION['id'])) {
    die("⚠️ يجب تسجيل الدخول أولاً.");
}

$user_id = $_SESSION['id'];

// حذف الحجز
if (isset($_POST['delete_booking']) && isset($_POST['delete_booking_id'])) {
    $booking = new bookings($_POST['delete_booking_id'], '', '', '', '', '', '', '', '', '', $con);
    $booking->delete_booking();
}

// جلب الحجوزات
$stmt = $con->prepare("
    SELECT b.*, p.title, p.price, p.photos_count, p.videos_count, ph.name AS name, ph.id AS photographer_id
    FROM bookings b
    LEFT JOIN packages p ON b.package_id = p.id
    LEFT JOIN photographers ph ON p.photographer_id = ph.id
    WHERE b.user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>حجوزاتي</title>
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
      position: fixed;
      top: 0;
      left: 0;
      z-index: 9999;
      width: 100vw;
      min-height: 70px;
      box-shadow: 0 2px 12px rgba(191,49,49,0.07);
      padding: 0 0 0 0;
    }
    body {
      padding-top: 0 !important;
    }
    .nav-link {
      color: #BF3131 !important;
      font-weight: 1000 !important;
      font-size: 1.2rem !important;
      font-family: 'Cairo', 'Tajawal', sans-serif !important;
      margin-right: 22px !important;
      letter-spacing: 1.5px !important;
      padding: 10px 18px !important;
      border-radius: 0 !important;
      background: none !important;
      box-shadow: none !important;
      transition: none !important;
      line-height: 1.1 !important;
      text-align: right !important;
    }
    .nav-link.active, .nav-link:focus {
      color: #BF3131 !important;
      background: none !important;
      font-weight: 900;
      box-shadow: none !important;
    }
    .nav-link:hover {
      color: #BF3131 !important;
      background: none !important;
      font-weight: 900;
      box-shadow: none !important;
    }
    .navbar-brand {
      font-size: 2.5rem;
      color: #BF3131 !important;
      font-weight: bold;
      letter-spacing: 1.5px;
      transition: color 0.2s;
      padding-right: 10px;
      margin-right: auto !important;
      margin-left: 0 !important;
      display: flex;
      align-items: center;
      justify-content: flex-start;
      text-align: left;
    }
    .navbar-brand:hover {
      color: #8c1f1f !important;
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
  <!-- ...existing code... -->

<!-- ✅ رابط Bootstrap RTL -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<!-- ✅ SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- ✅ تنسيقات مخصصة -->
<style>
body {
    background-color: #ffffff;
    font-family: 'Cairo', sans-serif;
    direction: rtl;
    padding: 40px;
    color: #333;
}
h2 {
    color: #BF3131;
    margin-bottom: 30px;
    text-align: center;
}
.table {
    background-color: #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    border-radius: 10px;
    overflow: hidden;
}
.table th {
    background-color: #D6E7C8;
    color: #000;
    text-align: center;
    vertical-align: middle;
}
.table td {
    text-align: center;
    vertical-align: middle;
}
.status-pending {
    color: #FFA500;
    font-weight: bold;
}
.status-approved {
    color: #28a745;
    font-weight: bold;
}
.status-rejected {
    color: #dc3545;
    font-weight: bold;
}
.btn-danger {
    transition: 0.3s ease;
}
.btn-danger:hover {
    background-color: #BF3131;
    border-color: #BF3131;
}
.empty-message {
    background-color: #f8f9fa;
    padding: 20px;
    border: 1px dashed #ccc;
    border-radius: 10px;
    text-align: center;
    font-size: 18px;
    color: #666;
}
</style>


  <h2>حجوزاتي</h2>

    <?php if ($result->num_rows == 0): ?>
        <div class="empty-message">لا توجد حجوزات حالياً.</div>
    <?php else: ?>
        <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>اسم المصور</th>
                    <th>اسم المستخدم</th>
                    <th>رقم الهاتف</th>
                    <th>الباقة</th>
                    <th>السعر</th>
                    <th>عدد الصور</th>
                    <th>عدد الفيديوهات</th>
                    <th>تاريخ الحجز</th>
                    <th>وقت الحجز</th>
                    <th>الموقع</th>
                    <th>ملاحظات إضافية</th>
                    <th>الحالة</th>
                    <th>إجراء</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['user_name']) ?></td>
                        <td><?= htmlspecialchars($row['phone_number']) ?></td>
                        <td><?= htmlspecialchars($row['title']) ?></td>
                        <td><?= htmlspecialchars($row['price']) ?> د.ل</td>
                        <td><?= htmlspecialchars($row['photos_count']) ?></td>
                        <td><?= htmlspecialchars($row['videos_count']) ?></td>
                        <td><?= htmlspecialchars($row['booking_date']) ?></td>
                        <td><?= htmlspecialchars($row['booking_time']) ?></td>
                        <td><?= htmlspecialchars($row['location']) ?></td>
                        <td><?= htmlspecialchars($row['additional_note']) ?></td>
                        <td>
                            <?php
                                if ($row['status'] == 'pending') {
                                    echo "<span class='status-pending'>قيد الانتظار</span>";
                                } elseif ($row['status'] == 'approved') {
                                    echo "<span class='status-approved'>تمت الموافقة</span>";
                                } elseif ($row['status'] == 'rejected') {
                                    echo "<span class='status-rejected'>مرفوض</span>";
                                } else {
                                    echo htmlspecialchars($row['status']);
                                }
                            ?>
                        </td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="delete_booking_id" value="<?= $row['id'] ?>">
                                <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete(this.form)">حذف</button>
                                <input type="hidden" name="delete_booking" value="1">
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>
</div>

<!-- ✅ نافذة تأكيد الحذف -->
<script>
function confirmDelete(form) {
    Swal.fire({
        title: 'تأكيد الحذف',
        text: "هل أنت متأكد أنك تريد حذف هذا الحجز؟",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#BF3131',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'نعم، احذف',
        cancelButtonText: 'إلغاء'
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
}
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
</body>
</html>