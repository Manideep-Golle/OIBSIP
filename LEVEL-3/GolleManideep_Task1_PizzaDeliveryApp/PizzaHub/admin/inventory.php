<?php

session_start();

include "../database/db.php";

/* ================= FETCH TABLES ================= */

$bases =
mysqli_query(
    $conn,
    "SELECT * FROM pizza_bases"
);

$sauces =
mysqli_query(
    $conn,
    "SELECT * FROM sauces"
);

$cheese =
mysqli_query(
    $conn,
    "SELECT * FROM cheese"
);

$veggies =
mysqli_query(
    $conn,
    "SELECT * FROM veggies"
);

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width,
          initial-scale=1.0">

    <title>Inventory Management</title>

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

        <h1>

            Inventory Management 🧀

        </h1>

    </div>

    <!-- BASES -->

    <div class="inventory-section">

        <h2>Pizza Bases</h2>

        <div class="card-grid">

            <?php while($item =
            mysqli_fetch_assoc($bases)){ ?>

            <div class="pizza-card">

                <div class="pizza-info">

                    <h3>

                        <?php
                        echo $item['name'];
                        ?>

                    </h3>

                    <p>

                        Available Stock:
                        <strong>

                        <?php
                        echo $item['stock'];
                        ?>

                        </strong>

                    </p>

                    <?php
                    if($item['stock'] < 20){
                    ?>

                    <div class="low-stock">

                        ⚠ Low Stock Alert

                    </div>

                    <?php } ?>

                    <form
                    action="../api/update-stock.php"
                    method="POST">

                        <input
                            type="hidden"
                            name="table_name"
                            value="pizza_bases"
                        >

                        <input
                            type="hidden"
                            name="item_id"

                            value="<?php
                            echo $item['id'];
                            ?>"
                        >

                        <input
                            type="number"
                            name="stock"

                            placeholder="Update Stock"

                            required
                        >

                        <button
                            class="form-btn"
                            type="submit"
                        >

                            Update Stock

                        </button>

                    </form>

                </div>

            </div>

            <?php } ?>

        </div>

    </div>

    <!-- SAUCES -->

    <div class="inventory-section">

        <h2>Sauces</h2>

        <div class="card-grid">

            <?php while($item =
            mysqli_fetch_assoc($sauces)){ ?>

            <div class="pizza-card">

                <div class="pizza-info">

                    <h3>

                        <?php
                        echo $item['name'];
                        ?>

                    </h3>

                    <p>

                        Available Stock:
                        <strong>

                        <?php
                        echo $item['stock'];
                        ?>

                        </strong>

                    </p>

                    <?php
                    if($item['stock'] < 20){
                    ?>

                    <div class="low-stock">

                        ⚠ Low Stock Alert

                    </div>

                    <?php } ?>

                    <form
                    action="../api/update-stock.php"
                    method="POST">

                        <input
                            type="hidden"
                            name="table_name"
                            value="sauces"
                        >

                        <input
                            type="hidden"
                            name="item_id"

                            value="<?php
                            echo $item['id'];
                            ?>"
                        >

                        <input
                            type="number"
                            name="stock"

                            placeholder="Update Stock"

                            required
                        >

                        <button
                            class="form-btn"
                            type="submit"
                        >

                            Update Stock

                        </button>

                    </form>

                </div>

            </div>

            <?php } ?>

        </div>

    </div>

    <!-- CHEESE -->

    <div class="inventory-section">

        <h2>Cheese</h2>

        <div class="card-grid">

            <?php while($item =
            mysqli_fetch_assoc($cheese)){ ?>

            <div class="pizza-card">

                <div class="pizza-info">

                    <h3>

                        <?php
                        echo $item['name'];
                        ?>

                    </h3>

                    <p>

                        Available Stock:
                        <strong>

                        <?php
                        echo $item['stock'];
                        ?>

                        </strong>

                    </p>

                    <?php
                    if($item['stock'] < 20){
                    ?>

                    <div class="low-stock">

                        ⚠ Low Stock Alert

                    </div>

                    <?php } ?>

                    <form
                    action="../api/update-stock.php"
                    method="POST">

                        <input
                            type="hidden"
                            name="table_name"
                            value="cheese"
                        >

                        <input
                            type="hidden"
                            name="item_id"

                            value="<?php
                            echo $item['id'];
                            ?>"
                        >

                        <input
                            type="number"
                            name="stock"

                            placeholder="Update Stock"

                            required
                        >

                        <button
                            class="form-btn"
                            type="submit"
                        >

                            Update Stock

                        </button>

                    </form>

                </div>

            </div>

            <?php } ?>

        </div>

    </div>

</div>

</div>

</body>
</html>
