<?php

require_once "../classes/Product.php";

$product = new Product();

$id = $_POST['id'];

$buy_quantity = $_POST['buy_quantity'];

$product_details = $product->getProduct($id);

$total_price = $buy_quantity * $product_details['price'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>

    <!-- Bootstrap CDN-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">

    <!-- FontAwsomme CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

    <!-- Custom Css -->
    <link rel="stylesheet" href="../assets/css/style.css">


</head>

<body class="bg-light">

    <div class="container mt-5" style="max-width:500px;">

        <h1 class="text-success fw-bold mb-5">
            <i class="fa-solid fa-dollar-sign"></i>
            Payment
        </h1>

        <form action="../actions/payment.php" method="post">

            <input type="hidden" name="id" value="<?= $product_details['id'] ?>">
            <input type="hidden" name="buy_quantity" value="<?= $buy_quantity ?>">
            <input type="hidden" name="total_price" value="<?= $total_price ?>">

            <small class="text-secondary">Product Name</small>

            <h2 class="fw-bold mb-4">
                <?= $product_details['product_name'] ?>
            </h2>

            <div class="row mb-4">

                <div class="col-6">
                    <small class="text-secondary">Total Price</small>

                    <h2 class="fw-bold">
                        $ <?= $total_price ?>
                    </h2>
                </div>

                <div class="col-6">
                    <small class="text-secondary">
                        Buy Quantity <span class="text-danger">*</span>
                    </small>

                    <h2 class="fw-bold">
                        <?= $buy_quantity ?>
                    </h2>

                    <p class="text-danger small">
                        Maximum of <?= $product_details['quantity'] ?>
                    </p>
                </div>

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Payment
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        $
                    </span>

                    <input
                        type="number"
                        name="payment"
                        class="form-control"
                        required>

                </div>

            </div>

            <button
                type="submit"
                class="btn btn-success w-100">
                Pay
            </button>

        </form>

    </div>

</body>

</html>