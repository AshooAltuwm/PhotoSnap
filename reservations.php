 <!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>طلبات الحجز</title>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Cairo', sans-serif;
      background-color: #fff;
      margin: 0;
      padding: 20px;
    }

    h1 {
      color: #BF3131;
      text-align: center;
      margin-bottom: 30px;
    }

    .reservation-container {
      display: flex;
      flex-direction: column;
      gap: 20px;
      max-width: 900px;
      margin: auto;
    }

    .reservation-card {
      background-color: #f9f9f9;
      border: 1px solid #ddd;
      border-right: 5px solid #BF3131;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.06);
      transition: transform 0.3s ease;
    }

    .reservation-card:hover {
      transform: scale(1.02);
    }

    .reservation-details {
      margin-bottom: 15px;
    }

    .reservation-details strong {
      color: #BF3131;
      display: inline-block;
      width: 140px;
    }

    .note {
      font-style: italic;
      color: #555;
    }

    .actions {
      display: flex;
      gap: 15px;
    }

    .btn {
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .btn-accept {
      background-color: #D6E7C8;
      color: #2d572c;
    }

    .btn-accept:hover {
      background-color: #c0dab1;
    }

    .btn-reject {
      background-color: #f8d7da;
      color: #842029;
    }

    .btn-reject:hover {
      background-color: #f1bfc4;
    }
  </style>
</head>
<body>

  <h1>طلبات الحجز الجديدة</h1>

  <div class="reservation-container">

    <!-- كرت حجز -->
    <div class="reservation-card">
      <div class="reservation-details"><strong>اسم المستخدم:</strong> سارة أحمد</div>
      <div class="reservation-details"><strong>رقم الهاتف:</strong> 0912345678</div>

      <div class="reservation-details">
        <strong>نوع الباقة:</strong> باقة الزفاف   2500 د.ل    3 فيديو    20 صورة
      </div>

      <div class="reservation-details"><strong>موعد التصوير:</strong> 2025-06-10</div>
      <div class="reservation-details"><strong>الوقت:</strong> 4:00 مساءً</div>
      <div class="reservation-details"><strong>مكان الجلسة:</strong> كورنيش طرابلس - مقابل فندق المهاري</div>
      <div class="reservation-details"><strong>ملاحظة:</strong> <span class="note">الرجاء التصوير قبل الغروب</span></div>

      <div class="actions">
        <button class="btn btn-accept">تأكيد الحجز</button>
        <button class="btn btn-reject">رفض الحجز</button>
      </div>
    </div>

    <!-- تكرار الكرت حسب الحجوزات -->
    
  </div>

</body>
</html>