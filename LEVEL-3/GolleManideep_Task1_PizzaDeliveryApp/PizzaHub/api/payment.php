<?php

session_start();

include "../database/db.php";

if(!isset($_SESSION['user_id'])){

    header("Location: ../auth/login.php");

    exit();
}

$payment_id =
$_GET['payment_id'];

$user_id =
$_SESSION['user_id'];

/* ================= GET LATEST ORDER ================= */

$order =
mysqli_fetch_assoc(

    mysqli_query(

        $conn,

        "SELECT * FROM orders

        WHERE user_id='$user_id'

        ORDER BY id DESC

        LIMIT 1"
    )
);

$order_id =
$order['id'];

$amount =
$order['total_price'];

/* ================= INSERT PAYMENT ================= */

mysqli_query(

    $conn,

    "INSERT INTO payments
    (order_id,payment_id,amount,status)

    VALUES

    (
    '$order_id',
    '$payment_id',
    '$amount',
    'Success'
    )"
);

/* ================= UPDATE ORDER ================= */

mysqli_query(

    $conn,

    "UPDATE orders

    SET payment_status='Paid'

    WHERE id='$order_id'"
);

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width,
          initial-scale=1.0">

    <title>Payment Success</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>
<body>

<div class="auth-container">

    <div class="auth-box">

        <h1>✅ Payment Successful</h1>

        <p>

            Your pizza order
            has been confirmed.

        </p>

        <div class="message">

            Payment ID:
            <?php
            echo $payment_id;
            ?>

        </div>

        <a href="../user/orders.php">

            <button class="form-btn">

                View Orders

            </button>

        </a>

    </div>

</div>

</body>
</html>
