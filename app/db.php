<?php
/**
 * Connexion à la base de données
 * 
 * Configuration :
 * - Hôte : localhost
 * - Base : task_manager
 * - Utilisateur : root
 * - Mot de passe : (vide pour XAMPP/WAMP, 'root' pour MAMP)
 */

$host = 'localhost';
$dbname = 'task_manager';
$username = 'root';
$password = '';          // Mettre 'root' si tu utilises MAMP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>