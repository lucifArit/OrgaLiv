<?php

// =========================================
// SHOW ERRORS
// =========================================

ini_set('display_errors', 1);
error_reporting(E_ALL);


// =========================================
// JSON RESPONSE
// =========================================

header("Content-Type: application/json");


// =========================================
// DATABASE CONNECTION
// =========================================

include("../db.php");


// =========================================
// GET JSON DATA
// =========================================

$data = json_decode(
    file_get_contents("php://input"),
    true
);


// =========================================
// FALLBACK FOR FORM DATA
// =========================================

if (!is_array($data)) {

    $data = $_POST;

}


// =========================================
// VALIDATE ORGAN ID
// =========================================

if (
    !is_array($data) ||
    !isset($data['id'])
) {

    echo json_encode([
        "success" => false,
        "message" => "Organ ID is required",
        "received" => $data
    ]);

    exit;
}


$id = (int)$data['id'];


// =========================================
// BUILD DYNAMIC UPDATE
// =========================================
// Only the fields actually sent by the
// frontend get updated. This supports both:
//   DB.updateOrgan(id, { status: 'available' })
//   DB.updateOrgan(id, { type, blood_group, donor_age, details, viability, status })
// =========================================

$allowedFields = [
    "type",
    "blood_group",
    "donor_age",
    "details",
    "viability",
    "status"
];

$setParts = [];

foreach ($allowedFields as $field) {

    if (isset($data[$field])) {

        $safeValue = mysqli_real_escape_string(
            $conn,
            $data[$field]
        );

        $setParts[] = "$field='$safeValue'";
    }
}


// =========================================
// NOTHING TO UPDATE
// =========================================

if (empty($setParts)) {

    echo json_encode([
        "success" => false,
        "message" => "No fields provided to update"
    ]);

    exit;
}


// =========================================
// UPDATE QUERY
// =========================================

$sql = "
    UPDATE organs
    SET " . implode(", ", $setParts) . "
    WHERE id='$id'
";


$result = mysqli_query(
    $conn,
    $sql
);


// =========================================
// RESPONSE
// =========================================

if (!$result) {

    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);

    exit;
}


echo json_encode([
    "success" => true,
    "message" => "Organ updated successfully"
]);

?>
