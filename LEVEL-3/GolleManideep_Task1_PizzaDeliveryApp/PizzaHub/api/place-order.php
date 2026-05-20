<?php

session_start();

include "../database/db.php";

if(!isset($_SESSION['user_id'])){

    header("Location: ../auth/login.php");

    exit();
}

/* ================= GET DATA ================= */

$user_id = $_SESSION['user_id'];

$base = $_POST['base'];

$sauce = $_POST['sauce'];

$cheese = $_POST['cheese'];

$veggies =
implode(",", $_POST['veggies']);

/* ================= PRICE CALCULATION (SIMPLE) ================= */

$price = 299;

/* ================= INSERT ORDER ================= */

mysqli_query(
    $conn,
    "INSERT INTO orders
    (user_id,total_price,payment_status,order_status)
    VALUES
    ('$user_id','$price','Pending','Order Received')"
);

$order_id = mysqli_insert_id($conn);


/* ================= REDUCE STOCK ================= */

mysqli_query(
    $conn,

    "UPDATE pizza_bases

    SET stock = stock - 1

    WHERE name='$base'"
);

mysqli_query(
    $conn,

    "UPDATE sauces

    SET stock = stock - 1

    WHERE name='$sauce'"
);

mysqli_query(
    $conn,

    "UPDATE cheese

    SET stock = stock - 1

    WHERE name='$cheese'"
);

/* ================= VEGGIES ================= */

$vegArray = explode(",", $veggies);

foreach($vegArray as $veg){

    mysqli_query(

        $conn,

        "UPDATE veggies

        SET stock = stock - 1

        WHERE name='$veg'"
    );
}


/* ================= INSERT ITEMS ================= */

mysqli_query(
    $conn,
    "INSERT INTO order_items
    (order_id,pizza_base,sauce,cheese,veggies)
    VALUES
    ('$order_id','$base','$sauce','$cheese','$veggies')"
);

/* ================= REDIRECT ================= */

header("Location: ../user/checkout.php");

exit();

?>
