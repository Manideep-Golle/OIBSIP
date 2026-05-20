<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>PizzaHub</title>

    <link rel="stylesheet"
          href="assets/css/style.css">

</head>
<body>

    <!-- HERO SECTION -->

    <section class="hero">

        <nav>

            <h1>🍕 PizzaHub</h1>

            <div class="nav-links">

                <a href="auth/login.php">
                    Login
                </a>

                <a href="auth/register.php"
                   class="register-btn">

                    Register

                </a>

            </div>

        </nav>

        <div class="hero-content">

            <!-- LEFT CONTENT -->

            <div class="left-content">

                <h2>

                    Freshly Baked Happiness
                    Delivered To Your Doorstep

                </h2>

                <p>

                    Customize your pizza with premium
                    ingredients, live order tracking,
                    secure payments, and real-time
                    delivery updates.

                </p>

                <a href="auth/register.php">

                    <button>

                        Order Now

                    </button>

                </a>

            </div>

            <!-- RIGHT CONTENT -->

            <div class="right-content">

                <img
                    src="assets/images/pizza.jpg"
                    alt="Pizza Image"
                >

            </div>

        </div>

    </section>

    <!-- FOOTER -->

    <?php include "includes/footer.php"; ?>

</body>
</html>
