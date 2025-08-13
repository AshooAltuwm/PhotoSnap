 <?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


include('classes/code.php'); // الاتصال بقاعدة البيانات
// تعريف الاتصال بقاعدة البيانات
if (!isset($con)) {
    include_once('classes/conection.php');
}

// دالة لإظهار الحالة بشكل ملون
function getStatusBadge($status) {
    $statusLower = mb_strtolower(trim($status), 'UTF-8');
    switch ($statusLower) {
        case 'قيد الانتظار':
            return '<span class="badge bg-warning text-dark">قيد الانتظار</span>';
        case 'موافقة':
            return '<span class="badge bg-success">موافقة</span>';
        case 'مرفوض':
            return '<span class="badge bg-danger">مرفوض</span>';
        default:
            return '<span class="badge bg-secondary">' . htmlspecialchars($status) . '</span>';
    }
}

// حذف حجز
if (isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);
    $stmt = $con->prepare("DELETE FROM bookings WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $successMessage = "تم حذف الحجز بنجاح.";
}
 // البحث بالتاريخ

$bookings = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['show_all'])) {
        // إذا تم الضغط على زر "عرض الكل"
        $bookings = bookings::get_all_bookings($con);
    } elseif (!empty($_POST['search_date'])) {
        // إذا تم إدخال تاريخ للبحث
        $date = $_POST['search_date'];
        $bookings = bookings::search_booking_by_date($con, $date);
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مراجعة الحجوزات</title>
    <link rel="stylesheet" href="../css/bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
    <style>
        body {
            background: linear-gradient(to bottom, #fdfdfd, #e3f6e3);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 40px;
        }
        .container {
            background: #ffffffdd;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 12px #d4d4d4;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }
        .form-control, .btn {
            margin-bottom: 15px;
        }
        .table th, .table td {
            vertical-align: middle;
            text-align: center;
        }
        .btn-back {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #6c757d;
            color: #fff;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s ease;
        }
        .btn-back:hover {
            background: #5a6268;
        }
    </style>
</head>
<body>

<a href="sidebar.php" class="btn-back">🔙 العودة</a>

<div class="container">
    <h2><i class="bi bi-calendar-check-fill"></i> جدول مراجعة الحجوزات     </h2>

    <?php if (isset($successMessage)): ?>
        <div class="alert alert-success text-center"><?= $successMessage ?></div>
    <?php endif; ?>


    <!-- نموذج البحث وزر عرض الكل -->
    <form method="POST" class="text-center mb-4 d-flex justify-content-center align-items-center gap-2" style="gap:10px;">
        <div>
            <label for="search_date" class="form-label">بحث بتاريخ : </label>
            <input type="date" name="search_date" id="search_date" class="form-control" style="display:inline-block; width:auto;">
        </div>
        <button type="submit" class="btn btn-success mt-2" style="height:40px;"><i class="bi bi-search"></i> بحث</button>
        <button type="submit" name="show_all" value="1" class="btn btn-primary mt-2" style="height:40px;"><i class="bi bi-list-ul"></i> عرض الكل</button>
    </form>

    <!-- جدول الحجوزات -->
    <?php if (!empty($bookings)): ?>
    <div class="table-responsive">
        <table class="table table-bordered table-striped mt-4">
            <thead class="table-dark">
                <tr>
                    <th>العميل</th>
                    <th>الهاتف</th>
                    <th>التاريخ</th>
                    <th>الوقت</th>
                    <th>الموقع</th>
                    <th>ملاحظات</th>
                    <th>المصور</th>
                    <th>الباقة</th>
                    <th>السعر</th>
                    <th>الصور</th>
                    <th>الفيديو</th>
                    <th>الحالة</th>
                    <th>إجراء</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['user_name']) ?></td>
                    <td><?= htmlspecialchars($row['phone_number']) ?></td>
                    <td><?= htmlspecialchars($row['booking_date']) ?></td>
                    <td><?= htmlspecialchars($row['booking_time']) ?></td>
                    <td><?= htmlspecialchars($row['location']) ?></td>
                    <td><?= htmlspecialchars($row['additional_note']) ?></td>
                    <td><?= htmlspecialchars($row['photographer_name']) ?></td>
                    <td><?= htmlspecialchars($row['package_title']) ?></td>
                    <td><?= htmlspecialchars($row['price']) ?> د.ل</td>
                    <td><?= htmlspecialchars($row['photos_count']) ?></td>
                    <td><?= htmlspecialchars($row['videos_count']) ?></td>
                    <td><?= getStatusBadge($row['status']) ?></td>
                    <td>
                        <form method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا الحجز؟');">
                            <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">
                                🗑 حذف
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <div class="alert alert-warning text-center mt-4">لا توجد حجوزات.</div>
    <?php endif; ?>
</div>

<script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>