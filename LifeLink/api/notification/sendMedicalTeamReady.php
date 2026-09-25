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

if (!$conn) {
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed"
    ]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (
    !isset($data['donor_id']) ||
    !isset($data['hospital_id']) ||
    !isset($data['arrival_date']) ||
    !isset($data['arrival_time'])
) {
    echo json_encode([
        "success" => false,
        "message" => "Donor, hospital, date and time are required"
    ]);
    exit;
}

$donor_id = (int)$data['donor_id'];
$hospital_id = (int)$data['hospital_id'];
$arrival_date = trim($data['arrival_date']);
$arrival_time = trim($data['arrival_time']);

// Validate the date and time before changing anything.
$dateObject = DateTime::createFromFormat('Y-m-d', $arrival_date);
$timeObject = DateTime::createFromFormat('H:i', $arrival_time);

if (
    !$dateObject ||
    $dateObject->format('Y-m-d') !== $arrival_date ||
    !$timeObject ||
    $timeObject->format('H:i') !== $arrival_time
) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid arrival date or time"
    ]);
    exit;
}

// Get the donor and make sure this hospital owns the case.
$stmt = mysqli_prepare(
    $conn,
    "SELECT id, user_id, hospital_id, name, organs, verification_status
     FROM donors
     WHERE id = ?
     LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "i", $donor_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$donor = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$donor) {
    echo json_encode([
        "success" => false,
        "message" => "Donor not found"
    ]);
    exit;
}

if ((int)$donor['hospital_id'] !== $hospital_id) {
    echo json_encode([
        "success" => false,
        "message" => "This donor case belongs to another hospital"
    ]);
    exit;
}

if (empty($donor['user_id'])) {
    echo json_encode([
        "success" => false,
        "message" => "This donor is not linked to a user account"
    ]);
    exit;
}

if ($donor['verification_status'] !== 'organ_donation_requested') {
    echo json_encode([
        "success" => false,
        "message" => "This donation case is not ready for the medical-team-ready notification"
    ]);
    exit;
}

// Convert stored organ JSON such as ["Kidney"] into a clean message value.
$organDisplay = $donor['organs'];
$decodedOrgans = json_decode($donor['organs'], true);

if (is_array($decodedOrgans)) {
    $organDisplay = implode(', ', $decodedOrgans);
}

$displayDate = $dateObject->format('d F Y');
$displayTime = $timeObject->format('h:i A');

// This wording is fixed. Only donor-specific details and arrival date/time change.
$message =
    "🚨 URGENT MEDICAL TEAM READY\n\n" .
    "Donation Case: " . $donor['name'] . " family\n\n" .
    "Organ(s): " . $organDisplay . "\n\n" .
    "The required medical team and facilities are now ready for the organ donation procedure.\n\n" .
    "Required Arrival Date: " . $displayDate . "\n\n" .
    "Required Arrival Time: " . $displayTime . "\n\n" .
    "⚠️ URGENT: Please come to the hospital as soon as possible and follow the instructions provided by the authorized medical team.\n\n" .
    "Please remain available and cooperate with the medical team for the next steps.\n\n" .
    "This is an emergency donation case. Please treat this notification as urgent.";


mysqli_begin_transaction($conn);

try {

    // Mark the case as OT/medical-team ready.
    $updateStmt = mysqli_prepare(
        $conn,
        "UPDATE donors
SET
    verification_status = 'ot_ready',
    is_seen = 0
WHERE id = ?
  AND hospital_id = ?
  AND verification_status = 'organ_donation_requested'"
    );

    mysqli_stmt_bind_param($updateStmt, "ii", $donor_id, $hospital_id);
    mysqli_stmt_execute($updateStmt);

    if (mysqli_stmt_affected_rows($updateStmt) !== 1) {
        mysqli_stmt_close($updateStmt);
        throw new Exception("Donation case status could not be updated");
    }

    mysqli_stmt_close($updateStmt);

    // Send the fixed emergency message to the linked family/user.
    $insertStmt = mysqli_prepare(
        $conn,
        "INSERT INTO notifications
            (hospital_id, donor_id, user_id, organ_type, message, status, type)
         VALUES (?, ?, ?, ?, ?, 'unread', 'emergency')"
    );

    $user_id = (int)$donor['user_id'];

    mysqli_stmt_bind_param(
        $insertStmt,
        "iiiss",
        $hospital_id,
        $donor_id,
        $user_id,
        $organDisplay,
        $message
    );

    if (!mysqli_stmt_execute($insertStmt)) {
        mysqli_stmt_close($insertStmt);
        throw new Exception("Failed to create family notification");
    }

    mysqli_stmt_close($insertStmt);

    mysqli_commit($conn);

    echo json_encode([
        "success" => true,
        "message" => "Medical team ready notification sent successfully"
    ]);

} catch (Exception $e) {

    mysqli_rollback($conn);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}

mysqli_close($conn);

?>
