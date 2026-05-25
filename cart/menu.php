<?php

session_start();

include '../config/db.php';

$search = "";

if(isset($_GET['search'])){

    $search = trim($_GET['search']);

    $search_param = "%" . $search . "%";

    $stmt = $conn->prepare("SELECT * FROM cafe_items
                            WHERE name LIKE ?");

    $stmt->bind_param("s", $search_param);

    $stmt->execute();

    $result = $stmt->get_result();

}

else{

    $stmt = $conn->prepare("SELECT * FROM cafe_items");

    $stmt->execute();

    $result = $stmt->get_result();

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Cafe Menu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        body{
            background: linear-gradient(to right, #eef2f3, #dfe9f3);
            min-height: 100vh;
        }

        .menu-title{
            font-size: 60px;
            font-weight: bold;
        }

        .food-card{
            border: none;
            border-radius: 25px;
            transition: 0.3s;
        }

        .food-card:hover{
            transform: translateY(-8px);
        }

        .food-icon{
            width: 120px;
            height: 120px;
            background: #f4f4f4;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
        }

        .price-badge{
            background: #ffc107;
            color: black;
            padding: 12px 25px;
            border-radius: 50px;
            font-weight: bold;
            display: inline-block;
        }

        .toast{
            border-radius: 15px;
        }

    </style>

</head>

<body>

<?php if(isset($_GET['success'])) { ?>

<div class="position-fixed top-0 end-0 p-4"
     style="z-index: 9999">

    <div class="toast show align-items-center text-bg-success border-0 shadow-lg">

        <div class="d-flex">

            <div class="toast-body fs-6">

                <i class="fa-solid fa-circle-check me-2"></i>

                Item added to cart successfully!

            </div>

            <button type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast">

            </button>

        </div>

    </div>

</div>

<?php } ?>

<div class="container py-5">

    <div class="text-center mb-5">

        <i class="fa-solid fa-mug-hot fa-4x text-warning mb-3"></i>

        <h1 class="menu-title">

            Cafe Menu

        </h1>

        <p class="text-muted fs-4">

            Browse and order your favorite cafe items

        </p>

    </div>

    <div class="row justify-content-center mb-5">

        <div class="col-md-6">

            <form method="GET">

                <div class="input-group shadow">

                    <input type="text"
                           name="search"
                           class="form-control form-control-lg"
                           placeholder="Search cafe items..."
                           value="<?php echo htmlspecialchars($search); ?>">

                    <button class="btn btn-dark btn-lg">

                        <i class="fa-solid fa-magnifying-glass"></i>

                    </button>

                </div>

            </form>

        </div>

    </div>

    <div class="row g-4">

        <?php while($row = $result->fetch_assoc()) { ?>

        <div class="col-md-4">

            <div class="card food-card shadow-lg h-100">

                <div class="card-body text-center p-5">

                    <div class="food-icon mb-4">

                    <?php

                    $item = strtolower($row['name']);

                    if($item == "coffee"){

                        echo '<i class="fa-solid fa-mug-hot fa-3x text-danger"></i>';

                    }

                    elseif($item == "burger"){

                        echo '<i class="fa-solid fa-burger fa-3x text-warning"></i>';

                    }

                    elseif($item == "sandwich"){

                        echo '<i class="fa-solid fa-bread-slice fa-3x text-success"></i>';

                    }

                    elseif($item == "tea"){

                        echo '<i class="fa-solid fa-mug-saucer fa-3x text-primary"></i>';

                    }

                    elseif($item == "cake"){

                        echo '<i class="fa-solid fa-cake-candles fa-3x text-danger"></i>';

                    }

                    else{

                        echo '<i class="fa-solid fa-utensils fa-3x text-dark"></i>';

                    }

                    ?>

                    </div>

                    <h2 class="fw-bold mb-4">

                        <?php echo htmlspecialchars($row['name']); ?>

                    </h2>

                    <div class="price-badge mb-4">

                        Rs. <?php echo number_format($row['price'], 2); ?>

                    </div>

                    <br>

                    <a href="add_to_cart.php?id=<?php echo intval($row['id']); ?>"
                       class="btn btn-primary btn-lg px-4">

                        <i class="fa-solid fa-cart-plus me-2"></i>

                        Add to Cart

                    </a>

                </div>

            </div>

        </div>

        <?php } ?>

    </div>

    <div class="text-center mt-5">

        <a href="../dashboard.php"
           class="btn btn-dark btn-lg px-5">

            <i class="fa-solid fa-arrow-left me-2"></i>

            Back to Dashboard

        </a>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>