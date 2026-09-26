<?php

header("Content-Type: application/json");


// =====================================
// DATABASE CONNECTION
// =====================================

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

$rawInput = file_get_contents("php://input");

$data = json_decode(
    $rawInput,
    true
);


// =====================================
// FALLBACK FOR FORM DATA
// =====================================

if (!is_array($data)) {

    $data = $_POST;

}


// =====================================
// CHECK DATA
// =====================================

if (
    !is_array($data) ||
    !isset($data['id']) ||
    !isset($data['status'])
) {

    echo json_encode([
        "success" => false,
        "message" => "Invalid data",
        "received" => $data
    ]);

    exit;
}


// =====================================
// VARIABLES
// =====================================

$id = (int)$data['id'];

$status = $data['status'];


// =====================================
// UPDATE DONOR STATUS
// =====================================

$sql = "
    UPDATE donors
    SET
        verification_status='$status',
        is_seen=0,
        user_is_seen=0
    WHERE id='$id'
";


$result = mysqli_query(
    $conn,
    $sql
);


if (!$result) {

    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);

    exit;
}


// =====================================
// FAMILY ARRIVED NOTIFICATION
// =====================================

if ($status === 'family_arrived') {


    // =====================================
    // GET DONOR INFORMATION
    // =====================================

    $donorQuery = "
        SELECT
            user_id,
            hospital_id,
            organs,
            name
        FROM donors
        WHERE id='$id'
        LIMIT 1
    ";


    $donorResult = mysqli_query(
        $conn,
        $donorQuery
    );


    if (
        $donorResult &&
        mysqli_num_rows($donorResult) > 0
    ) {


        $donor = mysqli_fetch_assoc(
            $donorResult
        );


        $user_id = (int)$donor['user_id'];

        $hospital_id = (int)$donor['hospital_id'];

        $organ_type = $donor['organs'];

        $donor_name = $donor['name'];


        // =====================================
        // FAMILY ARRIVAL MESSAGE
        // =====================================

        $message =
            "🏥 FAMILY ARRIVAL CONFIRMED\n\n" .

            "Your arrival at the hospital has been recorded " .
            "for the organ donation case.\n\n" .

            "The authorized medical team will now guide you " .
            "through the next steps.\n\n" .

            "Please follow all instructions provided by the " .
            "medical team and remain available until the process " .
            "is completed.\n\n" .

            "This is an emergency donation case. " .
            "Please cooperate with the medical team.";


        // =====================================
        // SAFE VALUES
        // =====================================

        $safeMessage = mysqli_real_escape_string(
            $conn,
            $message
        );


        $safeOrgan = mysqli_real_escape_string(
            $conn,
            $organ_type
        );


        // =====================================
        // INSERT USER NOTIFICATION
        // =====================================

        $notificationQuery = "
            INSERT INTO notifications (
                hospital_id,
                user_id,
                donor_id,
                organ_type,
                message,
                status,
                type
            )
            VALUES (
                '$hospital_id',
                '$user_id',
                '$id',
                '$safeOrgan',
                '$safeMessage',
                'unread',
                'emergency'
            )
        ";


        $notificationResult = mysqli_query(
            $conn,
            $notificationQuery
        );


        // =====================================
        // NOTIFICATION ERROR
        // =====================================

        if (!$notificationResult) {

            echo json_encode([
                "success" => false,
                "message" =>
                    "Donor status updated, but family arrival notification failed: " .
                    mysqli_error($conn)
            ]);

            exit;
        }
    }
}


// =====================================
// HOSPITAL CONFIRMED DONOR ARRIVAL
// =====================================

if ($status === 'arrival_confirmed') {


    // =====================================
    // GET DONOR INFORMATION
    // =====================================

    $donorQuery = "
        SELECT
            user_id,
            hospital_id,
            organs,
            name
        FROM donors
        WHERE id='$id'
        LIMIT 1
    ";


    $donorResult = mysqli_query(
        $conn,
        $donorQuery
    );


    if (
        $donorResult &&
        mysqli_num_rows($donorResult) > 0
    ) {


        $donor = mysqli_fetch_assoc(
            $donorResult
        );


        $user_id = (int)$donor['user_id'];

        $hospital_id = (int)$donor['hospital_id'];

        $organ_type = $donor['organs'];


        // =====================================
        // ARRIVAL CONFIRMATION MESSAGE
        // =====================================

        $message =
            "🏥 DONOR ARRIVAL CONFIRMED\n\n" .

            "The hospital has confirmed that the donor " .
            "has arrived for the organ donation case.\n\n" .

            "The authorized medical team will now proceed " .
            "with the required next steps.\n\n" .

            "Please follow all instructions provided by " .
            "the medical team and remain available.\n\n" .

            "This is an emergency donation case. " .
            "Please cooperate with the medical team.";


        // =====================================
        // SAFE VALUES
        // =====================================

        $safeMessage = mysqli_real_escape_string(
            $conn,
            $message
        );


        $safeOrgan = mysqli_real_escape_string(
            $conn,
            $organ_type
        );


        // =====================================
        // INSERT USER NOTIFICATION
        // =====================================

        $notificationQuery = "
            INSERT INTO notifications (
                hospital_id,
                user_id,
                donor_id,
                organ_type,
                message,
                status,
                type
            )
            VALUES (
                '$hospital_id',
                '$user_id',
                '$id',
                '$safeOrgan',
                '$safeMessage',
                'unread',
                'emergency'
            )
        ";


        $notificationResult = mysqli_query(
            $conn,
            $notificationQuery
        );


        // =====================================
        // NOTIFICATION ERROR
        // =====================================

        if (!$notificationResult) {

            echo json_encode([
                "success" => false,
                "message" =>
                    "Arrival confirmed, but notification failed: " .
                    mysqli_error($conn)
            ]);

            exit;
        }
    }
}


