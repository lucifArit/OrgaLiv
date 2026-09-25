<?php

header("Content-Type: application/json");

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "lifelink_db"
);


// DATABASE FAILED

if(!$conn){

    echo json_encode([
        "success" => false
    ]);

    exit;
}


// GET HOSPITAL ID

$hospital_id = $_POST['hospital_id'];


// UPDATE STATUS

$query = "UPDATE notifications

SET status='read'

WHERE hospital_id='$hospital_id'
AND status='unread'";


$result = mysqli_query(
    $conn,
    $query
);


// RESPONSE

echo json_encode([
    "success" => true
]);

?>