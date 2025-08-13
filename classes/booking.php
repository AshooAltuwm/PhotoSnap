 <?php
class  bookings {
 
    private $id;
    private $user_name;
    private $phone_number;
    private $booking_date;
    private $booking_time;
    private $location;
    private $additional_note;
    private $user_id;
    private $package_id;
    private $status;
    private $con;
    function __construct($id, $user_name, $phone_number, $booking_date, $booking_time, $location ,$additional_note,$user_id,$package_id, $status,$con) {
     
        $this->id = $id;
        $this->user_name = $user_name;
        $this->phone_number = $phone_number;
        $this->booking_date = $booking_date;
        $this->booking_time = $booking_time;
        $this->location = $location;
        $this->additional_note = $additional_note;
        $this->user_id = $user_id;
        $this->package_id = $package_id;
         $this->status = $status;
        $this->con = $con;
    }
 

function insert_booking() // دالة إضافة حجز  //tested
{
        // التحقق من صحة البيانات قبل الإدراج
        if (!empty($this->user_name) && !empty($this->phone_number) && !empty($this->booking_date) && !empty($this->booking_time) && !empty($this->location)) {
        $query = "INSERT INTO bookings (user_name, phone_number, booking_date, booking_time, location, additional_note, user_id, package_id, status) 
                  VALUES ('$this->user_name', '$this->phone_number', '$this->booking_date', '$this->booking_time', '$this->location', '$this->additional_note', '$this->user_id', '$this->package_id', '$this->status')";
        
        $stmt = $this->con->prepare($query);
        if ($stmt && $stmt->execute()) {
            return "success";
        }
        return "لم يتم حجز الطلب";
    } 
    else {
        return "يجب ملء جميع الحقول المطلوبة لإتمام عملية الحجز.";
    }
}

public static function get_Photographer_Packages($con, $photographer_id) //دالة لجلب باقات المصورين//tested
{
    $stmt = $con->prepare("SELECT id, title, price, photos_count, videos_count, created_at FROM packages WHERE photographer_id = ?");
    $stmt->bind_param("i", $photographer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $packages = [];
    while ($row = $result->fetch_assoc()) {
        $packages[] = $row;
    }
    return $packages;
}

public static function update_booking_status($con, $booking_id, $status)  // دالة لتحديث حالة الحجز //tested
{
    $stmt = $con->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $booking_id);
    return $stmt->execute();
}

public static function get_booking_status($con, $booking_id) // دالة لجلب حالة الحجز//tested
{
    $stmt = $con->prepare("SELECT status FROM bookings WHERE id = ?");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        return $row['status'];
    }
    return null;
}

function delete_booking()  // حذف حجز مباشر //tested
{
    $stmt = $this->con->prepare("DELETE FROM bookings WHERE id = ?");
    $stmt->bind_param("i", $this->id);
    $stmt->execute();
}

public function getAllWithPhotographer() //دالة لجلب جميع الحجوزات مع اسم المصور //tested
{
    $sql = "SELECT b.id, b.phone_number, b.booking_date, b.booking_time, b.location, b.additional_note, b.status,
                   p.name AS photographer_name, b.booking_date, b.booking_time
            FROM bookings b
            LEFT JOIN packages p ON b.package_id = p.id
            ORDER BY b.booking_date DESC, b.booking_time DESC";
    $result = $this->con->query($sql);
    $bookings = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $bookings[] = $row;
        }
    }
    return $bookings;
}
    // دالة للبحث عن الحجوزات حسب التاريخ
public static function search_booking_by_date($con, $date)
{
        $stmt = $con->prepare("
            SELECT 
                b.id, b.user_name, b.phone_number, b.booking_date, b.booking_time,
                b.location, b.additional_note, b.status,
                pk.title AS package_title, pk.price, pk.photos_count, pk.videos_count,
                ph.name AS photographer_name
            FROM bookings b
            JOIN packages pk ON b.package_id = pk.id
            JOIN photographers ph ON pk.photographer_id = ph.id
            WHERE DATE(b.booking_date) = ?
            ORDER BY b.booking_time ASC
        ");
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $result = $stmt->get_result();
        $bookings = [];
        while ($row = $result->fetch_assoc()) {
            $bookings[] = $row;
        }
        $stmt->close();
        return $bookings;
}
        // دالة لجلب جميع الحجوزات
public static function get_all_bookings($con)
{
        $stmt = $con->prepare("
            SELECT 
                b.id, b.user_name, b.phone_number, b.booking_date, b.booking_time,
                b.location, b.additional_note, b.status,
                pk.title AS package_title, pk.price, pk.photos_count, pk.videos_count,
                ph.name AS photographer_name
            FROM bookings b
            LEFT JOIN packages pk ON b.package_id = pk.id
            LEFT JOIN photographers ph ON pk.photographer_id = ph.id
            ORDER BY b.booking_date ASC, b.booking_time ASC
        ");
        $stmt->execute();
        $result = $stmt->get_result();
        $bookings = [];
        while ($row = $result->fetch_assoc()) {
            $bookings[] = $row;
        }
        return $bookings;
}
 
}
?>