  <?php  
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include('classes/code.php'); 
 
session_start(); 
ini_set('display_errors', 1);
// ...existing code...
// ✅ التحقق من تسجيل الدخول
if (!isset($_SESSION['photographer_id'])) {
    die("⚠️ يجب تسجيل الدخول أولاً.");
}

// ✅ رقم المصور
$photographer_id = $_SESSION['photographer_id'];

// ✅ تنفيذ إضافة باقة
if (isset($_POST['act'])) {
    switch ($_POST['act']) {
        case "insert_packages":
            $ob = new packages(
                "",
                $_POST['title'],
                $_POST['price'],
                $_POST['photos_count'],
                $_POST['videos_count'],
                $photographer_id,
                $con
            );
            $ob->insert_packages();
            break;
            case "delete_package":
            if (packages::delete_package($_POST['package_id'], $con)) {
            $message = "🗑️ تم حذف الباقة.";
           }
            break;
           case "update_package":
          if (packages::update_package(
          $_POST['package_id'],
          $_POST['title'],
          $_POST['price'],
          $_POST['photos_count'],
          $_POST['videos_count'],
          $con
          )) 
           {
        $message = "✏️ تم تعديل الباقة.";
          }
         break;
}
}

// ✅ جلب الباقات الخاصة بهذا المصور
$all_packages = packages::get_packages_data($photographer_id, $con);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <title>إضافة باقة</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@500;700&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Cairo', sans-serif;
      background-color: #f9f9f9;
      padding: 40px 20px;
      color: #333;
    }
    .form-container {
      background: #fff;
      padding: 30px 40px;
      border-radius: 20px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      max-width: 600px;
      margin: auto;
      border-right: 6px solid #BF3131;
      border-left: 6px solid #D6E7C8;
    }
    .form-title {
      text-align: center;
      color: #BF3131;
      margin-bottom: 30px;
      font-weight: bold;
      font-size: 28px;
    }
    label {
      font-weight: bold;
      color: #444;
    }
    .btn-submit {
      background-color: #BF3131;
      color: white;
      border-radius: 12px;
      width: 100%;
      padding: 12px;
      font-size: 16px;
      font-weight: bold;
      transition: 0.3s;
      border: none;
    }
    .btn-submit:hover {
      background-color: #a62828;
    }
    .packages-section {
      margin-top: 60px;
      max-width: 1000px;
      margin-left: auto;
      margin-right: auto;
    }
    .package-card {
      background: #fff;
      border: 1px solid #eee;
      border-radius: 16px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.03);
      transition: 0.3s;
    }
    .package-card:hover {
      transform: scale(1.01);
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }
    .package-title {
      color: #BF3131;
      font-weight: bold;
      font-size: 20px;
    }
    .package-detail {
      font-size: 15px;
      margin-top: 5px;
    }
  </style>
</head>
<body>
  <div class="container mb-3">
    <a href="show_profile.php" class="btn btn-danger mb-3" style="background-color:#BF3131; border-radius:12px; border:none; font-weight:bold;"><i class="bi bi-arrow-right"></i> العودة للملف الشخصي</a>
  </div>
  <div class="form-container">
    <div class="form-title">إضافة باقة جديدة</div>
    <form method="POST" id="packageForm">
      <div class="mb-3">
        <label class="form-label">اسم الباقة</label>
        <input type="text" name="title" class="form-control" placeholder="مثال: باقة الزفاف" required />
      </div>
      <div class="mb-3">
        <label class="form-label">السعر (د.ل)</label>
        <input type="number" name="price" class="form-control" placeholder="مثال: 500" required />
      </div>
      <div class="mb-3">
        <label class="form-label">عدد الصور</label>
        <input type="number" name="photos_count" class="form-control" placeholder="مثال: 50" required />
      </div>
      <div class="mb-3">
        <label class="form-label">عدد الفيديوهات</label>
        <input type="number" name="videos_count" class="form-control" placeholder="مثال: 3" required />
      </div>
      <input type="hidden" name="act" value="insert_packages">
      <button type="submit" class="btn-submit">💾 حفظ الباقة</button>
    </form>
  </div>
  <?php if (isset($message)): ?>
  <div class="alert alert-success text-center mt-3" id="alert-message">
    <?= $message ?>
  </div>
<?php endif; ?>
  <div class="packages-section">
    <h3 class="text-center mb-4 mt-5" style="color:#BF3131;">📦 الباقات التي قمت بإضافتها</h3>
    <div class="row" id="packagesContainer">
      <?php if (!empty($all_packages)): ?>
        <?php foreach ($all_packages as $p): ?>
          <div class="col-md-6">
            <div class="package-card">
              <div class="package-title"><?= htmlspecialchars($p['title']) ?></div>
              <div class="package-detail">💰 السعر: <?= $p['price'] ?> د.ل</div>
              <div class="package-detail">📷 عدد الصور: <?= $p['photos_count'] ?></div>
              <div class="package-detail">🎥 عدد الفيديوهات: <?= $p['videos_count'] ?></div>



<!-- زر تعديل يظهر/يخفي النموذج -->
<button class="btn btn-outline-primary btn-sm mt-2" onclick="toggleEditForm(<?= $p['id'] ?>)">✏️ تعديل</button>

<!-- نموذج التعديل مخفي مبدئياً -->
<form method="POST" id="edit-form-<?= $p['id'] ?>" style="display:none; margin-top: 10px;">
  <input type="hidden" name="act" value="update_package">
  <input type="hidden" name="package_id" value="<?= $p['id'] ?>">

  <div class="mb-2">
    <input type="text" name="title" class="form-control form-control-sm" value="<?= htmlspecialchars($p['title']) ?>" required />
  </div>
  <div class="mb-2">
    <input type="number" name="price" class="form-control form-control-sm" value="<?= $p['price'] ?>" required />
  </div>
  <div class="mb-2">
    <input type="number" name="photos_count" class="form-control form-control-sm" value="<?= $p['photos_count'] ?>" required />
  </div>
  <div class="mb-2">
    <input type="number" name="videos_count" class="form-control form-control-sm" value="<?= $p['videos_count'] ?>" required />
  </div>
  <button type="submit" class="btn btn-success btn-sm">💾 حفظ التعديلات</button>
</form>

              

              <form method="POST" onsubmit="return confirm('هل أنت متأكد من حذف الباقة؟')">
        <input type="hidden" name="act" value="delete_package">
        <input type="hidden" name="package_id" value="<?= $p['id'] ?>">
        <button class="btn btn-danger btn-sm mt-3">🗑️ حذف</button>
      </form>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="text-center text-muted">لا توجد باقات مضافة بعد.</div>
      <?php endif; ?>
    </div>
  </div>

  <script>
  // نتحقق إذا فيه عنصر الرسالة
  const alertBox = document.getElementById('alert-message');
  if (alertBox) {
    setTimeout(() => {
      alertBox.style.opacity = '0';
      alertBox.style.transition = 'opacity 0.5s ease';

      // نخليه يختفي تمامًا بعد ما يختفي شكليًا
      setTimeout(() => {
        alertBox.remove();
      }, 500);
    }, 3000); // 3 ثواني
  }
</script>
<script>
  function toggleEditForm(id) {
    const form = document.getElementById('edit-form-' + id);
    form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none';
  }
</script>
</body>
</html>