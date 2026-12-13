<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <!-- Bootstrap CDN-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">

    <!-- FontAwsomme CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

    <!-- Custom Css -->
    <link rel="stylesheet" href="../assets/css/style.css">


</head>

<body class="bg-light">

    <div style="height: 100vh;">
        <div class="row h-100 m-0">
            <div class="container mt-5" style="max-width: 900px;">

                <h1 class="text-danger fw-bold mb-5">
                    <i class="fa-solid fa-user-plus me-2"></i>REGISTER
                </h1>

                <form action="../actions/register.php" method="post">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first-name" class="form-label">First Name</label>

                            <input type="text" name="first_name" id="first-name" class="form-control" required autofocus>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="last-name" class="form-label">Last Name</label>

                            <input type="text" name="last_name" id="last-name" class="form-control" required>
                        </div>
                    </div>

                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>

                            <input type="text" name="username" id="username" class="form-control" maxlength="15" required>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>

                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-danger w-100">Register</button>
                </form>
            </div>
        </div>
    </div>
    </div>

</body>

</html>