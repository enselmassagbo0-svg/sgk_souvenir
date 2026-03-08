<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id'])){
    http_response_code(403); die("Non autorisé.");
}

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    http_response_code(400); die("Paramètre invalide.");
}

$file_id = (int)$_GET['id'];
$isAdmin = (($_SESSION['username'] ?? '') === 'Enselmas' || ($_SESSION['role'] ?? '') === 'admin');

$stmt = $pdo->prepare("SELECT * FROM files WHERE id = ?");
$stmt->execute([$file_id]);
$file = $stmt->fetch();

if(!$file){
    http_response_code(404); die("Fichier introuvable.");
}

if($file['user_id'] != $_SESSION['user_id'] && !$isAdmin){
    http_response_code(403); die("Accès non autorisé.");
}

$fullpath = __DIR__ . '/' . $file['filepath'];

if(!file_exists($fullpath)){
    http_response_code(404); die("Fichier physique introuvable.");
}

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($file['filename']) . '"');
header('Content-Length: ' . filesize($fullpath));
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
readfile($fullpath);
exit();
?>
