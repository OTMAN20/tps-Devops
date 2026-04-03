<?php
require_once 'db.php';

// Marquer comme terminée (via lien GET)
if (isset($_GET['complete'])) {
    $id = $_GET['complete'];
    $stmt = $pdo->prepare("UPDATE tasks SET status = 'terminee' WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: index.php');
    exit();
}

// Ajouter une tâche (via formulaire POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description'] ?? '');
    $priority = $_POST['priority'] ?? 'moyenne';
    
    if (!empty($title)) {
        $stmt = $pdo->prepare("INSERT INTO tasks (title, description, priority) VALUES (?, ?, ?)");
        $stmt->execute([$title, $description, $priority]);
    }
}

header('Location: index.php');
exit();
?>