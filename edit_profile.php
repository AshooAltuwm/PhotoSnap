  <?php


include('classes/code.php');

session_start();

if (!isset($_SESSION['photographer_id'])) {
    die("⚠️ يجب تسجيل الدخول أولاً.");
}

$con = $con ?? null;

// جلب بيانات المصور
$id = $_GET['photographer_id'] ?? $_SESSION['photographer_id'];
$data = Photographers::get_Photographers_data($id, $con);

// قائمة التخصصات المتاحة
$specialties_list = ['زفاف', 'أعياد ميلاد', 'تخرج', 'فعاليات', 'طعام', 'أزياء'];

// عند إرسال الفورم
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $bio = $_POST['bio'] ?? '';
    $specialty = isset($_POST['specialty']) ? implode(',', $_POST['specialty']) : '';
    $photo = $data['photo'];

    // معالجة رفع صورة جديدة إذا تم رفعها
    if (isset($_FILES['photo']) && $_FILES['photo']['tmp_name']) {
        $imgName = time() . '_' . $_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'], "img/$imgName");
        $photo = $imgName;
    }

    $updated = Photographers::update_photographer($id, $name, $email, $bio, $specialty, $photo, $con);
    if ($updated) {
        $success = true;
    } else {
        $error = "حدث خطأ أثناء التحديث!";
    }
}

