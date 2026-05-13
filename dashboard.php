<?php
require "auth_gate.php";
include "navbar.php";

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background-color: #f8f9fa;
    }

    .dashboard-title {
        font-weight: 600;
    }

    .welcome-text {
        color: #6c757d;
    }

    .card {
        border: none;
        border-radius: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .btn {
        border-radius: 8px;
    }
</style>

</head>

<body class="p-4">

<div class="container">

    <!-- HEADER -->
    <div class="mb-4">
        <h2 class="dashboard-title">Dashboard</h2>
        <p class="welcome-text mb-0">
            Welcome, <strong><?php echo htmlspecialchars($username); ?></strong>
        </p>
    </div>

    <!-- CARDS -->
    <div class="row">

        <!-- PRODUCTS -->
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm p-4 text-center h-100">
                <h5>Products</h5>
                <a href="products.php" class="btn btn-primary mt-3 w-100">View</a>
            </div>
        </div>

        <!-- USERS -->
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm p-4 text-center h-100">
                <h5>Users</h5>
                <a href="users.php" class="btn btn-success mt-3 w-100">View</a>
            </div>
        </div>

        <!-- POSTS -->
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm p-4 text-center h-100">
                <h5>Posts</h5>
                <a href="posts.php" class="btn btn-warning mt-3 w-100">View</a>
            </div>
        </div>

        <!-- CARTS -->
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm p-4 text-center h-100">
                <h5>Carts</h5>
                <a href="users.php" class="btn btn-dark mt-3 w-100">View</a>
            </div>
        </div>

    </div>

</div>

</body>
</html>