<?php
include '../koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .main-content { margin-left: 0; width: 100%; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; }
        .btn { padding: 10px 15px; border-radius: 5px; color: white; text-decoration: none; }
        .btn-primary { background-color: var(--dark-purple); }
        .btn-danger { background-color: #dc3545; }
        .btn-warning { background-color: #ffc107; color: black; }
        table { width: 100%; margin-top: 20px; border-collapse: collapse; }
        th, td { padding: 12px; border: 1px solid #444; text-align: left; }
        th { background-color: #333; }
        td a { margin-right: 10px; }
    </style>
</head>
<body>
    <div class="main-content">
        <section class="content-section">
            <div class="admin-header">
                <h1>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</h1>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
            <hr style="margin: 20px 0; border-color: var(--dark-purple);">
            
            <div class="article-manager-header">
                <h2>Manage Articles</h2>
                <a href="manage_article.php" class="btn btn-primary">+ Add New Article</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM articles ORDER BY created_at DESC";
                    $result = mysqli_query($koneksi, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                        echo "<td>" . date('d M Y', strtotime($row['created_at'])) . "</td>";
                        echo "<td>
                                <a href='manage_article.php?id={$row['id']}' class='btn btn-warning'>Edit</a>
                                <a href='delete_article.php?id={$row['id']}' onclick='return confirm(\"Are you sure you want to delete this article?\")' class='btn btn-danger'>Delete</a>
                              </td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </div>
</body>
</html>
