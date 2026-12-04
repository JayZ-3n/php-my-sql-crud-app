<?php
require_once __DIR__ . '/config/db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, title, description FROM items WHERE id = :id');
$stmt->execute([':id' => $id]);
$item = $stmt->fetch();

if (!$item) {
    header('Location: index.php');
    exit;
}

$error = '';
$title = $item['title'];
$description = $item['description'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '') {
        $error = 'Title is required.';
    } else {
        $updateStmt = $pdo->prepare('UPDATE items SET title = :title, description = :description WHERE id = :id');
        $updateStmt->execute([
            ':title' => $title,
            ':description' => $description,
            ':id' => $id,
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Item</title>
</head>
<body>
    <h1>Edit Item</h1>
    <?php if ($error !== ''): ?>
        <p style="color:red;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST" action="update.php?id=<?= $id ?>">
        <input type="hidden" name="id" value="<?= $id ?>">
        <p>
            <label for="title">Title:</label><br>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>" required>
        </p>
        <p>
            <label for="description">Description:</label><br>
            <textarea id="description" name="description" rows="4" cols="40"><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea>
        </p>
        <button type="submit">Update Item</button>
        <a href="index.php">Cancel</a>
    </form>
</body>
</html>