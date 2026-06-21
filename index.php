<?php
require_once __DIR__ . '/db.php';

$stmt = $pdo->query('SELECT * FROM todos ORDER BY created_at DESC');
$todos = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>PHP To-Do List</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>To-Do List</h1>

    <form action="add.php" method="post">
      <input type="text" name="title" placeholder="New task title" required>
      <textarea name="description" placeholder="Optional description"></textarea>
      <button type="submit">Add Task</button>
    </form>

    <h2>Tasks</h2>

    <?php if (empty($todos)): ?>
      <p>No tasks yet.</p>
    <?php else: ?>
      <?php foreach ($todos as $t): ?>
        <div class="todo">
          <div>
            <div class="title <?php echo $t['is_done'] ? 'done' : '' ?>"><?php echo htmlspecialchars($t['title']) ?></div>
            <?php if ($t['description']): ?>
              <div class="meta"><?php echo nl2br(htmlspecialchars($t['description'])) ?></div>
            <?php endif; ?>
            <div class="meta"><?php echo $t['created_at'] ?></div>
          </div>
          <div class="actions">
            <a class="toggle" href="toggle.php?id=<?php echo $t['id'] ?>"><?php echo $t['is_done'] ? 'Unmark' : 'Done' ?></a>
            <a class="edit" href="edit.php?id=<?php echo $t['id'] ?>">Edit</a>
            <a class="delete" href="delete.php?id=<?php echo $t['id'] ?>" onclick="return confirm('Delete this task?')">Delete</a>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</body>
</html>
