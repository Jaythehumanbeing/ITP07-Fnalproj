<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "navbar.php";

$username = $_SESSION['username'];

$response = file_get_contents("https://dummyjson.com/carts");
$data = json_decode($response, true);
$carts = $data['carts'];
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

<div class="container">

    <h2 class="mb-1">All Carts</h2>
    <p class="mb-4">Welcome, <?php echo $username; ?></p>

    <?php foreach ($carts as $cart): ?>

        <div class="card mb-3 p-3">

            <h5>Cart ID: <?php echo $cart['id']; ?></h5>
            <p><strong>User ID:</strong> <?php echo $cart['userId']; ?></p>
            <p><strong>Total Products:</strong> <?php echo $cart['totalProducts']; ?></p>
            <p><strong>Total Price:</strong> $<?php echo $cart['total']; ?></p>

            <hr>

            <h6>Products:</h6>

            <?php foreach ($cart['products'] as $item): ?>
                <div class="border p-2 mb-2">
                    <p><strong>Product ID:</strong> <?php echo $item['id']; ?></p>
                    <p><strong>Quantity:</strong> <?php echo $item['quantity']; ?></p>
                    <p><strong>Price:</strong> $<?php echo $item['price']; ?></p>
                    <p><strong>Total:</strong> $<?php echo $item['total']; ?></p>
                </div>
            <?php endforeach; ?>

        </div>

    <?php endforeach; ?>

</div>

</body>
</html>