<?php

session_start();

include '../config/db.php';

if(!isset($_SESSION['user_id'])){

    header("Location: ../auth/login.php");
    exit();

}

$user_id = $_SESSION['user_id'];



if(isset($_POST['confirm_order'])){

    $clear = $conn->prepare("DELETE FROM cart
                             WHERE user_id=?");

    $clear->bind_param("i", $user_id);

    $clear->execute();

    header("Location: ../dashboard.php");

    exit();

}



$stmt = $conn->prepare("SELECT cafe_items.name,
                               cafe_items.price,
                               cart.quantity
                        FROM cart
                        JOIN cafe_items
                        ON cart.item_id = cafe_items.id
                        WHERE cart.user_id=?");

$stmt->bind_param("i", $user_id);

$stmt->execute();

$result = $stmt->get_result();

$total = 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            background: linear-gradient(to right, #eef2f3, #dfe9f3);
            min-height: 100vh;
        }

        .checkout-card {
            border-radius: 25px;
            border: none;
        }
    </style>

</head>

<body>

    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-md-8">

                <div class="card checkout-card shadow-lg">

                    <div class="card-body p-5">

                        <div class="text-center mb-5">

                            <i class="fa-solid fa-circle-check fa-4x text-success mb-3"></i>

                            <h1 class="fw-bold">

                                Order Summary

                            </h1>

                            <p class="text-muted">

                                Checkout completed successfully

                            </p>

                        </div>

                        <table class="table table-bordered text-center">

                            <thead class="table-success">

                                <tr>

                                    <th>Item Name</th>

                                    <th>Price</th>

                                    <th>Quantity</th>

                                    <th>Subtotal</th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php while ($row = $result->fetch_assoc()) {

                                    $subtotal = $row['price'] * $row['quantity'];

                                    $total += $subtotal;

                                    ?>

                                    <tr>

                                        <td><?php echo $row['name']; ?></td>

                                        <td>Rs. <?php echo number_format($row['price'], 2); ?></td>

                                        <td><?php echo $row['quantity']; ?></td>

                                        <td>Rs. <?php echo number_format($subtotal, 2); ?></td>

                                    </tr>

                                <?php } ?>

                            </tbody>

                        </table>

                        <div class="text-center mt-4">

                            <h2 class="fw-bold">

                                Total Amount :
                                <span class="text-success">

                                    Rs. <?php echo number_format($total, 2); ?>

                                </span>

                            </h2>

                        </div>

                        <div class="text-center mt-5">

                            <form method="POST">

                                <button type="submit" name="confirm_order" class="btn btn-success btn-lg px-5">

                                    <i class="fa-solid fa-check me-2"></i>

                                    Confirm Order

                                </button>

                            </form>

                            <br>

                            <a href="../dashboard.php" class="btn btn-dark btn-lg px-5">
                                <i class="fa-solid fa-house me-2"></i>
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