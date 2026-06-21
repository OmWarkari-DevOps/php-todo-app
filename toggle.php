<?php
require_once __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT is_done FROM todos WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    if ($row) {
        $new = $row['is_done'] ? 0 : 1;
        $u = $pdo->prepare('UPDATE todos SET is_done = :is_done WHERE id = :id');
        $u->execute([':is_done' => $new, ':id' => $id]);
    }
}

header('Location: index.php');
exit;
