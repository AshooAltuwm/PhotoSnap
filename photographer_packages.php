 <?php
session_start();
include('classes/code.php');
if (!isset($_GET['photographer_id'])) {
    die("لم يتم تحديد المصور.");
}
$photographer_id = intval($_GET['photographer_id']);

// جلب بيانات المصور
$stmt = $con->prepare("SELECT * FROM photographers WHERE id = ?");
$stmt->bind_param("i", $photographer_id);
$stmt->execute();
$result = $stmt->get_result();
$photographer = $result->fetch_assoc();

// جلب الباقات
$packages = packages::get_packages_data($photographer_id, $con);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <title>باقات المصور</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        /* نفس التنسيقات السابقة بدون تعديل */
        body {
            font-family: 'Cairo', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #fbeee6 100%);
            color: #222;
            min-height: 100vh;
        }
        h2 {
            font-weight: 900;
            font-size: 36px;
            color: #BF3131;
            margin-bottom: 35px;
        }
        .back-btn {
            margin: 25px 0 10px 0;
            font-weight: bold;
            font-size: 18px;
            border-radius: 12px;
            padding: 8px 24px;
            background: #fff;
            color: #BF3131;
            border: 2px solid #BF3131;
        }
        .back-btn:hover {
            background: #BF3131;
            color: #fff;
        }
        .card {
            border: none;
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 8px 32px #D6E7C8, 0 1.5px 6px #eee;
            transition: transform 0.3s;
        }
        .card:hover {
            transform: translateY(-8px) scale(1.035);
            box-shadow: 0 16px 40px #D6E7C8;
        }
        .card-title {
            color: #BF3131;
            font-weight: 800;
            font-size: 26px;
        }
        .card-text {
            font-size: 18px;
            color: #444;
        }
        .icon-box {
            font-size: 38px;
            background: linear-gradient(135deg, #D6E7C8 60%, #fff 100%);
            color: #BF3131;
            padding: 14px 20px;
            border-radius: 50%;
            margin-bottom: 22px;
        }
        .row.justify-content-center {
            gap: 0 18px;
        }
        .btn-book {
            font-size: 20px;
            padding: 10px 30px;
            border-radius: 10px;
        }
    </style>
    <script>
        function handleBookingRedirect() {
            const isLoggedIn = <?= json_encode(isset($_SESSION['user_id'])) ?>;
            const photographerId = <?= intval($photographer_id) ?>;

            if (!isLoggedIn) {
                window.location.href = "login.php";
            } else {
                window.location.href = "book_now.php?photographer_id=" + photographerId;
            }
        }
    </script>
</head>
<body>

<div class="container py-4">
    <a href="Photographers_file.php?id=<?= $photographer_id ?>" class="btn back-btn">
        ⬅️ عودة لملف المصور
    </a>

    <h2 class="text-center">
        <span class="icon-box">📸</span> باقات <?= htmlspecialchars($photographer['name'] ?? '') ?>
    </h2>

    <?php if (count($packages) == 0): ?>
        <div class="alert alert-warning text-center">لا توجد باقات متاحة لهذا المصور حالياً.</div>
    <?php else: ?>
        <div class="row justify-content-center">
            <?php foreach ($packages as $package): ?>
                <div class="col-md-4 mb-4 d-flex align-items-stretch">
                    <div class="card h-100 text-center p-3">
                        <div class="card-body">
                            <h5 class="card-title">🎁 <?= htmlspecialchars($package['title']) ?></h5>
                            <p class="card-text"><strong>💰 السعر:</strong> <?= htmlspecialchars($package['price']) ?> د.ل</p>
                            <p class="card-text"><strong>🖼 عدد الصور:</strong> <?= htmlspecialchars($package['photos_count']) ?></p>
                            <p class="card-text"><strong>🎬 عدد الفيديوهات:</strong> <?= htmlspecialchars($package['videos_count']) ?></p>
                            <p class="card-text"><strong>🗓️ تاريخ الإضافة:</strong> <?= isset($package['created_at']) ? date('Y-m-d H:i', strtotime($package['created_at'])) : '-' ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- زر واحد فقط للحجز -->
        <div class="text-center mt-5">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="login.php?photographer_id=<?= $photographer_id ?>" class="btn btn-success btn-book">احجز الآن</a>
            <?php else: ?>
                <a href="book_now.php" class="btn btn-success btn-book">احجز الآن</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
   <footer class="modern-footer">
  <div class="modern-footer-content">
    <div class="footer-logo-side">
      <img src="../images/photosnap.jpg" alt="شعار الموقع" class="footer-main-logo" />
      <div>
        <span class="footer-main-title">PhotoSnap</span>
        <p class="footer-main-desc">
          نوثق لحظاتك بأجمل صورة.<br>
          إبداع واحترافية في التصوير الفوتوغرافي والفيديو.
        </p>
      </div>
    </div>
   <div class="footer-links-side">
  <h4>تواصل معنا</h4>
  <ul>
    <li>
      <i class="bi bi-envelope-fill"></i>
      <a href="mailto:almajory.mie@gmail.com">almajory.mie@gmail.com</a>
    </li>
    <li>
      <i class="bi bi-telephone-fill"></i>
      <a href="tel:0931211150">0931211150</a>
    </li>
    <li>
      <i class="bi bi-facebook"></i>
      <a href="https://www.facebook.com/share/14EYiR9zZr4/" target="_blank">فيسبوك</a>
    </li>
  </ul>
  
</div>
  </div>
  <div class="modern-footer-bottom">
    جميع الحقوق محفوظة © 2025  
  </div>
  <style>
    .modern-footer {
      background: linear-gradient(120deg, #e1f0da 60%, #d6e7c8 100%);
      color: #222;
      border-top-left-radius: 30px;
      border-top-right-radius: 30px;
      box-shadow: 0 -4px 18px rgba(0,0,0,0.08);
      margin-top: 50px;
      padding: 0;
      overflow: hidden;
    }
    .modern-footer-content {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 40px;
      max-width: 1100px;
      margin: 0 auto;
      padding: 40px 30px 20px 30px;
      flex-wrap: wrap;
    }
    .footer-logo-side {
      display: flex;
      align-items: center;
      gap: 22px;
      flex: 1 1 350px;
      min-width: 260px;
    }
    .footer-main-logo {
      width: 80px;
      height: 80px;
      border-radius: 18px;
      border: 3px solid #BF3131;
      box-shadow: 0 4px 18px rgba(191,49,49,0.10);
      background: #fff;
      object-fit: cover;
      transition: transform 0.3s;
    }
    .footer-main-logo:hover {
      transform: scale(1.07) rotate(-3deg);
    }
    .footer-main-title {
      font-size: 2.2rem;
      color: #BF3131;
      font-weight: bold;
      letter-spacing: 1px;
      display: block;
      margin-bottom: 7px;
    }
    .footer-main-desc {
      font-size: 1.1rem;
      color: #444;
      line-height: 1.7;
      margin: 0;
    }
    .footer-links-side {
      flex: 1 1 220px;
      min-width: 220px;
      text-align: right;
    }
    .footer-links-side h4 {
      font-size: 1.18rem;
      color: #333;
      margin-bottom: 12px;
      font-weight: bold;
      letter-spacing: 0.5px;
    }
    .footer-links-side ul {
      list-style: none;
      padding: 0;
      margin: 0 0 10px 0;
    }
    .footer-links-side li {
      font-size: 1rem;
      margin-bottom: 8px;
      display: flex;
      align-items: center;
      gap: 7px;
      color: #444;
    }
    .footer-links-side i {
      color: #BF3131;
      font-size: 1.2rem;
    }
    .footer-links-side a {
      color: #BF3131;
      text-decoration: none;
      transition: color 0.2s;
    }
    .footer-links-side a:hover {
      color: #8c1f1f;
      text-decoration: underline;
    }
    .footer-social-icons {
      margin-top: 12px;
      display: flex;
      gap: 16px;
      justify-content: flex-end;
    }
    .footer-social-icons a {
      color: #BF3131;
      font-size: 1.7rem;
      transition: color 0.2s, transform 0.2s;
    }
    .footer-social-icons a:hover {
      color: #8c1f1f;
      transform: scale(1.15);
    }
    .modern-footer-bottom {
      text-align: center;
      background: #d6e7c8;
      color: #555;
      font-size: 1.08rem;
      letter-spacing: 0.5px;
      padding: 18px 0 8px 0;
      border-top: 1px solid #c3d8b3;
      margin-top: 18px;
    }
    @media (max-width: 800px) {
      .modern-footer-content {
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 25px;
        padding: 30px 10px 10px 10px;
      }
      .footer-links-side {
        text-align: center;
      }
      .footer-logo-side {
        justify-content: center;
      }
      .footer-social-icons {
        justify-content: center;
      }
    }
  </style>
</footer>
</body>
</html>
