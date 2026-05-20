<?php

session_start();

include "../database/db.php";

$message = "";

/* ================= LOGIN USER ================= */

if(isset($_POST['login'])){

    $email =
        mysqli_real_escape_string(
            $conn,
            $_POST['email']
        );

    $password =
        $_POST['password'];

    $query =
        mysqli_query(
            $conn,
            "SELECT * FROM users
             WHERE email='$email'"
        );

    if(mysqli_num_rows($query) > 0){

        $user =
            mysqli_fetch_assoc($query);

        if(password_verify(
            $password,
            $user['password']
        )){

            $_SESSION['user_id'] =
                $user['id'];

            $_SESSION['username'] =
                $user['username'];

            header(
                "Location: ../user/dashboard.php"
            );

            exit();
        }

        else{

            $message =
                "Incorrect Password!";
        }
    }

    else{

        $message =
            "Email not found!";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width,
          initial-scale=1.0">

    <title>Login | PizzaHub</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>
<body>

    <div class="auth-container">

        <div class="auth-box">

            <h1>🍕 Welcome Back</h1>

            <p>
                Login to continue ordering
                your favorite pizzas.
            </p>

            <!-- MESSAGE -->

            <?php

            if($message != ""){

                echo "
                <div class='message'>
                    $message
                </div>
                ";
            }

            ?>

            <!-- FORM -->

            <form method="POST">

                <input
                    type="email"
                    name="email"
                    placeholder="Enter Email"
                    required
                >

                <input
                    type="password"
                    name="password"
                    placeholder="Enter Password"
                    required
                >

                <button
                    type="submit"
                    name="login"
                    class="form-btn"
                >

                    Login

                </button>

            </form>

            <div class="bottom-text">

                Don't have an account?

                <a href="register.php">

                    Register

                </a>

            </div>

        </div>

    </div>

</body>
</html>
