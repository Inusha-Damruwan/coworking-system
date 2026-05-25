<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

    

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        body{
            background: linear-gradient(to right, #eef2f3, #dfe9f3);
            min-height: 100vh;
        }

        .navbar{
            background: #ffffff;
        }

        .navbar-brand{
            font-size: 30px;
            font-weight: bold;
        }

        .hero-title{
            font-size: 55px;
            font-weight: bold;
            color: #212529;
        }

        .hero-text{
            color: #6c757d;
            font-size: 20px;
        }

        .card{
            border: none;
            border-radius: 20px;
            transition: 0.3s;
            overflow: hidden;
        }

        .card:hover{
            transform: translateY(-8px);
            box-shadow: 0px 15px 30px rgba(0,0,0,0.1);
        }

        .icon-box{
            width: 90px;
            height: 90px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            margin-bottom: 20px;
        }

        .booking-icon{
            background: rgba(13,110,253,0.1);
        }

        .view-icon{
            background: rgba(25,135,84,0.1);
        }

        .cafe-icon{
            background: rgba(255,193,7,0.1);
        }

        .cart-icon{
            background: rgba(13,202,240,0.1);
        }

        .dashboard-btn{
            border-radius: 10px;
            padding: 10px 30px;
            font-weight: 600;
        }

        .logout-btn{
            border-radius: 12px;
            padding: 12px 50px;
            font-weight: bold;
        }

    </style>

</head>

<body>



<nav class="navbar navbar-expand-lg shadow-sm py-3">

    <div class="container">

        <a class="navbar-brand text-dark" href="#">

            <i class="fa-solid fa-building text-primary me-2"></i>

            Coworking System

        </a>

        <div>

            <span class="text-muted fw-semibold">

                <i class="fa-solid fa-user me-1"></i>

                <?php echo $_SESSION['user_name']; ?>

            </span>

        </div>

    </div>

</nav>





<div class="container py-5 text-center">

    <h1 class="hero-title">

        Smart Coworking Dashboard

    </h1>

    <p class="hero-text">

        Manage bookings, cafe orders, and workspace activities easily.

    </p>

</div>





<div class="container pb-5">

    <div class="row g-4">

        

        <div class="col-md-6">

            <div class="card shadow h-100">

                <div class="card-body text-center p-5">

                    <div class="icon-box booking-icon">

                        <i class="fa-solid fa-calendar-check fa-3x text-primary"></i>

                    </div>

                    <h2 class="fw-bold mb-3">

                        Add Booking

                    </h2>

                    <p class="text-muted mb-4">

                        Create and manage workspace reservations easily.

                    </p>

                    <a href="bookings/add_booking.php"
                       class="btn btn-primary dashboard-btn">

                        Open

                    </a>

                </div>

            </div>

        </div>

        

        <div class="col-md-6">

            <div class="card shadow h-100">

                <div class="card-body text-center p-5">

                    <div class="icon-box view-icon">

                        <i class="fa-solid fa-list fa-3x text-success"></i>

                    </div>

                    <h2 class="fw-bold mb-3">

                        View Bookings

                    </h2>

                    <p class="text-muted mb-4">

                        Check all booking details and booking history.

                    </p>

                    <a href="bookings/view_bookings.php"
                       class="btn btn-success dashboard-btn">

                        Open

                    </a>

                </div>

            </div>

        </div>

        

        <div class="col-md-6">

            <div class="card shadow h-100">

                <div class="card-body text-center p-5">

                    <div class="icon-box cafe-icon">

                        <i class="fa-solid fa-mug-hot fa-3x text-warning"></i>

                    </div>

                    <h2 class="fw-bold mb-3">

                        Cafe Menu

                    </h2>

                    <p class="text-muted mb-4">

                        Browse delicious cafe items and drinks.

                    </p>

                    <a href="cart/menu.php"
                       class="btn btn-warning dashboard-btn">

                        Open

                    </a>

                </div>

            </div>

        </div>

       

        <div class="col-md-6">

            <div class="card shadow h-100">

                <div class="card-body text-center p-5">

                    <div class="icon-box cart-icon">

                        <i class="fa-solid fa-cart-shopping fa-3x text-info"></i>

                    </div>

                    <h2 class="fw-bold mb-3">

                        View Cart

                    </h2>

                    <p class="text-muted mb-4">

                        Review selected cafe items before checkout.

                    </p>

                    <a href="cart/view_cart.php"
                       class="btn btn-info dashboard-btn">

                        Open

                    </a>

                </div>

            </div>

        </div>

    </div>



    <div class="text-center mt-5">

        <a href="auth/logout.php"
           class="btn btn-danger logout-btn">

            <i class="fa-solid fa-right-from-bracket me-2"></i>

            Logout

        </a>

    </div>

</div>



</body>

</html>