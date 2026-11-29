<?php
require_once __DIR__ . "/../../config/auth.php";
requireLogin();
$user = currentUser();
$enabled = !empty($user['notifications_enabled']);
$muted = !empty($user['notifications_muted']);
$themeClass = applyTheme($user);
?>
<!DOCTYPE html>
<html lang="en" class="<?= $themeClass ?>">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Notifications - ArtSpace</title>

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
   <link rel="stylesheet" href="/style/settings.css">

</head>

<body>
   <?php require_once __DIR__ . "/../../components/navbar.php" ?>
   <div class="content">
      <?php require_once __DIR__ . "/../../components/sidebar.php" ?>
      <div class="mainContent">
         <form action="/actions/users/update-notifications.php" method="post">
            <ul class="setting-options">
               <li>Nyalakan notifikasi
                  <input class="checkbox" type="checkbox" name="notifications_enabled" <?= $enabled ? 'checked' : '' ?> onchange="this.form.submit()">
                  <div class="slider"><div class="circle"></div></div>
               </li>
               <li>Senyapkan notifikasi
                  <input class="checkbox" type="checkbox" name="notifications_muted" <?= $muted ? 'checked' : '' ?> onchange="this.form.submit()">
                  <div class="slider"><div class="circle"></div></div>
               </li>
            </ul>
         </form>
      </div>
   </div>
   <?php require_once __DIR__ . "/../../components/footer.php" ?>

</body>

</html>
