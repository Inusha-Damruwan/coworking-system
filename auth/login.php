<?php

session_start();

include '../config/db.php';

$error = "";

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

   

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){

        $error = "Invalid Email Format";

    } else {

        

        $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");

        $stmt->bind_param("s", $email);

        $stmt->execute();

        $result = $stmt->get_result();

        if($result->num_rows > 0){

            $user = $result->fetch_assoc();

            

            if(password_verify($password, $user['password'])){

                
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];

                $_SESSION['user_name'] = $user['name'];

                header("Location: ../dashboard.php");

                exit();

            } else {

                $error = "Wrong Password";

            }

        } else {

            $error = "User Not Found";

        }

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

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        body{
            background: linear-gradient(to right, #eef2f3, #dfe9f3);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card{
            width: 100%;
            max-width: 550px;
            border-radius: 25px;
            border: none;
        }

        .form-control{
            height: 55px;
            border-radius: 12px;
        }

        .btn-login{
            height: 55px;
            border-radius: 12px;
            font-size: 18px;
            font-weight: bold;
        }

    </style>

</head>

<body>

<div class="card shadow-lg login-card">

    <div class="card-body p-5">

        <div class="text-center mb-4">

            <i class="fa-solid fa-building fa-4x text-primary mb-3"></i>

            <h1 class="fw-bold">

                Coworking System

            </h1>

            <p class="text-muted">

                Login to continue

            </p>

        </div>

        <!-- Error Message -->

        <?php if($error != ""){ ?>

            <div class="alert alert-danger">

                <?php echo $error; ?>

            </div>

        <?php } ?>

        <form method="POST">

            <div class="mb-4">

                <label class="form-label fw-semibold">

                    Email Address

                </label>

                <input type="email"
                       name="email"
                       class="form-control"
                       placeholder="Enter Email"
                       required>

            </div>

            <div class="mb-4">

                <label class="form-label fw-semibold">

                    Password

                </label>

                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Enter Password"
                       required>

            </div>

            <button type="submit"
                    name="login"
                    class="btn btn-primary w-100 btn-login">

                <i class="fa-solid fa-right-to-bracket me-2"></i>

                Login

            </button>

        </form>

        <div class="text-center mt-4">

            <span class="text-muted">

                Don't have an account?

            </span>

            <a href="register.php"
               class="fw-bold text-decoration-none">

               Register

            </a>

        </div>

    </div>

</div>

</body>
</html>