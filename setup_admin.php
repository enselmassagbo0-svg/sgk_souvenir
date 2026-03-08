<?php
/**
 * SGK Souvenir - Setup Script
 * Run this ONCE to create the admin account and database tables.
 * DELETE this file after use for security.
 */
require 'db.php';

// Create tables
$pdo->exec("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(200) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS files (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    filename VARCHAR(255) NOT NULL,
    filepath VARCHAR(500) NOT NULL,
    filetype ENUM('image','video','audio','other') DEFAULT 'other',
    uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)");

// Create uploads folder
if(!is_dir(__DIR__.'/uploads')) mkdir(__DIR__.'/uploads', 0755, true);

// Create admin account
$adminUser = 'Enselmas';
$adminEmail = 'admin@sgksouvenir.com';
$adminPass = 'Enselmas@2006';
$hash = password_hash($adminPass, PASSWORD_BCRYPT);

$stmt = $pdo->prepare("SELECT id FROM users WHERE username=?");
$stmt->execute([$adminUser]);

if($stmt->rowCount() === 0){
    $ins = $pdo->prepare("INSERT INTO users (username,email,password,role) VALUES (?,?,?,'admin')");
    $ins->execute([$adminUser, $adminEmail, $hash]);
    echo "<p style='color:green;font-family:sans-serif'>✅ Compte admin créé avec succès !<br>Utilisateur : <strong>$adminUser</strong><br>Mot de passe : <strong>$adminPass</strong></p>";
} else {
    // Update password
    $upd = $pdo->prepare("UPDATE users SET password=?, role='admin' WHERE username=?");
    $upd->execute([$hash, $adminUser]);
    echo "<p style='color:blue;font-family:sans-serif'>🔄 Mot de passe admin mis à jour.<br>Utilisateur : <strong>$adminUser</strong><br>Mot de passe : <strong>$adminPass</strong></p>";
}

echo "<p style='font-family:sans-serif'>Tables créées. <strong>Supprimez ce fichier (setup_admin.php) pour la sécurité !</strong></p>";
echo "<a href='login.php' style='font-family:sans-serif'>→ Aller à la connexion</a>";
?>
