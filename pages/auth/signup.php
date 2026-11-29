<?php
require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../repositories/users-repository.php";
require_once __DIR__ . "/../../validations/user-validation.php";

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
   <title>Sign up - ArtSpace</title>

   <!-- font -->
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
   <link href='https://fonts.googleapis.com/css?family=Inter' rel='stylesheet'>
   <!-- font -->

   <link rel="stylesheet" href="/style/base.css">
   <link rel="stylesheet" href="/style/signup-login.css">
</head>

<body class="bg-ocean">
   <?php require_once __DIR__ . "/../../components/navbar.php" ?>

   <div class="title-and-form">
      <h1>ArtSpace</h1>

      <form method="POST" action="/actions/auth/signup.php">
         <div class="form-header">
            <div class="email-password-input">
               <label>Username:</label>
               <input type="text" value="<?= htmlspecialchars($old['username'] ?? '') ?>" name="username">
               <?php if (!empty($errors['username'])): ?><small class="error"><?= htmlspecialchars($errors['username']) ?></small><?php endif; ?>
            </div>
            <div class="email-password-input">
               <label>Email:</label>
               <input type="text" value="<?= htmlspecialchars($old['email'] ?? '') ?>" name="email">
               <?php if (!empty($errors['email'])): ?><small class="error"><?= htmlspecialchars($errors['email']) ?></small><?php endif; ?>
            </div>
            <div class="email-password-input">
               <label>Password:</label>
               <input type="password" name="password">
               <?php if (!empty($errors['password'])): ?><small class="error"><?= htmlspecialchars($errors['password']) ?></small><?php endif; ?>
            </div>
         </div>

         <div class="form-footer">
            <button type="submit">Sign Up</button>
            <div class="auth">
               <span>
                  <p>Already have account?</p><a href="login.php">Click here to Login!</a>
               </span>
            </div>
         </div>
      </form>
   </div>
</body>

</html>
