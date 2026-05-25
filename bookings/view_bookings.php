<?php

session_start();

include '../config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
}

$sql = "SELECT bookings.*, users.name
        FROM bookings
        JOIN users
        ON bookings.user_id = users.id";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>

    <title>View Bookings</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        body{
            background: linear-gradient(to right, #eef2f3, #dfe9f3);
        }

        .table-container{
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .table th{
            background: #0d6efd;
            color: white;
        }

        .btn-action{
            min-width: 90px;
        }

    </style>

</head>

<body>

<div class="container py-5">

    <div class="text-center mb-5">

        <h1 class="fw-bold">
            <i class="fa-solid fa-list-check text-primary me-2"></i>
            Booking Records
        </h1>

        <p class="text-muted">
            Manage all coworking space bookings easily
        </p>

    </div>

    <div class="table-container">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle text-center">

                <thead>

                    <tr>

                        <th>User Name</th>
                        <th>Space Name</th>
                        <th>Booking Date</th>
                        <th>Created At</th>
                        <th width="220">Action</th>

                    </tr>

                </thead>

                <tbody>

                <?php while($row = $result->fetch_assoc()) { ?>

                    <tr>

                        <td>
                            <?php echo $row['name']; ?>
                        </td>

                        <td>
                            <?php echo $row['space_name']; ?>
                        </td>

                        <td>
                            <?php echo $row['booking_date']; ?>
                        </td>

                        <td>
                            <?php echo $row['created_at']; ?>
                        </td>

                        <td>

                            <a href="edit_booking.php?id=<?php echo $row['id']; ?>"
                               class="btn btn-success btn-sm btn-action">

                                <i class="fa-solid fa-pen-to-square"></i>
                                Edit

                            </a>

                            <a href="delete_booking.php?id=<?php echo $row['id']; ?>"
                               class="btn btn-danger btn-sm btn-action"
                               onclick="return confirm('Are you sure you want to delete this booking?')">

                                <i class="fa-solid fa-trash"></i>
                                Delete

                            </a>

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

        <div class="text-center mt-4">

            <a href="../dashboard.php"
               class="btn btn-dark px-4">

               <i class="fa-solid fa-arrow-left"></i>
               Back to Dashboard

            </a>

        </div>

    </div>

</div>

</body>
</html>