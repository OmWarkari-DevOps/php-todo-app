<?php
require_once __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $stmt = $pdo->prepare('UPDATE todos SET title = :title, description = :description WHERE id = :id');
    $stmt->execute([':title' => $title, ':description' => $description, ':id' => $id]);
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM todos WHERE id = :id');
$stmt->execute([':id' => $id]);
$todo = $stmt->fetch();
if (!$todo) {
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Task</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Edit Task</h1>
    <form method="post">
      <input type="text" name="title" value="<?php echo htmlspecialchars($todo['title']) ?>" required>
      <textarea name="description"><?php echo htmlspecialchars($todo['description']) ?></textarea>
      <button type="submit">Save</button>
      <a class="btn secondary" href="index.php">Cancel</a>
    </form>
  </div>
</body>
</html>
