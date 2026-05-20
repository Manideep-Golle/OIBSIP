<?php

include "../database/db.php";

/* ================= GET DATA ================= */

$table =
$_POST['table_name'];

$item_id =
$_POST['item_id'];

$stock =
$_POST['stock'];

/* ================= UPDATE STOCK ================= */

mysqli_query(

    $conn,

    "UPDATE $table

    SET stock='$stock'

    WHERE id='$item_id'"
);

/* ================= ALERT SYSTEM ================= */

if($stock < 20){

    $ingredient =
    mysqli_fetch_assoc(

        mysqli_query(
            $conn,
            "SELECT * FROM $table
             WHERE id='$item_id'"
        )
    );

    $message =
    $ingredient['name'] .
    " stock is below threshold!";

/* ================= INSERT ALERT ================= */

    mysqli_query(

        $conn,

        "INSERT INTO alerts
        (ingredient_name,stock_left,message)

        VALUES

        (
        '{$ingredient['name']}',
        '$stock',
        '$message'
        )"
    );
}

header("Location: ../admin/inventory.php");

exit();

?>
