<?php
require_once __DIR__ . "/../../config/auth.php";
requireLogin();
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);
$themeClass = applyTheme(currentUser());
?>
<!DOCTYPE html>
<html lang="en" class="<?= $themeClass ?>">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Change Password - ArtSpace</title>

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
         <form action="/actions/users/change-password.php" method="post" class="change-password">
            <ul>
               <li>Password lama<input type="password" name="old_password">
               <?php if (!empty($errors['old_password'])): ?><small class="error"><?= htmlspecialchars($errors['old_password']) ?></small><?php endif; ?>
               </li>
               <li>Password baru<input type="password" name="new_password">
               <?php if (!empty($errors['new_password'])): ?><small class="error"><?= htmlspecialchars($errors['new_password']) ?></small><?php endif; ?>
               </li>
               <li>Konfirmasi password baru<input type="password" name="confirm_password">
               <?php if (!empty($errors['confirm_password'])): ?><small class="error"><?= htmlspecialchars($errors['confirm_password']) ?></small><?php endif; ?>
               </li>
               <a href="safety.php" class="cancel">cancel</a>
               <input type="submit" value="Simpan">
            </ul>
         </form>
      </div>
   </div>
   <?php require_once __DIR__ . "/../../components/footer.php" ?>

</body>

</html>
