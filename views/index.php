<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Bootstrap CDN-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">
    
    <!-- FontAwsomme CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"> 

    <!-- Custom Css -->
    <link rel="stylesheet" href="../assets/css/style.css">


</head>
<body class="bg-light">
   <div style="height: 100vh;">

   <div class="row h-100 m-0 justify-content-center align-items-center">
        <div class="col-md-4">

            <h1 class="text-primary fw-bold text-center mb-5">
                LOGIN
                <i class="fa-solid fa-right-to-bracket"></i>
            </h1>

            <form action="../actions/login.php" method="post">

                <div class="mb-3">
                    <label for="username" class="form-label">
                        Username
                    </label>

                    <input type="text" name="username" id="username" class="form-control" required autofocus>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>

                    <input type="password" name="password" id="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>

            <div class="text-center mt-3">
                <a href="registration.php" class="btn btn-danger">Create an Account</a>
            </div>
        </div>
   </div>
   </div> 

</body>
</html>