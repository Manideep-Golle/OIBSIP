<?php

session_start();

include "../database/db.php";

if(!isset($_SESSION['user_id'])){

    header("Location: ../auth/login.php");

    exit();
}

/* ================= FETCH INGREDIENTS ================= */

$bases =
mysqli_query($conn,"SELECT * FROM pizza_bases");

$sauces =
mysqli_query($conn,"SELECT * FROM sauces");

$cheeses =
mysqli_query($conn,"SELECT * FROM cheese");

$veggies =
mysqli_query($conn,"SELECT * FROM veggies");

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width,
          initial-scale=1.0">

    <title>Customize Pizza</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>
<body>

<div class="dashboard">

<!-- SIDEBAR -->
<div class="sidebar">

    <h2 class="logo">🍕 PizzaHub</h2>

    <ul>

        <li><a href="dashboard.php">🏠 Dashboard</a></li>
        <li><a href="menu.php">🍕 Menu</a></li>
        <li><a href="customize-pizza.php">🛠 Customize</a></li>
        <li><a href="orders.php">📦 Orders</a></li>
        <li><a href="../auth/logout.php">🚪 Logout</a></li>

    </ul>

</div>

<!-- MAIN -->
<div class="main-content">

    <div class="topbar">

        <h1>Build Your Pizza 🍕</h1>

    </div>

    <form action="../api/place-order.php"
          method="POST">

        <!-- BASE -->
        <h3>Choose Base</h3>

        <select name="base" required>

            <?php while($b = mysqli_fetch_assoc($bases)){ ?>

                <option value="<?php echo $b['name']; ?>">
                    <?php echo $b['name']; ?>
                </option>

            <?php } ?>

        </select>

        <!-- SAUCE -->
        <h3>Choose Sauce</h3>

        <select name="sauce" required>

            <?php while($s = mysqli_fetch_assoc($sauces)){ ?>

                <option value="<?php echo $s['name']; ?>">
                    <?php echo $s['name']; ?>
                </option>

            <?php } ?>

        </select>

        <!-- CHEESE -->
        <h3>Choose Cheese</h3>

        <select name="cheese" required>

            <?php while($c = mysqli_fetch_assoc($cheeses)){ ?>

                <option value="<?php echo $c['name']; ?>">
                    <?php echo $c['name']; ?>
                </option>

            <?php } ?>

        </select>

        <!-- VEGGIES -->
        <h3>Select Veggies</h3>

        <select name="veggies[]" multiple required>

            <?php while($v = mysqli_fetch_assoc($veggies)){ ?>

                <option value="<?php echo $v['name']; ?>">
                    <?php echo $v['name']; ?>
                </option>

            <?php } ?>

        </select>

        <br><br>

        <button class="form-btn" type="submit">

            Add to Order 🍕

        </button>

    </form>

</div>

</div>

</body>
</html>
