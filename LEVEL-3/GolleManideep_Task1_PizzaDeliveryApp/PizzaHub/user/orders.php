<?php

session_start();

include "../database/db.php";

if(!isset($_SESSION['user_id'])){

    header("Location: ../auth/login.php");

    exit();
}

$user_id = $_SESSION['user_id'];

/* ================= FETCH ORDERS ================= */

$orders =
mysqli_query(

    $conn,

    "SELECT orders.*,
    order_items.pizza_base,
    order_items.sauce,
    order_items.cheese,
    order_items.veggies

    FROM orders

    INNER JOIN order_items

    ON orders.id = order_items.order_id

    WHERE orders.user_id='$user_id'

    ORDER BY orders.id DESC"
);

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width,
          initial-scale=1.0">

    <title>My Orders</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>
<body>

<div class="dashboard">

<!-- SIDEBAR -->

<div class="sidebar">

    <h2 class="logo">🍕 PizzaHub</h2>

    <ul>

        <li>
            <a href="dashboard.php">
                🏠 Dashboard
            </a>
        </li>

        <li>
            <a href="menu.php">
                🍕 Pizza Menu
            </a>
        </li>

        <li>
            <a href="customize-pizza.php">
                🛠 Customize Pizza
            </a>
        </li>

        <li>
            <a href="orders.php">
                📦 My Orders
            </a>
        </li>

        <li>
            <a href="../auth/logout.php">
                🚪 Logout
            </a>
        </li>

    </ul>

</div>

<!-- MAIN -->

<div class="main-content">

    <div class="topbar">

        <h1>My Orders 📦</h1>

    </div>

    <!-- ORDER GRID -->

    <div class="card-grid">

        <?php while($order =
        mysqli_fetch_assoc($orders)){ ?>

        <div class="pizza-card">

            <div class="pizza-info">

                <h3>

                    Order #<?php
                    echo $order['id'];
                    ?>

                </h3>

                <p>

                    <strong>Base:</strong>

                    <?php
                    echo $order['pizza_base'];
                    ?>

                </p>

                <p>

                    <strong>Sauce:</strong>

                    <?php
                    echo $order['sauce'];
                    ?>

                </p>

                <p>

                    <strong>Cheese:</strong>

                    <?php
                    echo $order['cheese'];
                    ?>

                </p>

                <p>

                    <strong>Veggies:</strong>

                    <?php
                    echo $order['veggies'];
                    ?>

                </p>

                <p>

                    <strong>Price:</strong>

                    ₹<?php
                    echo $order['total_price'];
                    ?>

                </p>

                <p>

                    <strong>Payment:</strong>

                    <?php
                    echo $order['payment_status'];
                    ?>

                </p>

                <!-- STATUS -->

                <div class="status-box">

                    <?php
                    echo $order['order_status'];
                    ?>

                </div>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

</div>

</body>
</html>
