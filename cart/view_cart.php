<?php

session_start();

include '../config/db.php';

if(!isset($_SESSION['user_id'])){

    header("Location: ../auth/login.php");
    exit();

}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT cart.id AS cart_id,
                               cafe_items.name,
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
<html>

<head>

    <title>View Cart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        body{
            background: linear-gradient(to right, #eef2f3, #dfe9f3);
        }

        .cart-container{
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .table th{
            background: #0dcaf0;
            color: white;
        }

        .total-box{
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
        }

    </style>

</head>

<body>

<div class="container py-5">

    <div class="text-center mb-5">

        <i class="fa-solid fa-cart-shopping fa-4x text-info mb-3"></i>

        <h1 class="fw-bold">

            My Cart

        </h1>

        <p class="text-muted">

            Review your selected cafe items

        </p>

    </div>

    <div class="cart-container">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle text-center">

                <thead>

                    <tr>

                        <th>Item Name</th>

                        <th>Price</th>

                        <th>Quantity</th>

                        <th>Subtotal</th>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                <?php while($row = $result->fetch_assoc()) {

                    $subtotal = $row['price'] * $row['quantity'];

                    $total += $subtotal;

                ?>

                    <tr>

                        <td>

                            <?php echo htmlspecialchars($row['name']); ?>

                        </td>

                        <td>

                            Rs. <?php echo number_format($row['price'], 2); ?>

                        </td>

                        <td>

                            <?php echo intval($row['quantity']); ?>

                        </td>

                        <td>

                            Rs. <?php echo number_format($subtotal, 2); ?>

                        </td>

                        <td>

                            <a href="remove_cart.php?id=<?php echo $row['cart_id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Remove this item from cart?')">

                                <i class="fa-solid fa-trash"></i>

                                Remove

                            </a>

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

        <div class="total-box text-center mt-4">

            <h3 class="fw-bold text-dark">

                Total Price :
                <span class="text-info">

                    Rs. <?php echo number_format($total, 2); ?>

                </span>

            </h3>

        </div>

        <div class="text-center mt-4">

            <a href="checkout.php"
               class="btn btn-success btn-lg px-5">

                <i class="fa-solid fa-credit-card me-2"></i>

                Proceed to Checkout

            </a>

            <a href="menu.php"
               class="btn btn-warning px-4 me-2">

                <i class="fa-solid fa-utensils"></i>

                Back to Menu

            </a>

            <a href="../dashboard.php"
               class="btn btn-dark px-4">

                <i class="fa-solid fa-arrow-left"></i>

                Dashboard

            </a>

        </div>

    </div>

</div>

</body>

</html>