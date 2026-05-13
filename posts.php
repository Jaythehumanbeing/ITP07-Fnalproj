<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "navbar.php";

$response = file_get_contents("https://dummyjson.com/posts");
$data = json_decode($response, true);
$posts = $data['posts'];
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<div class="container">

    <h2 class="mb-4">Posts</h2>

    <?php foreach ($posts as $post): ?>

    <div class="card mb-3 shadow-sm">

        <div class="card-body">

            <!-- TITLE -->
            <h5 class="card-title">
                <?php echo $post['title']; ?>
            </h5>

            <!-- BODY PREVIEW -->
            <p class="card-text text-muted">
                <?php echo substr($post['body'], 0, 120) . "..."; ?>
            </p>

            <!-- TAGS -->
            <p class="mb-1">
                <strong>Tags:</strong>
                <?php echo implode(", ", $post['tags']); ?>
            </p>

            <!-- REACTIONS (SAFE) -->
            <p class="mb-0">
                <strong>Reactions:</strong>
                <?php 
                    if (is_array($post['reactions'])) {
                        echo "Likes: " . ($post['reactions']['likes'] ?? 0);
                        echo " | Dislikes: " . ($post['reactions']['dislikes'] ?? 0);
                    } else {
                        echo $post['reactions'];
                    }
                ?>
            </p>

        </div>

    </div>

    <?php endforeach; ?>

</div>

</body>
</html>