// تجهيز التخصصات المختارة
$selected_specialties = isset($data['specialty']) ? explode(',', $data['specialty']) : [];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <title>تعديل الملف الشخصي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Cairo', sans-serif; background: #fff; color: #333; padding: 20px; }
        .form-section { max-width: 500px; margin: 40px auto; background: #fff7f7; border-radius: 15px; padding: 30px; box-shadow: 0 2px 8px #eee; }
        .profile-img { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid #BF3131; display: block; margin: 0 auto 15px; }
        .btn-custom { background-color: #BF3131; color: white; border-radius: 10px; margin: 5px 0; padding: 8px 16px; }
        .btn-custom:hover { background-color: #a62828; }
        /* Multi-select styles */
        .multi-select { position: relative; width: 100%; }
        .select-box {
            background: #fff;
            border: 1.5px solid #BF3131;
            border-radius: 8px;
            padding: 10px 12px;
            cursor: pointer;
            min-height: 44px;
            transition: border 0.2s;
        }
        .select-box:after {
            content: "▼";
            float: left;
            margin-right: 8px;
            color: #BF3131;
        }
        .options {
            display: none;
            position: absolute;
            width: 100%;
            background: #fff;
            border: 1.5px solid #BF3131;
            border-radius: 0 0 8px 8px;
            z-index: 10;
            max-height: 220px;
            overflow-y: auto;
            box-shadow: 0 2px 8px #eee;
        }
        .option {
            padding: 10px 12px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .option.selected, .option:hover {
            background: #ffdddd;
            color: #BF3131;
        }
        .selected-badge {
            display: inline-block;
            background: #ffdddd;
            color: #BF3131;
            border-radius: 8px;
            padding: 2px 8px;
            margin: 2px 2px 2px 0;
            font-size: 15px;
        }
    </style>
</head>
<body>
    <div class="form-section">
        <h2 class="text-center mb-4">تعديل الملف الشخصي</h2>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <!-- Modal -->
            <div class="modal fade show" id="successModal" tabindex="-1" aria-modal="true" role="dialog" style="display:block; background:rgba(0,0,0,0.3);">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius:18px;">
                  <div class="modal-header" style="border-bottom:none; justify-content:center; background:#BF3131; border-radius:18px 18px 0 0;">
                    <h4 class="modal-title text-white fw-bold" style="font-size:2rem;">تم التعديل</h4>
                  </div>
                  <div class="modal-body text-center" style="padding:28px 18px 10px 18px;">
                    <p style="font-size:1.1rem; color:#BF3131; margin-bottom:30px;">تم تعديل البيانات الشخصية بنجاح.</p>
                    <button type="button" class="btn btn-custom" style="display:block; margin:0 auto; font-size:1rem; padding:4px 22px; min-width:90px; border-radius:8px;" onclick="redirectToProfile()">موافق</button>
                  </div>
                </div>
              </div>
            </div>
            <script>
              function redirectToProfile() {
                window.location.href = "show_profile.php?id=<?= $id ?>";
              }
            </script>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <img src="img/<?= htmlspecialchars($data['photo']) ?>" alt="الصورة الشخصية" class="profile-img">
            <div class="mb-3">
                <label class="form-label">  ادخل اسمك </label>
                <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($data['name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">  رابط حسابك الشخصي </label>
                <input type="text" class="form-control" name="email" value="<?= htmlspecialchars($data['email']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">   السيرة الذاتية</label>
                <textarea class="form-control"  name="bio" rows="3"><?= htmlspecialchars($data['bio']) ?></textarea>
            </div>
            <div class="mb-3">
                <label for="specialty" class="form-label">اختر مجال تصويرك</label>
                <div class="multi-select" id="multiSelect">
                    <div class="select-box" onclick="toggleOptions()" id="selectedValues">
                        <!-- سيتم تعبئة القيم المختارة هنا -->
                        اختر...
                    </div>
                    <div class="options" id="optionsList">
                        <?php foreach ($specialties_list as $sp): ?>
                            <div class="option<?= in_array($sp, $selected_specialties) ? ' selected' : '' ?>" data-value="<?= $sp ?>"><?= $sp ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <!-- الحقول المخفية لإرسال التخصصات -->
                <div id="hiddenSpecialties"></div>
                <small class="text-muted">يمكنك اختيار أكثر من مجال</small>
            </div>
            <div class="mb-3">
                <label class="form-label">تغيير الصورة الشخصية</label>
                <input type="file" class="form-control" name="photo" accept="image/*">
            </div>
            <button type="submit" class="btn btn-custom w-100">حفظ التعديلات</button>
            <a href="show_profile.php?id=<?= $id ?>" class="btn btn-secondary w-100 mt-2">رجوع</a>
        </form>
    </div>
    <script>
        // بيانات التخصصات المختارة من PHP
        let selectedSpecialties = <?= json_encode($selected_specialties) ?>;
        const specialtiesList = <?= json_encode($specialties_list) ?>;

        // تحديث عرض القيم المختارة
        function updateSelectedDisplay() {
            const selectedValues = document.getElementById('selectedValues');
            selectedValues.innerHTML = '';
            if (selectedSpecialties.length === 0) {
                selectedValues.textContent = 'اختر...';
            } else {
                selectedSpecialties.forEach(val => {
                    const badge = document.createElement('span');
                    badge.className = 'selected-badge';
                    badge.textContent = val;
                    selectedValues.appendChild(badge);
                });
            }
        }

        // تحديث الحقول المخفية لإرسالها مع الفورم
        function updateHiddenInputs() {
            const hiddenDiv = document.getElementById('hiddenSpecialties');
            hiddenDiv.innerHTML = '';
            selectedSpecialties.forEach(val => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'specialty[]';
                input.value = val;
                hiddenDiv.appendChild(input);
            });
        }

        // إظهار/إخفاء القائمة
        function toggleOptions() {
            document.getElementById('optionsList').style.display =
                document.getElementById('optionsList').style.display === 'block' ? 'none' : 'block';
        }

        // إغلاق القائمة عند الضغط خارجها
        document.addEventListener('click', function(e) {
            const multiSelect = document.getElementById('multiSelect');
            if (!multiSelect.contains(e.target)) {
                document.getElementById('optionsList').style.display = 'none';
            }
        });

        // عند الضغط على خيار
        document.querySelectorAll('.option').forEach(option => {
            option.addEventListener('click', function(e) {
                const value = this.getAttribute('data-value');
                if (selectedSpecialties.includes(value)) {
                    selectedSpecialties = selectedSpecialties.filter(v => v !== value);
                    this.classList.remove('selected');
                } else {
                    selectedSpecialties.push(value);
                    this.classList.add('selected');
                }
                updateSelectedDisplay();
                updateHiddenInputs();
                e.stopPropagation();
            });
        });

        // عند تحميل الصفحة
        updateSelectedDisplay();
        updateHiddenInputs();
    </script>
</body>
</html>