<?php
require_once 'db.php';

// Récupérer toutes les tâches
$stmt = $pdo->query("SELECT * FROM tasks ORDER BY created_at DESC");
$tasks = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Tâches</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>📋 Gestion des Tâches</h1>
        
        <!-- Formulaire d'ajout -->
        <div class="add-section">
            <h2>Ajouter une tâche</h2>
            <form action="add_task.php" method="POST">
                <input type="text" name="title" placeholder="Titre de la tâche" required>
                <textarea name="description" placeholder="Description"></textarea>
                <select name="priority">
                    <option value="basse">Basse</option>
                    <option value="moyenne" selected>Moyenne</option>
                    <option value="haute">Haute</option>
                </select>
                <button type="submit">➕ Ajouter</button>
            </form>
        </div>

        <!-- Liste des tâches -->
        <div class="tasks-section">
            <h2>Liste des tâches</h2>
            
            <?php if (empty($tasks)): ?>
                <p class="empty">Aucune tâche pour le moment.</p>
            <?php else: ?>
                <?php foreach ($tasks as $task): ?>
                    <div class="task <?= $task['status'] === 'terminee' ? 'completed' : '' ?> priority-<?= $task['priority'] ?>">
                        <div class="task-info">
                            <h3><?= htmlspecialchars($task['title']) ?></h3>
                            <p><?= htmlspecialchars($task['description']) ?></p>
                            <div class="meta">
                                <span class="badge <?= $task['priority'] ?>"><?= ucfirst($task['priority']) ?></span>
                                <span class="date"><?= date('d/m/Y H:i', strtotime($task['created_at'])) ?></span>
                            </div>
                        </div>
                        
                        <div class="task-actions">
                            <?php if ($task['status'] !== 'terminee'): ?>
                                <a href="add_task.php?complete=<?= $task['id'] ?>" class="btn-complete" title="Marquer comme terminée">✓</a>
                            <?php endif; ?>
                            
                            <a href="delete_task.php?id=<?= $task['id'] ?>" class="btn-delete" onclick="return confirm('Supprimer cette tâche ?')" title="Supprimer">✕</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>