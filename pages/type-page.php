<?php
require_once __DIR__ . "/../config/auth.php";
require_once __DIR__ . "/../repositories/posts-repository.php";

$category = trim($_GET['category'] ?? '');
$tags = ['Streetwear','Ilustrasi','3D','Foto Alam','Anime & Karakter','Karya Kreatif','Seni Digital','Wallpaper'];

$posts = ($category !== '' && in_array($category, $tags, true))
    ? getPostsByType($category)
    : getPosts();

$themeClass = applyTheme(currentUser());
?>
<!DOCTYPE html>
<html lang="id" class="<?= $themeClass ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Type Page - ArtSpace</title>
    <link rel="stylesheet" href="/style/base.css">
    <link rel="stylesheet" href="/style/type.css">
    <link rel="stylesheet" href="/style/posts.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-starry-night">
    <?php require_once __DIR__ . "/../components/navbar.php"; ?>
    <div class="content">
        <?php require_once __DIR__ . "/../components/sidebar.php"; ?>
        <main class="artspace-main type-main">
            <section class="category-list">
                <a href="/pages/type-page.php" class="<?= $category === '' ? 'category-active' : '' ?>">Semua</a>
                <?php foreach ($tags as $tag): ?>
                <a href="/pages/type-page.php?category=<?= urlencode($tag) ?>" class="<?= $category === $tag ? 'category-active' : '' ?>"><?= htmlspecialchars($tag) ?></a>
                <?php endforeach; ?>
            </section>
            <?php require_once __DIR__ . "/../components/posts.php"; ?>
        </main>
    </div>
    <?php require_once __DIR__ . "/../components/footer.php"; ?>
</body>
</html>