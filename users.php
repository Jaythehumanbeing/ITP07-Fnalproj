<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "navbar.php";

$response = file_get_contents("https://dummyjson.com/users");
$data = json_decode($response, true);
$users = $data['users'];
?>

<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="p-4">

<div class="container">

    <h2 class="mb-4">Users List</h2>

    <div class="row">

        <?php foreach ($users as $user): ?>

        <div class="col-md-4 mb-4">
            <div class="card p-3 h-100 text-center">

                <img src="<?php echo $user['image']; ?>" 
                     class="rounded-circle mx-auto mb-3"
                     width="90" height="90">

                <h5>
                    <?php echo $user['firstName'] . " " . $user['lastName']; ?>
                </h5>

                <p class="mb-1">
                    <strong>Email:</strong> <?php echo $user['email']; ?>
                </p>

                <p class="mb-1">
                    <strong>Age:</strong> <?php echo $user['age']; ?>
                </p>

                <p class="mb-3">
                    <strong>Phone:</strong> <?php echo $user['phone']; ?>
                </p>

                <a href="user_cart.php?user_id=<?php echo $user['id']; ?>" 
                   class="btn btn-primary w-100">
                    View Cart
                </a>

            </div>
        </div>

        <?php endforeach; ?>

    </div>

</div>

</body>
</html>