<?php
session_start();
require 'db.php';

// Strict admin check
if(!isset($_SESSION['user_id']) || (($_SESSION['username'] ?? '') !== 'Enselmas' && ($_SESSION['role'] ?? '') !== 'admin')){
    header("Location: login.php"); exit();
}

// Stats
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE username != 'Enselmas'")->fetchColumn();
$totalFiles = $pdo->query("SELECT COUNT(*) FROM files")->fetchColumn();
$totalImages= $pdo->query("SELECT COUNT(*) FROM files WHERE filetype='image'")->fetchColumn();
$totalVideos= $pdo->query("SELECT COUNT(*) FROM files WHERE filetype='video'")->fetchColumn();

// Users list
$users = $pdo->query("SELECT * FROM users WHERE username != 'Enselmas' ORDER BY created_at DESC")->fetchAll();

// Files list with owner
$files = $pdo->query("
    SELECT f.*, u.username 
    FROM files f 
    JOIN users u ON f.user_id = u.id 
    ORDER BY f.uploaded_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Administration – SGK Souvenir</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* Extra admin styles not in main CSS */
.tab-nav {
    display: flex;
    gap: 8px;
    margin-bottom: 24px;
    flex-wrap: wrap;
}

.tab-btn {
    padding: 10px 22px;
    border-radius: 30px;
    border: 1.5px solid #e0e7ef;
    background: white;
    font-family: 'Poppins', sans-serif;
    font-size: 0.88rem;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.25s ease;
    color: #546e7a;
}

.tab-btn.active, .tab-btn:hover {
    background: #001f54;
    color: white;
    border-color: #001f54;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(0,31,84,0.2);
}

.tab-panel { display: none; }
.tab-panel.active { display: block; animation: fadeIn 0.35s ease; }

.search-bar {
    width: 100%;
    max-width: 380px;
    padding: 10px 16px 10px 40px;
    border-radius: 30px;
    border: 1.5px solid #e0e7ef;
    font-family: 'Poppins', sans-serif;
    font-size: 0.9rem;
    background: white url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23546e7a' stroke-width='2'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='m21 21-4.35-4.35'/%3E%3C/svg%3E") no-repeat 12px center;
    transition: all 0.3s;
}

.search-bar:focus {
    outline: none;
    border-color: #0074d9;
    box-shadow: 0 0 0 3px rgba(0,116,217,0.12);
}

.avatar {
    width: 36px; height: 36px;
    background: linear-gradient(135deg, #001f54, #0074d9);
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.85rem;
    font-weight: 700;
}

.welcome-banner {
    background: linear-gradient(135deg, #0a1628 0%, #1a237e 60%, #1565c0 100%);
    border-radius: 20px;
    padding: 28px 32px;
    color: white;
    margin-bottom: 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    position: relative;
    overflow: hidden;
}

.welcome-banner::before {
    content: '⚙️';
    position: absolute;
    right: 32px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 80px;
    opacity: 0.08;
}

.welcome-banner h2 {
    font-size: 1.5rem;
    font-weight: 800;
    margin-bottom: 6px;
}

.welcome-banner h2 span { color: #ffd700; }

.welcome-banner p { opacity: 0.8; font-size: 0.9rem; }

@keyframes fadeIn {
    from { opacity:0; transform: translateY(10px); }
    to   { opacity:1; transform: translateY(0); }
}
</style>
</head>
<body>

<!-- Admin Header -->
<div class="admin-header">
    <h1>
        <i class="fas fa-shield-alt" style="-webkit-text-fill-color:white;margin-right:8px"></i>
        Panneau d'Administration
    </h1>
    <nav>
        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Mon espace</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </nav>
</div>

<div class="admin-container">

    <!-- Flash message -->
    <?php if(isset($_SESSION['admin_message'])): ?>
    <div class="flash <?php echo ($_SESSION['admin_message_type'] ?? 'success') === 'success' ? 'flash-success' : 'flash-error'; ?>">
        <?php echo htmlspecialchars($_SESSION['admin_message']); unset($_SESSION['admin_message'], $_SESSION['admin_message_type']); ?>
    </div>
    <?php endif; ?>
    <?php if(isset($_SESSION['message'])): ?>
    <div class="flash <?php echo $_SESSION['message_type']==='success'?'flash-success':'flash-error'; ?>">
        <?php echo htmlspecialchars($_SESSION['message']); unset($_SESSION['message'], $_SESSION['message_type']); ?>
    </div>
    <?php endif; ?>

    <!-- Welcome Banner -->
    <div class="welcome-banner fade-in">
        <div>
            <h2>Bienvenue, <span>Enselmas</span> 👑</h2>
            <p>Tableau de bord administrateur – SGK Souvenir</p>
            <p style="margin-top:6px;font-size:0.82rem">📅 <?php echo date('l d F Y, H:i'); ?></p>
        </div>
    </div>

    <!-- Stats -->
    <div class="admin-stats fade-in">
        <div class="stat-card">
            <span class="stat-icon">👥</span>
            <span class="stat-num"><?php echo $totalUsers; ?></span>
            <span class="stat-label">Utilisateurs</span>
        </div>
        <div class="stat-card">
            <span class="stat-icon">📁</span>
            <span class="stat-num"><?php echo $totalFiles; ?></span>
            <span class="stat-label">Fichiers total</span>
        </div>
        <div class="stat-card">
            <span class="stat-icon">🖼️</span>
            <span class="stat-num"><?php echo $totalImages; ?></span>
            <span class="stat-label">Images</span>
        </div>
        <div class="stat-card">
            <span class="stat-icon">🎬</span>
            <span class="stat-num"><?php echo $totalVideos; ?></span>
            <span class="stat-label">Vidéos</span>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="tab-nav">
        <button class="tab-btn active" onclick="switchTab('users', this)">
            <i class="fas fa-users"></i> Utilisateurs (<?php echo $totalUsers; ?>)
        </button>
        <button class="tab-btn" onclick="switchTab('files', this)">
            <i class="fas fa-folder-open"></i> Fichiers (<?php echo $totalFiles; ?>)
        </button>
    </div>

    <!-- Tab: Users -->
    <div class="tab-panel active" id="tab-users">
        <div class="section-card fade-in">
            <h2><i class="fas fa-users"></i> Gestion des utilisateurs</h2>

            <div style="margin-bottom:18px">
                <input type="text" class="search-bar" id="userSearch" placeholder="Rechercher un utilisateur..." oninput="filterTable('userTable', this.value)">
            </div>

            <?php if(empty($users)): ?>
            <div class="empty-state">
                <div class="empty-icon">👥</div>
                <p>Aucun utilisateur inscrit pour le moment.</p>
            </div>
            <?php else: ?>
            <div style="overflow-x:auto">
            <table class="admin-table" id="userTable">
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Inscrit le</th>
                        <th>Fichiers</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($users as $u):
                    $uFiles = $pdo->prepare("SELECT COUNT(*) FROM files WHERE user_id=?");
                    $uFiles->execute([$u['id']]);
                    $nbFiles = $uFiles->fetchColumn();
                ?>
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            <div class="avatar"><?php echo strtoupper(substr($u['username'],0,1)); ?></div>
                            <strong><?php echo htmlspecialchars($u['username']); ?></strong>
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                    <td><span class="badge-role badge-<?php echo $u['role']; ?>"><?php echo $u['role']; ?></span></td>
                    <td><?php echo date('d/m/Y', strtotime($u['created_at'])); ?></td>
                    <td><strong><?php echo $nbFiles; ?></strong> fichier(s)</td>
                    <td>
                        <form action="delete_user.php" method="POST" onsubmit="return confirm('⚠️ Supprimer « <?php echo htmlspecialchars($u['username']); ?> » et tous ses fichiers ?');" style="display:inline">
                            <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash-alt"></i> Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tab: Files -->
    <div class="tab-panel" id="tab-files">
        <div class="section-card fade-in">
            <h2><i class="fas fa-folder-open"></i> Tous les fichiers</h2>

            <div style="margin-bottom:18px">
                <input type="text" class="search-bar" id="fileSearch" placeholder="Rechercher par nom ou utilisateur..." oninput="filterCards(this.value)">
            </div>

            <?php if(empty($files)): ?>
            <div class="empty-state">
                <div class="empty-icon">📂</div>
                <p>Aucun fichier uploadé pour le moment.</p>
            </div>
            <?php else: ?>
            <div class="admin-file-grid" id="adminFileGrid">
            <?php foreach($files as $file):
                $type = $file['filetype'];
                $fpath = htmlspecialchars($file['filepath']);
                $fname = htmlspecialchars($file['filename']);
                $owner = htmlspecialchars($file['username']);
                $date  = date('d/m/Y H:i', strtotime($file['uploaded_at']));
            ?>
            <div class="admin-file-card" data-name="<?php echo strtolower($file['filename'].' '.$file['username']); ?>">
                <?php if($type === 'image'): ?>
                    <img src="<?php echo $fpath; ?>" alt="<?php echo $fname; ?>" loading="lazy">
                <?php elseif($type === 'video'): ?>
                    <video controls preload="metadata">
                        <source src="<?php echo $fpath; ?>">
                    </video>
                <?php elseif($type === 'audio'): ?>
                    <div style="font-size:3rem;padding:20px 0">🎵</div>
                    <audio controls>
                        <source src="<?php echo $fpath; ?>">
                    </audio>
                <?php else: ?>
                    <div style="font-size:3rem;padding:20px 0">📄</div>
                <?php endif; ?>

                <div class="meta">
                    <strong><?php echo $owner; ?></strong><br>
                    <?php echo $fname; ?><br>
                    <span style="font-size:0.75rem;color:#90a4ae">📅 <?php echo $date; ?></span>
                </div>

                <div class="card-actions">
                    <a class="btn btn-accent btn-sm" href="<?php echo $fpath; ?>" download>
                        <i class="fas fa-download"></i> Télécharger
                    </a>
                    <form action="delete.php" method="POST" style="display:inline" onsubmit="return confirm('Supprimer ce fichier ?');">
                        <input type="hidden" name="file_id" value="<?php echo $file['id']; ?>">
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash-alt"></i> Supprimer
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<script>
// --- Tab switching ---
function switchTab(name, btn){
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    btn.classList.add('active');
}

// --- Filter table rows ---
function filterTable(tableId, query){
    const q = query.toLowerCase();
    document.querySelectorAll('#' + tableId + ' tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}

// --- Filter file cards ---
function filterCards(query){
    const q = query.toLowerCase();
    document.querySelectorAll('.admin-file-card').forEach(card => {
        card.style.display = (card.dataset.name || '').includes(q) ? '' : 'none';
    });
}

// --- Flash auto-hide ---
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.flash,.flash-success,.flash-error').forEach(el => {
        setTimeout(() => {
            el.style.transition = 'opacity 0.5s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        }, 6000);
    });
});
</script>
</body>
</html>
