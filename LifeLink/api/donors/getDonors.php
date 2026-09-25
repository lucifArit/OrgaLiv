<?php

header("Content-Type: application/json");

include("../db.php");

$sql = "
SELECT
    donors.*,
    hospitals.name AS hospital_name
FROM donors
LEFT JOIN hospitals
ON donors.hospital_id = hospitals.id
";

$result = mysqli_query($conn, $sql);

if (!$result) {
    echo json_encode([
        "success" => false,
        "message" => "Failed to fetch donors",
        "donors" => []
    ]);
    exit;
}

$donors = [];

while ($row = mysqli_fetch_assoc($result)) {
    $donors[] = $row;
}

echo json_encode([
    "success" => true,
    "donors" => $donors
]);

?>
