<?php

include "../database/db.php";

$order_id = $_POST['order_id'];

$status = $_POST['status'];

/* ================= UPDATE ================= */

mysqli_query(

    $conn,

    "UPDATE orders

    SET order_status='$status'

    WHERE id='$order_id'"
);

header("Location: orders.php");

exit();

?>
