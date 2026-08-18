<?php
require_once('db_connection.php');
session_start();
@$titre = $_SESSION['titre'];
$contenu = '';

$access_level = 0;
if (isset($_SESSION['access_level'])) 
{
    $access_level = $_SESSION['access_level'];
}


if ($access_level == 1) 
{
    if(!isset($_POST['contenumod']))
    {
        @$contenu = $_SESSION['contenu'];
    }
    else
    {
        $contenu = $_POST['contenumod'];
    }
    $HTML = <<<EOT
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>CLS - Modifier - Article</title>
        <link rel="stylesheet" href="CSS/actualites_projets.css">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
        <script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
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
        <form method="POST">
            <label>Date de modification :</label><br>
            <input type="date" name="datemod"><br>
            <textarea name="contenumod" id="editeur">{$contenu}</textarea>
            <button type="submit" name="enregistrer">Enregistrer</button>
        </form>
        <script>
            CKEDITOR.replace("editeur");
        </script>
    </body>
    </html>
    EOT;
    echo $HTML;

} 
else 
{
    header('Location: accueil.php');
    exit;
}

if(isset($_POST['enregistrer']))
{
    if(!empty($_POST['contenumod']) && $_POST['datemod'])
    {
        $query = 'UPDATE page_contenu SET contenu=:contenu WHERE nom_page =:nom_page && date=:date';
        $stmt = $dbh->prepare($query);
        $stmt->bindValue(':contenu', $_POST['contenumod']);
        $stmt->bindValue(':nom_page',$titre);
        $stmt->bindValue(':date',$_POST['datemod']);
        try
        {
            $stmt->execute();
            echo'<center><p style="color: green;">Le contenu de la page '.$titre.' à été modifié !</p></center>';
        }
        catch(Exception $e)
        {
            echo '<center><p style="color: red;">Erreur de la modification de la page ' . $e->getMessage().'</p></center>';
        } 
    }
    else
    {
        $contenu = $_POST['contenumod'];
        echo '<center><p style="color: red;">Veuillez remplir tous les champs !</p></center>';
    }
}