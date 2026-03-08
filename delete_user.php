<?php
session_start();
require 'db.php';

// Only admin can delete users
if(!isset($_SESSION['username']) || ($_SESSION['username'] !== 'Enselmas' && ($_SESSION['role'] ?? '') !== 'admin')){
    http_response_code(403);
    die("Accès non autorisé.");
}

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])){
    $target_id = (int)$_POST['user_id'];

    // Prevent deleting self
    if($target_id === (int)$_SESSION['user_id']){
        $_SESSION['admin_message'] = "⛔ Vous ne pouvez pas supprimer votre propre compte.";
        $_SESSION['admin_message_type'] = 'error';
        header("Location: admin.php"); exit();
    }

    $stmt = $pdo->prepare("SELECT id, username FROM users WHERE id = ?");
    $stmt->execute([$target_id]);
    $user = $stmt->fetch();

    if($user){
        // Delete physical files
        $fstmt = $pdo->prepare("SELECT filepath FROM files WHERE user_id = ?");
        $fstmt->execute([$target_id]);
        while($file = $fstmt->fetch()){
            $fp = __DIR__ . '/' . $file['filepath'];
            if(file_exists($fp)) @unlink($fp);
        }

        // Delete user (files deleted by CASCADE)
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$target_id]);

        $_SESSION['admin_message'] = "✅ Utilisateur « " . htmlspecialchars($user['username']) . " » et tous ses fichiers supprimés.";
        $_SESSION['admin_message_type'] = 'success';
    } else {
        $_SESSION['admin_message'] = "❌ Utilisateur introuvable.";
        $_SESSION['admin_message_type'] = 'error';
    }

    header("Location: admin.php");
    exit();
}

header("Location: admin.php");
exit();
?>
