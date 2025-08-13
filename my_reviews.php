 <?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

include('classes/code.php');

// السماح بالدخول للمصور فقط
if (!isset($_SESSION['photographer_id'])) {
    die("⚠️ يجب تسجيل الدخول كمصور أولاً.");
}
$photographer_id = $_SESSION['photographer_id'];

// حذف التعليق إذا تم الطلب
if (isset($_POST['delete_review_id'])) {
    $review_id = intval($_POST['delete_review_id']);
    $stmt = $con->prepare("DELETE FROM reviews WHERE id = ? AND photographer_id = ?");
    $stmt->bind_param("ii", $review_id, $photographer_id);
    $stmt->execute();
}

// البحث عن التعليقات حسب اسم العميل
$search_name = isset($_GET['search_name']) ? trim($_GET['search_name']) : '';
$review_obj = new reviews(null, null, null, null, null, $photographer_id, $con);
if ($search_name !== '') {
    $reviews = $review_obj->get_reviews_client_name($search_name);
} else {
    $reviews = $review_obj->get_reviews_by_photographer_with_user();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>تعليقاتي كـ مصور</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #fff;
            padding: 20px;
            color: #333;
        }
        .container {
            max-width: 700px;
            margin: 0 auto;
        }
        .review-card {
            background: #fff7f7;
            border: 1.5px solid #BF3131;
            border-radius: 15px;
            margin-bottom: 18px;
            padding: 18px 20px 10px 20px;
            position: relative;
            box-shadow: 0 2px 8px #0001;
        }
        .review-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        .reviewer-name {
            font-weight: bold;
            color: #BF3131;
        }
        .review-date {
            color: #888;
            font-size: 13px;
        }
        .review-rating {
            color: #FFD700;
            font-size: 18px;
            margin-left: 10px;
        }
        .review-text {
            font-size: 16px;
            margin-bottom: 8px;
        }
        .delete-btn {
            background: #BF3131;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 4px 14px;
            font-size: 14px;
            cursor: pointer;
            position: absolute;
            left: 18px;
            top: 18px;
            transition: background 0.2s;
        }
        .delete-btn:hover {
            background: #a62828;
        }
        .empty-message {
            padding: 30px;
            color: #aaa;
            font-weight: bold;
            text-align: center;
        }
        .btn-top {
            background-color: #BF3131;
            color: white;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 14px;
            border: none;
            text-decoration: none;
            margin-bottom: 20px;
            display: inline-block;
        }
        .btn-top:hover {
            background-color: #a62828;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="show_profile.php" class="btn-top">🔙 العودة للملف الشخصي</a>
        <h2 style="color:#BF3131;text-align:center;margin-bottom:30px;">💬 تعليقات العملاء</h2>
        <form method="GET" style="margin-bottom:20px; display:flex; gap:10px; align-items:center; justify-content:center;">
            <input type="text" name="search_name" value="<?= htmlspecialchars($search_name) ?>" placeholder="ابحث باسم العميل..." style="padding:7px 14px; border-radius:8px; border:1px solid #BF3131; width:220px;">
            <button type="submit" class="btn-top" style="margin-bottom:0;">بحث 🔍</button>
        </form>
        <?php if ($reviews && count($reviews) > 0): ?>
            <?php foreach ($reviews as $review): ?>
                <div class="review-card">
                    <div class="review-header">
                        <span class="reviewer-name">👤 <?= htmlspecialchars($review['client_name'] ?? 'مستخدم') ?></span>
                        <span class="review-rating">
                            <?php for (
                                $i = 1; $i <= 5; $i++): ?>
                                <?= $i <= (int)$review['rating'] ? '★' : '☆' ?>
                            <?php endfor; ?>
                        </span>
                    </div>
                    <div class="review-text">
                        <?= nl2br(htmlspecialchars($review['comment'])) ?>
                    </div>
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 8px;">
                        <span class="review-date">🗓 <?= htmlspecialchars(date('Y-m-d H:i', strtotime($review['created_at']))) ?></span>
                        <button type="button" class="delete-btn" style="position:static; margin-right:10px;" data-review-id="<?= $review['id'] ?>">حذف 🗑️</button>
                    </div>
                </div>
                <hr style="border:0;border-top:1.5px dashed #BF3131;margin:22px 0;">
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-message">لا توجد تعليقات حتى الآن</div>
        <?php endif; ?>
    </div>
        <!-- Modal تأكيد الحذف -->
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">تأكيد الحذف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
              </div>
              <div class="modal-body">
                هل أنت متأكد من حذف هذا التعليق؟
              </div>
              <div class="modal-footer">
                <form id="deleteForm" method="POST" style="margin:0;">
                  <input type="hidden" name="delete_review_id" id="delete_review_id" value="">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                  <button type="submit" class="btn btn-danger">حذف</button>
                </form>
              </div>
            </div>
          </div>
        </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.querySelectorAll('.delete-btn[data-review-id]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var reviewId = this.getAttribute('data-review-id');
            document.getElementById('delete_review_id').value = reviewId;
            var modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        });
    });
    </script>
</body>
</html>
