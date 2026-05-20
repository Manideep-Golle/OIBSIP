<?php

session_start();

include "../database/db.php";

if(!isset($_SESSION['user_id'])){

    header("Location: ../auth/login.php");

    exit();
}

/* ================= FETCH PIZZAS ================= */

$pizzas =
    mysqli_query(
        $conn,
        "SELECT * FROM pizzas"
    );

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width,
          initial-scale=1.0">

    <title>Pizza Menu</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>
<body>

    <div class="dashboard">

        <!-- SIDEBAR -->

        <div class="sidebar">

            <h2 class="logo">

                🍕 PizzaHub

            </h2>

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

        <!-- MAIN CONTENT -->

        <div class="main-content">

            <!-- TOPBAR -->

            <div class="topbar">

                <h1>

                    Pizza Menu 🍕

                </h1>

                <div class="search-box">

                    <input
                        type="text"
                        id="searchInput"
                        placeholder="Search pizzas..."
                    >

                </div>

            </div>

            <!-- GRID -->

            <div class="card-grid">

                <?php

                while($pizza =
                    mysqli_fetch_assoc($pizzas)){

                ?>

                <!-- CARD -->

                <div class="pizza-card">

                    <img
                        src="../assets/images/pizzas/<?php
                        echo $pizza['image'];
                        ?>"
                        alt="Pizza"
                    >

                    <div class="pizza-info">

                        <h3>

                            <?php
                            echo $pizza['name'];
                            ?>

                        </h3>

                        <p>

                            <?php
                            echo $pizza['description'];
                            ?>

                        </p>

                        <div class="price">

                            <h4>

                                ₹<?php
                                echo $pizza['price'];
                                ?>

                            </h4>

                            <a href="customize-pizza.php">

                                <button>

                                    Customize

                                </button>

                            </a>

                        </div>

                    </div>

                </div>

                <?php } ?>

            </div>

        </div>

    </div>

    <script src="../assets/js/app.js"></script>

</body>
</html>
