<?php

session_start();

include '../config/db.php';

if(!isset($_SESSION['user_id'])){

    header("Location: ../auth/login.php");
    exit();

}

$user_id = $_SESSION['user_id'];

$id = intval($_GET['id']);

$success = "";
$error = "";



$stmt = $conn->prepare("SELECT * FROM bookings
                        WHERE id=? AND user_id=?");

$stmt->bind_param("ii", $id, $user_id);

$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0){

    die("Unauthorized Access");

}

$row = $result->fetch_assoc();



if(isset($_POST['update_booking'])){

    $space_name = htmlspecialchars(trim($_POST['space_name']));

    $booking_date = trim($_POST['booking_date']);

    if(empty($space_name) || empty($booking_date)){

        $error = "All fields are required";

    }

    else{

        $update = $conn->prepare("UPDATE bookings
                                  SET space_name=?,
                                  booking_date=?
                                  WHERE id=? AND user_id=?");

        $update->bind_param("ssii",
                            $space_name,
                            $booking_date,
                            $id,
                            $user_id);

        if($update->execute()){

            $success = "Booking Updated Successfully";

        } else {

            $error = "Something Went Wrong";

        }

    }

}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Edit Booking</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        body{
            background: linear-gradient(to right, #eef2f3, #dfe9f3);
        }

        .booking-card{
            max-width: 700px;
            margin: auto;
            border-radius: 20px;
        }

    </style>

</head>

<body>

<div class="container py-5">

    <div class="card shadow border-0 booking-card">

        <div class="card-body p-5">

            <div class="text-center mb-4">

                <i class="fa-solid fa-pen-to-square fa-4x text-success mb-3"></i>

                <h1 class="fw-bold">
                    Edit Booking
                </h1>

                <p class="text-muted">
                    Update your workspace booking details
                </p>

            </div>

            <?php if($success != "") { ?>

                <div class="alert alert-success">

                    <?php echo $success; ?>

                </div>

            <?php } ?>

            <form method="POST">

                <div class="mb-4">

                    <label class="form-label fw-semibold">

                        Space Name

                    </label>

                    <input type="text"
                           name="space_name"
                           class="form-control form-control-lg"
                           value="<?php echo $row['space_name']; ?>"
                           required>

                </div>

                <div class="mb-4">

                    <label class="form-label fw-semibold">

                        Booking Date

                    </label>

                    <input type="date"
                           name="booking_date"
                           class="form-control form-control-lg"
                           value="<?php echo $row['booking_date']; ?>"
                           required>

                </div>

                <button type="submit"
                        name="update_booking"
                        class="btn btn-success btn-lg w-100">

                    <i class="fa-solid fa-floppy-disk"></i>

                    Update Booking

                </button>

            </form>

            <div class="text-center mt-4">

                <a href="view_bookings.php"
                   class="btn btn-dark px-4">

                    <i class="fa-solid fa-arrow-left"></i>

                    Back to Bookings

                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>