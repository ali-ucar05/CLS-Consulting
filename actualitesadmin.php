<?php
require_once('db_connection.php');
session_start();
$contenu = '';
$message = '';
$message_type = '';

if (isset($_SESSION['access_level']) && $_SESSION['access_level'] == 1) 
{
    if (isset($_POST['postAction'])) {
        if(!empty($_POST['contenu']) && !empty($_POST['title']) && !empty($_POST['date']))
        {
            $contenu = $_POST['contenu'];
            $query = 'SELECT * FROM page_contenu WHERE nom_page = :titre';
            $stmt = $dbh->prepare($query);
            $stmt->bindValue(':titre', $_POST['title']);
            $stmt->execute();
    
            if ($stmt->rowCount() == 1) {
                $message = 'Un article contient déjà ce titre';
                $message_type = 'error';
            } else {
                $query2 = 'INSERT INTO page_contenu (contenu, nom_page, date) VALUES (:contenu, :nom_page, :date)';
                $stmt2 = $dbh->prepare($query2);
                $stmt2->bindValue(':contenu', $_POST['contenu']);
                $stmt2->bindValue(':nom_page', $_POST['title']);
                $stmt2->bindValue(':date', $_POST['date']);
    
                try {
                    $stmt2->execute();
                    $message = 'L\'article a été ajouté dans la base de données';
                    $message_type = 'success';
                    $contenu = '';
                } catch (Exception $e) {
                    $message = 'Erreur lors de l\'ajout : ' . $e->getMessage();
                    $message_type = 'error';
                }
            } 
        }
        else
        {
            $message = 'Veuillez remplir tous les champs !';
            $message_type = 'error';
        }
    }

    $HTML = <<<EOT
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CLS - Projets admin</title>
    <script src="https://cdn.ckeditor.com/4.16.0/standard/ckeditor.js"></script>
    <link rel="stylesheet" href="CSS/actualites_projets_admin.css">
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
    <main>
        <form method="post">
            <div>
                <label for="title">Titre de l'article :</label><br>
                <input type="text" id="title" name="title" required><br>
            </div>
            <div>
                <label for="date">Date :</label><br>
                <input type="date" id="date" name="date" required><br>
            </div>
            <div>
                <label for="editeur">Contenu :</label><br>
                <textarea id="editeur" name="contenu">{$contenu}</textarea><br>
            </div>
            <button type="submit" name="postAction">Enregistrer</button>
        </form>
EOT;

    if (!empty($message)) {
        $HTML .= <<<EOT
        <div class="message-container">
            <div class="message {$message_type}">
                {$message}
            </div>
        </div>
EOT;
    }

    $HTML .= <<<EOT
    </main>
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
    exit();
}
?>