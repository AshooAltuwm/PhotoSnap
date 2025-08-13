  <?php
 error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('classes/code.php');
 

// معالجة الإضافة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    Users::addUser($con, $_POST['name'], $_POST['email'], $_POST['phone'], $_POST['password'],$_POST['role']);
    header("Location: users_management.php?msg=added");
    exit;
}

// معالجة الحذف
if (isset($_GET['delete'])) {
    Users::deleteUser($con, intval($_GET['delete']));
    header("Location: users_management.php?msg=deleted");
    exit;
}

// معالجة التعديل
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_user'])) {
    Users::edit_user($con, $_POST['id'], $_POST['name'], $_POST['email'], $_POST['phone'],$_POST['role']);
    header("Location: users_management.php?msg=edited");
    exit;
}

// جلب جميع المستخدمين
$users = Users::getAllUsers($con);

// جلب بيانات مستخدم للتعديل
$editUser = null;
if (isset($_GET['edit'])) {
    $editUser = Users::getUserById($con, intval($_GET['edit']));
}

// رسالة نجاح
$msg = "";
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == "added") $msg = "✅ تم إضافة المستخدم بنجاح.";
    if ($_GET['msg'] == "deleted") $msg = "🗑️ تم حذف المستخدم.";
    if ($_GET['msg'] == "edited") $msg = "✏️ تم تعديل بيانات المستخدم.";
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>إدارة المستخدمين</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #fff;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
    }
    h2 {
      color: #333;
      margin: 30px 0 20px;
      text-align: center;
      font-weight: 700;
      letter-spacing: 1.2px;
    }
    .main-content {
      padding: 30px 60px;
    }
    form label {
      font-weight: 600;
      color: #4a4a4a;
    }
    form input {
      border: 2px solid #ccc;
      border-radius: 8px;
      padding: 12px 15px;
      font-size: 1rem;
      transition: border-color 0.3s ease;
      width: 100%;
    }
    form input:focus {
      border-color: #BF3131;
      box-shadow: 0 0 6px #bf31317e;
      outline: none;
    }
    .btn-submit {
      background-color: #4a4a4a;
      border: none;
      padding: 12px 20px;
      font-weight: 700;
      border-radius: 10px;
      width: 100%;
      color: #fff;
      cursor: pointer;
      transition: background-color 0.3s ease;
      margin-top: 20px;
    }
    .btn-submit:hover {
      background-color: #2c2c2c;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      text-align: center;
      margin-top: 30px;
    }
    th {
      background-color: #f5f5f5;
      color: #333;
      padding: 12px 15px;
      font-weight: 600;
    }
    td {
      border: 1px solid #ddd;
      padding: 12px 15px;
      vertical-align: middle;
    }
    tbody tr:hover {
      background-color: #f9f9f9;
    }
    .btn-edit, .btn-delete {
      padding: 7px 14px;
      border-radius: 6px;
      font-weight: 600;
      border: none;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    .btn-edit {
      background-color: #28a745;
      color: #fff;
      margin-right: 8px;
    }
    .btn-edit:hover {
      background-color: #1f8237;
    }
    .btn-delete {
      background-color: #dc3545;
      color: #fff;
    }
    .btn-delete:hover {
      background-color: #a71d2a;
    }
    @media (max-width: 992px) {
      .main-content {
        padding: 20px;
      }
    }
  </style>
</head>
<body>
  <a href="sidebar.php" class="back-btn" style="
    display: inline-block;
    margin: 30px 0 0 0;
    margin-right: 20px;
    background: #fff;
    color: #4a4a4a;
    border: 2px solid #4a4a4a;
    border-radius: 10px;
    padding: 10px 28px 10px 18px;
    font-size: 1.1rem;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    transition: background 0.2s, color 0.2s, border 0.2s;
    position: relative;
  " onmouseover="this.style.background='#4a4a4a';this.style.color='#fff';this.style.borderColor='#4a4a4a'" onmouseout="this.style.background='#fff';this.style.color='#4a4a4a';this.style.borderColor='#4a4a4a'">
    <span style="font-size:1.3rem;vertical-align:middle;margin-left:8px;">&#8592;</span> العودة للرئيسية
  </a>
  <div class="main-content">
    <h2>إدارة المستخدمين</h2>

    <!-- نافذة منبثقة لرسائل النجاح -->
    <div class="modal fade" id="msgModal" tabindex="-1" aria-labelledby="msgModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:18px;">
          <div class="modal-header" style="border-bottom:none;">
            <h5 class="modal-title w-100 text-center" id="msgModalLabel" style="color:#28a745;font-weight:bold;">تنبيه</h5>
          </div>
          <div class="modal-body text-center" style="font-size:1.2rem;">
            <?= $msg ?>
          </div>
          <div class="modal-footer" style="border-top:none;justify-content:center;">
            <button type="button" class="btn btn-success px-4" data-bs-dismiss="modal">حسناً</button>
          </div>
        </div>
      </div>
    </div>

    <!-- نموذج الإضافة أو التعديل -->
<?php
// ...existing code...
?>
<form method="post">
  <div class="row g-3 mb-3">
    <div class="col-md-6">
      <label for="name">الاسم الكامل</label>
      <input type="text" id="name" name="name" placeholder="أدخل الاسم" required value="<?= $editUser ? htmlspecialchars($editUser['name']) : '' ?>" />
    </div>
    <div class="col-md-6">
      <label for="email">البريد الإلكتروني</label>
      <input type="email" id="email" name="email" placeholder="أدخل البريد الإلكتروني" required value="<?= $editUser ? htmlspecialchars($editUser['email']) : '' ?>" />
    </div>
    <div class="col-md-6">
      <label for="phone">رقم الهاتف</label>
      <input type="text" id="phone" name="phone" placeholder="أدخل رقم الهاتف" required value="<?= $editUser ? htmlspecialchars($editUser['phone']) : '' ?>" />
    </div>
    <div class="col-md-6">
      <label for="role">الدور</label>
      <select id="role" name="role" class="form-select" required>
        <option value="">اختر الدور</option>
        <option value="1" <?= ($editUser && $editUser['role'] == 1) ? 'selected' : '' ?>>مصوّر</option>
        <option value="2" <?= ($editUser && $editUser['role'] == 2) ? 'selected' : '' ?>>عميل</option>
      </select>
    </div>
    <?php if (!$editUser): ?>
    <div class="col-md-6">
      <label for="password">كلمة المرور</label>
      <input type="password" id="password" name="password" placeholder="أدخل كلمة المرور" required />
    </div>
    <?php endif; ?>
  </div>
  <?php if ($editUser): ?>
    <input type="hidden" name="id" value="<?= $editUser['id'] ?>">
    <button type="submit" name="edit_user" class="btn-submit">تعديل  المستخدم </button>
    <a href="users_management.php" class="btn btn-secondary" style="width:100%;margin-top:10px;">إلغاء</a>
  <?php else: ?>
    <button type="submit" name="add_user" class="btn-submit">إضافة  مستخدم  جديد</button>
  <?php endif; ?>
</form>
 
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>الاسم</th>
          <th>البريد الإلكتروني</th>
          <th>رقم الهاتف</th>
          <th>الدور</th>
          <th>الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $i => $user): ?>
        <tr>
          <td><?= $i+1 ?></td>
          <td><?= htmlspecialchars($user['name']) ?></td>
          <td><?= htmlspecialchars($user['email']) ?></td>
          <td><?= htmlspecialchars($user['phone']) ?></td>
          <td><?= htmlspecialchars($user['role']) ?></td>
          <td>
            <a href="?edit=<?= $user['id'] ?>" class="btn-edit">تعديل</a>
            <a href="?delete=<?= $user['id'] ?>" class="btn-delete" onclick="return confirm('هل أنت متأكد من الحذف؟');">حذف</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
   <script>
  <?php if ($msg): ?>
    var msgModal = new bootstrap.Modal(document.getElementById('msgModal'));
    window.onload = function() {
      msgModal.show();
    }
    document.getElementById('msgModal').addEventListener('hidden.bs.modal', function () {
      // إزالة باراميتر msg من الرابط بدون تحديث الصفحة
      if (window.history.replaceState) {
        const url = new URL(window.location);
        url.searchParams.delete('msg');
        window.history.replaceState({}, document.title, url.pathname + url.search);
      }
    });
  <?php endif; ?>
</script>
</body>
</html>