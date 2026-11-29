<?php
require_once __DIR__ . "/../config/auth.php";
require_once __DIR__ . "/../repositories/posts-repository.php";
requireLogin();

$postId = (int) ($_GET['id'] ?? 0);
$post = getPost($postId);

if (!$post || (int) $post['posted_by'] !== (int) $_SESSION['user_id']) {
    header('Location: /pages/admin.php');
    exit;
}

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

$title = $old['title'] ?? $post['title'];
$description = $old['description'] ?? ($post['description'] ?? '');
$selectedTypes = $old['types'] ?? [];
if (empty($selectedTypes) && !empty($post['types'])) {
    $selectedTypes = is_string($post['types']) ? explode(',', $post['types']) : (array) $post['types'];
}
$themeClass = applyTheme(currentUser());
?>
<!DOCTYPE html>
<html lang="en" class="<?= $themeClass ?>">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Edit - ArtSpace</title>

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
   <link rel="stylesheet" href="/style/create.css">

</head>

<body class="bg-ocean">
   <?php require_once __DIR__ . "/../components/navbar.php" ?>
   <div class="content">
      <?php require_once __DIR__ . "/../components/sidebar.php" ?>
      <div class="mainContent">
         <form method="post" action="/actions/posts/update.php" enctype="multipart/form-data" id="createForm">
            <input type="hidden" name="id" value="<?= (int) $post['id'] ?>">
            <div class="form-header">
               <label class="inputImage">Upload Image</label>
               <input type="file" class="inputImage" id="inputImage" name="picture" accept="image/png, image/jpg, image/jpeg, image/webp">
               <?php if (!empty($errors['picture'])): ?><small class="error"><?= htmlspecialchars($errors['picture']) ?></small><?php endif; ?>
               <img src="<?= htmlspecialchars($post['picture'] ?? '#') ?>" id="previewImage" alt="" style="<?= empty($post['picture']) ? 'display:none' : '' ?>">
               <ul>
                  <li><label for="">Title</label> <input name="title" type="text" value="<?= htmlspecialchars($title) ?>">
                  <?php if (!empty($errors['title'])): ?><small class="error"><?= htmlspecialchars($errors['title']) ?></small><?php endif; ?>
                  </li>
                  <li><label for="">Description</label> <textarea name="description"><?= htmlspecialchars($description) ?></textarea></li>
               </ul>
            </div>
            <div class="tags">
               <label for="">Tag</label>
               <ul>
                  <?php
                  $allTags = ['Streetwear','Ilustrasi','3D','Foto Alam','Anime & Karakter','Karya Kreatif','Seni Digital','Wallpaper'];
                  foreach ($allTags as $i => $tag):
                     $sel = in_array($tag, $selectedTypes) ? ' selected' : '';
                  ?>
                  <li onclick="toggleTag(<?= $i ?>)" class="tag<?= $sel ?>" data-value="<?= htmlspecialchars($tag) ?>"><?= htmlspecialchars($tag) ?></li>
                  <?php endforeach; ?>
               </ul>
               <div id="typesInputs"></div>
            </div>

            <span class="form-footer"><a href="/pages/admin.php">Cancel</a> <button type="submit">Upload</button></span>
         </form>
      </div>
   </div>
   <?php require_once __DIR__ . "/../components/footer.php" ?>

</body>
<script src="/script/preview-image.js"></script>
<script src="/script/tag.js"></script>

</html>
