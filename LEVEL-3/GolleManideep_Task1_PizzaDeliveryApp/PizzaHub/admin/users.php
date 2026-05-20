<?php

session_start();

include "../database/db.php";

/* ================= FETCH USERS ================= */

$users =
mysqli_query(

    $conn,

    "SELECT * FROM users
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

    <title>Manage Users</title>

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

            Registered Users 👤

        </h1>

    </div>

    <div class="card-grid">

        <?php while($user =
        mysqli_fetch_assoc($users)){ ?>

        <div class="pizza-card">

            <div class="pizza-info">

                <h3>

                    <?php
                    echo $user['username'];
                    ?>

                </h3>

                <p>

                    <strong>Email:</strong>

                    <?php
                    echo $user['email'];
                    ?>

                </p>

                <p>

                    <strong>Joined:</strong>

                    <?php
                    echo $user['created_at'];
                    ?>

                </p>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

</div>

</body>
</html>
