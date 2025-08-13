 <?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
include('classes/code.php');
 

$successMessage = '';
$errorMessage = '';
$search_date = '';
$works = [];

// حذف العمل
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id = intval($_POST['delete_id']);
    $stmt = $con->prepare("DELETE FROM works WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $successMessage = "تم حذف العمل بنجاح.";
    } else {
        $errorMessage = "فشل في حذف العمل.";
    }
    $stmt->close();
}

// ...existing code...

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search_date'])) {
    $search_date = $_POST['search_date'];
    $works = works::fetchWorks($con, $search_date);
} elseif (isset($_GET['all'])) {
    $works = works::fetchWorks($con);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مراجعة الأعمال</title>
    <link rel="stylesheet" href="../css/bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
    <style>
        body {
            background: linear-gradient(to bottom, #fdfdfd, #e3f6e3);
            font-family: 'Segoe UI', Tahoma, Verdana, sans-serif;
            padding: 40px;
        }
        .container {
            background: #ffffffdd;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 12px #d4d4d4;
        }
        h2 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
        }
        .form-control, .btn {
            margin-bottom: 15px;
        }
        .table th, .table td {
            text-align: center;
            vertical-align: middle;
        }
        .media-thumb {
            max-width: 120px;
            max-height: 90px;
            object-fit: cover;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }
        .btn-back {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #6c757d;
            color: #fff;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            transition: background .3s;
        }
        .btn-back:hover {
            background: #5a6268;
        }
    </style>
</head>
<body>

<a href="sidebar.php" class="btn-back">🔙 العودة</a>

<div class="container">
    <h2><i class="bi bi-images"></i> عرض الأعمال حسب التاريخ</h2>

    <?php if ($successMessage): ?>
        <div class="alert alert-success text-center"><?= $successMessage ?></div>
    <?php endif; ?>
    <?php if ($errorMessage): ?>
        <div class="alert alert-danger text-center"><?= $errorMessage ?></div>
    <?php endif; ?>

    <form method="POST" class="text-center">
        <label for="search_date" class="form-label">حدد تاريخ الرفع:</label>
        <input type="date" name="search_date" id="search_date"
               class="form-control w-50 mx-auto"
               required value="<?= htmlspecialchars($search_date) ?>">
        <button type="submit" class="btn btn-success">
            <i class="bi bi-search"></i> بحث
        </button>
        <a href="?all=1" class="btn btn-secondary ms-2">
            <i class="bi bi-list-ul"></i> عرض الكل
        </a>
    </form>

    <?php if ($works): ?>
    <div class="table-responsive mt-4">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>المصور</th><th>النوع</th><th>صورة</th><th>فيديو</th>
                    <th>تاريخ</th><th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($works as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['photographer_name']) ?></td>
                    <td><?= htmlspecialchars($row['media_type']) ?></td>
                    <td>
                        <?php if (!empty($row['img']) && file_exists('img/'.$row['img'])): ?>
                            <img src="img/<?= htmlspecialchars($row['img']) ?>"
                                 class="media-thumb" alt="صورة">
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if (!empty($row['video']) && file_exists('video/'.$row['video'])): ?>
                            <video src="video/<?= htmlspecialchars($row['video']) ?>"
                                   class="media-thumb" controls></video>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td><?= date('Y-m-d', strtotime($row['uploaded_at'])) ?></td>
                    <td>
                        <a href="show_profile.php?id=<?= $row['photographer_id'] ?>"
                           class="btn btn-info btn-sm">👁 مشاهدة</a>
                        <form method="POST" style="display:inline;"
                              onsubmit="return confirm('هل أنت متأكد؟');">
                            <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">🗑 حذف</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach;?>
            </tbody>
        </table>
    </div>
    <?php elseif ($_SERVER['REQUEST_METHOD']==='POST'): ?>
        <div class="alert alert-warning text-center mt-4">
            لا توجد أعمال في هذا التاريخ.
        </div>
    <?php endif; ?>

</div>

<script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>
