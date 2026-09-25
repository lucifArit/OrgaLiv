<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json");

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "lifelink_db"
);


// =====================================
// DATABASE FAILED
// =====================================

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
// CHECK DONOR ID
// =====================================

if (!isset($data['donor_id'])) {

    echo json_encode([
        "success" => false,
        "message" => "Donor ID missing"
    ]);

    exit;
}


$donor_id = (int)$data['donor_id'];


// =====================================
// GET DONOR DATA
// =====================================

$donorQuery = "SELECT * FROM donors WHERE id='$donor_id'";

$donorResult = mysqli_query(
    $conn,
    $donorQuery
);


if (!$donorResult || mysqli_num_rows($donorResult) == 0) {

    echo json_encode([
        "success" => false,
        "message" => "Donor not found"
    ]);

    exit;
}


$donor = mysqli_fetch_assoc($donorResult);


// =====================================
// PREVENT DUPLICATE REQUEST
// =====================================

if (
    $donor['verification_status'] == 'organ_donation_requested'
) {

    echo json_encode([
        "success" => false,
        "message" => "Donation already requested"
    ]);

    exit;
}


// =====================================
// GET DONATION INFORMATION
// =====================================

$hospital_id = $donor['hospital_id'];
$user_id     = $donor['user_id'];
$organ_type  = $donor['organs'];


// =====================================
// UPDATE DONOR STATUS
// =====================================

$updateQuery = "
    UPDATE donors
    SET verification_status='organ_donation_requested'
    WHERE id='$donor_id'
";


$updateResult = mysqli_query(
    $conn,
    $updateQuery
);


if (!$updateResult) {

    echo json_encode([
        "success" => false,
        "message" => "Failed to update donor status"
    ]);

    exit;
}


// =====================================
// 1. HOSPITAL EMERGENCY NOTIFICATION
// =====================================

$hospitalMessage =
    "🚨 Emergency Donation Alert\n\n" .
    "Organ: " . $organ_type . "\n\n" .
    $donor['name'] .
    " family confirmed organ donation. Prepare medical extraction team for " .
    $organ_type .
    " donation.";


$hospitalNotificationQuery = "
    INSERT INTO notifications (
        hospital_id,
        donor_id,
        organ_type,
        message,
        status
    )
    VALUES (
        '$hospital_id',
        '$donor_id',
        '$organ_type',
        '" . mysqli_real_escape_string($conn, $hospitalMessage) . "',
        'unread'
    )
";


$hospitalNotificationResult = mysqli_query(
    $conn,
    $hospitalNotificationQuery
);


// =====================================
// 2. FIRST USER/FAMILY NOTIFICATION
// =====================================

$userMessage =
    "🚨 Donation Confirmation Received\n\n" .
    "Your family's organ donation confirmation has been received " .
    "by the hospital/authorized medical team.\n\n" .
    "Please remain available and wait for further instructions. " .
    "The medical authorities will coordinate the next steps and " .
    "contact you as soon as further action is required.\n\n" .
    "Please do not leave or make any arrangements until you receive " .
    "the next instruction.";


$userNotificationQuery = "
    INSERT INTO notifications (
        user_id,
        donor_id,
        organ_type,
        message,
        status
    )
    VALUES (
        '$user_id',
        '$donor_id',
        '$organ_type',
        '" . mysqli_real_escape_string($conn, $userMessage) . "',
        'unread'
    )
";


$userNotificationResult = mysqli_query(
    $conn,
    $userNotificationQuery
);


// =====================================
// FINAL RESPONSE
// =====================================

if (
    $hospitalNotificationResult &&
    $userNotificationResult
) {

    echo json_encode([

        "success" => true,
        "message" => "Donation confirmed and notifications sent successfully"

    ]);

} else {

    echo json_encode([

        "success" => false,
        "message" => mysqli_error($conn)

    ]);
}

?>
