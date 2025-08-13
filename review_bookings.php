 <!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>مراجعة الحجوزات</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<style>
  body {
    background: linear-gradient(135deg, #f0f4f8, #d9e2ec);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #333;
    min-height: 100vh;
  }
  .container {
    margin-top: 40px;
    background: #fff;
    padding: 30px 40px;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
  }
  h1 {
    color: #2c3e50;
    margin-bottom: 30px;
    font-weight: 700;
    letter-spacing: 1.2px;
    text-align: center;
  }
  table {
    width: 100%;
  }
  thead tr {
    background-color: #a8d0db; /* أخضر مائل للأزرق هادي */
  }
  thead tr th {
    color: #1b262c;
    font-weight: 600;
    text-align: center;
    padding: 12px 15px;
  }
  tbody tr td {
    text-align: center;
    padding: 12px 10px;
    border-bottom: 1px solid #ddd;
  }
  tbody tr:nth-child(even) {
    background-color: #f6f9fc;
  }
  .btn-view {
    background-color: #427aa1;
    color: white;
    border-radius: 8px;
    padding: 6px 14px;
    font-weight: 600;
    border: none;
    transition: background-color 0.3s ease;
  }
  .btn-view:hover {
    background-color: #335d73;
  }
</style>
</head>
<body>
<div class="container">
  <h1>مراجعة الحجوزات</h1>
  <table class="table table-hover">
    <thead>
      <tr>
        <th>رقم الحجز</th>
        <th>اسم العميل</th>
        <th>رقم الهاتف</th>
        <th>تاريخ الحجز</th>
        <th>الباقة</th>
        <th>الحالة</th>
        <th>الإجراءات</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>12345</td>
        <td>محمد علي</td>
        <td>0551234567</td>
        <td>2025-06-01</td>
        <td>باقة ذهبية</td>
        <td>مؤكد</td>
        <td><button class="btn-view">عرض التفاصيل</button></td>
      </tr>
      <tr>
        <td>12346</td>
        <td>سارة يوسف</td>
        <td>0507654321</td>
        <td>2025-06-05</td>
        <td>باقة فضية</td>
        <td>بانتظار التأكيد</td>
        <td><button class="btn-view">عرض التفاصيل</button></td>
      </tr>
      <!-- أضف بيانات أخرى هنا -->
    </tbody>
  </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>