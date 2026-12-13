<?php

session_start();

require_once "../classes/Product.php";

$product = new Product();

$all_products = $product->getAllProducts();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <!-- Bootstrap CDN-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">

    <!-- FontAwsomme CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

    <!-- Custom Css -->
    <link rel="stylesheet" href="../assets/css/style.css">


</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold">Product List</h1>

            <a href="add-product.php" class="text-info text-decoration-none">
                <i class="fa-solid fa-plus fa-3x"></i>
            </a>
        </div>

        <?php
        if ($all_products->num_rows > 0) {
        ?>

            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    while ($product = $all_products->fetch_assoc()) {
                    ?>

                        <tr>
                            <td><?= $product['id'] ?></td>
                            <td><?= $product['product_name'] ?></td>
                            <td><?= $product['price'] ?></td>
                            <td><?= $product['quantity'] ?></td>

                            <td>
                                <a href="edit-product.php?id=<?= $product['id'] ?>" class="btn btn-warning btn-sm">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                <a href="../actions/delete-product.php?id=<?= $product['id'] ?>" class="btn btn-danger btn-sm">
                                    <i class="fa-solid fa-trash"></i>
                                </a>

                                <a href="buy-product.php?id=<?= $product['id'] ?>" class="btn btn-success btn-sm ms-5">
                                    <i class="fa-solid fa-cash-register"></i>
                                </a>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>

        <?php
        } else {
        ?>


            <div class="bg-dark text-center py-5">

                <h1 class="text-danger fw-bold">No Records Found</h1>

                <i class="fa-regular fa-circle-xmark text-danger" style="font-size: 120px;"></i>
            </div>
        <?php
        }
        ?>
    </div>

</body>

</html>