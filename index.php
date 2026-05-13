
<!DOCTYPE html>
<html>
<head>
    <title>DummyJSON API Web App</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }

        .card-box {
            max-width: 420px;
            width: 100%;
            border-radius: 12px;
        }
    </style>
</head>

<body>

<div class="d-flex justify-content-center align-items-center vh-100">

    <div class="card shadow-sm p-4 card-box text-center">

        <!-- TITLE -->
        <h2 class="mb-2">DummyJSON API Web App</h2>

        <!-- DESCRIPTION -->
        <p class="text-muted mb-4">
            Explore products, users, carts, and posts.<br>
            Please create an account to continue.
        </p>

        <!-- PRIMARY ACTION -->
        <a href="register.php" class="btn btn-success w-100 mb-3">
            Create Account
        </a>

        <!-- SECONDARY LINK -->
        <p class="mb-0">
            Already have an account?
            <a href="login.php" class="text-decoration-none">
                Login here
            </a>
        </p>

    </div>

</div>

</body>
</html>