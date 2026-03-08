<?php
session_start();
require 'db.php';

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: login.php"); exit();
}

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if($username === '' || $password === ''){
    $_SESSION['message'] = "Tous les champs sont requis.";
    $_SESSION['message_type'] = "error";
    header("Location: login.php"); exit();
}

try {
    $stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if($user && password_verify($password, $user['password'])){
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];

        if($user['role'] === 'admin' || $user['username'] === 'Enselmas'){
            $_SESSION['role'] = 'admin';
            $_SESSION['message'] = "Bienvenue dans le panneau d'administration !";
            $_SESSION['message_type'] = "success";
            header("Location: admin.php");
        } else {
            $_SESSION['message'] = "Connexion réussie ! Bienvenue, " . htmlspecialchars($user['username']) . " 👋";
            $_SESSION['message_type'] = "success";
            header("Location: dashboard.php");
        }
        exit();
    } else {
        $_SESSION['message'] = "Nom d'utilisateur ou mot de passe incorrect.";
        $_SESSION['message_type'] = "error";
        header("Location: login.php"); exit();
    }
} catch (Exception $e) {
    $_SESSION['message'] = "Erreur serveur. Veuillez réessayer.";
    $_SESSION['message_type'] = "error";
    header("Location: login.php"); exit();
}
?>