// =====================================
// DONATION COMPLETED
// AUTOMATICALLY ADD ORGAN(S)
// TO HOSPITAL INVENTORY
// =====================================

if ($status === 'organ_donated') {


    // =====================================
    // GET DONOR INFORMATION
    // =====================================

    $donorQuery = "
        SELECT
            hospital_id,
            organs,
            blood_group,
            age
        FROM donors
        WHERE id='$id'
        LIMIT 1
    ";


    $donorResult = mysqli_query(
        $conn,
        $donorQuery
    );


    if (
        !$donorResult ||
        mysqli_num_rows($donorResult) === 0
    ) {

        echo json_encode([
            "success" => false,
            "message" => "Donor not found"
        ]);

        exit;
    }


    $donor = mysqli_fetch_assoc(
        $donorResult
    );


    // =====================================
    // DONOR DETAILS
    // =====================================

    $hospital_id =
        (int)$donor['hospital_id'];


    $blood_group =
        $donor['blood_group'];


    $donor_age =
        (int)$donor['age'];


    $organsData =
        $donor['organs'];


   // =====================================
// CONVERT ORGANS INTO ARRAY
// =====================================

$organs = json_decode(
    $organsData,
    true
);


// =====================================
// HANDLE JSON ARRAY
// =====================================

if (is_array($organs)) {

    // JSON format already correct
    // Example:
    // ["Eyes", "Cornea"]

    $organs = array_map(
        'trim',
        $organs
    );

}


// =====================================
// HANDLE COMMA-SEPARATED ORGANS
// =====================================

else {

    /*
     * If the donor data is stored like:
     *
     * Eyes, Cornea
     *
     * split it into:
     *
     * Eyes
     * Cornea
     */

    $organs = preg_split(
        '/\s*,\s*/',
        trim($organsData)
    );

}

    // =====================================
    // ADD EACH ORGAN SEPARATELY
    // =====================================

    foreach ($organs as $organ) {


        // =====================================
        // REMOVE BRACKETS AND QUOTES
        // =====================================

        $organ = trim(
            str_replace(
                [
                    '"',
                    "'",
                    '[',
                    ']'
                ],
                '',
                $organ
            )
        );


        // =====================================
        // SKIP EMPTY VALUES
        // =====================================

        if ($organ === '') {

            continue;
        }


        // =====================================
        // SAFE ORGAN
        // =====================================

        $safeOrgan = mysqli_real_escape_string(
            $conn,
            $organ
        );


        // =====================================
        // CHECK DUPLICATE
        // =====================================

        $duplicateQuery = "
            SELECT id
            FROM organs
            WHERE donor_id='$id'
              AND hospital_id='$hospital_id'
              AND type='$safeOrgan'
            LIMIT 1
        ";


        $duplicateResult = mysqli_query(
            $conn,
            $duplicateQuery
        );


        // =====================================
        // IF ALREADY ADDED, SKIP
        // =====================================

        if (
            $duplicateResult &&
            mysqli_num_rows($duplicateResult) > 0
        ) {

            continue;
        }


        // =====================================
        // INVENTORY VALUES
        // =====================================

        $details =
            "Automatic donation entry";


        $organ_condition =
            "Pending Medical Assessment";


        $viability =
            0;


        $viability_hours =
            null;


        $assessment_notes =
            "Medical assessment pending";


        $inventoryStatus =
            "pending_assessment";


        $posted_on =
            date("Y-m-d");


        // =====================================
        // INSERT INTO ORGANS TABLE
        // =====================================

        $insertQuery = "
            INSERT INTO organs (
                hospital_id,
                donor_id,
                type,
                blood_group,
                donor_age,
                details,
                organ_condition,
                viability,
                viability_hours,
                assessment_notes,
                status,
                posted_on
            )
            VALUES (
                '$hospital_id',
                '$id',
                '$safeOrgan',
                '$blood_group',
                '$donor_age',
                '$details',
                '$organ_condition',
                '$viability',
                '$viability_hours',
                '$assessment_notes',
                '$inventoryStatus',
                '$posted_on'
            )
        ";


        $insertResult = mysqli_query(
            $conn,
            $insertQuery
        );


        // =====================================
        // INSERT ERROR
        // =====================================

        if (!$insertResult) {

            echo json_encode([
                "success" => false,
                "message" =>
                    "Donation completed, but " .
                    $organ .
                    " could not be added to inventory: " .
                    mysqli_error($conn)
            ]);

            exit;
        }
    }
}


// =====================================
// FINAL RESPONSE
// =====================================

if ($status === 'organ_donated') {

    echo json_encode([
        "success" => true,
        "message" =>
            "Donation completed and organ(s) automatically added to inventory"
    ]);

} else {

    echo json_encode([
        "success" => true,
        "message" =>
            "Donor updated successfully"
    ]);
}

?>
