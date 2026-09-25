<?php

header("Content-Type: application/json");

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "lifelink_db"
);

if (!$conn) {
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed"
    ]);
    exit;
}


// =====================================
// GET JSON DATA
// =====================================

$data = json_decode(
    file_get_contents("php://input"),
    true
);


// =====================================
// CHECK REQUIRED DATA
// =====================================

if (
    !isset($data['organ_id']) ||
    !isset($data['organ_condition']) ||
    !isset($data['viability_hours']) ||
    !isset($data['assessment_notes'])
) {
    echo json_encode([
        "success" => false,
        "message" => "Assessment data is incomplete"
    ]);
    exit;
}


// =====================================
// VARIABLES
// =====================================

$organ_id = (int)$data['organ_id'];

$organ_condition =
    trim($data['organ_condition']);

$viability_hours =
    (int)$data['viability_hours'];

$assessment_notes =
    trim($data['assessment_notes']);


// =====================================
// VALIDATION
// =====================================

if ($organ_id <= 0) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid organ ID"
    ]);
    exit;
}

if ($organ_condition === '') {
    echo json_encode([
        "success" => false,
        "message" => "Please select organ condition"
    ]);
    exit;
}

if ($viability_hours <= 0) {
    echo json_encode([
        "success" => false,
        "message" =>
            "Please enter a valid viability period"
    ]);
    exit;
}

if ($assessment_notes === '') {
    echo json_encode([
        "success" => false,
        "message" =>
            "Please enter assessment notes"
    ]);
    exit;
}


// =====================================
// ESCAPE DATA
// =====================================

$safeCondition =
    mysqli_real_escape_string(
        $conn,
        $organ_condition
    );

$safeNotes =
    mysqli_real_escape_string(
        $conn,
        $assessment_notes
    );


// =====================================
// UPDATE ORGAN
// =====================================

$sql = "
    UPDATE organs
    SET
        organ_condition = '$safeCondition',
        viability_hours = '$viability_hours',
        assessment_notes = '$safeNotes',
        status = 'available'
    WHERE id = '$organ_id'
    LIMIT 1
";


$result = mysqli_query(
    $conn,
    $sql
);


// =====================================
// RESPONSE
// =====================================

if (!$result) {

    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);

    exit;
}


echo json_encode([
    "success" => true,
    "message" =>
        "Organ assessment saved successfully"
]);

?>