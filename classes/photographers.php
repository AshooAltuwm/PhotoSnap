  <?php
class Photographers {
 private $id;
 private $photo;
 private $name;
 private $email;
 private $bio;
 private $specialty;
 private $con;

 function __construct($id, $photo, $name, $email, $bio, $specialty, $con) {
$this->id = $id;
$this->photo = $photo;
$this->name = $name;
$this->email = $email;
$this->bio = $bio;
$this->specialty = $specialty;
$this->con = $con;
  }

 
function upload_img()  // رفع صورة المصور  //tested
{
  $photo = $_FILES['photo']['name'];
  move_uploaded_file($_FILES['photo']['tmp_name'], "img/" . $photo);
 return $photo;
}
function insert_photographer() // إدخال بيانات المصور  //tested
{
  $photo = $this->upload_img();
  $this->con->query("INSERT INTO photographers (photo, name, email, bio, specialty)
  VALUES ('$photo', '$this->name', '$this->email', '$this->bio', '$this->specialty')");
     return $this->con->insert_id;
}
//دالة تحديث بيانات المصور  //tested
public static function update_photographer($id, $name, $email, $bio, $specialty, $photo, $con)  
{
        // إذا لم يتم رفع صورة جديدة، لا تحدث حقل الصورة
        if ($photo) {
            $stmt = $con->prepare("UPDATE photographers SET name=?, email=?, bio=?, specialty=?, photo=? WHERE id=?");
            $stmt->bind_param("sssssi", $name, $email, $bio, $specialty, $photo, $id);
        } else {
            $stmt = $con->prepare("UPDATE photographers SET name=?, email=?, bio=?, specialty=? WHERE id=?");
            $stmt->bind_param("ssssi", $name, $email, $bio, $specialty, $id);
        }
        return $stmt->execute();
}
public static function get_Photographers_data($id, $con) //دالة عرض بيانات المصورين   //tested
{
        $tmp = $con->query("SELECT * FROM photographers WHERE id='$id'");
        if ($tmp && $tmp->num_rows > 0) {
            return $tmp->fetch_assoc();
        } else {
            return false;
        }
}

 
}
?>