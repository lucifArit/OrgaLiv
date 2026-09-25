<?php

header("Content-Type: application/json");

include("../db.php");


// SEARCH CITY

$city = isset($_GET["city"])

    ? $_GET["city"]

    : '';


// QUERY

if ($city != '') {

    $sql = "

    SELECT *

    FROM hospitals

    WHERE city LIKE ?

    ";

    $stmt =
        mysqli_prepare($conn, $sql);

    $search =
        "%$city%";

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $search
    );

    mysqli_stmt_execute($stmt);

    $result =
        mysqli_stmt_get_result($stmt);

}

else {

    $sql =
        "SELECT * FROM hospitals";

    $result =
        mysqli_query($conn, $sql);
}


// ARRAY

$hospitals = [];

while (

    $row =
    mysqli_fetch_assoc($result)

) {

    $hospitals[] = $row;
}


// RESPONSE

echo json_encode($hospitals);