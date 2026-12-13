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
    <title>Edit Product</title>

    <!-- Bootstrap CDN-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">

    <!-- FontAwsomme CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

    <!-- Custom Css -->
    <link rel="stylesheet" href="../assets/css/style.css">


</head>

<body class="bg-light">
    <div class="container mt-5" style="max-width:500px;">
        <h1 class="text-warning fw-bold mb-5">
            <i class="fa-regular fa-pen-to-square"></i>
            Edit Product
        </h1>

        <form action="../actions/edit-product.php" method="post">

            <input type="hidden" name="id" value="<?= $product_details['id'] ?>">

            <div class="mb-4">
                <label class="form-label">Product Name</label>

                <input type="text" name="product_name" class="form-control" value="<?= $product_details['product_name'] ?>" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">Price</label>

                    <div class="input-group">
                        <span class="input-group-text">$</span>

                        <input type="number" step="0.01" name="price" class="form-control" value="<?= $product_details['price'] ?>" required>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <label class="form-label">Quantity</label>
                    <input type="number" name="quantity" class="form-control" value="<?= $product_details['quantity'] ?>" required>
                </div>
            </div>

            <button type="submit" class="btn btn-warning w-100">Edit</button>

    </form>
    </div>


</body>

</html>