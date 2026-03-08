<?php session_start();
if(isset($_SESSION['user_id'])){
    if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'){
        header("Location: admin.php"); exit();
    }
    header("Location: dashboard.php"); exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SGK Souvenir – Gardez vos souvenirs en sécurité</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="./assets/bootstrap-icons/bootstrap-icons.min.css">

</head>
<body>

<header>
    <h1><i class="fas fa-photo-film" style="-webkit-text-fill-color:white;margin-right:8px"></i>SGK Souvenir</h1>
    <nav>
        <a href="register.php"><i class="fas fa-user-plus"></i> Créer un compte</a>
        <a href="login.php" class="btn-primary-nav"><i class="fas fa-sign-in-alt"></i> Se connecter</a>
    </nav>
</header>

<main>
<section class="hero container fade-in">
    <div class="hero-text">
        <div class="badge">✨ Plateforme sécurisée</div>
        <h2>Vos souvenirs,<br><span>toujours accessibles</span></h2>
        <p>Photos, vidéos et documents précieux sécurisés et consultables à tout moment, depuis n'importe quel appareil connecté.</p>
        <a href="register.php" class="btn-primary">
            <i class="fas fa-cloud-upload-alt"></i> Commencer gratuitement
        </a>
    </div>
    <div class="hero-image">
        <img src="secu.jpg" alt="SGK Souvenir – vos souvenirs sécurisés">
    </div>
</section>

<section class="features container fade-in">
    <div class="feature">
        <div class="feature-icon"><i class="fas fa-upload"></i></div>
        <h3>Upload facile</h3>
        <p>Ajoutez vos photos, vidéos et fichiers rapidement par simple glisser-déposer ou clic.</p>
    </div>
    <div class="feature">
        <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
        <h3>Accès sécurisé</h3>
        <p>Vos souvenirs sont protégés par mot de passe et stockage sécurisé sur nos serveurs.</p>
    </div>
    <div class="feature">
        <div class="feature-icon"><i class="fas fa-globe"></i></div>
        <h3>Partout & tout le temps</h3>
        <p>Consultez vos fichiers depuis n'importe quel appareil connecté à Internet, 24h/24.</p>
    </div>
</section>
</main>

<footer>
    <p>&copy; 2025 <span>SGK Souvenir</span>. Tous droits réservés.</p>
</footer>

</body>
</html>
