<?php

session_start();

include "../database/db.php";

/* ================= FETCH ALERTS ================= */

$alerts =
mysqli_query(

    $conn,

    "SELECT * FROM alerts
    ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width,
          initial-scale=1.0">

    <title>Alerts Dashboard</title>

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

        <li>
            <a href="alerts.php">
                🚨 Alerts
            </a>
        </li>

    </ul>

</div>

<!-- MAIN -->

<div class="main-content">

    <div class="topbar">

        <h1>

            Stock Alerts 🚨

        </h1>

    </div>

    <div class="card-grid">

        <?php while($alert =
        mysqli_fetch_assoc($alerts)){ ?>

        <div class="pizza-card">

            <div class="pizza-info">

                <h3>

                    <?php
                    echo $alert['ingredient_name'];
                    ?>

                </h3>

                <p>

                    <strong>Stock Left:</strong>

                    <?php
                    echo $alert['stock_left'];
                    ?>

                </p>

                <p>

                    <?php
                    echo $alert['message'];
                    ?>

                </p>

                <div class="low-stock">

                    Low Inventory Warning

                </div>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

</div>

</body>
</html>
