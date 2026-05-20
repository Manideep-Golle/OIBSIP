<?php

session_start();

if(!isset($_SESSION['user_id'])){

    header("Location: ../auth/login.php");

    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width,
          initial-scale=1.0">

    <title>Checkout</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

    <!-- RAZORPAY -->

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

</head>
<body>

<div class="auth-container">

    <div class="auth-box">

        <h1>💳 Secure Checkout</h1>

        <p>

            Complete your payment
            securely using Razorpay.

        </p>

        <div class="stats">

            <div class="stat-card">

                <h2>₹299</h2>

                <p>Total Amount</p>

            </div>

        </div>

        <button
            class="form-btn"
            id="pay-btn"
        >

            Pay Now

        </button>

    </div>

</div>

<script>

var options = {

    "key":
    "rzp_test_Sr9YIOTeEIsLKB",

    "amount":
    "29900",

    "currency":
    "INR",

    "name":
    "PizzaHub",

    "description":
    "Pizza Order Payment",

    "image":
    "../assets/images/pizza.png",

    "handler":
    function(response){

        window.location.href =
        "../api/payment.php?payment_id="

        + response.razorpay_payment_id;
    },

    "theme": {

        "color":
        "#f59e0b"
    }
};

var rzp1 =
new Razorpay(options);

document
.getElementById("pay-btn")

.onclick = function(e){

    rzp1.open();

    e.preventDefault();
}

</script>

</body>
</html>
