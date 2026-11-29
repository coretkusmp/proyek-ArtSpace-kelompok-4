<?php
require_once __DIR__ . "/../../config/auth.php";
requireLogin();
$user = currentUser();
$themeClass = applyTheme($user);
$avatar = $user['profile_picture'] ?? '';
?>
<!DOCTYPE html>
<html lang="en" class="<?= $themeClass ?>">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Profile - ArtSpace</title>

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
         <form action="">
            <ul>
               <li class="profile"><img src="<?= htmlspecialchars($avatar) ?>" alt="Profil"></li>
               <li><p><?= htmlspecialchars($user['username']) ?></p></li>
               <li><p><?= htmlspecialchars($user['email']) ?></p></li>
               <i class="fa-regular fa-camera"></i>
               <li><input name="profile-picture" id="profile-picture" type="file" style="display:none"></li>
            </ul>
            
            <ul class="footer-profile">
               <a href="edit-profile.php"><li><button type="button"><i></i> Edit Profil</button></li></a>
               <a href="/pages/admin.php"><li><button type="button"><i></i> Kelola Postingan</button></li></a>
               <a href="/actions/auth/logout.php"><li><button type="button"><i></i> Logout</button></li></a>
               <a href="/actions/users/delete-account.php" onclick="return confirm('Yakin hapus akun? Semua postingan akan ikut terhapus.')"><li><button type="button"><i></i> Delete Account</button></li></a>
            </ul>
         </form>
      </div>
   </div>
   <?php require_once __DIR__ . "/../../components/footer.php" ?>
</body>

</html>
