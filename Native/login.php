<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-card {
        width: 100%;
        max-width: 420px;
        border-radius: 15px;
    }

    .form-control:focus {
        box-shadow: 0 0 8px rgba(78, 115, 223, 0.5);
        border-color: #4e73df;
    }

    .btn-custom {
        background-color: #4e73df;
        transition: 0.3s;
    }

    .btn-custom:hover {
        background-color: #2e59d9;
    }
    </style>
</head>

<body>

    <div class="card login-card shadow-lg p-4">
        <h2 class="text-center text-primary mb-4">Welcome Back </h2>

        <?php
        if (isset($_GET["message"])) {
            echo "<div class='alert alert-danger text-center'>" . $_GET["message"] . "</div>";
        }
        ?>

        <form action="server.php" method="post">

            <div class="mb-3">
                <label class="form-label" for="email">User Email</label>
                <input class="form-control" type="email" name="email" id="email" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">User Password</label>
                <input class="form-control" type="password" name="password" id="password" required>
            </div>
            <button name="btn-login" type="submit" class="btn btn-custom text-white w-100 py-2 mt-3">
                Login
            </button>
        </form>
        <p class="text-center mt-3 mb-0">
            Don't have an account?
            <a href="register.php" class="text-decoration-none text-primary">
                Register
            </a>
        </p>
    </div>

</body>

</html>