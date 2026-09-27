<?php

// =========================================================
// BUFFER OUTPUT
// =========================================================

ob_start();


// =========================================================
// API ERROR SETTINGS
// =========================================================

ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");


// =========================================================
// GLOBAL SAFETY NET
// Guarantees valid JSON even on uncaught exceptions / fatal errors
// =========================================================

set_exception_handler(function ($e) {
    if (ob_get_length()) ob_clean();
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Server error: " . $e->getMessage()
    ]);
    exit;
});

register_shutdown_function(function () {
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        if (ob_get_length()) ob_clean();
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "Fatal error: " . $error['message']
        ]);
    }
});


include("../db.php");


// =========================================================
// GET JSON
// =========================================================

$data = json_decode(
    file_get_contents("php://input"),
    true
);


// =========================================================
// VALIDATION
// =========================================================

if (
    !isset($data["request_id"]) ||
    !isset($data["status"])
) {

    ob_clean();

    echo json_encode([
        "success" => false,
        "message" => "Missing request_id or status"
    ]);

    exit;
}


$request_id = $data["request_id"];
$status = $data["status"];


// =========================================================
// UPDATE REQUEST
// =========================================================

$sql = "
    UPDATE requests
    SET status = ?,
        user_is_seen = 0
    WHERE id = ?
";


$stmt = mysqli_prepare(
    $conn,
    $sql
);


if (!$stmt) {

    ob_clean();

    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);

    exit;
}


mysqli_stmt_bind_param(
    $stmt,
    "si",
    $status,
    $request_id
);


try {

    $success = mysqli_stmt_execute($stmt);

} catch (\mysqli_sql_exception $e) {

    mysqli_stmt_close($stmt);

    ob_clean();

    echo json_encode([
        "success" => false,
        "message" => "Update failed: " . $e->getMessage()
    ]);

    exit;
}


mysqli_stmt_close($stmt);


// =========================================================
// IF APPROVED
// =========================================================

if (
    $success &&
    $status === "approved"
) {

    // =====================================================
    // GET REQUEST
    // =====================================================

    $getRequest = "
        SELECT *
        FROM requests
        WHERE id = ?
    ";


    $stmt2 = mysqli_prepare(
        $conn,
        $getRequest
    );


    if ($stmt2) {

        mysqli_stmt_bind_param(
            $stmt2,
            "i",
            $request_id
        );


        mysqli_stmt_execute($stmt2);


        $result2 =
            mysqli_stmt_get_result($stmt2);


        $request =
            mysqli_fetch_assoc($result2);


        mysqli_stmt_close($stmt2);


        // =================================================
        // USER NOTIFICATION
        // =================================================

        if (
            $request &&
            !empty($request["user_id"])
        ) {

            $message =
                "Your organ request has been approved by the hospital.";


            $type =
                "organ_approved";


            $notifStatus =
                "unread";


            $insertNotification = "
                INSERT INTO notifications
                (
                    user_id,
                    type,
                    message,
                    status
                )
                VALUES
                (
                    ?,
                    ?,
                    ?,
                    ?
                )
            ";


            try {

                $stmt3 = mysqli_prepare($conn, $insertNotification);

                if ($stmt3) {

                    mysqli_stmt_bind_param(
                        $stmt3, "isss",
                        $request["user_id"], $type, $message, $notifStatus
                    );

                    $notificationSuccess = mysqli_stmt_execute($stmt3);

                    if (!$notificationSuccess) {
                        error_log("Notification insert failed: " . mysqli_stmt_error($stmt3));
                    }

                    mysqli_stmt_close($stmt3);

                } else {
                    error_log("Notification prepare failed: " . mysqli_error($conn));
                }

            } catch (\mysqli_sql_exception $e) {

                // Don't let a notification failure kill the whole response.
                // The approval already succeeded — just log it.
                error_log("Notification insert exception: " . $e->getMessage());
            }

        }

    } else {

        error_log(
            "Get request prepare failed: " .
            mysqli_error($conn)
        );

    }

}


// =========================================================
// FINAL RESPONSE
// =========================================================

ob_clean();

echo json_encode([
    "success" => (bool)$success
]);

exit;
