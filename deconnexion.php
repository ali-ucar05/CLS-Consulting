<?php
session_start();
$_SESSION = array();
session_destroy();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CLS - Déconnexion</title>
    <link rel="stylesheet" href="CSS/deconnexionGreen.css">
</head>
<body>
    <header>
        <nav class="nav-links">
            <a href="accueil.php" class="logo">CLS</a>  
            <ul>
                <li><a href="login.php">Se connecter</a></li>
            </ul>
        </nav>
        <h2 class="message">Vous avez été déconnecté</h2>
        <div class="button-container">
            <a href="accueil.php" class="btn">Retour à l'accueil</a>
            <a href="login.php" class="btn">Se connecter à nouveau</a>
        </div>  
    </header>
</body>
</html>