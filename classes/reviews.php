 <?php
class reviews {
    private $id;
    private $rating;
    private $comment;
    private $created_at;
    private $user_id;
    private $photographer_id;
    private $con;

    function __construct($id, $rating, $comment, $created_at, $user_id, $photographer_id, $con) {
        $this->id = $id;
        $this->rating = $rating;
        $this->comment = $comment;
        $this->created_at = $created_at;
        $this->user_id = $user_id;
        $this->photographer_id = $photographer_id;
        $this->con = $con;
    }

function insert_reviews()  // دالة إضافة تقييم //tested
{
        $stmt = $this->con->prepare("INSERT INTO reviews (rating, comment, created_at, user_id, photographer_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssii", $this->rating, $this->comment, $this->created_at, $this->user_id, $this->photographer_id);
        return $stmt->execute();
}

function deletereviews($id)   // دالة حذف تقييم //tested
{
        $stmt = $this->con->prepare("DELETE FROM reviews WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
}
    
public static function delete_review($id, $con) // دالة حذف التقييم من المشرف
{
    $stmt = $con->prepare("DELETE FROM reviews WHERE id=?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
     
 function update_reviews($id, $rating, $comment, $created_at) // دالة تعديل تقييم //tested
{
        $stmt = $this->con->prepare("UPDATE reviews SET rating = ?, comment = ?, created_at = ? WHERE id = ?");
        $stmt->bind_param("sssi", $rating, $comment, $created_at, $id);
        return $stmt->execute();
}
 
function get_reviews_by_photographer() // جلب كل التقييمات لمصور //tested
{
        $stmt = $this->con->prepare("SELECT * FROM reviews WHERE photographer_id = ? ORDER BY created_at DESC");
        $stmt->bind_param("i", $this->photographer_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $reviews = [];
        while ($row = $result->fetch_assoc()) {
            $reviews[] = $row;
        }
        return $reviews;
}

function get_user_review()  // جلب تقييم مستخدم معين لمصور //tested
{
        $stmt = $this->con->prepare("SELECT * FROM reviews WHERE photographer_id = ? AND user_id = ? LIMIT 1");
        $stmt->bind_param("ii", $this->photographer_id, $this->user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0 ? $result->fetch_assoc() : null;
}
function get_reviews_by_photographer_with_user() // جلب كل التقييمات لمصور مع اسم المستخدم
{
    $stmt = $this->con->prepare("SELECT r.*, u.name as client_name FROM reviews r LEFT JOIN users u ON r.user_id = u.id WHERE r.photographer_id = ? ORDER BY r.created_at DESC");
    $stmt->bind_param("i", $this->photographer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $reviews = [];
    while ($row = $result->fetch_assoc()) {
        $reviews[] = $row;
    }
    return $reviews;
}   
public static function get_reviews_by_client($con, $client_name = null) //  جلب التقييمات حسب اسم العميل أو جميع التقييمات
{
        if ($client_name) {
            $client = "%" . $client_name . "%";
            $stmt = $con->prepare("
                SELECT reviews.id AS review_id, photographers.name AS photographer_name, 
                       users.name AS client_name, reviews.comment, reviews.rating, reviews.created_at
                FROM reviews 
                JOIN photographers ON reviews.photographer_id = photographers.id
                JOIN users ON reviews.user_id = users.id
                WHERE users.name LIKE ?
                ORDER BY reviews.created_at DESC
            ");
            $stmt->bind_param("s", $client);
        } else {
            $stmt = $con->prepare("
                SELECT reviews.id AS review_id, photographers.name AS photographer_name, 
                       users.name AS client_name, reviews.comment, reviews.rating, reviews.created_at
                FROM reviews 
                JOIN photographers ON reviews.photographer_id = photographers.id
                JOIN users ON reviews.user_id = users.id
                ORDER BY reviews.created_at DESC
            ");
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $reviews = [];
        while ($row = $result->fetch_assoc()) {
            $reviews[] = $row;
        }
        $stmt->close();
        return $reviews;
}
public function get_reviews_client_name($client_name) // جلب التقييمات لمصور مع اسم العميل 
{
    $sql = "SELECT r.*, u.name AS client_name
            FROM reviews r
            LEFT JOIN users u ON r.user_id = u.id
            WHERE r.photographer_id = ? AND u.name LIKE ?
            ORDER BY r.created_at DESC";
    $stmt = $this->con->prepare($sql);
    if (!$stmt) {
        die("خطأ في SQL: " . $this->con->error);
    }
    $like_name = '%' . $client_name . '%';
    $stmt->bind_param("is", $this->photographer_id, $like_name);
    $stmt->execute();
    $result = $stmt->get_result();
    $reviews = [];
    while ($row = $result->fetch_assoc()) {
        $reviews[] = $row;
    }
    return $reviews;
}
}
?>