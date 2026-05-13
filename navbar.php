<?php
if (!isset($_SESSION)) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3 mb-4">
    <a class="navbar-brand" href="dashboard.php">ITP07 FinalProj</a>

    <div class="ms-auto d-flex align-items-center">

        <span class="text-white me-3">
            <?php echo $username; ?>
        </span>

        <a href="dashboard.php" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
        <a href="products.php" class="btn btn-outline-light btn-sm me-2">Products</a>
        <a href="users.php" class="btn btn-outline-light btn-sm me-2">Users</a>
        <a href="posts.php" class="btn btn-outline-light btn-sm me-2">Posts</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>

    </div>
</nav>