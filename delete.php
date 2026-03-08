<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php"); exit();
}

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['file_id'])){
    $file_id = (int)$_POST['file_id'];
    $isAdmin = (($_SESSION['username'] ?? '') === 'Enselmas' || ($_SESSION['role'] ?? '') === 'admin');

    $stmt = $pdo->prepare("SELECT * FROM files WHERE id = ?");
    $stmt->execute([$file_id]);
    $f = $stmt->fetch();

    if(!$f){
        $_SESSION['message'] = "Fichier introuvable.";
        $_SESSION['message_type'] = 'error';
        header("Location: " . ($isAdmin ? 'admin.php' : 'dashboard.php'));
        exit();
    }

    if($f['user_id'] != $_SESSION['user_id'] && !$isAdmin){
        $_SESSION['message'] = "Non autorisé.";
        $_SESSION['message_type'] = 'error';
        header("Location: dashboard.php");
        exit();
    }

    // Delete physical file
    $fullpath = __DIR__ . '/' . $f['filepath'];
    if(file_exists($fullpath)) @unlink($fullpath);

    // Delete DB record
    $pdo->prepare("DELETE FROM files WHERE id = ?")->execute([$file_id]);

    $_SESSION['message'] = "Fichier supprimé avec succès.";
    $_SESSION['message_type'] = 'success';
    header("Location: " . ($isAdmin ? 'admin.php' : 'dashboard.php'));
    exit();
}

header("Location: dashboard.php");
exit();
?>
