<?php

$host = "localhost";

$user = "root";

$password = "";

$database = "pizzahub";

/* ================= CONNECT DATABASE ================= */

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database
);

/* ================= CHECK CONNECTION ================= */

if(!$conn){

    die("Database Connection Failed");
}

?>
