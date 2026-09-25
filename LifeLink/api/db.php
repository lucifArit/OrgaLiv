<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "lifelink_db";

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database
);

if (!$conn) {

    die(json_encode([
        "error" => "Database connection failed"
    ]));
}

?>