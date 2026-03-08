<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php"); exit();
}

$user_id = (int)$_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT username, email, created_at FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if(!$user){ session_destroy(); header("Location: login.php"); exit(); }

$stmt = $pdo->prepare("SELECT id, filename, filepath, filetype, uploaded_at FROM files WHERE user_id = ? ORDER BY uploaded_at DESC");
$stmt->execute([$user_id]);
$files = $stmt->fetchAll();

// Counts per type
$counts = ['image'=>0,'video'=>0,'audio'=>0,'other'=>0];
foreach($files as $f) $counts[$f['filetype']] = ($counts[$f['filetype']] ?? 0) + 1;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mon espace – SGK Souvenir</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- Loading overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loader"></div>
</div>

<!-- Header -->
<div class="dash-header">
    <h1><i class="fas fa-photo-film" style="-webkit-text-fill-color:white;margin-right:8px"></i>SGK Souvenir</h1>
    <nav>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </nav>
</div>

<div class="dash-container">

    <!-- Flash message -->
    <?php if(isset($_SESSION['message'])): ?>
    <div class="flash <?php echo $_SESSION['message_type']==='success'?'flash-success':'flash-error'; ?>">
        <?php echo $_SESSION['message_type']==='success' ? '✅' : '❌'; ?>
        <?php echo htmlspecialchars($_SESSION['message']); unset($_SESSION['message'], $_SESSION['message_type']); ?>
    </div>
    <?php endif; ?>

    <!-- User info -->
    <div class="panel fade-in">
        <h2><i class="fas fa-user-circle"></i> Mes informations</h2>
        <div class="user-row">
            <p><strong>👤 Nom :</strong> <?php echo htmlspecialchars($user['username']); ?></p>
            <p><strong>📧 Email :</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>📅 Inscrit depuis :</strong> <?php echo date('d/m/Y', strtotime($user['created_at'])); ?></p>
            <p><strong>📁 Total fichiers :</strong> <?php echo count($files); ?></p>
        </div>

        <!-- Mini stats -->
        <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:16px">
            <span style="background:#e3f2fd;color:#1565c0;padding:5px 14px;border-radius:20px;font-size:0.8rem;font-weight:600">
                🖼️ <?php echo $counts['image']; ?> image<?php echo $counts['image']>1?'s':''; ?>
            </span>
            <span style="background:#fce4ec;color:#c62828;padding:5px 14px;border-radius:20px;font-size:0.8rem;font-weight:600">
                🎬 <?php echo $counts['video']; ?> vidéo<?php echo $counts['video']>1?'s':''; ?>
            </span>
            <span style="background:#f3e5f5;color:#7b1fa2;padding:5px 14px;border-radius:20px;font-size:0.8rem;font-weight:600">
                🎵 <?php echo $counts['audio']; ?> audio<?php echo $counts['audio']>1?'s':''; ?>
            </span>
            <span style="background:#e8f5e9;color:#2e7d32;padding:5px 14px;border-radius:20px;font-size:0.8rem;font-weight:600">
                📄 <?php echo $counts['other']; ?> autre<?php echo $counts['other']>1?'s':''; ?>
            </span>
        </div>
    </div>

    <!-- Upload -->
    <div class="panel fade-in">
        <h2><i class="fas fa-cloud-upload-alt"></i> Ajouter des fichiers</h2>
        <form action="upload_action.php" method="POST" enctype="multipart/form-data" id="uploadForm">
            <div class="upload-area" id="uploadArea">
                <div class="upload-icon">☁️</div>
                <p><strong>Cliquez pour choisir</strong> ou glissez vos fichiers ici</p>
                <p>Images, vidéos, audios, documents...</p>
                <input type="file" name="file[]" id="fileInput" multiple>
            </div>
            <div id="fileList" style="margin:10px 0;font-size:0.85rem;color:#546e7a"></div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:6px">
                <button type="submit" class="btn btn-accent" id="uploadBtn">
                    <i class="fas fa-upload"></i> Uploader
                </button>
                <button type="button" class="btn btn-gray" id="selectAllBtn">
                    <i class="fas fa-check-square"></i> Tout sélectionner
                </button>
                <button type="button" class="btn btn-gray" id="deselectAllBtn">
                    <i class="fas fa-square"></i> Tout désélectionner
                </button>
                <form id="multiDeleteForm" action="delete_multiple.php" method="POST" style="margin:0;display:inline">
                    <input type="hidden" name="ids_to_delete" id="ids_to_delete" value="">
                    <button type="button" id="deleteSelectedBtn" class="btn btn-danger">
                        <i class="fas fa-trash-alt"></i> Supprimer sélectionnés
                    </button>
                </form>
            </div>
        </form>
    </div>

    <!-- Gallery -->
    <div class="gallery-wrap fade-in">
        <div class="gallery-top">
            <h2><i class="fas fa-images"></i> Mes fichiers (<?php echo count($files); ?>)</h2>
        </div>

        <?php if(empty($files)): ?>
        <div class="empty-state">
            <div class="empty-icon">📂</div>
            <p>Aucun fichier pour le moment.<br>Commencez par uploader vos souvenirs !</p>
        </div>
        <?php else: ?>
        <div class="cards-grid" id="cardsContainer">
        <?php foreach($files as $f):
            $id    = (int)$f['id'];
            $fname = htmlspecialchars($f['filename']);
            $fpath = htmlspecialchars($f['filepath']);
            $type  = $f['filetype'];
            $date  = date('d/m/Y H:i', strtotime($f['uploaded_at']));
        ?>
        <div class="file-card" data-id="<?php echo $id; ?>">
            <input class="card-chk" type="checkbox" data-id="<?php echo $id; ?>">

            <?php if($type === 'image'): ?>
                <img class="card-media" src="<?php echo $fpath; ?>" alt="<?php echo $fname; ?>" loading="lazy">
            <?php elseif($type === 'video'): ?>
                <video class="card-media" src="<?php echo $fpath; ?>" preload="metadata"></video>
            <?php elseif($type === 'audio'): ?>
                <div class="card-media-icon">🎵</div>
                <audio controls>
                    <source src="<?php echo $fpath; ?>">
                </audio>
            <?php else: ?>
                <div class="card-media-icon">
                    <?php
                    $ext = strtolower(pathinfo($f['filename'], PATHINFO_EXTENSION));
                    $icons = ['pdf'=>'📄','doc'=>'📝','docx'=>'📝','xls'=>'📊','xlsx'=>'📊','zip'=>'📦','rar'=>'📦','txt'=>'📃'];
                    echo $icons[$ext] ?? '📁';
                    ?>
                </div>
            <?php endif; ?>

            <div class="card-name" title="<?php echo $fname; ?>"><?php echo $fname; ?></div>
            <div class="card-date">📅 <?php echo $date; ?></div>

            <div class="card-actions">
                <?php if($type === 'image' || $type === 'video'): ?>
                <button class="btn btn-blue btn-sm viewBtn" data-src="<?php echo $fpath; ?>" data-type="<?php echo $type; ?>">
                    <i class="fas fa-eye"></i> Voir
                </button>
                <?php endif; ?>
                <a class="btn btn-accent btn-sm" href="<?php echo $fpath; ?>" download>
                    <i class="fas fa-download"></i>
                </a>
                <form action="delete.php" method="POST" style="display:inline;" class="deleteForm">
                    <input type="hidden" name="file_id" value="<?php echo $id; ?>">
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

