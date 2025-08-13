<?php

class  packages {

    private $id;
    private $title;
    private $price;
    private $photos_count;
    private $videos_count;
    private $photographer_id;
    private $con;
    private $created_at;
    function __construct($id, $title, $price, $photos_count, $videos_count, $photographer_id ,$con, $created_at = null) {
     
        $this->id = $id;
        $this->title = $title;
        $this->price = $price;
        $this->photos_count = $photos_count;
        $this->videos_count = $videos_count;
        $this->photographer_id = $photographer_id;
        $this->con = $con;
        $this->created_at = $created_at;
    }
function insert_packages() // دالة إضافة باقات  //tested
{ 
        $created_at = date('Y-m-d H:i:s');
        $this->con->query("INSERT INTO packages (title, price,photos_count, videos_count, photographer_id, created_at)
         VALUES ('$this->title','$this->price','$this->photos_count','$this->videos_count','$this->photographer_id', '$created_at')");

} 
public static function get_packages_data($photographer_id, $con) //دالة عرض بيانات المصورين   //tested
{
    $stmt = $con->prepare("SELECT * FROM packages WHERE photographer_id = ? ORDER BY id DESC");
    $stmt->bind_param("i", $photographer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);

}
public static function delete_package($id, $con) //tested   دالة حذف باقة 
{
    $stmt = $con->prepare("DELETE FROM packages WHERE id = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
public static function update_package($id, $title, $price, $photos_count, $videos_count, $con) //tested دالة تعديل الباقة 
{
    $stmt = $con->prepare("UPDATE packages SET title = ?, price = ?, photos_count = ?, videos_count = ? WHERE id = ?");
    $stmt->bind_param("sdiii", $title, $price, $photos_count, $videos_count, $id);
    return $stmt->execute();
}
public static function search_packages_by_date($date, $con)//tested دالة البحث عن الباقات حسب التاريخ
{
    $query = "SELECT p.id, p.title, p.price, p.photos_count, p.videos_count, ph.name AS name, p.created_at
              FROM packages p
              JOIN photographers ph ON p.photographer_id = ph.id
              WHERE DATE(p.created_at) = ?
              ORDER BY p.created_at DESC";
    $stmt = $con->prepare($query);
    $stmt->bind_param("s", $date);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}
 
}
     ?>


