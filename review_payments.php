 <!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>مراجعة المدفوعات</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to bottom, #ffffff, #f5f5f5);
      font-family: 'Tajawal', sans-serif;
    }

    .header-bar {
      background-color: #BF3131;
      padding: 15px 20px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .header-bar h1 {
      margin: 0;
      font-size: 24px;
      font-weight: bold;
    }

    .table th {
      background-color: #BF3131;
      color: white;
    }

    .btn-transfer {
      background-color: #198754;
      color: white;
    }

    .status-icon {
      font-size: 18px;
    }

    .container {
      margin-top: 30px;
    }

    @media (max-width: 576px) {
      .header-bar h1 {
        font-size: 18px;
      }

      .table {
        font-size: 14px;
      }
    }
  </style>
</head>
<body>

<div class="header-bar">
  <h1>مراجعة المدفوعات</h1>
</div>

<div class="container">
  <div class="table-responsive">
    <table class="table table-bordered align-middle text-center">
      <thead>
        <tr>
          <th>رقم</th>
          <th>العميل</th>
          <th>المصور</th>
          <th>المبلغ المدفوع</th>
          <th>التسليم</th>
          <th>التحويل</th>
          <th>ربح المنصة</th>
          <th>إجراء</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>1</td>
          <td>ليلى عبد الله</td>
          <td>علي المسماري</td>
          <td>600  دينار</td>
          <td><i class="bi bi-check-circle-fill text-success status-icon"></i> تم</td>
          <td><i class="bi bi-clock-history text-warning status-icon"></i> بانتظار</td>
          <td>60  دينار</td>
          <td>
            <button class="btn btn-transfer btn-sm">تحويل المبلغ</button>
          </td>
        </tr>
        <tr>
          <td>2</td>
          <td>منى الشريف</td>
          <td>خالد الزروق</td>
          <td>750 دينار</td>
          <td><i class="bi bi-x-circle-fill text-danger status-icon"></i> لم يتم</td>
          <td><i class="bi bi-slash-circle text-secondary status-icon"></i> مرفوض</td>
          <td>75  دينار</td>
          <td>
            <button class="btn btn-secondary btn-sm" disabled>بانتظار التسليم</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>