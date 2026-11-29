<?php
require_once __DIR__ . "/../../config/auth.php";
requireLogin();
$user = currentUser();
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);
$themeClass = applyTheme($user);
$avatar = $user['profile_picture'] ?? '';
?>
<!DOCTYPE html>
<html lang="en" class="<?= $themeClass ?>">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Edit Profile - ArtSpace</title>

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
   <link rel="stylesheet" href="/style/profile.css">

</head>

<body>
   <?php require_once __DIR__ . "/../../components/navbar.php" ?>
   <div class="content">
      <?php require_once __DIR__ . "/../../components/sidebar.php" ?>
      <div class="mainContent">
      <form action="/actions/users/update-profile.php" method="post" enctype="multipart/form-data">
      <ul>
         <li class="profile"><img src="<?= htmlspecialchars($avatar) ?>" alt="Profil" id="previewProfile"></li>
         <li><p><?= htmlspecialchars($user['username']) ?></p></li>
         <li><p><?= htmlspecialchars($user['email']) ?></p></li>
         <i class="fa-regular fa-camera"></i>
         <li><input name="profile_picture" id="profile-picture" type="file" accept="image/*"></li>
      </ul>

      <ul class="footer-profile edit-profile">
         <li>Ganti username <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>">
         <?php if (!empty($errors['username'])): ?><small class="error"><?= htmlspecialchars($errors['username']) ?></small><?php endif; ?>
         </li>
         <li>Ganti email <input type="text" name="email" value="<?= htmlspecialchars($user['email']) ?>">
         <?php if (!empty($errors['email'])): ?><small class="error"><?= htmlspecialchars($errors['email']) ?></small><?php endif; ?>
         </li>
      </ul>
      <button name="update" id="update-button" type="submit">Save</button>
      </form>
      </div>
   </div>
   <?php require_once __DIR__ . "/../../components/footer.php" ?>

</body>

</html>
