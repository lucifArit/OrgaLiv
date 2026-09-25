<?php

header("Content-Type: application/json");

include("../db.php");


// =========================================
// GET JSON DATA
// =========================================

$data = json_decode(
    file_get_contents("php://input"),
    true
);


// =========================================
// VALIDATION
// =========================================

if (!$data) {

    echo json_encode([
        "success" => false,
        "message" => "Invalid request data"
    ]);

    exit;
}


// =========================================
// GET VALUES
// =========================================

$organ_id =
    $data["organId"] ?? null;

$organ_type =
    $data["organType"] ?? '';

$hospital_id =
    $data["hospitalId"] ?? null;

$user_id =
    $data["userId"] ?? null;

$patient_name =
    $data["patientName"] ?? '';

$patient_age =
    $data["patientAge"] ?? 0;

$phone =
    $data["phone"] ?? '';

$email =
    $data["email"] ?? '';

$blood_group =
    $data["bloodGroup"] ?? '';

$urgency =
    $data["urgency"] ?? 'High';

$doctor_ref =
    $data["doctorRef"] ?? 'Pending';

$medical_details =
    $data["medicalDetails"] ?? '';


// =========================================
// BASIC ID VALIDATION
// =========================================

if (!$organ_id || !$hospital_id || !$user_id) {

    echo json_encode([
        "success" => false,
        "message" => "Missing organ, hospital or user information"
    ]);

    exit;
}


// =========================================
// START TRANSACTION
// =========================================

mysqli_begin_transaction($conn);


