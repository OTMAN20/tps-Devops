-- Créer la base de données
CREATE DATABASE IF NOT EXISTS task_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE task_manager;

-- Créer la table
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    priority ENUM('basse', 'moyenne', 'haute') DEFAULT 'moyenne',
    status ENUM('en_cours', 'terminee') DEFAULT 'en_cours',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Données de test (optionnel)
INSERT INTO tasks (title, description, priority) VALUES
('Apprendre PHP', 'Créer un projet de gestion de tâches', 'haute'),
('Faire du sport', 'Courir 30 minutes', 'moyenne');