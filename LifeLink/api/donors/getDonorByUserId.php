<?php

header("Content-Type: application/json");

include("../db.php");

$user_id = $_GET["user_id"];

$sql = "

SELECT
    donors.*,
    hospitals.name AS hospital_name,
    hospitals.city AS hospital_city

FROM donors

LEFT JOIN hospitals
ON donors.hospital_id = hospitals.id

WHERE donors.user_id = ?

LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $user_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$donor = mysqli_fetch_assoc($result);

echo json_encode($donor);
?>