<?php

session_start();

include '../config/db.php';

$error = "";
$success = "";

if(isset($_POST['register'])){

    

    $name = htmlspecialchars(trim($_POST['name']));

    $email = trim($_POST['email']);

    $password = trim($_POST['password']);

    $confirm_password = trim($_POST['confirm_password']);

    

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){

        $error = "Invalid Email Format";

    }

    

    elseif($password != $confirm_password){

        $error = "Passwords do not match";

    }

    

    elseif(strlen($password) < 6){

        $error = "Password must be at least 6 characters";

    }

    else{

        

        $check = $conn->prepare("SELECT * FROM users WHERE email=?");

        $check->bind_param("s", $email);

        $check->execute();

        $check_result = $check->get_result();

        if($check_result->num_rows > 0){

            $error = "Email already exists";

        }

        else{

           

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

           

            $stmt = $conn->prepare("INSERT INTO users(name,email,password)
                                    VALUES(?,?,?)");

            $stmt->bind_param("sss",
                              $name,
                              $email,
                              $hashed_password);

            if($stmt->execute()){

                $success = "Registration Successful";

            } else {

                $error = "Something Went Wrong";

            }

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

    <title>Register</title>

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

        .register-card{
            width: 100%;
            max-width: 600px;
            border-radius: 25px;
            border: none;
        }

        .form-control{
            height: 55px;
            border-radius: 12px;
        }

        .btn-register{
            height: 55px;
            border-radius: 12px;
            font-size: 18px;
            font-weight: bold;
        }

    </style>

</head>

<body>

<div class="card shadow-lg register-card">

    <div class="card-body p-5">

        <div class="text-center mb-4">

            <i class="fa-solid fa-user-plus fa-4x text-primary mb-3"></i>

            <h1 class="fw-bold">

                Create Account

            </h1>

            <p class="text-muted">

                Register to continue

            </p>

        </div>

        

        <?php if($success != ""){ ?>

            <div class="alert alert-success">

                <?php echo $success; ?>

            </div>

        <?php } ?>

      

        <?php if($error != ""){ ?>

            <div class="alert alert-danger">

                <?php echo $error; ?>

            </div>

        <?php } ?>

        <form method="POST">

            <div class="mb-4">

                <label class="form-label fw-semibold">

                    Full Name

                </label>

                <input type="text"
                       name="name"
                       class="form-control"
                       placeholder="Enter Full Name"
                       required>

            </div>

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

            <div class="mb-4">

                <label class="form-label fw-semibold">

                    Confirm Password

                </label>

                <input type="password"
                       name="confirm_password"
                       class="form-control"
                       placeholder="Confirm Password"
                       required>

            </div>

            <button type="submit"
                    name="register"
                    class="btn btn-primary w-100 btn-register">

                <i class="fa-solid fa-user-plus me-2"></i>

                Register

            </button>

        </form>

        <div class="text-center mt-4">

            <span class="text-muted">

                Already have an account?

            </span>

            <a href="login.php"
               class="fw-bold text-decoration-none">

                Login

            </a>

        </div>

    </div>

</div>

</body>
</html>