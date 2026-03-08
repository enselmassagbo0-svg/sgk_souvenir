<?php
session_start();
require 'db.php';

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: register.php"); exit();
}

$username  = trim($_POST['username'] ?? '');
$email     = trim($_POST['email'] ?? '');
$password  = $_POST['password'] ?? '';
$password2 = $_POST['password2'] ?? '';

// Validation
if($username === '' || $email === '' || $password === '' || $password2 === ''){
    $_SESSION['message'] = "Tous les champs sont obligatoires.";
    $_SESSION['message_type'] = "error";
    header("Location: register.php"); exit();
}

// Reserved admin username
if(strtolower($username) === 'enselmas'){
    $_SESSION['message'] = "Ce nom d'utilisateur est réservé.";
    $_SESSION['message_type'] = "error";
    header("Location: register.php"); exit();
}

if(strlen($password) < 6){
    $_SESSION['message'] = "Le mot de passe doit contenir au moins 6 caractères.";
    $_SESSION['message_type'] = "error";
    header("Location: register.php"); exit();
}

if($password !== $password2){
    $_SESSION['message'] = "Les mots de passe ne correspondent pas.";
    $_SESSION['message_type'] = "error";
    header("Location: register.php"); exit();
}

if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $_SESSION['message'] = "Adresse email invalide.";
    $_SESSION['message_type'] = "error";
    header("Location: register.php"); exit();
}

// Check uniqueness
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
$stmt->execute([$username, $email]);
if($stmt->rowCount() > 0){
    $_SESSION['message'] = "Ce nom d'utilisateur ou cet email est déjà utilisé.";
    $_SESSION['message_type'] = "error";
    header("Location: register.php"); exit();
}

$hash = password_hash($password, PASSWORD_BCRYPT);
$stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')");

if($stmt->execute([$username, $email, $hash])){
    $newId = $pdo->lastInsertId();
    session_regenerate_id(true);
    $_SESSION['user_id']  = $newId;
    $_SESSION['username'] = $username;
    $_SESSION['role']     = 'user';
    $_SESSION['message'] = "Compte créé avec succès ! Bienvenue, $username ! 🎉";
    $_SESSION['message_type'] = "success";
    header("Location: dashboard.php");
} else {
    $_SESSION['message'] = "Erreur lors de la création du compte. Réessayez.";
    $_SESSION['message_type'] = "error";
    header("Location: register.php");
}
exit();
?>
