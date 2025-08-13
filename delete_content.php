 <?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// التأكد من صلاحية الدخول
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 3 && $_SESSION['role'] != 4)) {
    header("Location: login.php");
    exit;
}

include('classes/code.php');

// حذف التقييم إذا تم تأكيد الحذف
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id = intval($_POST['delete_id']);
    reviews::delete_review($id, $con);
    $successMessage = "تم حذف التقييم بنجاح.";
}

// بحث عن التقييمات حسب التاريخ
$reviews = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['search_client'])) {
        $reviews = reviews::get_reviews_by_client($con, $_POST['search_client']);
    } elseif (isset($_POST['show_all'])) {
        $reviews = reviews::get_reviews_by_client($con, null);
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>حذف تقييم بالتاريخ</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(to bottom, #f7fff7, #d0e8d0);
            min-height: 100vh;
            direction: rtl;
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            margin-top: 60px;
        }
        .table th, .table td {
            text-align: center;
            vertical-align: middle !important;
        }
        .form-section {
            background-color: #ffffffcc;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px #c2dec2;
        }
        .star {
            color: #ffc107;
        }
    </style>
</head>
<body>
<div class="container mt-3">
    <a href="sidebar.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-right"></i> العودة للقائمة الرئيسية</a>
</div>
<div class="container">
    <div class="form-section">
        <h3 class="text-center mb-4"><i class="bi bi-person"></i> حذف تقييم عبر اسم العميل</h3>

        <?php if (isset($successMessage)): ?>
            <div class="alert alert-success text-center"><?= $successMessage ?></div>
        <?php endif; ?>

        <form method="POST" class="text-center mb-4">
            <label for="search_client" class="form-label">أدخل اسم العميل أو جزء منه</label>
            <div class="w-50 mx-auto mb-3">
                <input type="text" name="search_client" id="search_client" class="form-control" placeholder="">
            </div>
            <div class="d-flex justify-content-center align-items-center gap-2">
                <button type="submit" class="btn btn-success"><i class="bi bi-search"></i> بحث</button>
                <button type="submit" name="show_all" value="1" class="btn btn-primary">عرض الكل</button>
            </div>
        </form>

        <?php if (!empty($reviews)): ?>
            <table class="table table-bordered table-striped mt-4">
                <thead class="table-success">
                    <tr>
                        <th>اسم العميل</th>
                        <th>اسم المصور</th>
                        <th>التعليق</th>
                        <th>التقييم</th>
                        <th>الوقت</th>
                        <th>حذف</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reviews as $review): ?>
                        <tr>
                            <td><?= htmlspecialchars($review['client_name']) ?></td>
                            <td><?= htmlspecialchars($review['photographer_name']) ?></td>
                            <td><?= htmlspecialchars($review['comment']) ?></td>
                            <td>
                                <?php for ($i = 0; $i < $review['rating']; $i++): ?>
                                    <i class="bi bi-star-fill star"></i>
                                <?php endfor; ?>
                                <?php for ($i = $review['rating']; $i < 5; $i++): ?>
                                    <i class="bi bi-star text-muted"></i>
                                <?php endfor; ?>
                            </td>
                            <td><?= htmlspecialchars(date("H:i", strtotime($review['created_at']))) ?></td>
                            <td>
                                <form method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا التقييم؟');">
                                    <input type="hidden" name="delete_id" value="<?= $review['review_id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i> حذف
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search_client'])): ?>
            <div class="alert alert-warning text-center mt-4">لا توجد تقييمات لهذا العميل.</div>
        <?php endif; ?>
    </div>
</div>

<script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>
