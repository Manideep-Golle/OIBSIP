<?php

session_start();

if(!isset($_SESSION['username'])){

    header("Location: login.php");

    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

    <link rel="stylesheet" href="css/style.css">

</head>
<body>

    <div class="dashboard-container">

        <div class="dashboard-box">

            <h1>
                Welcome,
                <?php echo $_SESSION['username']; ?> 👋
            </h1>

            <p>
                Login Successful!
                You are now inside the dashboard.
            </p>

            <a href="logout.php">

                <button>
                    Logout
                </button>

            </a>

        </div>

    </div>

</body>
</html>
