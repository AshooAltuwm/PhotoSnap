  <?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
 
include('classes/code.php');

// السماح بالدخول للمصور أو المدير
 if (isset($_SESSION['photographer_id'])) {
    // المصور يعرض صفحته الخاصة
    $photographer_id = $_SESSION['photographer_id'];
} elseif (isset($_SESSION['id']) && isset($_GET['id'])) {
    // المدير يعرض صفحة أي مصور عبر الرابط
    $photographer_id = intval($_GET['id']);
} elseif (isset($_SESSION['id']) && isset($_SESSION['role']) && $_SESSION['role'] == '1') {
    // إذا كان المصور مسجل فقط بـ id و role = 1
    $photographer_id = $_SESSION['id'];
} else {
    die("⚠️ يجب تسجيل الدخول أولاً.");
}
// جلب بيانات المصور من جدول Photographers
$data = Photographers::get_Photographers_data($photographer_id, $con);
$work = works::get_works_data($photographer_id, $con);

// تنفيذ رفع العمل أو الحذف (فقط للمصور نفسه)
if (isset($_POST['act']) && isset($_SESSION['photographer_id']) && $_SESSION['photographer_id'] == $photographer_id) {
    switch ($_POST['act']) {
        case "insert_works":
            $ob = new works(
                "",
                $_POST['media_type'],
                "",
                "",
                $_POST['uploaded_at'],
                $photographer_id,
                $con
            );
            $ob->insert_works();
            break;
        case "delete_work":
            if (isset($_POST['work_id'])) {
                works::delete_work($_POST['work_id'], $con);
            }
            break;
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
    /* ...نفس التنسيقات التي أرسلتها أنت... */
     body {
      font-family: 'Cairo', sans-serif;
      background-color: #fff;
      padding: 20px;
      color: #333;
    }
    .top-buttons {
      display: flex;
      justify-content: flex-start;
      gap: 10px;
      margin-bottom: 20px;
    }
    .btn-top {
      background-color: #BF3131;
      color: white;
      border-radius: 8px;
      padding: 8px 16px;
      font-size: 14px;
      border: none;
      text-decoration: none;
    }
    .btn-top:hover {
      background-color: #a62828;
    }
    .profile-img {
      width: 140px;
      height: 140px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid #BF3131;
      margin: 0 auto 15px;
      display: block;
    }
    .profile-section {
      text-align: center;
      margin-bottom: 30px;
    }
    .profile-section h2 {
      font-weight: bold;
      color: #BF3131;
    }
    .btn-custom {
      background-color: #BF3131;
      color: white;
      border-radius: 10px;
      margin: 5px;
      text-decoration: none;
      padding: 8px 16px;
      display: inline-block;
    }
    .btn-custom:hover {
      background-color: #a62828;
    }
    .upload-box {
      display: none;
      margin-top: 20px;
      padding: 20px;
      border: 2px dashed #BF3131;
      border-radius: 15px;
      background: #fff7f7;
    }
    .media-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: 20px;
      text-align: center;
    }
    .media-grid img,
    .media-grid video {
      width: 100%;
      border-radius: 15px;
      position: relative;
    }
    .media-wrapper {
      position: relative;
    }
    .delete-form {
      position: absolute;
      top: 10px;
      right: 10px;
      z-index: 2;
    }
    .delete-btn {
      background: #BF3131;
      color: #fff;
      border: none;
      border-radius: 50px;
      padding: 0 14px 0 10px;
      height: 32px;
      font-size: 16px;
      display: flex;
      align-items: center;
      gap: 4px;
      opacity: 0.85;
      transition: background 0.2s;
      cursor: pointer;
    }
    .delete-btn:hover {
      background: #a62828;
      opacity: 1;
    }
    .media-wrapper:hover .delete-btn {
      display: flex;
    }
    .nav-tabs .nav-link {
      font-weight: bold;
    }
    .tab-icon {
      margin-left: 5px;
    }
    .success-message {
      display: none;
      background-color: #BF3131;
      color: white;
      padding: 10px;
      text-align: center;
      border-radius: 10px;
      margin-bottom: 15px;
    }
    .empty-message {
      padding: 30px;
      color: #aaa;
      font-weight: bold;
    }
    /* Modal custom style */
    .modal-content {
      border-radius: 15px;
    }
    .modal-header {
      background: #BF3131;
      color: #fff;
      border-radius: 15px 15px 0 0;
    }
    .modal-body {
      text-align: center;
    }
    .modal-footer {
      justify-content: center;
    } 
  </style>
</head>
<body>
  <div class="container">
    <!-- أزرار عليا -->
    <div class="top-buttons">
      <a href="photographer_bookings.php" class="btn-top">📅 عرض الحجوزات</a>
      <a href="add.packages.php" class="btn-top">📦 إضافة باقات</a>
       <a href=" my_reviews.php" class="btn-top">💬 عرض التعليقات</a>
       <a href="index.php" class="btn-top">🏠 العودة للرئيسية</a> <!-- زر العودة للرئيسية -->
    </div>

    <!-- قسم الملف -->
    <?php if ($data): ?>
    <div class="profile-section">
      <img src="img/<?= $data['photo']?>" alt="صورة المصور" class="profile-img">
      <h2><?=  $data['name']?></h2>
      <p><strong>   </strong> <a href="<?=   $data['email'] ?>" target="_blank"><?= $data['email'] ?></a></p>
      <p><strong>  </strong> <?=$data['bio'] ?></p>
      <p><strong>  </strong> <?= $data['specialty'] ?></p>
      <p><strong>عدد المنشورات:</strong> <span id="postCount">
        <?php
          $count = $con->query("SELECT COUNT(*) as c FROM works WHERE photographer_id='$photographer_id'");
          echo $count ? $count->fetch_assoc()['c'] : 0;
        ?>
      </span></p>
      <a href="edit_profile.php?photographer_id=<?= $data['id'] ?>" class="btn btn-custom">✏️ تعديل الملف الشخصي</a>
      <button class="btn btn-custom" onclick="document.getElementById('uploadBox').style.display='block'">📤 رفع عمل</button>
    </div>
    <!-- نموذج رفع العمل -->
    <div class="upload-box" id="uploadBox">
      <form enctype="multipart/form-data" method="POST">
        <div class="mb-3">
          <label class="form-label">نوع العمل</label>
          <select class="form-select" id="workType" name="media_type" required>
            <option value="">اختر</option>
            <option value="صورة">صورة</option>
            <option value="فيديو">فيديو</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">اختر الصور</label>
          <input type="file" class="form-control" name="img">
        </div>
        <div class="mb-3">
          <label class="form-label">اختر الفيديوهات</label>
          <input type="file" class="form-control" name="video">
        </div>
        <div class="mb-3">
          <label class="form-label">تاريخ ووقت الرفع</label>
          <input type="datetime-local" class="form-control" name="uploaded_at" required>
        </div>
        <input type="hidden" name="act" value="insert_works">
        <button class="btn btn-custom" type="submit">✔️ رفع العمل</button>
      </form>
    </div>
    <!-- ... باقي الكود الخاص بعرض الأعمال ... -->
    <?php endif; ?>
  </div>
   <!-- نافذة تأكيد الحذف -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="deleteConfirmLabel">تأكيد الحذف</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
          </div>
          <div class="modal-body">
            <span style="font-size:2.5rem;color:#BF3131;">🗑️</span>
            <p style="margin-top:10px;">هل أنت متأكد أنك تريد حذف هذا العمل؟</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
            <button type="button" class="btn btn-danger" id="confirmDeleteBtn">حذف <span style="font-size:1.2em;">🗑️</span></button>
          </div>
        </div>
      </div>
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

<?php
// ...existing code...
/*<!-- محتوى التبويبات -->*/
?>
<div class="tab-content mt-3">
  <!-- الكل -->
  <div class="tab-pane fade show active" id="all">
    <?php
    $allWorks = $con->query("SELECT * FROM works WHERE photographer_id='$photographer_id'");
    if ($allWorks && $allWorks->num_rows > 0): ?>
      <div class="media-grid">
        <?php while($work = $allWorks->fetch_assoc()): ?>
          <div class="media-wrapper">
            <?php if ($work['media_type'] == 'صورة'): ?>
              <img src="img/<?= $work['img'] ?>" alt="صورة">
            <?php elseif ($work['media_type'] == 'فيديو'): ?>
              <video src="video/<?= $work['video'] ?>" controls type="video/"></video>
            <?php endif; ?>
            <form method="POST" class="delete-form" data-work-id="<?= $work['id'] ?>">
              <input type="hidden" name="act" value="delete_work">
              <input type="hidden" name="work_id" value="<?= $work['id'] ?>">
              <button type="button" class="delete-btn" title="حذف العمل">
                حذف <span style="font-size:1.2em;">🗑️</span>
              </button>
            </form>
          </div>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <div class="empty-message">لا يوجد عمل حتى الآن</div>
    <?php endif; ?>
  </div>
  <!-- الصور -->
  <div class="tab-pane fade" id="photos">
    <?php
    $photos = $con->query("SELECT * FROM works WHERE photographer_id='$photographer_id' AND media_type='صورة'");
    if ($photos && $photos->num_rows > 0): ?>
      <div class="media-grid">
        <?php while($work = $photos->fetch_assoc()): ?>
          <div class="media-wrapper">
            <img src="img/<?= $work['img'] ?>" alt="صورة">
            <form method="POST" class="delete-form" data-work-id="<?= $work['id'] ?>">
              <input type="hidden" name="act" value="delete_work">
              <input type="hidden" name="work_id" value="<?= $work['id'] ?>">
              <button type="button" class="delete-btn" title="حذف العمل">
                حذف <span style="font-size:1.2em;">🗑️</span>
              </button>
            </form>
          </div>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <div class="empty-message">لا يوجد صور حتى الآن</div>
    <?php endif; ?>
  </div>
  <!-- الفيديوهات -->
  <div class="tab-pane fade" id="videos">
    <?php
    $video = $con->query("SELECT * FROM works WHERE photographer_id='$photographer_id' AND media_type='فيديو'");
    if ($video && $video->num_rows > 0): ?>
      <div class="media-grid">
        <?php while($work = $video->fetch_assoc()): ?>
          <div class="media-wrapper">
            <video src="video/<?= $work['video'] ?>" controls type="video/"></video>
            <form method="POST" class="delete-form" data-work-id="<?= $work['id'] ?>">
              <input type="hidden" name="act" value="delete_work">
              <input type="hidden" name="work_id" value="<?= $work['id'] ?>">
              <button type="button" class="delete-btn" title="حذف العمل">
                حذف <span style="font-size:1.2em;">🗑️</span>
              </button>
            </form>
          </div>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <div class="empty-message">لا يوجد فيديوهات حتى الآن</div>
    <?php endif; ?>
  </div>
</div>
  </div>
  <script>
  // زيادة عدد المنشورات تلقائياً عند رفع عمل جديد
  document.querySelector('.upload-box form').addEventListener('submit', function(e) {
    let postCountElem = document.getElementById('postCount');
    let current = parseInt(postCountElem.textContent) || 0;
    postCountElem.textContent = current + 1;
  });

  // حذف العمل مع نافذة تأكيد منبثقة
  let formToDelete = null;
  document.querySelectorAll('.delete-form .delete-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      formToDelete = this.closest('form');
      var modal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
      modal.show();
    });
  });

  document.getElementById('confirmDeleteBtn').onclick = function() {
    if(formToDelete) {
      // عند حذف عمل، نقص العدد مباشرة من الواجهة
      let postCountElem = document.getElementById('postCount');
      let current = parseInt(postCountElem.textContent) || 0;
      if(current > 0) postCountElem.textContent = current - 1;
      formToDelete.submit();
    }
  };
</script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>