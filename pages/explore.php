<?php
require_once __DIR__ . "/../config/auth.php";
require_once __DIR__ . "/../repositories/posts-repository.php";
$q = trim($_GET["q"] ?? "");
$sort = in_array($_GET["sort"] ?? "", ["asc", "desc"], true) ? $_GET["sort"] : "";
$sortAsc = $sort === "asc" ? "" : "asc";
$sortDesc = $sort === "desc" ? "" : "desc";
$posts = $q !== "" ? searchPosts($q, $sort) : getPosts($sort);
$themeClass = applyTheme(currentUser());
?>

<!DOCTYPE html>
<html lang="en" class="<?= $themeClass ?>">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Explore - ArtSpace</title>

   <!-- font -->
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
   <link href='https://fonts.googleapis.com/css?family=Inter' rel='stylesheet'>
   <!-- font -->

   <!-- icon -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

   <!-- icon -->

   <link rel="stylesheet" href="/style/base.css">
   <link rel="stylesheet" href="/style/home.css">
   <link rel="stylesheet" href="/style/posts.css">
   <link rel="stylesheet" href="/style/explore.css">

</head>

<body class="bg-fish">
   <?php require_once __DIR__ . "/../components/navbar.php" ?>
   <div class="content">
      <?php require_once __DIR__ . "/../components/sidebar.php" ?>
      <div>
         <div class="search">
            <form method="get" action="/pages/explore.php" style="margin:0;display:contents;">
               <input class="searchInput" type="search" name="q" placeholder="Search" value="<?= htmlspecialchars($q) ?>">
               <?php if ($sort !== ""): ?>
                  <input type="hidden" name="sort" value="<?= $sort ?>">
               <?php endif; ?>
            </form>
            <span class="search-tools">
               <a href="/pages/type-page.php" style="color: black;"><i class="fa-solid fa-filter"></i></a>
               <a href="/pages/explore.php?<?= http_build_query(array_filter(["q" => $q, "sort" => $sortAsc])) ?>" title="Urutkan A-Z" class="<?= $sort === "asc" ? "sort-active" : "" ?>"><i class="fa-solid fa-arrow-up-wide-short"></i></a>
               <a href="/pages/explore.php?<?= http_build_query(array_filter(["q" => $q, "sort" => $sortDesc])) ?>" title="Urutkan Z-A" class="<?= $sort === "desc" ? "sort-active" : "" ?>"><i class="fa-solid fa-arrow-down-wide-short"></i></a>
            </span>
         </div>
         <?php require_once __DIR__ . "/../components/posts.php"; ?>
      </div>
   </div>
   <?php require_once __DIR__ . "/../components/footer.php" ?>

</body>

</html>