<?php
require_once('db_connection.php');
session_start();

$access_level = 0;
if (isset($_SESSION['access_level'])) 
{
    $access_level = $_SESSION['access_level'];
}

$contenu = $_SESSION['contenu'];
$titre = $_SESSION['titre'];
$date = $_SESSION['date'];

if($access_level == 1) 
{
    $HTML = <<<EOT
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>CLS - Modifier - Article</title>
        <link rel="stylesheet" href="CSS/actualites_projets.css">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    </head>
    <body>
        <div class="navbar">
            <a href="accueiladminv2.php" class="logo">CLS</a>
            <div class="nav-links">
                <ul>
                    <li><a href="apropos.php">À propos</a></li>
                    <li><a href="services_M.php">Services</a></li>
                    <li><a href="projets.php">Projets</a></li>
                    <li><a href="actualites.php">Actualités</a></li>
                    <li><a href="postuler.php">Postuler</a></li>
                    <li><a href="moncompte.php">Mon compte</a></li>
                    <li><a href="deconnexion.php?logout">Se déconnecter</a></li>
                </ul>
            </div>
        </div>
        <center>
            <h2>{$titre}</h2><br>
            {$contenu}<br>
            <p>L'article à été posté le {$date}</p>
        </center>
    </body>
    </html>
    EOT;
    echo $HTML;
} 
else
{
    $HTML = <<<EOT
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>CLS - Modifier - Article</title>
        <link rel="stylesheet" href="CSS/actualites_projets.css">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    </head>
    <body>
        <div class="navbar">
            <a href="accueil.php" class="logo">CLS</a>
            <div class="nav-links">
                <ul>
                    <li><a href="apropos.php">À propos</a></li>
                    <li><a href="services_M.php">Services</a></li>
                    <li><a href="projets.php">Projets</a></li>
                    <li><a href="actualites.php">Actualités</a></li>
                    <li><a href="postuler.php">Postuler</a></li>
                    <li><a href="moncompte.php">Mon compte</a></li>
                    <li><a href="deconnexion.php?logout">Se déconnecter</a></li>
                </ul>
            </div>
        </div>
        <center>
            <h2>{$titre}</h2><br>
            {$contenu}<br>
            <p>L'article à été posté le {$date}</p>
        </center>
    </body>
    </html>
    EOT;
    echo $HTML;
}