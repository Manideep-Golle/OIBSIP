<?php

session_start();

include "../database/db.php";

$message = "";

/* ================= REGISTER USER ================= */

if(isset($_POST['register'])){

    $username =
        mysqli_real_escape_string(
            $conn,
            $_POST['username']
        );

    $email =
        mysqli_real_escape_string(
            $conn,
            $_POST['email']
        );

    $password =
        password_hash(
            $_POST['password'],
            PASSWORD_DEFAULT
        );

    /* ================= CHECK EMAIL ================= */

    $checkEmail =
        mysqli_query(
            $conn,
            "SELECT * FROM users
             WHERE email='$email'"
        );

    if(mysqli_num_rows($checkEmail) > 0){

        $message =
            "Email already exists!";
    }

    else{

        $query =
            "INSERT INTO users
            (username,email,password)
            VALUES
            ('$username','$email','$password')";

        if(mysqli_query($conn,$query)){

            $message =
                "Registration Successful!";
        }

        else{

            $message =
                "Something went wrong!";
        }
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

    <title>Register | PizzaHub</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>
<body>

    <div class="auth-container">

        <div class="auth-box">

            <h1>🍕 Create Account</h1>

            <p>
                Join PizzaHub and customize
                your perfect pizza experience.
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
                    type="text"
                    name="username"
                    placeholder="Enter Username"
                    required
                >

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
                    name="register"
                    class="form-btn"
                >

                    Register

                </button>

            </form>

            <div class="bottom-text">

                Already have an account?

                <a href="login.php">

                    Login

                </a>

            </div>

        </div>

    </div>

</body>
</html>
