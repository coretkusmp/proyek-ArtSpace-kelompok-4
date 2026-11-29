<?php
require_once __DIR__ . "/../repositories/posts-repository.php";
$posts = getPosts();
?>

<!DOCTYPE html>
<html lang="en">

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
   <link rel="stylesheet" href="/style/admin.css">

</head>

<body class="bg-fish">
   <?php require_once __DIR__ . "/../components/navbar.php" ?>
   <div class="content">
      <?php require_once __DIR__ . "/../components/sidebar.php" ?>
      <div class="mainContent">
         <ul class="admin-posts">
            <a href="" class="add"><i class="fa-solid fa-plus"></i></a>
            <?php foreach ($posts as $post): ?>
               <li>
                  <div class="image-frame"><img src="<?= $post['picture'] ?>" alt=""></div> <div class="actions"><a href=""><i class="fa-regular fa-pen-to-square"></i></a> <a href=""><i class="fa-regular fa-trash-can"></i></a></div>
               </li>
            <?php endforeach; ?>
         </ul>
      </div>
   </div>

   <?php require_once __DIR__ . "/../components/footer.php" ?>

</body>

</html>