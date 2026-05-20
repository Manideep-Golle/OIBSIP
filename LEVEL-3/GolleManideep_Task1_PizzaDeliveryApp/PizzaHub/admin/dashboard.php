<?php

session_start();

include "../database/db.php";

/* ================= FETCH STATS ================= */

$totalOrders =
mysqli_num_rows(

    mysqli_query(
        $conn,
        "SELECT * FROM orders"
    )
);

$totalUsers =
mysqli_num_rows(

    mysqli_query(
        $conn,
        "SELECT * FROM users"
    )
);

$totalPizzas =
mysqli_num_rows(

    mysqli_query(
        $conn,
        "SELECT * FROM pizzas"
    )
);

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width,
          initial-scale=1.0">

    <title>Admin Dashboard</title>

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
            <a href="../auth/logout.php">
                🚪 Logout
            </a>
        </li>

    </ul>

</div>

<!-- MAIN -->

<div class="main-content">

    <div class="topbar">

        <h1>

            Admin Dashboard 📊

        </h1>

    </div>

    <!-- STATS -->

    <div class="stats">

        <div class="stat-card">

            <h2>

                <?php
                echo $totalOrders;
                ?>

            </h2>

            <p>Total Orders</p>

        </div>

        <div class="stat-card">

            <h2>

                <?php
                echo $totalUsers;
                ?>

            </h2>

            <p>Total Users</p>

        </div>

        <div class="stat-card">

            <h2>

                <?php
                echo $totalPizzas;
                ?>

            </h2>

            <p>Pizza Varieties</p>

        </div>

    </div>

</div>

</div>

</body>
</html>
