 <?php
class Users {
    private $id;
    private $name;
    private $email;
    private $phone;
    private $password;
    private $role;
    private $con; 

    function __construct($id, $name, $email, $phone, $password, $role, $con) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
        $this->password = $password;
        $this->role = $role;
        $this->con = $con;
    }

function insert_user() //اضافة مستخدم جديد  //tested
{
    $hashed_password = password_hash($this->password, PASSWORD_DEFAULT);
    $stmt = $this->con->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $this->name, $this->email, $this->phone, $hashed_password, $this->role);
    if ($stmt->execute()) {
        return $this->role; // 1=مصور, 2=مستخدم
    } else {
        return false;
    }
}
 
 public function login() //دالة تسجيل الدخول للمستخدم //tested
{
    if (empty($this->email) || empty($this->password)) {
        die("البريد أو كلمة المرور فارغة");
    }

    $stmt = $this->con->prepare("SELECT * FROM users WHERE email = ?");
    if ($stmt === false) {
        die("Prepare failed: " . $this->con->error);
    }
    $stmt->bind_param("s", $this->email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $record = $result->fetch_assoc();
        if (password_verify($this->password, $record['password'])) {
            $_SESSION['id'] = $record['id'];
            $_SESSION['name'] = $record['name'];
            $_SESSION['email'] = $record['email'];
            $_SESSION['phone'] = $record['phone'];
            $_SESSION['role'] = $record['role'];
            // هذا السطر مهم جداً
            if (intval($record['role']) === 1) {
                $_SESSION['photographer_id'] = $record['id'];
            }
            return $record['role'];
        } else {
            return false;
        }
    }
    return false;
}

public static function addUser($con, $name, $email, $phone, $password) // دالة لإضافة مستخدم جديد //tested
{
        $role = 2; // Default role, change as needed
        $stmt = $con->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt->bind_param("ssssi", $name, $email, $phone, $hashed, $role);
        $stmt->execute();
        $stmt->close();
}
   
public static function getAllUsers($con) // دالة لجلب جميع المستخدمين //tested
{
        $result = $con->query("SELECT id, name, email, phone, role FROM users ORDER BY id ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
}
   
public static function getUserById($con, $id) // دالة لجلب مستخدم حسب ID //tested
{
        $stmt = $con->prepare("SELECT id, name, email, phone ,role FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $user = $res->fetch_assoc();
        $stmt->close();
        return $user;
}

public static function edit_user($con, $id, $name, $email, $phone, $role = null) // دالة لتعديل بيانات مستخدم //tested
{
    if ($role === null) {
        // تعديل بدون role
        $stmt = $con->prepare("UPDATE users SET name=?, email=?, phone=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $email, $phone, $id);
    } else {
        // تعديل مع role
        $stmt = $con->prepare("UPDATE users SET name=?, email=?, phone=?, role=? WHERE id=?");
        $stmt->bind_param("sssii", $name, $email, $phone, $role, $id);
    }
    $stmt->execute();
    $stmt->close();
}
  
public static function deleteUser($con, $id) // دالة لحذف مستخدم //tested
{
        $stmt = $con->prepare("DELETE FROM users WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
}

public static function updateBasicInfo($con, $id, $name, $email, $password = null)
{
    if (!empty($password)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $con->prepare("UPDATE users SET name=?, email=?, password=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $email, $hashed, $id);
    } else {
        $stmt = $con->prepare("UPDATE users SET name=?, email=? WHERE id=?");
        $stmt->bind_param("ssi", $name, $email, $id);
    }

    $stmt->execute();
    $stmt->close();
}
public static function searchPhotographersByName($name, $con)  // دالة للبحث عن المصورين حسب الاسم //tested 
{ 
    $stmt = $con->prepare("SELECT * FROM photographers WHERE name LIKE ? AND is_active = 1");
    $search = "%" . $name . "%";
    $stmt->bind_param("s", $search);
    $stmt->execute();
    $result = $stmt->get_result();
    $photographers = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $photographers;
}
}

?>