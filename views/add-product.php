<?php 
session_start();

if(!isset($_SESSION['id'])){
    header('location: index.php');
    exit;
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>

    <!-- Bootstrap CDN-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">

    <!-- FontAwsomme CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

    <!-- Custom Css -->
    <link rel="stylesheet" href="../assets/css/style.css">


</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <h1 class="text-info fw-bold mb-5">
            <i class="fa-solid fa-box"></i>
            Add Product
        </h1>

        <form action="../actions/add-product.php" method="post">

            <div class="mb-4">
                <label class="form-label">Product Name</label>
                <input type="text" name="product_name" class="form-control" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">Price</label>

                    <div class="input-group">
                        <span class="input-group-text">$</span>

                        <input type="number" step="0.01" name="price" class="form-control" required>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <label class="form-label">Quantity</label>

                    <input type="number" name="quantity" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn btn-info w-100">Add</button>
        </form>
    </div>

</body>
</html>