<?php

header("Content-Type: application/json");

include("../db.php");


// GET ID

$id = $_GET["id"];


// QUERY

$sql = "

SELECT *

FROM hospitals

WHERE id = ?

LIMIT 1
";

$stmt =
    mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute($stmt);

$result =
    mysqli_stmt_get_result($stmt);


// FETCH

$hospital =
    mysqli_fetch_assoc($result);


// RESPONSE

echo json_encode($hospital);