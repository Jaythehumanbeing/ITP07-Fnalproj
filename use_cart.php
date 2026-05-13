<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "navbar.php";

$username = $_SESSION['username'];

if (!isset($_GET['user_id'])) {
    die("No user selected.");
}

$userId = $_GET['user_id'];

/* =========================
   FETCH CARTS
========================= */
$cartsResponse = file_get_contents("https://dummyjson.com/carts");
$cartsData = json_decode($cartsResponse, true);
$carts = $cartsData['carts'];

/* =========================
   FETCH PRODUCTS (FOR NAMES)
========================= */
$productsResponse = file_get_contents("https://dummyjson.com/products");
$productsData = json_decode($productsResponse, true);

$productMap = [];
foreach ($productsData['products'] as $product) {
    $productMap[$product['id']] = $product;
}

/* =========================
   FIND USER CART
========================= */
$selectedCart = null;

foreach ($carts as $cart) {
    if ($cart['userId'] == $userId) {
        $selectedCart = $cart;
        break;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .cart-item {
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 12px;
            background: #fff;
            transition: 0.2s;
        }

        .cart-item:hover {
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }

        .cart-summary {
            background: #f8f9fa;
            border-radius: 10px;
        }

        .product-title {
            font-weight: 600;
        }
    </style>
</head>

<body class="p-4">

<div class="container">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h2 class="mb-0">Cart Details</h2>
            <small class="text-muted">
                Welcome, <?php echo htmlspecialchars($username); ?>
            </small>
        </div>

        <a href="users.php" class="btn btn-secondary">
            ← Back to Users
        </a>

    </div>

<?php if ($selectedCart): ?>

    <!-- SUMMARY -->
    <div class="card p-3 mb-4 cart-summary shadow-sm">

        <h5>Cart ID: <?php echo $selectedCart['id']; ?></h5>

        <div class="row">
            <div class="col-md-6">
                <strong>Total Products:</strong>
                <?php echo $selectedCart['totalProducts']; ?>
            </div>

            <div class="col-md-6">
                <strong>Total Price:</strong>
                $<?php echo $selectedCart['total']; ?>
            </div>
        </div>

    </div>

    <!-- PRODUCTS -->
    <h5 class="mb-3">Products in Cart</h5>

    <div class="row">

    <?php foreach ($selectedCart['products'] as $item):

        $productId = $item['id'];
        $product = $productMap[$productId] ?? null;

        $title = $product['title'] ?? "Unknown Product (ID: $productId)";
    ?>

        <div class="col-md-6 mb-3">

            <div class="cart-item">

                <div class="product-title mb-1">
                    <?php echo $title; ?>
                </div>

                <small class="text-muted">
                    Product ID: <?php echo $productId; ?>
                </small><br>

                <small>
                    Quantity: <?php echo $item['quantity']; ?>
                </small><br>

                <small>
                    Price: $<?php echo $item['price']; ?>
                </small><br>

                <strong>
                    Total: $<?php echo $item['total']; ?>
                </strong>

            </div>

        </div>

    <?php endforeach; ?>

    </div>

<?php else: ?>

    <div class="alert alert-warning">
        No cart found for this user.
    </div>

<?php endif; ?>

</div>

</body>
</html>