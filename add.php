<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($title === '') {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('INSERT INTO todos (title, description) VALUES (:title, :description)');
$stmt->execute([':title' => $title, ':description' => $description]);

header('Location: index.php');
exit;
