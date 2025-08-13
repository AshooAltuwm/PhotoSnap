  <?php

session_start();
include('classes/code.php');
$con = $GLOBALS['con'];

// إضافة مشرف
if (isset($_POST['add_admin'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $role = 3; // مشرف

    // تحقق من عدم تكرار البريد الإلكتروني
    $exists = false;
    foreach (Users::getAllUsers($con) as $user) {
        if ($user['email'] == $email) {
            $exists = true;
            break;
        }
    }

    if ($exists) {
        $_SESSION['success'] = "⚠️ البريد الإلكتروني مستخدم من قبل.";
    } else {
        $user = new Users(null, $name, $email, $phone, $password, $role, $con);
        $user->insert_user();
        $_SESSION['success'] = "✅ تمت إضافة المشرف بنجاح.";
    }
    header("Location: manage_roles.php");
    exit;
}

// تعديل مشرف
if (isset($_POST['edit_admin'])) {
    Users::edit_User($con, $_POST['id'], $_POST['name'], $_POST['email'], $_POST['phone']);
    $_SESSION['success'] = "✅ تم تعديل بيانات المشرف.";
    header("Location: manage_roles.php");
    exit;
}

// حذف مشرف
if (isset($_POST['delete_admin'])) {
    Users::deleteUser($con, $_POST['id']);
    $_SESSION['success'] = "🗑️ تم حذف المشرف بنجاح.";
    header("Location: manage_roles.php");
    exit;
}

// جلب كل المشرفين
$admins = array_filter(Users::getAllUsers($con), fn($user) => $user['role'] == 3);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة صلاحيات المشرفين</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <style>
      body {
        background: linear-gradient(120deg, #f8f8f8 0%, #f4e7e7 100%);
        font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        min-height: 100vh;
        margin: 0;
      }
      .roles-main-container {
        max-width: 900px;
        margin: 40px auto 0 auto;
        padding: 0 18px 40px 18px;
      }
      .roles-content {
        background: #fff;
        border-radius: 22px;
        box-shadow: 0 4px 24px rgba(191,49,49,0.07);
        padding: 36px 28px 32px 28px;
        margin-top: 18px;
      }
      .roles-title {
        color: #BF3131;
        font-weight: 800;
        text-align: center;
        margin-bottom: 28px;
        letter-spacing: 1.2px;
        font-size: 2rem;
      }
      .roles-add-btn {
        background: #BF3131;
        color: #fff;
        font-weight: 700;
        border-radius: 10px;
        padding: 10px 32px;
        font-size: 1.1rem;
        border: none;
        transition: background 0.2s;
        margin-bottom: 18px;
      }
      .roles-add-btn:hover {
        background: #a52525;
      }
      .roles-card {
        background: #fafafa;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(191,49,49,0.04);
        padding: 18px 10px 10px 10px;
        margin-top: 10px;
      }
      .roles-table {
        width: 100%;
        border-collapse: collapse;
        text-align: center;
        background: transparent;
      }
      .roles-table th, .roles-table td {
        padding: 13px 10px;
        border-bottom: 1px solid #e5e5e5;
        font-size: 1.08rem;
      }
      .roles-table th {
        background: #f3f3f3;
        color: #BF3131;
        font-weight: 700;
        border-top: none;
      }
      .roles-table tr:last-child td {
        border-bottom: none;
      }
      .roles-edit-btn {
        font-weight: 700;
        background: #ffc107;
        color: #fff;
        border: none;
        border-radius: 7px;
        margin-left: 7px;
        transition: background 0.2s;
      }
      .roles-edit-btn:hover {
        background: #e0a800;
      }
      .roles-delete-btn {
        font-weight: 700;
        background: #dc3545;
        color: #fff;
        border: none;
        border-radius: 7px;
        transition: background 0.2s;
      }
      .roles-delete-btn:hover {
        background: #a71d2a;
      }
      .roles-alert {
        font-size: 1.1rem;
        font-weight: 700;
        text-align: center;
        border-radius: 10px;
        margin-bottom: 18px;
      }
      .back-btn {
        display: inline-block;
        margin: 32px 0 0 0;
        margin-right: 18px;
        background: #fff;
        color: #BF3131;
        border: 2px solid #BF3131;
        border-radius: 10px;
        padding: 10px 28px 10px 18px;
        font-size: 1.1rem;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        transition: background 0.2s, color 0.2s, border 0.2s;
        position: relative;
      }
      .back-btn:hover {
        background: #BF3131;
        color: #fff;
        border-color: #BF3131;
      }
      @media (max-width: 700px) {
        .roles-main-container {
          padding: 0 2vw;
        }
        .roles-content {
          padding: 18px 4vw 18px 4vw;
        }
        .roles-title {
          font-size: 1.3rem;
        }
        .roles-table th, .roles-table td {
          font-size: 0.98rem;
          padding: 8px 2px;
        }
      }
    </style>
</head>
<body>
<div class="roles-main-container">
  <a href="sidebar.php" class="back-btn">
    <span style="font-size:1.3rem;vertical-align:middle;margin-left:8px;">&#8592;</span> العودة للرئيسية
  </a>
  <div class="roles-content">
    <h3 class="roles-title">إدارة صلاحيات المشرفين</h3>
    <?php if (isset($_SESSION['success'])): ?>
      <div class="alert alert-success alert-dismissible fade show roles-alert">
        <?= $_SESSION['success'] ?>
        <button class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <button class="btn roles-add-btn mb-3" data-bs-toggle="modal" data-bs-target="#addModal">+ إضافة مشرف</button>
    <div class="roles-card">
      <table class="roles-table">
        <thead>
          <tr>
            <th>الاسم</th>
            <th>البريد الإلكتروني</th>
            <th>الهاتف</th>
            <th>الإجراءات</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($admins as $admin): ?>
            <tr>
              <td><?= htmlspecialchars($admin['name']) ?></td>
              <td><?= htmlspecialchars($admin['email']) ?></td>
              <td><?= htmlspecialchars($admin['phone']) ?></td>
              <td>
                <button class="btn btn-sm btn-warning roles-edit-btn" data-bs-toggle="modal" data-bs-target="#edit<?= $admin['id'] ?>">تعديل</button>
                <button class="btn btn-sm btn-danger roles-delete-btn" data-bs-toggle="modal" data-bs-target="#delete<?= $admin['id'] ?>">حذف</button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- جميع مودالات التعديل والحذف خارج الجدول -->
<?php foreach ($admins as $admin): ?>
    <!-- تعديل -->
    <div class="modal fade" id="edit<?= $admin['id'] ?>" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" class="modal-content">
                <div class="modal-header bg-warning">
                  <h5 class="modal-title">تعديل مشرف</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $admin['id'] ?>">
                    <div class="mb-2">
                        <label>الاسم</label>
                        <input type="text" name="name" value="<?= $admin['name'] ?>" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label>البريد الإلكتروني</label>
                        <input type="email" name="email" value="<?= $admin['email'] ?>" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label>الهاتف</label>
                        <input type="text" name="phone" value="<?= $admin['phone'] ?>" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="edit_admin" class="btn btn-warning">حفظ التعديل</button>
                </div>
            </form>
        </div>
    </div>

    <!-- حذف -->
    <div class="modal fade" id="delete<?= $admin['id'] ?>" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">تأكيد الحذف</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <p>هل أنت متأكد من حذف المشرف <strong><?= $admin['name'] ?></strong>؟</p>
                    <input type="hidden" name="id" value="<?= $admin['id'] ?>">
                </div>
                <div class="modal-footer">
                    <button type="submit" name="delete_admin" class="btn btn-danger">نعم، حذف</button>
                </div>
            </form>
        </div>
    </div>
<?php endforeach; ?>

<!-- إضافة مشرف -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">إضافة مشرف</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label>الاسم</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>الهاتف</label>
                    <input type="text" name="phone" class="form-control" required>
                    </div>
                <div class="mb-2">
                    <label>كلمة المرور</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="add_admin" class="btn btn-primary">إضافة</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>