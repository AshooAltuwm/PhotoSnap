<?php


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('classes/code.php');
session_start();

if (!isset($_GET['id'])) {
  die("⚠️ لم يتم تحديد المصور.");
}
$photographer_id = intval($_GET['id']);

$is_logged_in = isset($_SESSION['id']);
$user_id = $is_logged_in ? $_SESSION['id'] : null;

// جلب بيانات المصور
$stmt = $con->prepare("SELECT * FROM photographers WHERE id = ?");
$stmt->bind_param("i", $photographer_id);
$stmt->execute();
$result = $stmt->get_result();
$photographer = $result->fetch_assoc();
if (!$photographer) {
  die("⚠️ المصور غير موجود.");
}

// جلب أعمال المصور
$stmt = $con->prepare("SELECT * FROM works WHERE photographer_id = ? ORDER BY media_type DESC");
$stmt->bind_param("i", $photographer_id);
$stmt->execute();
$result = $stmt->get_result();
$works = [];
while ($row = $result->fetch_assoc()) {
  $works[] = $row;
}
$postCount = count($works);

// مراجعات
$review_obj = new reviews(null, null, null, null, $user_id, $photographer_id, $con);

// رسائل منبثقة
$popup_message = '';
$popup_type = '';

// متغير لتحديد التعليق الجاري تعديله
$edit_review_id = isset($_GET['edit_review_id']) ? intval($_GET['edit_review_id']) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // تعديل تعليق
  if (isset($_POST['rating'], $_POST['comment'], $_POST['edit_review_id'])) {
    $edit_id = intval($_POST['edit_review_id']);
    $rating = intval($_POST['rating']);
    $comment = trim($_POST['comment']);
    $created_at = date("Y-m-d H:i:s");
    $all_reviews = $review_obj->get_reviews_by_photographer();
    foreach ($all_reviews as $r) {
      if ($r['id'] == $edit_id && $r['user_id'] == $user_id) {
        $review_obj->update_reviews($edit_id, $rating, $comment, $created_at);
        $popup_message = "تم تعديل التقييم بنجاح!";
        $popup_type = "success";
        break;
      }
    }
    header("Location: ?id=$photographer_id&msg=" . urlencode($popup_message) . "&type=$popup_type");
    exit();
  }
  // إضافة تعليق جديد
  if (isset($_POST['rating'], $_POST['comment']) && empty($_POST['edit_review_id'])) {
    $rating = intval($_POST['rating']);
    $comment = trim($_POST['comment']);
    $created_at = date("Y-m-d H:i:s");

    $new_review = new reviews(null, $rating, $comment, $created_at, $user_id, $photographer_id, $con);
    $new_review->insert_reviews();
    $popup_message = "تم إضافة التقييم بنجاح!";
    $popup_type = "success";

    header("Location: ?id=$photographer_id&msg=" . urlencode($popup_message) . "&type=$popup_type");
    exit();
  }
  // حذف تعليق
  if (isset($_POST['delete_review_id'])) {
    $review_obj->deletereviews(intval($_POST['delete_review_id']));
    $popup_message = "تم حذف التقييم بنجاح!";
    $popup_type = "danger";
    header("Location: ?id=$photographer_id&msg=" . urlencode($popup_message) . "&type=$popup_type");
    exit();
  }
}

// جلب التقييمات
$all_reviews = $review_obj->get_reviews_by_photographer();

// جلب بيانات المستخدمين للتعليقات (فقط الاسم)
$user_ids = array_unique(array_column($all_reviews, 'user_id'));
$user_names = [];
if ($user_ids) {
  $in = implode(',', array_fill(0, count($user_ids), '?'));
  $types = str_repeat('i', count($user_ids));
  $stmt = $con->prepare("SELECT id, name FROM users WHERE id IN ($in)");
  $stmt->bind_param($types, ...$user_ids);
  $stmt->execute();
  $result = $stmt->get_result();
  while ($row = $result->fetch_assoc()) {
    $user_names[$row['id']] = $row;
  }
}

