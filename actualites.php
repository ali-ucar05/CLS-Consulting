<?php
require_once('db_connection.php');
session_start();
$content = '';
$message = '';
$access_level = 0;

if(isset($_SESSION['access_level'])) 
{
    $access_level = $_SESSION['access_level'];
}

if(isset($_POST['consulter']))
{
    $_SESSION['contenu'] = $_POST['contenu'];
    $_SESSION['titre'] = $_POST['titre'];
    $_SESSION['date'] = $_POST['date'];
    header('Location: consulter_articles.php');
    exit;
}

if($access_level == 1 && isset($_POST['supprimmer']))
{
    $query2 = 'DELETE FROM page_contenu WHERE nom_page =:nom_page';
    $stmt2 = $dbh->prepare($query2);
    $stmt2->bindValue(':nom_page', $_POST['titre']);

    try 
    {
        $stmt2->execute();
        $message = '<center><p style="color: green;">L\'article a été supprimé dans la base de données</p></center>';
    } catch (Exception $e) {
        $message = '<center><p style="color: red;">Erreur lors de la supprimmation : ' . $e->getMessage().'</p></center>';
    } 
}

if($access_level == 1 && isset($_POST['modifier']))
{
    $_SESSION['contenu'] = $_POST['contenu'];
    $_SESSION['titre'] = $_POST['titre'];
    header('Location: modifier_articles.php');
    exit;
}

if($access_level != 1) 
{
    $query = 'SELECT * FROM page_contenu';
    $stmt = $dbh->prepare($query);
    $stmt->execute();
    if($stmt->rowCount() != 0)
    {
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) 
        {
            if($row['nom_page'] != 'projets.php')
            {
                $content .= '<fieldset>';
                $content .= '<legend>'.htmlspecialchars($row['nom_page'], ENT_QUOTES).'</legend>'; 
                $content .= '<form method="post">';
                $content .= '<p>'.htmlspecialchars($row['date'], ENT_QUOTES).'</p><br>';
                $content .= '<input type="hidden" name="contenu" value="'.htmlspecialchars($row['contenu'], ENT_QUOTES).'">';
                $content .= '<input type="hidden" name="titre" value="'.htmlspecialchars($row['nom_page'], ENT_QUOTES).'">';
                $content .= '<input type="hidden" name="date" value="'.htmlspecialchars($row['date'], ENT_QUOTES).'">';
                $content .= '<input type="submit" name="consulter" value="consulter">';
                $content .= '</form>';
                $content .= '</fieldset>';
            }
        }
    }
    else
    {
        $content .= 'aucun articles est disponible pour le moment';
    }

    $HTML =<<<EOT
        <!DOCTYPE html>
        <html>
        <head>
            <title>CLS - Actualité</title>
            <link rel="stylesheet" href="CSS/actualites_projets.css">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
        </head>
        <body>
            <div class="navbar">
                <a href="accueil.php" class="logo">CLS</a>
                <div class="nav-links">
                    <ul>
                        <li><a href="contacter.php">Nous contacter</a><li>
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
            <center><div>{$content}</div></center>
        </body>
        </html>
EOT;
    echo $HTML;
} 
else 
{
    $query = 'SELECT * FROM page_contenu';
    $stmt = $dbh->prepare($query);
    $stmt->execute();

    if($stmt->rowCount() != 0)
    {
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            if($row['nom_page'] != 'projets.php')
            {
                $content .= '<fieldset>';
                $content .= '<legend>'.htmlspecialchars($row['nom_page'], ENT_QUOTES).'</legend>'; 
                $content .= '<form method="post">';
                $content .= '<p>'.htmlspecialchars($row['date'], ENT_QUOTES).'</p><br>';
                $content .= '<input type="hidden" name="contenu" value="'.htmlspecialchars($row['contenu'], ENT_QUOTES).'">';
                $content .= '<input type="hidden" name="titre" value="'.htmlspecialchars($row['nom_page'], ENT_QUOTES).'">';
                $content .= '<input type="hidden" name="date" value="'.htmlspecialchars($row['date'], ENT_QUOTES).'">';
                $content .= '<input type="submit" name="consulter" value="consulter"><br>';
                $content .= '<input type="submit" name="supprimmer" value="supprimer"><br>';
                $content .= '<input type="submit" name="modifier" value="modifier"><br>';
                $content .= '</form>';
                $content .= '</fieldset>';
            }
        }
    }
    else
    {
        $content .= 'aucun articles est disponible pour le moment';
    }


    $HTML =<<<EOT
        <!DOCTYPE html>
        <html>
        <head>
            <title>CLS - Actualité</title>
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
            <center><div>{$content}</div></center>
            {$message}
        </body>
        </html>
EOT;
    echo $HTML;
}
?>