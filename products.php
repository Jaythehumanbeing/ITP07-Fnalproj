<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "navbar.php";

$response = file_get_contents("https://dummyjson.com/products");
$data = json_decode($response, true);
$products = $data['products'];

// extract unique categories
$categories = array_unique(array_column($products, 'category'));
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    .card-img-top {
        height: 200px;
        object-fit: cover;
    }
</style>
</head>

<body class="p-4">

<div class="container">

    <h2 class="mb-3">Products</h2>

    <!-- SEARCH + FILTER -->
    <div class="row mb-3">

        <div class="col-md-4">
            <input type="text" id="searchInput" class="form-control" placeholder="Search product...">
        </div>

        <div class="col-md-4">
            <select id="categoryFilter" class="form-select">
                <option value="all">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat; ?>">
                        <?php echo ucfirst($cat); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-4">
            <select id="priceSort" class="form-select">
                <option value="default">Sort by Price</option>
                <option value="low">Low → High</option>
                <option value="high">High → Low</option>
            </select>
        </div>

    </div>

    <!-- PRODUCTS GRID -->
    <div class="row" id="productGrid">

        <?php foreach ($products as $product): ?>

        <div class="col-md-4 mb-3 product-card"
             data-title="<?php echo strtolower($product['title']); ?>"
             data-category="<?php echo $product['category']; ?>"
             data-price="<?php echo $product['price']; ?>">

            <div class="card h-100 shadow-sm">

                <img src="<?php echo $product['thumbnail']; ?>" class="card-img-top">

                <div class="card-body">

                    <h5><?php echo $product['title']; ?></h5>

                    <p><strong>Category:</strong> <?php echo $product['category']; ?></p>
                    <p><strong>Price:</strong> $<?php echo $product['price']; ?></p>
                    <p><strong>Stock:</strong> <?php echo $product['stock']; ?></p>

                </div>

            </div>

        </div>

        <?php endforeach; ?>

    </div>

</div>

<script>
// SEARCH FILTER
document.getElementById("searchInput").addEventListener("input", function () {
    let value = this.value.toLowerCase();
    let cards = document.querySelectorAll(".product-card");

    cards.forEach(card => {
        let title = card.dataset.title;
        card.style.display = title.includes(value) ? "block" : "none";
    });
});

// CATEGORY FILTER
document.getElementById("categoryFilter").addEventListener("change", function () {
    let value = this.value;
    let cards = document.querySelectorAll(".product-card");

    cards.forEach(card => {
        let category = card.dataset.category;
        card.style.display =
            (value === "all" || category === value) ? "block" : "none";
    });
});

// PRICE SORT
document.getElementById("priceSort").addEventListener("change", function () {
    let grid = document.getElementById("productGrid");
    let cards = Array.from(document.querySelectorAll(".product-card"));

    let type = this.value;

    cards.sort((a, b) => {
        let priceA = parseFloat(a.dataset.price);
        let priceB = parseFloat(b.dataset.price);

        if (type === "low") return priceA - priceB;
        if (type === "high") return priceB - priceA;
        return 0;
    });

    cards.forEach(card => grid.appendChild(card));
});
</script>

</body>
</html>