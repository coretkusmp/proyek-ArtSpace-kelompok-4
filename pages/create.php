<?php
require_once __DIR__ . "/../config/auth.php";
requireLogin();

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
$themeClass = applyTheme(currentUser());
$selectedTypes = $old['types'] ?? [];
?>
<!DOCTYPE html>
<html lang="en" class="<?= $themeClass ?>">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Create - ArtSpace</title>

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
         <form method="post" action="/actions/posts/store.php" enctype="multipart/form-data" id="createForm">
            <div class="form-header">
               <label class="inputImage">Upload Image</label>
               <input type="file" class="inputImage" id="inputImage" name="picture" accept="image/png, image/jpg, image/jpeg, image/webp">
               <?php if (!empty($errors['picture'])): ?><small class="error"><?= htmlspecialchars($errors['picture']) ?></small><?php endif; ?>
               <img src="#" id="previewImage" alt="">
               <ul>
                  <li><label for="">Title</label> <input name="title" type="text" value="<?= htmlspecialchars($old['title'] ?? '') ?>">
                  <?php if (!empty($errors['title'])): ?><small class="error"><?= htmlspecialchars($errors['title']) ?></small><?php endif; ?>
                  </li>
                  <li><label for="">Description</label> <textarea name="description"><?= htmlspecialchars($old['description'] ?? '') ?></textarea></li>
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

            <span class="form-footer"><a href="/pages/home.php">Cancel</a> <button type="submit">Upload</button></span>
         </form>
      </div>
   </div>
   <?php require_once __DIR__ . "/../components/footer.php" ?>

</body>
<script src="/script/preview-image.js"></script>
<script src="/script/tag.js"></script>

</html>
