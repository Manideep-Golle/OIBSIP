<?php

session_start();

include "database/db.php";

$message = "";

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
            "SELECT * FROM users WHERE email='$email'"
        );

    if(mysqli_num_rows($query) > 0){

        $user =
            mysqli_fetch_assoc($query);

        if(password_verify(
            $password,
            $user['password']
        )){

            $_SESSION['username'] =
                $user['username'];

            header("Location: dashboard.php");

            exit();
        }

        else{

            $message = "Incorrect Password!";
        }
    }

    else{

        $message = "Email not found!";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login</title>

    <link rel="stylesheet" href="css/style.css">

</head>
<body>

    <div class="form-container">

        <div class="form-box">

            <h1>Welcome Back</h1>

            <p>
                Login to access your dashboard.
            </p>

            <?php

            if($message != ""){

                echo "<div class='message'>$message</div>";
            }

            ?>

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

                <button type="submit" name="login">

                    Login

                </button>

            </form>

            <div class="bottom-link">

                Don't have an account?

                <a href="register.php">
                    Register
                </a>

            </div>

        </div>

    </div>

</body>
</html>
