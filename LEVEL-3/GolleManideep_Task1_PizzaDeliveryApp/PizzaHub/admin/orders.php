<?php

session_start();

include "../database/db.php";

/* ================= FETCH ORDERS ================= */

$orders =
mysqli_query(

    $conn,

    "SELECT orders.*,
    users.username

    FROM orders

    INNER JOIN users

    ON orders.user_id = users.id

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

    <title>Manage Orders</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>
<body>

<div class="dashboard">

<!-- SIDEBAR -->

<div class="sidebar">

    <h2 class="logo">

        🍕 Admin Panel

    </h2>

    <ul>

        <li>
            <a href="dashboard.php">
                📊 Dashboard
            </a>
        </li>

        <li>
            <a href="orders.php">
                📦 Orders
            </a>
        </li>

        <li>
            <a href="inventory.php">
                🧀 Inventory
            </a>
        </li>

        <li>
            <a href="users.php">
                👤 Users
            </a>
        </li>

    </ul>

</div>

<!-- MAIN -->

<div class="main-content">

    <div class="topbar">

        <h1>Manage Orders 📦</h1>

    </div>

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

                    <strong>User:</strong>

                    <?php
                    echo $order['username'];
                    ?>

                </p>

                <p>

                    <strong>Total:</strong>

                    ₹<?php
                    echo $order['total_price'];
                    ?>

                </p>

                <p>

                    <strong>Status:</strong>

                    <?php
                    echo $order['order_status'];
                    ?>

                </p>

                <!-- UPDATE FORM -->

                <form
                action="update-status.php"
                method="POST">

                    <input
                        type="hidden"
                        name="order_id"

                        value="<?php
                        echo $order['id'];
                        ?>"
                    >

                    <select
                        name="status"
                        required
                    >

                        <option>
                            Order Received
                        </option>

                        <option>
                            In Kitchen
                        </option>

                        <option>
                            Out For Delivery
                        </option>

                        <option>
                            Delivered
                        </option>

                    </select>

                    <button
                        class="form-btn"
                        type="submit"
                    >

                        Update Status

                    </button>

                </form>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

</div>

</body>
</html>
