
<?php

header("Content-Type: application/json");

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "lifelink_db"
);


// =========================================
// CONNECTION CHECK
// =========================================

if(!$conn){

    echo json_encode([
        "success" => false,
        "message" => "Database connection failed"
    ]);

    exit;
}


// =========================================
// USER ID CHECK
// =========================================

if(!isset($_GET['user_id'])){

    echo json_encode([
        "success" => false,
        "message" => "User ID missing"
    ]);

    exit;
}


$user_id = $_GET['user_id'];


// =========================================
// GET USER NOTIFICATIONS
// =========================================

$query = "

SELECT *

FROM notifications

WHERE user_id='$user_id'

ORDER BY id DESC

";


$result = mysqli_query(
    $conn,
    $query
);


if(!$result){

    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);

    exit;
}


// =========================================
// STORE DATA
// =========================================

$notifications = [];

while($row = mysqli_fetch_assoc($result)){

    $notifications[] = $row;
}


// =========================================
// RESPONSE
// =========================================

echo json_encode([

    "success" => true,

    "notifications" => $notifications

]);

?>
