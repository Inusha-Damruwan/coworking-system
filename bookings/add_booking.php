<?php

session_start();

include '../config/db.php';

if(!isset($_SESSION['user_id'])){

    header("Location: ../auth/login.php");
    exit();

}

$message = "";
$error = "";

if(isset($_POST['add_booking'])){

    $user_id = $_SESSION['user_id'];

    $space_name = htmlspecialchars(trim($_POST['space_name']));

    $booking_date = trim($_POST['booking_date']);

    if(empty($space_name) || empty($booking_date)){

        $error = "All fields are required";

    }

    else{

        $stmt = $conn->prepare("INSERT INTO bookings(user_id, space_name, booking_date)
                                VALUES(?,?,?)");

        $stmt->bind_param("iss",
                          $user_id,
                          $space_name,
                          $booking_date);

        if($stmt->execute()){

            $message = "Booking Added Successfully";

        } else {

            $error = "Something Went Wrong";

        }

    }

}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Add Booking</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        body{
            background: linear-gradient(to right, #eef2f3, #dfe9f3);
            min-height: 100vh;
        }

        .booking-card{
            border-radius: 20px;
        }

        .form-control{
            height: 55px;
            border-radius: 12px;
        }

        .btn-booking{
            height: 55px;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 600;
        }

    </style>

</head>

<body>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow-lg border-0 booking-card">

                <div class="card-body p-5">

                    <div class="text-center mb-4">

                        <i class="fa-solid fa-calendar-check fa-4x text-primary mb-3"></i>

                        <h1 class="fw-bold">
                            Add Booking
                        </h1>

                        <p class="text-muted">
                            Reserve your workspace easily
                        </p>

                    </div>

                    <?php if($message != ""){ ?>

                        <div class="alert alert-success">

                            <?php echo $message; ?>

                        </div>

                    <?php } ?>

                    <form method="POST">

                        <div class="mb-4">

                            <label class="form-label fw-semibold">

                                Space Name

                            </label>

                            <input type="text"
                                   name="space_name"
                                   class="form-control"
                                   placeholder="Enter Space Name"
                                   required>

                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-semibold">

                                Booking Date

                            </label>

                            <input type="date"
                                   name="booking_date"
                                   class="form-control"
                                   required>

                        </div>

                        <button type="submit"
                                name="add_booking"
                                class="btn btn-primary w-100 btn-booking">

                            <i class="fa-solid fa-plus me-2"></i>

                            Add Booking

                        </button>

                    </form>

                    <div class="text-center mt-4">

                        <a href="../dashboard.php"
                           class="btn btn-outline-dark px-4">

                           <i class="fa-solid fa-arrow-left me-2"></i>

                           Back to Dashboard

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>