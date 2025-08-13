<?php

class  works {

    private $id;
    private $media_type	;
    private $img;
    private $video;
    private $uploaded_at;
    private $photographer_id;
    private $con;

    function __construct($id, $media_type,$img,$video,$uploaded_at, $photographer_id ,$con) {
     
        $this->id = $id;
        $this->media_type = $media_type;
        $this->img =$img ;
        $this->video =$video ;
        $this->uploaded_at=$uploaded_at	 ;
        $this->photographer_id= $photographer_id;
        $this->con = $con;
    }

function upload_video() //دالة رفع فيديو  //tested
{
    $video=$_FILES['video']['name'];
   move_uploaded_file($_FILES['video']['tmp_name'], "video/" . $video);
    return $video;
}
function upload_img() // دالة رفع الصور //tested
{
      $img=$_FILES['img']['name'];
      move_uploaded_file($_FILES['img']['tmp_name'], "img/" . $img);
      return $img;
}
 function insert_works() // دالة  اضافة رفع الاعمال  //tested
{
    $video = $this->upload_video();
    $img = $this->upload_img();
    // تحويل التاريخ إلى تنسيق MySQL الصحيح
    $now = new DateTime();
    $mysqlDate = $now->format('Y-m-d H:i:s');
    $this->con->query("INSERT INTO works (media_type,img,video,uploaded_at, photographer_id) VALUES ('$this->media_type','$img','$video', '$mysqlDate','$this->photographer_id')");
    echo '<div id="popup-message" style="
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;">
        <div style="
            background: #fff;
            padding: 30px 40px;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
            text-align: center;
            font-size: 1.3rem;
            color: #333;
            min-width: 300px;
            font-family: Tahoma, Arial, sans-serif;">
            <span style="font-size:2.2rem;color:#4CAF50;display:block;margin-bottom:10px;">✔</span>
            تمت عملية الإضافة بنجاح
        </div>
    </div>';
    echo '<script>
        setTimeout(function(){
            var popup = document.getElementById("popup-message");
            if(popup) popup.style.display = "none";
        }, 2500);
    </script>';
    return $this->con->insert_id;
}
public static function get_works_data($id, $con) // عرض العمل //tested
{
        $tmp = $con->query("SELECT * FROM works WHERE id='$id'");
        if ($tmp && $tmp->num_rows > 0) {
            return $tmp->fetch_assoc();
        } else {
            return false;
        }
}
 public static function fetchWorks($con, $date = '') // دالة البحث عن الأعمال حسب التاريخ    //tested
{ 
    $sql = "
        SELECT w.id, w.media_type, w.img, w.video, w.uploaded_at,
               p.name AS photographer_name, p.id AS photographer_id
        FROM works w
        JOIN photographers p ON w.photographer_id = p.id
    ";
    if ($date !== '') {
        $sql .= " WHERE DATE(w.uploaded_at) = ? ";
    }
    $sql .= " ORDER BY w.uploaded_at DESC";
    $stmt = $con->prepare($sql);
    if ($date !== '') {
        $stmt->bind_param("s", $date);
    }
    $stmt->execute();
    $res = $stmt->get_result();
    $data = $res->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $data;
}
 public static function delete_work($work_id, $con) // دالة حذف العمل //tested
{
    // جلب بيانات العمل لمعرفة نوعه ومساره
    $stmt = $con->prepare("SELECT media_type, img, video FROM works WHERE id=?");
    $stmt->bind_param("i", $work_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        // حذف الملف من السيرفر
        if ($row['media_type'] == 'صورة' && !empty($row['img'])) {
            @unlink(__DIR__ . '/../img/' . $row['img']);
        } elseif ($row['media_type'] == 'فيديو' && !empty($row['video'])) {
            @unlink(__DIR__ . '/../video/' . $row['video']);
        }
        // حذف من قاعدة البيانات
        $del = $con->prepare("DELETE FROM works WHERE id=?");
        $del->bind_param("i", $work_id);
        $del->execute();
    }
}
}
     ?>