</div>

<!-- Modal -->
<div id="modalBackdrop" class="modal-backdrop">
    <div class="modal-box">
        <button class="modal-close" id="modalClose">&times;</button>
        <div id="modalContent"></div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // --- Flash auto-hide ---
    document.querySelectorAll('.flash,.flash-success,.flash-error').forEach(el => {
        setTimeout(() => { el.style.transition='opacity 0.5s'; el.style.opacity='0'; setTimeout(()=>el.remove(),500); }, 5000);
    });

    // --- Upload area click ---
    const uploadArea = document.getElementById('uploadArea');
    const fileInput  = document.getElementById('fileInput');
    const fileList   = document.getElementById('fileList');

    uploadArea.addEventListener('click', () => fileInput.click());

    uploadArea.addEventListener('dragover', e => { e.preventDefault(); uploadArea.classList.add('drag-over'); });
    uploadArea.addEventListener('dragleave', () => uploadArea.classList.remove('drag-over'));
    uploadArea.addEventListener('drop', e => {
        e.preventDefault();
        uploadArea.classList.remove('drag-over');
        fileInput.files = e.dataTransfer.files;
        showFiles();
    });

    fileInput.addEventListener('change', showFiles);

    function showFiles(){
        const files = fileInput.files;
        if(files.length === 0){ fileList.innerHTML=''; return; }
        let html = '<strong>' + files.length + ' fichier(s) sélectionné(s) :</strong><br>';
        for(let f of files) html += '• ' + f.name + ' (' + (f.size/1024/1024).toFixed(2) + ' MB)<br>';
        fileList.innerHTML = html;
    }

    // --- Loading on upload ---
    document.getElementById('uploadForm').addEventListener('submit', () => {
        if(fileInput.files.length > 0){
            document.getElementById('loadingOverlay').classList.add('active');
        }
    });

    // --- Modal ---
    const backdrop    = document.getElementById('modalBackdrop');
    const modalContent= document.getElementById('modalContent');
    const modalClose  = document.getElementById('modalClose');

    document.querySelectorAll('.viewBtn').forEach(btn => {
        btn.addEventListener('click', () => {
            const src  = btn.dataset.src;
            const type = btn.dataset.type;
            modalContent.innerHTML = '';
            if(type === 'image'){
                const img = document.createElement('img');
                img.src = src;
                modalContent.appendChild(img);
            } else if(type === 'video'){
                const v = document.createElement('video');
                v.src = src; v.controls = true; v.autoplay = true;
                modalContent.appendChild(v);
            }
            backdrop.classList.add('open');
        });
    });

    modalClose.addEventListener('click', closeModal);
    backdrop.addEventListener('click', e => { if(e.target===backdrop) closeModal(); });
    document.addEventListener('keydown', e => { if(e.key==='Escape') closeModal(); });

    function closeModal(){
        backdrop.classList.remove('open');
        modalContent.innerHTML = '';
    }

    // --- Checkbox selection ---
    const chks = document.querySelectorAll('.card-chk');

    chks.forEach(ch => {
        ch.addEventListener('change', () => {
            ch.closest('.file-card').classList.toggle('selecting', ch.checked);
        });
    });

    document.getElementById('selectAllBtn').addEventListener('click', () => {
        chks.forEach(ch => { ch.checked = true; ch.dispatchEvent(new Event('change')); });
    });

    document.getElementById('deselectAllBtn').addEventListener('click', () => {
        chks.forEach(ch => { ch.checked = false; ch.dispatchEvent(new Event('change')); });
    });

    document.getElementById('deleteSelectedBtn').addEventListener('click', () => {
        const ids = [...document.querySelectorAll('.card-chk:checked')].map(c => c.dataset.id);
        if(ids.length === 0){ alert('Aucun fichier sélectionné.'); return; }
        if(!confirm('Supprimer ' + ids.length + ' fichier(s) ?')) return;
        document.getElementById('ids_to_delete').value = ids.join(',');
        document.getElementById('multiDeleteForm').submit();
    });

    // --- Confirm single delete ---
    document.querySelectorAll('.deleteForm').forEach(form => {
        form.addEventListener('submit', e => {
            if(!confirm('Supprimer ce fichier définitivement ?')) e.preventDefault();
        });
    });
});
</script>
</body>
</html>
