<?php
require "db.php";

$errors = [
    "full_name" => "",
    "email" => "",
    "username" => "",
    "password" => "",
    "confirm" => ""
];

$full_name = "";
$email = "";
$username = "";

if (isset($_POST['register'])) {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    $hasError = false;

    if (empty($full_name)) {
        $errors["full_name"] = "This field is required.";
        $hasError = true;
    }

    if (empty($email)) {
        $errors["email"] = "This field is required.";
        $hasError = true;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Please use a proper email format.";
        $hasError = true;
    } else {
        $checkEmail = $conn->prepare("SELECT * FROM users WHERE email = :email");
        $checkEmail->execute([':email' => $email]);

        if ($checkEmail->fetch(PDO::FETCH_ASSOC)) {
            $errors["email"] = "Email is already in use.";
            $hasError = true;
        }
    }

    if (empty($username)) {
        $errors["username"] = "This field is required.";
        $hasError = true;
    } else {
        $checkUsername = $conn->prepare("SELECT * FROM users WHERE username = :username");
        $checkUsername->execute([':username' => $username]);

        if ($checkUsername->fetch(PDO::FETCH_ASSOC)) {
            $errors["username"] = "Username is already in use.";
            $hasError = true;
        }
    }

    if (empty($password)) {
        $errors["password"] = "This field is required.";
        $hasError = true;
    }

    if (empty($confirm)) {
        $errors["confirm"] = "This field is required.";
        $hasError = true;
    } elseif (!empty($password) && $password !== $confirm) {
        $errors["confirm"] = "Passwords do not match.";
        $hasError = true;
    }

    if (!$hasError) {

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (full_name, email, username, password)
                                VALUES (:full_name, :email, :username, :password)");

        $stmt->execute([
            ':full_name' => $full_name,
            ':email' => $email,
            ':username' => $username,
            ':password' => $hashed
        ]);

        $full_name = "";
        $email = "";
        $username = "";

        header("Location: login.php?registered=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
        }

        .auth-card {
            max-width: 420px;
            width: 100%;
            border: none;
            border-radius: 14px;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px 12px;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #198754;
        }

        .error-text {
            color: #dc3545;
            font-size: 12px;
            margin-top: 4px;
        }

        .error-input {
            border-color: #dc3545 !important;
        }

        .title {
            font-weight: 600;
        }
    </style>
</head>

<body>

<div class="d-flex justify-content-center align-items-center vh-100">

    <div class="card shadow-sm p-4 auth-card">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="title m-0">Register</h3>

            <a href="index.php" class="btn btn-sm btn-outline-secondary">
                Back
            </a>
        </div>

        <form method="POST">

            <input name="full_name"
                   class="form-control mb-2 <?php echo $errors['full_name'] ? 'error-input' : ''; ?>"
                   placeholder="Full Name"
                   value="<?php echo htmlspecialchars($full_name); ?>">
            <div class="error-text"><?php echo $errors['full_name']; ?></div>

            <input name="email"
                   class="form-control mb-2 <?php echo $errors['email'] ? 'error-input' : ''; ?>"
                   placeholder="Email"
                   value="<?php echo htmlspecialchars($email); ?>">
            <div class="error-text"><?php echo $errors['email']; ?></div>

            <input name="username"
                   class="form-control mb-2 <?php echo $errors['username'] ? 'error-input' : ''; ?>"
                   placeholder="Username"
                   value="<?php echo htmlspecialchars($username); ?>">
            <div class="error-text"><?php echo $errors['username']; ?></div>

            <input type="password"
                   name="password"
                   class="form-control mb-2 <?php echo $errors['password'] ? 'error-input' : ''; ?>"
                   placeholder="Password">
            <div class="error-text"><?php echo $errors['password']; ?></div>

            <input type="password"
                   name="confirm"
                   class="form-control mb-3 <?php echo $errors['confirm'] ? 'error-input' : ''; ?>"
                   placeholder="Confirm Password">
            <div class="error-text"><?php echo $errors['confirm']; ?></div>

            <button name="register" class="btn btn-success w-100">
                Create Account
            </button>

        </form>

    </div>

</div>

</body>
</html>