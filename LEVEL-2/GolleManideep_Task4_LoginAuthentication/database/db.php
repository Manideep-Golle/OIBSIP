<?php

$host = "localhost";

$user = "root";

$password = "";

$database = "user_auth";

/* ================= CONNECTION ================= */

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database
);

/* ================= CHECK CONNECTION ================= */

if(!$conn){

    die("Connection Failed: " . mysqli_connect_error());
}

?>
