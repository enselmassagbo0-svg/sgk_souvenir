<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id'])){
    http_response_code(403);
    die("Non autorisé.");
}

$user_id    = (int)$_SESSION['user_id'];
$upload_dir = __DIR__ . '/uploads/';

if(!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])){
    $countOk  = 0;
    $countFail= 0;

    $files = $_FILES['file'];
    $total = count($files['tmp_name']);

    for($k = 0; $k < $total; $k++){
        $tmp = $files['tmp_name'][$k];
        if(!is_uploaded_file($tmp)){ $countFail++; continue; }

        $origName = $files['name'][$k];
        $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $origName);
        $target   = $upload_dir . time() . '_' . bin2hex(random_bytes(6)) . '_' . $safeName;

        if(move_uploaded_file($tmp, $target)){
            $mime = mime_content_type($target);
            if(str_contains($mime, 'image'))      $type = 'image';
            elseif(str_contains($mime, 'video'))  $type = 'video';
            elseif(str_contains($mime, 'audio'))  $type = 'audio';
            else                                  $type = 'other';

            $webPath = 'uploads/' . basename($target);
            $stmt = $pdo->prepare("INSERT INTO files (user_id, filename, filepath, filetype) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user_id, $origName, $webPath, $type]);
            $countOk++;
        } else {
            $countFail++;
        }
    }

    if($countOk > 0){
        $_SESSION['message'] = "✅ $countOk fichier(s) uploadé(s) avec succès !" . ($countFail > 0 ? " ($countFail échec(s))" : "");
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = "❌ Aucun fichier uploadé. Vérifiez les fichiers sélectionnés.";
        $_SESSION['message_type'] = 'error';
    }
    header('Location: dashboard.php');
    exit();
}

header('Location: dashboard.php');
exit();
?>
