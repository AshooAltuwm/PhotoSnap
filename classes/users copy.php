 <?php
class Users {
    
    private $id;
    private $name;
    private $email;
    private $phone;
    private $password;
    private $role;
    private $con; 
    function __construct($id, $name, $email, $phone, $password, $role,$con) {
     
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
        $this->password = $password;
        $this->role = $role;
        $this->con = $con;
    }

  function insert_user() // دالة إضافة مستخدمين  //tested
{

      
        $this->con->query("INSERT INTO users (name,email,phone,password, role) VALUES ('$this->name','$this->email','$this->phone','$this->password','$this->role')");
        //return "تمت عملية الإضافة بنجاح";
        //echo $this->con-error;
        if ($this->con->error) {
        echo "حدث خطأ: " . $this->con->error;
    } else {
        // بعد إنشاء الحساب، نعمل Redirect حسب الدور:
        if ($this->role == 1) {
            header("Location: ../php/profile.php"); // صفحة المصور
            exit();
        } elseif ($this->role == 2) {
            header("Location: ../php/index.php"); // صفحة العميل
            exit();
        } else {
            // إذا دور غير معروف، يمكن ترجع للصفحة الرئيسية أو تسجيل الدخول
            header("Location: ../login.php");
            exit();
        }
    }
}

function login() // دالة تسجيل الدخول  //tested
{
        $tmp = $this->con->query("SELECT * FROM users WHERE email = '$this->email' AND password ='$this->password'");
         if($tmp->num_rows>0)
        {
            $record= $tmp->fetch_assoc();
            $_SESSION['id']=$record['id'];
            $_SESSION['name']=$record['name'];
            $_SESSION['email'] = $record['email'];
            $_SESSION['phone'] = $record['phone'];
             $_SESSION['password'] = $record['password'];
              $_SESSION['role'] = $record['role'];
            if ($record['role'] ==2 ) {
                ?>
                <div class="login-container">
                  <div class="login-message">
                    <svg class="checkmark" viewBox="0 0 52 52">
                      <circle cx="26" cy="26" r="25" fill="none" stroke="#4CAF50" stroke-width="3" />
                      <path fill="none" stroke="#4CAF50" stroke-width="3.5" d="M14.1 27.2l7.1 7.2 16.7-16.8" />
                    </svg>
                    تم تسجيل الدخول بنجاح سيتم توجيهك بعد ثواني  للصفحة الرئيسية, <?php echo $_SESSION['name']; ?>
                  </div>
                </div>
                <?php
                  header("refresh:2;url=index.php");
                
                }
                else {
                ?>
                <div class="login-container">
                  <div class="login-message">
                    <svg class="checkmark" viewBox="0 0 52 52">
                      <circle cx="26" cy="26" r="25" fill="none" stroke="#4CAF50" stroke-width="3" />
                      <path fill="none" stroke="#4CAF50" stroke-width="3.5" d="M14.1 27.2l7.1 7.2 16.7-16.8" />
                    </svg>
                    تم تسجيل الدخول بنجاح سيتم توجيهك بعد ثواني لوحة تحكم الخاصة بك, <?php echo $_SESSION['name']; ?>
                  </div>
                </div>
                <?php
                  switch ($record['role']) {
                    case '1':
                      header("refresh:2;url=show_profile.php");
                      break;
                      case '3':
                      header("refresh:2;url=sidebar.php");
                      break;
                  }
                }
        }
        else
        {
           ?>
            <div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
  <div class="login-container bg-white shadow p-5 rounded-3">
    <div class="text-center">
      <i class="bi bi-exclamation-circle-fill text-danger fs-1 mb-3"></i>
      <h3 class="mb-3 text-danger">بيانات خاطئة</h3>
      <p class="text-muted">البريد الإلكتروني او كلمة المرور خطأ الرجاء إعادة المحاولة</p>
    </div>
  </div>
   </div>
 <?php
 header("refresh:2;url=login.php");
   }
}
 

}
?>