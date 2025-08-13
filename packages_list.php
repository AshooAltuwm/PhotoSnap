<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('classes/code.php'); // تأكد أن فيه الاتصال بـ DB
 

// حذف الباقة إذا تم طلب الحذف
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $con->prepare("DELETE FROM packages WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    header("Location: packages_list.php");
    exit;
}

// معالجة البحث أو عرض الكل
$packages = [];
if (isset($_GET['search_date']) && !empty($_GET['search_date'])) {
    require_once('classes/packages.php');
    $date = $_GET['search_date'];
    $packages = packages::search_packages_by_date($date, $con);
    $search_mode = true;
} else {
    // جلب جميع الباقات مع اسم المصور
    $query = "
        SELECT p.id, p.title, p.price, p.photos_count, p.videos_count, ph.name AS name, p.created_at
        FROM packages p
        JOIN photographers ph ON p.photographer_id = ph.id
        ORDER BY p.created_at DESC
    ";
    $result = $con->query($query);
    while ($row = $result->fetch_assoc()) {
        $packages[] = $row;
    }
    $search_mode = false;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>مراجعة الباقات</title>
  <link rel="stylesheet" href="../css/bootstrap.css" />
  <style>
    body {
      background: #f9f9f9;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding: 40px;
    }
    .table-container {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 15px #0001;
      margin-top: 30px;
    }
    table {
      margin-top: 20px;
    }
    h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #333;
      font-weight: bold;
    }
    .btn-danger {
      border-radius: 6px;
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
    .search-form {
      display: flex;
      gap: 10px;
      justify-content: center;
      align-items: center;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }
    .search-form input[type="date"] {
      border-radius: 6px;
      border: 1px solid #ccc;
      padding: 8px 12px;
    }
    .search-form button, .search-form a {
      border-radius: 6px;
      font-weight: bold;
      min-width: 110px;
    }
    .search-form .btn-secondary {
      background: #007bff;
      color: #fff;
      border: none;
    }
    .search-form .btn-secondary:hover {
      background: #0056b3;
    }
    .search-form .btn-outline-dark {
      border: 1px solid #333;
      color: #333;
      background: #fff;
    }
    .search-form .btn-outline-dark:hover {
      background: #333;
      color: #fff;
    }
    .date-cell {
      font-size: 0.95em;
      color: #888;
    }
  </style>
</head>
<body>

<a href="sidebar.php" class="btn-back">🔙 العودة</a>

<div class="table-container">
  <h2>جدول مراجعة الباقات</h2>
  <form class="search-form mb-3" method="get" action="">
    <input type="date" name="search_date" value="<?= isset($_GET['search_date']) ? htmlspecialchars($_GET['search_date']) : '' ?>" required />
    <div style="width:100%;display:flex;justify-content:center;gap:10px;margin-top:10px;">
      <button type="submit" class="btn btn-secondary">بحث بالتاريخ</button>
      <a href="packages_list.php" class="btn btn-outline-dark">عرض الكل</a>
    </div>
  </form>
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>اسم المصور</th>
        <th>اسم الباقة</th>
        <th>سعر الباقة</th>
        <th>عدد الصور</th>
        <th>عدد الفيديوهات</th>
        <th>تاريخ الإضافة</th>
        <th>إجراءات</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($packages) > 0): ?>
        <?php foreach ($packages as $row): ?>
          <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td><?= htmlspecialchars($row['price']) ?> د.ل</td>
            <td><?= htmlspecialchars($row['photos_count']) ?></td>
            <td><?= htmlspecialchars($row['videos_count']) ?></td>
            <td class="date-cell"><?= isset($row['created_at']) ? htmlspecialchars(date('Y-m-d', strtotime($row['created_at']))) : '-' ?></td>
            <td>
              <a href="?delete_id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من حذف هذه الباقة؟')">🗑️ حذف</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="7" style="text-align:center;">لا توجد باقات حالياً.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

</body>
</html>