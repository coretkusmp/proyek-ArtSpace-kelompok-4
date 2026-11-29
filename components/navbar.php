<?php
require_once __DIR__ . '/../config/auth.php';
$navUser = currentUser();
?>
<nav>
      
   <ul>
      <a href="/index.php">
         <li class="navbarTitle">
            ArtSpace
         </li>
      </a>
      
      <a href="/pages/home.php">
         <li class="defaultButton">
            Home
         </li>
      </a>
   
      <a href="/pages/explore.php">
         <li class="defaultButton">
            Explore
         </li>
      </a>

      <a href="/pages/explore.php">
         <li class="search">
            <input class="searchInput" type="Search" placeholder="Search">
         </li>
      </a>

      <a href="/pages/create.php">
         <li class="defaultButton">
            Create
         </li>
      </a>

      <a href="/pages/news/">
         <li class="defaultButton">
            News
         </li>
      </a>

      <?php if ($navUser): ?>
         <a href="/pages/settings/profile.php">
            <li class="loginSignUpButton user-nav">
               <?php if (!empty($navUser['profile_picture'])): ?>
                  <img src="<?= htmlspecialchars($navUser['profile_picture']) ?>" alt="" class="nav-avatar">
               <?php endif; ?>
               <?= htmlspecialchars($navUser['username']) ?>
            </li>
         </a>
         <a href="/actions/auth/logout.php">
            <li class="loginSignUpButton">
               Logout
            </li>
         </a>
      <?php else: ?>
         <a href="/pages/auth/login.php">
            <li class="loginSignUpButton">
               Log in
            </li>
         </a>

         <a href="/pages/auth/signup.php">
            <li class="loginSignUpButton">
               Sign up
            </li>
         </a>
      <?php endif; ?>

   </ul>

   </nav>
