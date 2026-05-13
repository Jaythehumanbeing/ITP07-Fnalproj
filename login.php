<?php
session_start();
require "db.php";

$error = "";
$input = "";

if (isset($_POST['login'])) {

    $input = trim($_POST['input']);
    $password = $_POST['password'];

    if (empty($input) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {

        $stmt = $conn->prepare("SELECT * FROM users WHERE email = :input OR username = :input");
        $stmt->execute([':input' => $input]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Invalid email/username or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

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

        .password-wrapper {
            position: relative;
        }

        .toggle-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            font-size: 14px;
            cursor: pointer;
            color: #6c757d;
        }
    </style>
</head>

<body>

<div class="d-flex justify-content-center align-items-center vh-100">

    <div class="card shadow-sm p-4 card-box">

        <h3 class="mb-3 text-center">Login</h3>

        <?php if (isset($_GET['registered'])): ?>
            <div class="alert alert-success">
                Registration successful. You may now login.
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input name="input"
                   class="form-control mb-3"
                   placeholder="Email or Username"
                   value="<?php echo htmlspecialchars($input); ?>"
                   required>

            <!-- PASSWORD WITH TOGGLE -->
            <div class="password-wrapper mb-3">
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control"
                       placeholder="Password"
                       required>

                <button type="button" class="toggle-btn" onclick="togglePassword()">
                    Show
                </button>
            </div>

            <button name="login" class="btn btn-primary w-100">
                Login
            </button>

        </form>

        <div class="text-center mt-3">

            <a href="index.php" class="text-decoration-none d-block mb-1">
                ← Back to Home
            </a>

            <small class="text-muted">
                Don't have an account?
                <a href="register.php">Register here</a>
            </small>

        </div>

    </div>

</div>

<script>
function togglePassword() {
    const password = document.getElementById("password");
    const btn = event.target;

    if (password.type === "password") {
        password.type = "text";
        btn.textContent = "Hide";
    } else {
        password.type = "password";
        btn.textContent = "Show";
    }
}
</script>

</body>
</html>