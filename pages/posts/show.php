<?php
require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../repositories/posts-repository.php";

$postId = (int) ($_GET['id'] ?? 0);
$post = getPost($postId);

if (!$post) {
    header('Location: /pages/home.php');
    exit;
}

incrementView($postId);
$post = getPost($postId);

$title = $post['title'];
$userVote = 0;
if (isLoggedIn()) {
    $userVote = getUserVote($_SESSION['user_id'], $postId);
}

$types = [];
if (!empty($post['types'])) {
    $types = is_string($post['types']) ? explode(',', $post['types']) : (array) $post['types'];
}
$themeClass = applyTheme(currentUser());
?>
<!DOCTYPE html>
<html lang="en" class="<?= $themeClass ?>">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title><?= htmlspecialchars($title) ?></title>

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
   <link rel="stylesheet" href="/style/show.css">

</head>

<body>
   <?php require_once __DIR__ . "/../../components/navbar.php" ?>
   <div class="content">
      <?php require_once __DIR__ . "/../../components/sidebar.php" ?>
      <ul class="mainContent">
         <li>
            <div class="image">
               <img src="<?= htmlspecialchars($post['picture']) ?>" alt="">
            </div>
         </li>
         <li>
            <div class="description">
               <h1><?= htmlspecialchars($post['title']) ?></h1>
               <h2><?= htmlspecialchars($post['description'] ?? '') ?></h2>
               <div class="tags">
                  <ul>
                     <?php foreach ($types as $tag): ?>
                        <li><?= htmlspecialchars(trim($tag)) ?></li>
                     <?php endforeach; ?>

                     <ul class="userInteraction">
                        <span class="upDownVote">
                           <li>
                              <?php if (isLoggedIn()): ?>
                              <form method="post" action="/actions/posts/vote.php" style="display:inline">
                                 <input type="hidden" name="post_id" value="<?= $postId ?>">
                                 <input type="hidden" name="vote" value="1">
                                 <button type="submit"><i class="fa-solid fa-angle-up"></i> <p><?= (int) $post['upvote'] ?></p></button>
                              </form>
                              <?php else: ?>
                              <a href="/pages/auth/login.php"><button type="button"><i class="fa-solid fa-angle-up"></i> <p><?= (int) $post['upvote'] ?></p></button></a>
                              <?php endif; ?>
                              <p></p>
                           </li>
                           <li>
                              <?php if (isLoggedIn()): ?>
                              <form method="post" action="/actions/posts/vote.php" style="display:inline">
                                 <input type="hidden" name="post_id" value="<?= $postId ?>">
                                 <input type="hidden" name="vote" value="-1">
                                 <button type="submit"><i class="fa-solid fa-angle-down"></i> <p><?= (int) $post['downvote'] ?></p></button>
                              </form>
                              <?php else: ?>
                              <a href="/pages/auth/login.php"><button type="button"><i class="fa-solid fa-angle-down"></i> <p><?= (int) $post['downvote'] ?></p></button></a>
                              <?php endif; ?>
                              <p></p>
                           </li>
                        </span>
                        <li class="share"><button type="button"><i class="fa-solid fa-share-nodes"></i></button></li>
                     </ul>
                  </ul>
               </div>
         </li>

   </div>
   </ul>
   </div>
   <?php require_once __DIR__ . "/../../components/footer.php" ?>
</body>

</html>
