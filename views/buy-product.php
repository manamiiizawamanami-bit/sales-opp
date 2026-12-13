<?php

require_once "../classes/Product.php";

$product = new Product();

$id = $_GET['id'];

$product_details = $product->getProduct($id);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buy Product</title>

    <!-- Bootstrap CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="bg-light">

    <div class="container mt-5" style="max-width:500px;">

        <h1 class="text-success fw-bold mb-5">
            <i class="fa-solid fa-cart-shopping"></i>
            Buy Product
        </h1>

        <form action="payment.php" method="post">

            <input type="hidden"
                name="id"
                value="<?= $product_details['id'] ?>">

            <input type="hidden"
                name="price"
                value="<?= $product_details['price'] ?>">

            <div class="mb-4">

                <small class="text-secondary">
                    Product Name
                </small>

                <h2 class="fw-bold">
                    <?= $product_details['product_name'] ?>
                </h2>

            </div>

            <div class="row mb-4">

                <div class="col-6">

                    <small class="text-secondary">
                        Price
                    </small>

                    <h2 class="fw-bold">
                        $ <?= number_format($product_details['price'], 2) ?>
                    </h2>

                </div>

                <div class="col-6">

                    <small class="text-secondary">
                        Stocks Left
                    </small>

                    <h2 class="fw-bold">
                        <?= $product_details['quantity'] ?>
                    </h2>

                </div>

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Buy Quantity
                </label>

                <input type="number"
                    name="buy_quantity"
                    class="form-control"
                    required>

            </div>

            <button type="submit"
                class="btn btn-success w-100">
                Pay
            </button>

        </form>

    </div>

</body>

</html>