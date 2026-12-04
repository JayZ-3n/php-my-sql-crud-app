<?php
require_once __DIR__ . '/config/db.php';

$error = '';
$title = '';
$description = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '') {
        $error = 'Title is required.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO items (title, description) VALUES (:title, :description)');
        $stmt->execute([
            ':title' => $title,
            ':description' => $description,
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
    <title>Add Item</title>
</head>
<body>
    <h1>Add New Item</h1>
    <?php if ($error !== ''): ?>
        <p style="color:red;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST" action="create.php">
        <p>
            <label for="title">Title:</label><br>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>" required>
        </p>
        <p>
            <label for="description">Description:</label><br>
            <textarea id="description" name="description" rows="4" cols="40"><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea>
        </p>
        <button type="submit">Save Item</button>
        <a href="index.php">Cancel</a>
    </form>
</body>
</html>