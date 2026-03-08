<?php
session_start();
if(isset($_SESSION['user_id'])){
    header("Location: " . (($_SESSION['role'] ?? '') === 'admin' ? 'admin.php' : 'dashboard.php'));
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion – SGK Souvenir</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<header>
    <h1><i class="fas fa-photo-film" style="-webkit-text-fill-color:white;margin-right:8px"></i>SGK Souvenir</h1>
    <nav>
        <a href="index.php"><i class="fas fa-home"></i> Accueil</a>
        <a href="register.php" class="btn-primary-nav"><i class="fas fa-user-plus"></i> Créer un compte</a>
    </nav>
</header>

<main>
<section class="form-section fade-in">
    <div class="form-icon">🔐</div>
    <h2>Se connecter</h2>

    <?php
    if(isset($_SESSION['message'])){
        $cls = $_SESSION['message_type'] === 'success' ? 'flash-success' : 'flash-error';
        $ico = $_SESSION['message_type'] === 'success' ? '✅' : '❌';
        echo '<div class="'.$cls.'">'.$ico.' '.htmlspecialchars($_SESSION['message']).'</div>';
        unset($_SESSION['message'], $_SESSION['message_type']);
    }
    ?>

    <form action="login_action.php" method="POST" id="loginForm">
        <label for="username"><i class="fas fa-user"></i> Nom d'utilisateur</label>
        <input type="text" id="username" name="username" placeholder="Votre nom d'utilisateur" required autocomplete="username">

        <label for="password"><i class="fas fa-lock"></i> Mot de passe</label>
        <input type="password" id="password" name="password" placeholder="Votre mot de passe" required autocomplete="current-password">

        <button type="submit" class="btn-primary">
            <i class="fas fa-sign-in-alt"></i> Se connecter
        </button>
    </form>

    <div class="form-link">
        Pas encore de compte ? <a href="register.php">Créer un compte</a>
    </div>
</section>
</main>

<footer>
    <p>&copy; 2025 <span>SGK Souvenir</span>. Tous droits réservés.</p>
</footer>

</body>
</html>
