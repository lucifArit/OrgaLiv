<?php

header("Content-Type: application/json");

include("../db.php");


// SQL

$sql = "

SELECT *

FROM appointments

ORDER BY id DESC

";


$result =
    mysqli_query($conn, $sql);


$appointments = [];


while(

    $row =
    mysqli_fetch_assoc($result)

){

    $appointments[] = $row;
}


// RESPONSE

echo json_encode([

    "success" => true,

    "appointments" => $appointments

]);

?>