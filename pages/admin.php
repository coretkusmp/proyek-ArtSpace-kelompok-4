<?php
require_once '../config/database.php';

$postsQuery = $pdo->query("SELECT * FROM posts");
$posts = $postsQuery->fetchAll(PDO::FETCH_ASSOC);

$usersQuery = $pdo->query("SELECT * FROM users");
$users = $usersQuery->fetchAll(PDO::FETCH_ASSOC);

$newsQuery = $pdo->query("SELECT * FROM news");
$news = $newsQuery->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ArtSpace</title>
    <link rel="stylesheet" href="../style/base.css">
    <link rel="stylesheet" href="../style/color-variable.css">
    <link rel="stylesheet" href="../style/posts.css">
</head>
<body>
    <div class="admin-container">
        <aside class="admin-sidebar">
            <h2>ArtSpace Admin</h2>
            <ul>
                <li><a href="admin.php">Dashboard</a></li>
                <li><a href="../index.php">Kembali ke Situs</a></li>
            </ul>
        </aside>
        <main class="admin-main">
            <div class="admin-header">
                <h1>Dashboard Admin</h1>
                <div>Selamat Datang, Admin</div>
            </div>
            <div class="card-grid">
                <div class="card">
                    <h3>Total Posts</h3>
                    <p class="number"><?php echo count($posts); ?></p>
                </div>
                <div class="card">
                    <h3>Total Users</h3>
                    <p class="number"><?php echo count($users); ?></p>
                </div>
                <div class="card">
                    <h3>Total News</h3>
                    <p class="number"><?php echo count($news); ?></p>
                </div>
            </div>

            <div class="section-box">
                <h2>Manajemen Posts</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Judul</th>
                            <th>Tipe</th>
                            <th>Views</th>
                            <th>Upvote</th>
                            <th>Downvote</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($posts as $post): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($post['id']); ?></td>
                            <td><?php echo htmlspecialchars($post['title']); ?></td>
                            <td><?php echo htmlspecialchars($post['types'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($post['view']); ?></td>
                            <td><?php echo htmlspecialchars($post['upvote']); ?></td>
                            <td><?php echo htmlspecialchars($post['downvote']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="section-box">
                <h2>Manajemen Users</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Kategori Name</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['id']); ?></td>
                            <td><?php echo htmlspecialchars($user['category_name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="section-box">
                <h2>Manajemen News</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($news as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['id']); ?></td>
                            <td><?php echo htmlspecialchars($item['title']); ?></td>
                            <td><?php echo htmlspecialchars($item['description']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>