try {


    // =====================================
    // LOCK ORGAN ROW
    // =====================================

    $organSql = "

        SELECT
            id,
            blood_group,
            status

        FROM organs

        WHERE id = ?

        FOR UPDATE

    ";


    $organStmt =
        mysqli_prepare(
            $conn,
            $organSql
        );


    if (!$organStmt) {

        throw new Exception(
            mysqli_error($conn)
        );

    }


    mysqli_stmt_bind_param(
        $organStmt,
        "i",
        $organ_id
    );


    mysqli_stmt_execute(
        $organStmt
    );


    $organResult =
        mysqli_stmt_get_result(
            $organStmt
        );


    if (
        !$organResult ||
        mysqli_num_rows($organResult) === 0
    ) {

        throw new Exception(
            "Organ not found"
        );

    }


    $organ =
        mysqli_fetch_assoc(
            $organResult
        );


    // =====================================
    // GET REAL BLOOD GROUPS FROM DATABASE
    // =====================================

    $userSql = "

        SELECT blood_group

        FROM users

        WHERE id = ?

        LIMIT 1

    ";


    $userStmt =
        mysqli_prepare(
            $conn,
            $userSql
        );


    if (!$userStmt) {

        throw new Exception(
            mysqli_error($conn)
        );

    }


    mysqli_stmt_bind_param(
        $userStmt,
        "i",
        $user_id
    );


    mysqli_stmt_execute(
        $userStmt
    );


    $userResult =
        mysqli_stmt_get_result(
            $userStmt
        );


    if (
        !$userResult ||
        mysqli_num_rows($userResult) === 0
    ) {

        throw new Exception(
            "User not found"
        );

    }


    $user =
        mysqli_fetch_assoc(
            $userResult
        );


    $userBlood =
        strtoupper(
            trim(
                $user["blood_group"]
            )
        );


    $organBlood =
        strtoupper(
            trim(
                $organ["blood_group"]
            )
        );


    // =====================================
    // SERVER-SIDE BLOOD MATCH CHECK
    // =====================================

    if ($userBlood !== $organBlood) {

        mysqli_rollback($conn);


        echo json_encode([

            "success" => false,

            "matched" => false,

            "message" =>
                "This organ is not compatible with your blood group.",

            "user_blood_group" =>
                $userBlood,

            "organ_blood_group" =>
                $organBlood

        ]);

        exit;

    }


    // =====================================
    // CHECK ORGAN AVAILABILITY
    // =====================================

    if (
        strtolower(
            trim(
                $organ["status"]
            )
        ) !== "available"
    ) {


        // =================================
        // ORGAN ALREADY TAKEN
        // =================================

        $status =
            "rejected";


        $insertSql = "

            INSERT INTO requests (

                organ_id,
                organ_type,
                hospital_id,
                user_id,
                patient_name,
                patient_age,
                phone,
                email,
                blood_group,
                urgency,
                doctor_ref,
                medical_details,
                status

            )

            VALUES (

                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?

            )

        ";


        $insertStmt =
            mysqli_prepare(
                $conn,
                $insertSql
            );


        if (!$insertStmt) {

            throw new Exception(
                mysqli_error($conn)
            );

        }


        mysqli_stmt_bind_param(

            $insertStmt,

            "isiisssssssss",

            $organ_id,
            $organ_type,
            $hospital_id,
            $user_id,
            $patient_name,
            $patient_age,
            $phone,
            $email,
            $userBlood,
            $urgency,
            $doctor_ref,
            $medical_details,
            $status

        );


        mysqli_stmt_execute(
            $insertStmt
        );


        // =================================
        // REJECTION NOTIFICATION
        // =================================

        $message =
            "Your organ request was rejected because this organ was already allocated to another eligible recipient.";


        $type =
            "organ_rejected";


        $notifStatus =
            "unread";


        $notificationSql = "

            INSERT INTO notifications (

                user_id,
                type,
                message,
                status

            )

            VALUES (

                ?, ?, ?, ?

            )

        ";


        $notificationStmt =
            mysqli_prepare(
                $conn,
                $notificationSql
            );


        if (!$notificationStmt) {

            throw new Exception(
                mysqli_error($conn)
            );

        }


        mysqli_stmt_bind_param(

            $notificationStmt,

            "isss",

            $user_id,
            $type,
            $message,
            $notifStatus

        );


        mysqli_stmt_execute(
            $notificationStmt
        );


        mysqli_commit($conn);


        echo json_encode([

            "success" => false,

            "requested" => false,

            "status" => "rejected",

            "message" =>
                "This organ has already been allocated to another recipient."

        ]);

        exit;

    }


    // =====================================
    // FIRST ELIGIBLE REQUEST
    // =====================================

    $status =
        "pending";


    $insertSql = "

        INSERT INTO requests (

            organ_id,
            organ_type,
            hospital_id,
            user_id,
            patient_name,
            patient_age,
            phone,
            email,
            blood_group,
            urgency,
            doctor_ref,
            medical_details,
            status

        )

        VALUES (

            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?

        )

    ";


    $insertStmt =
        mysqli_prepare(
            $conn,
            $insertSql
        );


    if (!$insertStmt) {

        throw new Exception(
            mysqli_error($conn)
        );

    }


    mysqli_stmt_bind_param(

        $insertStmt,

        "isiisssssssss",

        $organ_id,
        $organ_type,
        $hospital_id,
        $user_id,
        $patient_name,
        $patient_age,
        $phone,
        $email,
        $userBlood,
        $urgency,
        $doctor_ref,
        $medical_details,
        $status

    );


    if (
        !mysqli_stmt_execute(
            $insertStmt
        )
    ) {

        throw new Exception(
            mysqli_error($conn)
        );

    }


    // =====================================
    // MARK ORGAN AS ALLOCATED
    // =====================================

    // $updateOrganSql = "

    //     UPDATE organs

    //     SET status = 'allocated'

    //     WHERE id = ?

    // ";


    // $updateOrganStmt =
    //     mysqli_prepare(
    //         $conn,
    //         $updateOrganSql
    //     );


    // if (!$updateOrganStmt) {

    //     throw new Exception(
    //         mysqli_error($conn)
    //     );

    // }


    // mysqli_stmt_bind_param(

    //     $updateOrganStmt,

    //     "i",

    //     $organ_id

    // );


    // if (
    //     !mysqli_stmt_execute(
    //         $updateOrganStmt
    //     )
    // ) {

    //     throw new Exception(
    //         mysqli_error($conn)
    //     );

    // }


    // =====================================
    // ACCEPTANCE NOTIFICATION
    // =====================================

    // $message =
    //     "Your organ request has been accepted. You are the first eligible recipient for this organ.";


    // $type =
    //     "organ_approved";


    // $notifStatus =
    //     "unread";


    // $notificationSql = "

    //     INSERT INTO notifications (

    //         user_id,
    //         type,
    //         message,
    //         status

    //     )

    //     VALUES (

    //         ?, ?, ?, ?

    //     )

    // ";


    // $notificationStmt =
    //     mysqli_prepare(
    //         $conn,
    //         $notificationSql
    //     );


    // if (!$notificationStmt) {

    //     throw new Exception(
    //         mysqli_error($conn)
    //     );

    // }


    // mysqli_stmt_bind_param(

    //     $notificationStmt,

    //     "isss",

    //     $user_id,
    //     $type,
    //     $message,
    //     $notifStatus

    // );


    // if (
    //     !mysqli_stmt_execute(
    //         $notificationStmt
    //     )
    // ) {

    //     throw new Exception(
    //         mysqli_error($conn)
    //     );

    // }


    // =====================================
    // COMMIT EVERYTHING
    // =====================================

    mysqli_commit($conn);


    // =====================================
    // SUCCESS RESPONSE
    // =====================================

    echo json_encode([

        "success" => true,

        "requested" => true,

        "status" => "pending",

        "message" =>
            "Request submitted successfully. Waiting for hospital verification."

    ]);


}

catch (Exception $e) {


    // =====================================
    // ROLLBACK
    // =====================================

    mysqli_rollback($conn);


    echo json_encode([

        "success" => false,

        "message" =>
            $e->getMessage()

    ]);

}

?>