<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php"); exit();
}

if($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['ids_to_delete'])){
    $ids     = array_map('intval', explode(',', $_POST['ids_to_delete']));
    $isAdmin = (($_SESSION['username'] ?? '') === 'Enselmas' || ($_SESSION['role'] ?? '') === 'admin');
    $deleted = 0;

    foreach($ids as $id){
        if($id <= 0) continue;
        $stmt = $pdo->prepare("SELECT * FROM files WHERE id = ?");
        $stmt->execute([$id]);
        $f = $stmt->fetch();

        if(!$f) continue;
        if($f['user_id'] != $_SESSION['user_id'] && !$isAdmin) continue;

        $fullpath = __DIR__ . '/' . $f['filepath'];
        if(file_exists($fullpath)) @unlink($fullpath);

        $pdo->prepare("DELETE FROM files WHERE id = ?")->execute([$id]);
        $deleted++;
    }

    $_SESSION['message'] = "$deleted fichier(s) supprimé(s) avec succès.";
    $_SESSION['message_type'] = 'success';
}

header("Location: dashboard.php");
exit();
?>
