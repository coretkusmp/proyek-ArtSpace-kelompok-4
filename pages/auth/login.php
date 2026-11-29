<?php
require_once __DIR__ . "/../../config/auth.php";

if (isLoggedIn()) {
    header('Location: /pages/home.php');
    exit;
}

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
$themeClass = applyTheme();
?>
<!DOCTYPE html>
<html lang="en" class="<?= $themeClass ?>">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login - ArtSpace</title>

   <!-- font -->
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
   <link href='https://fonts.googleapis.com/css?family=Inter' rel='stylesheet'>
   <!-- font -->

   <link rel="stylesheet" href="/style/base.css">
   <link rel="stylesheet" href="/style/signup-login.css">

</head>

<body class="bg-starry-night">
   <?php require_once __DIR__ . "/../../components/navbar.php" ?>

   <div class="title-and-form">
      <h1>ArtSpace</h1>

      <form method="POST" action="/actions/auth/login.php">
         <div class="form-header">
            <div class="email-password-input">
               <label>Email:</label>
               <input type="text" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>">
               <?php if (!empty($errors['email'])): ?><small class="error"><?= htmlspecialchars($errors['email']) ?></small><?php endif; ?>
            </div>
            <div class="email-password-input">
               <label>Password:</label>
               <input type="password" name="password">
               <?php if (!empty($errors['password'])): ?><small class="error"><?= htmlspecialchars($errors['password']) ?></small><?php endif; ?>
            </div>
         </div>

         <div class="form-footer">
            <button type="submit">Login</button>
            <div class="auth">
               <span>
                  <p>Don't have any account?</p><a href="signup.php">Sign up here!</a>
               </span>

               <a href="" class="forgot">Forgot your password?</a>
            </div>
         </div>
      </form>
   </div>
</body>

</html>
