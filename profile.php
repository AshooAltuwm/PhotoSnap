 <?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include('classes/code.php');

if (isset($_POST['act'])) {
    switch ($_POST['act']) {
        case "insert_photographer":
            $obj = new Photographers(
                "",
                "", // ← لا حاجة لتمرير صورة هنا
                $_POST['name'],
                $_POST['email'],
                $_POST['bio'],
                $_POST['specialty'],
                $con
            );

       $new_id = $obj->insert_photographer();
    $_SESSION['photographer_id'] = $new_id;
    $_SESSION['success_message'] = "تم إنشاء ملفك بنجاح!";
    header("Location: show_profile.php?id=$new_id");
    exit;
}}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>اضافة الملف الشخصي - المصور</title>
  <link rel="stylesheet" href="../css/bootstrap.css">
  <style>
    body {
      font-family: 'Cairo', sans-serif;
      background: linear-gradient(to bottom, #ffffff, #f2f2f2);
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 420px;
      margin: 60px auto;
      background-color: #fff;
      border-radius: 18px;
      padding: 30px 25px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
    }
    .header {
      text-align: center;
      font-size: 24px;
      font-weight: bold;
      margin-bottom: 30px;
      color: #BF3131;
    }
    .profile-img {
      text-align: center;
      margin-bottom: 25px;
    }
    .image-wrapper {
      width: 130px;
      height: 130px;
      border-radius: 50%;
      border: 3px solid #BF3131;
      background-color: #eee;
      position: relative;
      margin: 0 auto;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .placeholder-text {
      color: #777;
      font-size: 14px;
      text-align: center;
      font-weight: 500;
    }
    .image-wrapper img {
      width: 130px;
      height: 130px;
      object-fit: cover;
      border-radius: 50%;
      position: absolute;
      top: 0;
      left: 0;
      display: none;
    }
    .profile-img button {
      margin-top: 10px;
      background: linear-gradient(to right, #BF3131, #9e2828);
      color: white;
      border: none;
      padding: 8px 16px;
      border-radius: 20px;
      cursor: pointer;
      font-size: 14px;
      transition: background 0.3s ease;
    }
    .profile-img button:hover {
      background: linear-gradient(to right, #a82626, #7e1e1e);
    }
    label {
      display: block;
      margin-top: 15px;
      margin-bottom: 6px;
      color: #333;
      font-weight: 500;
    }
    input, textarea {
      width: 100%;
      padding: 12px;
      border-radius: 10px;
      border: 1px solid #ccc;
      font-size: 15px;
      transition: border-color 0.3s, box-shadow 0.2s;
      box-sizing: border-box;
    }
    input:focus, textarea:focus {
      outline: none;
      border-color: #BF3131;
      box-shadow: 0 0 6px rgba(191, 49, 49, 0.2);
    }
    #upload { display: none; }
    .multi-select { position: relative; }
    .select-box {
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 10px;
      cursor: pointer;
      background-color: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .select-box::after {
      content: "▾";
      font-size: 16px;
      color: #555;
    }
    .options {
      position: absolute;
      top: 100%;
      right: 0;
      left: 0;
      background: #fff;
      border: 1px solid #ccc;
      border-top: none;
      border-radius: 0 0 10px 10px;
      max-height: 200px;
      overflow-y: auto;
      display: none;
      z-index: 10;
    }
    .option {
      padding: 10px 14px;
      cursor: pointer;
      transition: 0.2s;
      border-bottom: 1px solid #eee;
    }
    .option:last-child { border-bottom: none; }
    .option:hover { background-color: #f2f2f2; }
    .option.selected {
      background-color: #BF3131;
      color: white;
      border-radius: 6px;
      margin: 4px;
    }
    .save-button {
      display: block;
      width: 100%;
      margin-top: 25px;
      padding: 12px;
      background: linear-gradient(to right, #BF3131, #9e2828);
      color: white;
      font-size: 16px;
      font-weight: bold;
      border: none;
      border-radius: 14px;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    .save-button:hover {
      background: linear-gradient(to right, #a82626, #7e1e1e);
    }
    .custom-toast {
      position: fixed;
      top: 30px;
      left: 50%;
      transform: translateX(-50%);
      min-width: 300px;
      background: #4CAF50;
      color: #fff;
      padding: 18px 30px;
      border-radius: 12px;
      font-size: 1.1rem;
      box-shadow: 0 4px 16px #0002;
      z-index: 9999;
      text-align: center;
      animation: fadeIn 0.5s;
    }
    @keyframes fadeIn {
      from { opacity: 0; top: 0;}
      to { opacity: 1; top: 30px;}
    }
  </style>
</head>
<body>
   <?php if (isset($_SESSION['success_message'])): ?>
    <div class="custom-toast" id="successToast"><?= $_SESSION['success_message'] ?></div>
    <script>
      setTimeout(function() {
        var toast = document.getElementById('successToast');
        if (toast) toast.style.display = 'none';
      }, 3500);
    </script>
    <?php unset($_SESSION['success_message']); ?>
  <?php endif; ?>
  <div class="container">
    <div class="header">اضافة الملف الشخصي للمصور</div>
    <form action=" " method="POST" enctype="multipart/form-data">

         <label >  صورة المصور </label>
         <input type="file" name="photo"  >
      
       <label > ادخل اسمك</label>
      <input type="text"  name="name" >

      <label >رابط حسابك الشخصي</label>
      <input type="text"  name="email" placeholder="مثال: instagram.com/username">

      <label >السيرة الذاتية</label>
      <textarea  name="bio" maxlength="150" rows="3" placeholder="اكتب نبذة مختصرة عنك (150 حرف كحد أقصى)"></textarea>

      <label for="specialty">اختر مجال تصويرك</label>
      <div class="multi-select" id="multiSelect">
        <div class="select-box" onclick="toggleOptions()" id="selectedValues">اختر...</div>
        <div class="options" id="optionsList">
          <div class="option" data-value="زفاف">زفاف</div>
          <div class="option" data-value="أعياد ميلاد">أعياد ميلاد</div>
          <div class="option" data-value="تخرج">تخرج</div>
          <div class="option" data-value="فعاليات">فعاليات</div>
          <div class="option" data-value="طعام">طعام</div>
          <div class="option" data-value="أزياء">أزياء</div>
        </div>
      </div>
      <input type="hidden" name="specialty" id="fields">

      <input type="hidden" name="act" value="insert_photographer">
 
      <button class="save-button" type="submit">حفظ الملف</button>
    </form>
  </div>

   <script>
  const placeholderText = document.getElementById('placeholder-text');

  const optionsList = document.getElementById("optionsList");
  const options = optionsList.querySelectorAll(".option");
  const selectedValuesBox = document.getElementById("selectedValues");
  const hiddenFieldsInput = document.getElementById("fields");

  function toggleOptions() {
    optionsList.style.display = optionsList.style.display === "block" ? "none" : "block";
  }

  function updateSelectedValues() {
    const selected = document.querySelectorAll(".option.selected");
    const values = Array.from(selected).map(opt => opt.dataset.value);
    if (values.length > 0) {
      selectedValuesBox.textContent = values.join("، ");
    } else {
      selectedValuesBox.textContent = "اختر...";
    }
    hiddenFieldsInput.value = values.join(",");
  }

  options.forEach(option => {
    option.addEventListener("click", () => {
      option.classList.toggle("selected");
      updateSelectedValues();
    });
  });

  // لإغلاق الخيارات إذا ضغط المستخدم خارج المربع
  document.addEventListener("click", function(event) {
    if (!event.target.closest("#multiSelect")) {
      optionsList.style.display = "none";
    }
  });
</script>
</body>
</html>