// رسالة منبثقة من الرابط
if (isset($_GET['msg'])) {
  $popup_message = htmlspecialchars($_GET['msg']);
  $popup_type = $_GET['type'] ?? 'success';
}

// تحقق هل للمستخدم حجوزات من هذا المصور فقط
$show_bookings_btn = false;
if ($is_logged_in && $user_id) {
    $stmt_bookings = $con->prepare("SELECT COUNT(*) as c FROM bookings WHERE user_id = ? AND package_id IN (SELECT id FROM packages WHERE photographer_id = ?)");
    $stmt_bookings->bind_param("ii", $user_id, $photographer_id);
    $stmt_bookings->execute();
    $res_bookings = $stmt_bookings->get_result();
    $row_bookings = $res_bookings->fetch_assoc();
    if ($row_bookings && $row_bookings['c'] > 0) {
        $show_bookings_btn = true;
    }
}

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ملف المصور</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet" />
  
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet" />
  <style>
    body { font-family: 'Cairo', sans-serif; background-color: #fff; padding: 20px; color: #333; }
    /* شريط التنقل */
    .navbar { background-color: #FBFBFB; border-bottom: 1px solid #a6c49f; }
    .nav-link { color: #BF3131; font-weight: 700; margin-right: 10px; font-size: 1.2rem; position: relative; }
    .nav-link:hover { color: #8c1f1f; }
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
    .profile-img { width: 140px; height: 140px; border-radius: 50%; object-fit: cover; border: 4px solid #BF3131; margin: 0 auto 15px; display: block; }
    .profile-section { text-align: center; margin-bottom: 30px; margin-top: 40px; }
    .profile-section h2 { font-weight: bold; color: #BF3131; }
    .btn-custom { background-color: #BF3131; color: white; border-radius: 10px; margin: 5px; padding: 10px 20px; display: inline-block; font-size: 16px; text-decoration: none; }
    .btn-custom:hover { background-color: #a62828; }
    .media-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; text-align: center; }
    .media-grid img, .media-grid video { width: 100%; border-radius: 15px; cursor: pointer; transition: transform 0.3s ease-in-out; }
    .media-grid img:hover, .media-grid video:hover { transform: scale(1.05); }
    .nav-tabs .nav-link { font-weight: bold; }
    .tab-icon { margin-left: 5px; }
    .empty-message { padding: 30px; color: #aaa; font-weight: bold; }
    .rating input { display: none; }
    .rating label { font-size: 24px; color: #ccc; float: right; cursor: pointer; transition: color 0.3s; }
    .rating input:checked ~ label, .rating label:hover, .rating label:hover ~ label { color: #BF3131; }
    .insta-comment { display: flex; align-items: flex-start; gap: 15px; padding: 18px 0; border-bottom: 1px solid #eee; }
    .insta-comment:last-child { border-bottom: none; }
    .insta-body { flex: 1; }
    .insta-header { display: flex; align-items: center; gap: 10px; margin-bottom: 5px; }
    .insta-username { font-weight: bold; color: #BF3131; font-size: 17px; }
    .insta-stars { color: #FFD700; font-size: 18px; margin-right: 5px; }
    .insta-date { color: #888; font-size: 13px; margin-top: 4px; }
    .insta-actions { margin-top: 7px; }
    .insta-actions form { display: inline; }
    .insta-comment .btn { font-size: 13px; padding: 3px 10px; border-radius: 8px; }
    .insta-comment .btn-edit { background: #D6E7C8; color: #333; border: none; }
    .insta-comment .btn-edit:hover { background: #b8d6a1; }
    .insta-comment .btn-delete { background: #F8D7DA; color: #BF3131; border: none; }
    .insta-comment .btn-delete:hover { background: #f1b0b7; }
    .popup-message {
      position: fixed;
      top: 50%; left: 50%;
      transform: translate(-50%, -50%);
      z-index: 9999;
      min-width: 270px;
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 6px 32px rgba(0,0,0,0.18);
      padding: 30px 25px;
      text-align: center;
      font-size: 18px;
      font-weight: bold;
      color: #fff;
      opacity: 0.97;
      animation: popupFade 0.3s;
    }
    .popup-message.success { background: #D6E7C8; color: #2e5d1a; border: 2px solid #a2c47a; }
    .popup-message.danger { background: #F8D7DA; color: #BF3131; border: 2px solid #f1b0b7; }
    @keyframes popupFade { from { opacity: 0; transform: scale(0.8) translate(-50%, -50%);} to { opacity: 0.97; transform: scale(1) translate(-50%, -50%);} }

    /* Popup overlay styles */
    .popup-overlay {
      display: none;
      position: fixed;
      z-index: 99999;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.7);
      justify-content: center;
      align-items: center;
    }
    .popup-overlay.active {
      display: flex;
    }
    .popup-content {
      background: #fff;
      border-radius: 12px;
      padding: 18px 18px 10px 18px;
      max-width: 90vw;
      max-height: 90vh;
      box-shadow: 0 8px 32px #0006;
      position: relative;
      text-align: center;
    }
    .popup-content img,
    .popup-content video {
      max-width: 80vw;
      max-height: 75vh;
      border-radius: 10px;
      box-shadow: 0 2px 12px #0004;
      background: #000;
    }
    .popup-close {
      position: absolute;
      top: 8px;
      left: 8px;
      background: #BF3131;
      color: #fff;
      border: none;
      border-radius: 50%;
      width: 36px;
      height: 36px;
      font-size: 1.5rem;
      cursor: pointer;
      z-index: 2;
      transition: background 0.2s;
    }
    .popup-close:hover {
      background: #a31d1d;
    }
  </style>
</head>
<body>
  <!-- شريط التنقل -->
  <nav class="navbar navbar-expand-lg photonav">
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
                  <?php $user = Users::getUserById($con, $_SESSION['id']); ?>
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
                  <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 1): ?>
                    <a href="../php/show_profile.php" class="btn btn-secondary mt-3 w-100">العودة إلى الملف الشخصي</a>
                    <a href="#" class="btn btn-secondary mt-3 w-100" onclick="showDeactivateModal(event)"><i class="bi bi-power"></i> ايقاف حسابي</a>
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
                  <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 4): ?>
                    <a href="../php/sidebar.php" class="btn btn-secondary mt-3 w-100">العودة الي لوحة التحكم</a>
                  <?php endif; ?>
                  <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 3): ?>
                    <a href="../php/sidebar.php" class="btn btn-secondary mt-3 w-100">العودة الي لوحة التحكم</a>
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
<body>
<div class="container">
  <!-- قسم الملف -->
  <div class="profile-section">
    <img src="img/<?= htmlspecialchars($photographer['photo']) ?>" alt="صورة المصور" class="profile-img" />
    <h2><?= htmlspecialchars($photographer['name']) ?></h2>
    <p><strong></strong> <a href="<?= htmlspecialchars($photographer['email']) ?>" target="_blank"><?= htmlspecialchars($photographer['email']) ?></a></p>
    <p><strong></strong> <?= htmlspecialchars($photographer['bio']) ?></p>
    <p><strong></strong> <?= htmlspecialchars($photographer['specialty']) ?></p>
    <p><strong>عدد المنشورات:</strong> <span id="postCount"><?= $postCount ?></span></p>
    <div class="d-flex justify-content-center flex-wrap">
      <a href="book_now.php?id=<?= $photographer_id ?>" class="btn-custom">📆 احجز الآن</a>
<?php if ($show_bookings_btn): ?>
  <a href="client_bookings.php" class="btn-custom ms-2">
    📖 عرض حجوزاتي
  </a>
<?php endif; ?>
      <a href="photographer_packages.php?photographer_id=<?= $photographer_id ?>" class="btn-custom">📦 عرض الباقات</a>
      
    </div>
  </div>
<!-- ... باقي الصفحة كما هو ... -->
  <!-- نموذج التقييم والتعليق -->
  <?php if ($is_logged_in): ?>
      <div class="card p-3 mb-4" style="background-color: #D6E7C8; border-radius: 15px;">
        <h4 class="mb-3" style="color: #BF3131;">📝 قيّم المصور</h4>
        <form method="POST">
          <div class="rating mb-2" style="float:none; direction: rtl;">
            <?php for ($i = 5; $i >= 1; $i--): ?>
              <input type="radio" id="star<?= $i ?>" name="rating" value="<?= $i ?>" required />
              <label for="star<?= $i ?>">★</label>
            <?php endfor; ?>
          </div>
          <textarea name="comment" class="form-control mb-2" placeholder="اكتب تعليقك هنا..." rows="3" required></textarea>
          <button type="submit" class="btn btn-primary">إرسال التقييم</button>
        </form>
      </div>
  <?php else: ?>
    <div class="alert alert-warning text-center">يجب <a href="login.php">تسجيل الدخول</a> لتتمكن من إضافة تقييم.</div>
  <?php endif; ?>

  <!-- جميع التعليقات والتقييمات -->
  <div class="card p-3 mb-4" style="border-radius: 15px;">
    <h5 class="mb-3" style="color: #BF3131;">💬 جميع التعليقات والتقييمات</h5>
    <?php if (count($all_reviews) == 0): ?>
      <div class="empty-message">لا يوجد تعليقات حتى الآن</div>
    <?php else: ?>
      <?php foreach ($all_reviews as $review): ?>
        <div class="insta-comment">
          <div class="insta-body">
            <div class="insta-header">
              <span class="insta-username"><?= htmlspecialchars($user_names[$review['user_id']]['name'] ?? 'مستخدم') ?></span>
              <span class="insta-stars">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                  <?= $i <= $review['rating'] ? '★' : '☆' ?>
                <?php endfor; ?>
              </span>
            </div>
            <?php if ($is_logged_in && $review['user_id'] == $user_id && $edit_review_id == $review['id']): ?>
              <!-- نموذج تعديل التعليق -->
              <form method="POST" style="margin-bottom:10px;">
                <input type="hidden" name="edit_review_id" value="<?= $review['id'] ?>">
                <div class="rating mb-2" style="float:none; direction: rtl;">
                  <?php for ($i = 5; $i >= 1; $i--): ?>
                    <input type="radio" id="editstar<?= $review['id'] . $i ?>" name="rating" value="<?= $i ?>" <?= ($review['rating'] == $i) ? 'checked' : '' ?> required />
                    <label for="editstar<?= $review['id'] . $i ?>">★</label>
                  <?php endfor; ?>
                </div>
                <textarea name="comment" class="form-control mb-2" required><?= htmlspecialchars($review['comment']) ?></textarea>
                <button type="submit" class="btn btn-primary btn-sm">حفظ التعديل</button>
                <a href="?id=<?= $photographer_id ?>" class="btn btn-secondary btn-sm ms-2">إلغاء</a>
              </form>
            <?php else: ?>
              <div><?= nl2br(htmlspecialchars($review['comment'])) ?></div>
              <div class="insta-date"><?= date('Y-m-d H:i', strtotime($review['created_at'])) ?></div>
              <?php if ($is_logged_in && $review['user_id'] == $user_id): ?>
                <div class="insta-actions mt-2">
                  <a href="?id=<?= $photographer_id ?>&edit_review_id=<?= $review['id'] ?>" class="btn btn-edit btn-sm">✏️ تعديل</a>
                  <form method="POST" style="display:inline;">
                    <input type="hidden" name="delete_review_id" value="<?= $review['id'] ?>">
                    <button type="submit" class="btn btn-delete btn-sm">🗑️ حذف</button>
                  </form>
                </div>
              <?php endif; ?>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

 <!-- التبويبات -->
  <ul class="nav nav-tabs justify-content-center mt-5" role="tablist">
    <li class="nav-item">
      <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#all" type="button">📋 <span class="tab-icon">الكل</span></button>
    </li>
    <li class="nav-item">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#photos" type="button">🖼 <span class="tab-icon">صور</span></button>
    </li>
    <li class="nav-item">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#videos" type="button">🎬 <span class="tab-icon">فيديوهات</span></button>
    </li>
  </ul>

  <!-- محتوى التبويبات -->
  <div class="tab-content mt-3 text-center">
    <!-- الكل -->
    <div class="tab-pane fade show active" id="all">
      <?php if ($postCount == 0): ?>
        <div class="empty-message">لا يوجد عمل حتى الآن</div>
      <?php else: ?>
        <div class="media-grid">
          <?php foreach ($works as $w): ?>
            <?php if ($w['media_type'] == 'صورة'): ?>
              <img src="img/<?= htmlspecialchars($w['img']) ?>" alt="صورة"
                onclick="showPopupImage('img/<?= htmlspecialchars($w['img']) ?>')" />
            <?php elseif ($w['media_type'] == 'فيديو'): ?>
              <video src="video/<?= htmlspecialchars($w['video']) ?>" controls
                onclick="showPopupVideo('video/<?= htmlspecialchars($w['video']) ?>')"></video>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- الصور -->
    <div class="tab-pane fade" id="photos">
      <?php
      $images = array_filter($works, fn($w) => $w['media_type'] == 'صورة');
      ?>
      <?php if (count($images) == 0): ?>
        <div class="empty-message">لا يوجد صور حتى الآن</div>
      <?php else: ?>
        <div class="media-grid">
          <?php foreach ($images as $img): ?>
            <img src="img/<?= htmlspecialchars($img['img']) ?>" alt="صورة"
              onclick="showPopupImage('img/<?= htmlspecialchars($img['img']) ?>')" />
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- الفيديوهات -->
    <div class="tab-pane fade" id="videos">
      <?php
      $videos = array_filter($works, fn($w) => $w['media_type'] == 'فيديو');
      ?>
      <?php if (count($videos) == 0): ?>
        <div class="empty-message">لا يوجد فيديوهات حتى الآن</div>
      <?php else: ?>
        <div class="media-grid">
          <?php foreach ($videos as $v): ?>
            <video src="video/<?= htmlspecialchars($v['video']) ?>" controls
              onclick="showPopupVideo('video/<?= htmlspecialchars($v['video']) ?>')"></video>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

 <!-- Popup Overlay -->
<div class="popup-overlay" id="popupOverlay" onclick="closePopup(event)">
  <div class="popup-content" id="popupContent">
    <button class="popup-close" onclick="closePopup(event)">&times;</button>
    <!-- سيتم وضع الصورة أو الفيديو هنا -->
  </div>
</div>

<?php if ($popup_message): ?>
  <div class="popup-message <?= $popup_type ?>" id="popupMsg"><?= $popup_message ?></div>
  <script>
    setTimeout(function() {
      var el = document.getElementById('popupMsg');
      if (el) el.style.display = 'none';
    }, 3000);
  </script>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function showPopupImage(src) {
    var overlay = document.getElementById('popupOverlay');
    var content = document.getElementById('popupContent');
    content.innerHTML = '<button class="popup-close" onclick="closePopup(event)">&times;</button>' +
                        '<img src="' + src + '" alt="صورة العمل" />';
    overlay.classList.add('active');
  }
  function showPopupVideo(src) {
    var overlay = document.getElementById('popupOverlay');
    var content = document.getElementById('popupContent');
    content.innerHTML = '<button class="popup-close" onclick="closePopup(event)">&times;</button>' +
                        '<video src="' + src + '" controls autoplay style="background:#000"></video>';
    overlay.classList.add('active');
  }
  function closePopup(e) {
    if (e) e.stopPropagation();
    document.getElementById('popupOverlay').classList.remove('active');
  }
  document.getElementById('popupContent').onclick = function(e){ e.stopPropagation(); };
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