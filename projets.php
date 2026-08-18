<?php
require_once('db_connection.php');
session_start();

$access_level = isset($_SESSION['access_level']) ? $_SESSION['access_level'] : 0;
$nom_page = 'projets.php';
$content = '';

if($access_level != 1)
{
    $query = 'SELECT contenu FROM page_contenu WHERE nom_page =:nom_page';
    $stmt = $dbh->prepare($query);
    $stmt->bindValue(':nom_page', $nom_page);
    $stmt->execute();
    
    if($stmt->rowCount() == 1)
    {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $content = $row['contenu'];
    }
    else
    {
        $content = 'Aucun projet est disponible pour le moment';
    }

    $HTML = <<<EOT
        <!DOCTYPE html>
        <html>
        <head>
            <title>CLS - Projets</title>
            <link rel="stylesheet" href="CSS/actualites_projets.css">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
        </head>
        <body>
            <div class="navbar">
                <a href="accueil.php" class="logo">CLS</a>
                <div class="nav-links">
                    <ul>
                        <li><a href="contacter.php">Nous contacter</a></li>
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
                <h2>Nos projets</h2>
                <div>{$content}</div>
            </center>
        
    EOT;

    echo $HTML;
}
else
{
    $query = 'SELECT contenu FROM page_contenu WHERE nom_page =:nom_page';
    $stmt = $dbh->prepare($query);
    $stmt->bindValue(':nom_page', $nom_page);
    $stmt->execute();
    
    if($stmt->rowCount() == 1)
    {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $content = $row['contenu'];
    }
    else
    {
        $content = 'Aucun projet est disponible pour le moment';
    }

    $HTML = <<<EOT
        <!DOCTYPE html>
        <html>
        <head>
            <title>CLS - Projets</title>
            <link rel="stylesheet" href="CSS/actualites_projets.css">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
        </head>
        <body>
            <div class="navbar">
                <a href="accueiladminv2.php" class="logo">CLS</a>
                <div class="nav-links">
                <ul>
                    <li><a href="apropos.php">À propos</a></li>
                    <li><a href="services_M.php">Services</a></li>
                    <li><a href="projets.php">Projets</a></li>
                    <li><a href="projetsadmin.php">Projets-admin</a></li>
                    <li><a href="actualites.php">Actualités</a></li>
                    <li><a href="actualitesadmin.php">Actualités-admin</a></li>
                    <li><a href="postuler.php">Postuler</a></li>
                    <li><a href="moncompte.php">Mon compte</a></li>
                    <li><a href="deconnexion.php?logout">Se déconnecter</a></li>
                </ul>
                </div>
            </div>
            <center>
                <h2>Nos projets</h2>
                <div>{$content}</div>
            </center>
        </body>
        </html>
    EOT;

    echo $HTML;
}
?>
