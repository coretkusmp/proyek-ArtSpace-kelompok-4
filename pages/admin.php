<?php
require_once __DIR__ . "/../config/auth.php";
require_once __DIR__ . "/../repositories/posts-repository.php";
requireLogin();

$user = currentUser();
$posts = getPostsByUser($user['id']);
$themeClass = applyTheme($user);
?>
<!DOCTYPE html>
<html lang="en" class="<?= $themeClass ?>">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Kelola Postingan - ArtSpace</title>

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
   <link rel="stylesheet" href="/style/admin.css">

</head>

<body class="bg-fish">
   <?php require_once __DIR__ . "/../components/navbar.php" ?>
   <div class="content">
      <?php require_once __DIR__ . "/../components/sidebar.php" ?>
      <div class="mainContent">
         <ul class="admin-posts">
            <a href="/pages/create.php" class="add"><i class="fa-solid fa-plus"></i></a>
            <?php foreach ($posts as $post): ?>
               <li>
                  <div class="image-frame"><img src="<?= htmlspecialchars($post['picture']) ?>" alt=""></div>
                  <div class="actions">
                     <a href="/pages/edit.php?id=<?= (int) $post['id'] ?>"><i class="fa-regular fa-pen-to-square"></i></a>
                     <a href="/actions/posts/delete.php?id=<?= (int) $post['id'] ?>" onclick="return confirm('Hapus postingan ini?')"><i class="fa-regular fa-trash-can"></i></a>
                  </div>
               </li>
            <?php endforeach; ?>
         </ul>
      </div>
   </div>

   <?php require_once __DIR__ . "/../components/footer.php" ?>

</body>

</html>
