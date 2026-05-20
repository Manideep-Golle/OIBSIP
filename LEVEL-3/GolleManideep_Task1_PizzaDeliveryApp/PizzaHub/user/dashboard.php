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

    <title>User Dashboard</title>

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

                    Welcome,
                    <?php
                    echo $_SESSION['username'];
                    ?> 👋

                </h1>

                <div class="search-box">

                    <input
                        type="text"
                        placeholder="Search pizzas..."
                    >

                </div>

            </div>

            <!-- STATS -->

            <div class="stats">

                <div class="stat-card">

                    <h2>25+</h2>

                    <p>Pizza Varieties</p>

                </div>

                <div class="stat-card">

                    <h2>5★</h2>

                    <p>Customer Ratings</p>

                </div>

                <div class="stat-card">

                    <h2>30min</h2>

                    <p>Fast Delivery</p>

                </div>

            </div>

            <!-- PIZZA GRID -->

            <div class="card-grid">

                <!-- CARD 1 -->

                <div class="pizza-card">

                    <img
                        src="../assets/images/pizzas/pizza1.jpg"
                        alt="Pizza"
                    >

                    <div class="pizza-info">

                        <h3>Farmhouse Pizza</h3>

                        <p>
                            Loaded with onion,
                            capsicum, tomato,
                            and mozzarella cheese.
                        </p>

                        <div class="price">

                            <h4>₹299</h4>

			    <a href="menu.php">

    <button>
        Order
    </button>

</a>                           

                        </div>

                    </div>

                </div>

                <!-- CARD 2 -->

                <div class="pizza-card">

                    <img
                        src="../assets/images/pizzas/pizza2.jpg"
                        alt="Pizza"
                    >

                    <div class="pizza-info">

                        <h3>Cheese Burst</h3>

                        <p>
                            Creamy cheese overloaded
                            pizza with delicious toppings.
                        </p>

                        <div class="price">

                            <h4>₹399</h4>

                            <a href="menu.php">

    <button>
        Order
    </button>

</a>

                        </div>

                    </div>

                </div>

                <!-- CARD 3 -->

                <div class="pizza-card">

                    <img
                        src="../assets/images/pizzas/pizza3.jpg"
                        alt="Pizza"
                    >

                    <div class="pizza-info">

                        <h3>Veggie Supreme</h3>

                        <p>
                            Premium veggies and spicy
                            sauces with fresh cheese.
                        </p>

                        <div class="price">

                            <h4>₹349</h4>

                            <a href="menu.php">

    <button>
        Order
    </button>

</a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>
</html>
