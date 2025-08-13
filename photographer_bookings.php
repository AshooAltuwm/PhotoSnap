 <?php
session_start();
include('classes/code.php');

if (!isset($_SESSION['photographer_id'])) {
    die("يجب تسجيل الدخول أولاً كمصور.");
}

$photographer_id = $_SESSION['photographer_id'];

if (isset($_POST['booking_id']) && isset($_POST['status'])) {
    $booking_id = intval($_POST['booking_id']);
    $status = $_POST['status'];
    if (in_array($status, ['pending', 'approved', 'rejected'])) {
        bookings::update_booking_status($con, $booking_id, $status);
        echo "<div class='alert alert-success mb-4'>✅ تم تحديث حالة الحجز.</div>";
    } else {
        echo "<div class='alert alert-danger mb-4'>🚫 قيمة الحالة غير صحيحة.</div>";
    }
}

$stmt = $con->prepare("
    SELECT b.*, p.title 
    FROM bookings b 
    JOIN packages p ON b.package_id = p.id 
    WHERE p.photographer_id = ? 
    ORDER BY b.id ASC
");
$stmt->bind_param("i", $photographer_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الحجوزات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <style>
        body {
            background: #f7f7f7;
            font-family: 'Tajawal', sans-serif;
            min-height: 100vh;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .title-center {
            text-align: center;
            margin: 0 auto;
            flex: 1;
            font-weight: bold;
            font-size: 1.8rem;
            color: #BF3131;
        }

        .btn-back {
            background: #BF3131;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 50px;
            transition: all 0.3s ease;
            font-weight: bold;
            text-decoration: none;
        }

        .btn-back:hover {
            background: #a6c49f;
            color: #000;
        }

        .card-custom {
            background: #fff;
            border: none;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
        }

        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        }

        .btn-approve {
            background: #a6c49f;
            color: #000;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-approve:hover {
            background: #88a081;
            color: #fff;
        }

        .btn-reject {
            background: #BF3131;
            color: #fff;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-reject:hover {
            background: #8c2424;
            color: #fff;
        }

        .badge-status {
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 0.85rem;
        }

        .status-pending {
            background: #BF3131;
            color: #fff;
        }

        .status-approved {
            background: #a6c49f;
            color: #000;
        }

        .status-rejected {
            background: #6c757d;
            color: #fff;
        }

    </style>
</head>
<body>

<div class="container py-5">
    <div class="page-header">
        <a href="show_profile.php" class="btn btn-back">🔙 الرجوع للصفحة الشخصية</a>
        <div class="title-center">
            📷 حجوزات العملاء
        </div>
    </div>

    <?php if ($result->num_rows == 0): ?>
        <div class="alert alert-info text-center">لا توجد حجوزات حالياً.</div>
    <?php else: ?>
        <div class="row g-4">
            <?php while ($row = $result->fetch_assoc()): ?>
                <?php
                    $status = trim($row['status']);
                    if ($status == '') {
                        $status = 'pending';
                    }
                    ?>
                <div class="col-md-6 col-lg-4 d-flex">
                    <div class="card-custom flex-fill">
                        <h5 class="mb-3 text-danger fw-bold">📦 <?= htmlspecialchars($row['title']) ?></h5>
                        <p><strong>👤 العميل:</strong> <?= htmlspecialchars($row['user_name']) ?></p>
                        <p><strong>📞 الهاتف:</strong> <?= htmlspecialchars($row['phone_number']) ?></p>
                        <p><strong>📅 التاريخ:</strong> <?= htmlspecialchars($row['booking_date']) ?></p>
                        <p><strong>⏰ الوقت:</strong> <?= htmlspecialchars($row['booking_time']) ?></p>
                        <p><strong>📍 الموقع:</strong> <?= htmlspecialchars($row['location']) ?></p>
                        <p><strong>📝 ملاحظات:</strong> <?= htmlspecialchars($row['additional_note']) ?></p>

                        <div class="mb-3">
                            <span class="badge badge-status 
                                <?= $status == 'pending' ? 'status-pending' : ($status == 'approved' ? 'status-approved' : 'status-rejected') ?>">
                                <?= $status == 'pending' ? 'قيد الانتظار' : ($status == 'approved' ? 'تمت الموافقة' : 'مرفوض') ?>
                            </span>
                        </div>

                        <?php if ($status == 'pending'): ?>
                            <form method="POST" class="d-flex gap-2">
                                <input type="hidden" name="booking_id" value="<?= intval($row['id']) ?>">
                                <button type="submit" name="status" value="approved" class="btn btn-approve flex-fill">✅ موافقة</button>
                                <button type="submit" name="status" value="rejected" class="btn btn-reject flex-fill">❌ رفض</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>