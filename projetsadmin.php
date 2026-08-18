<?php
require_once('db_connection.php');
session_start();

if (isset($_SESSION['access_level']) && $_SESSION['access_level'] == 1) {
    $nom_page = 'projets.php';
    $contenu = '';
    $image = '';
    $allowed_extension = ['jpg', 'jpeg', 'png', 'gif'];
    $MaxSize = 4000000000;
    $messages = '';

    $query = 'SELECT * FROM page_contenu WHERE nom_page=:nom_page';
    $stmt = $dbh->prepare($query);
    $stmt->bindValue(':nom_page', $nom_page);
    $stmt->execute();

    if ($stmt->rowCount() != 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $contenu = $row['contenu'];
    }

    if (isset($_FILES['image']) && isset($_POST['importer'])) {
        $dir = 'uploads';
        $total = count($_FILES['image']['name']);

        for ($i = 0; $i < $total; $i++) {
            $name = $_FILES['image']['name'][$i];
            $tmpName = $_FILES['image']['tmp_name'][$i];
            $error = $_FILES['image']['error'][$i];
            $size = $_FILES['image']['size'][$i];

            $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));

            if (in_array($extension, $allowed_extension) && $size <= $MaxSize && $error == 0) {
                $uniquecode = uniqid();
                $file_name = $uniquecode . '.' . $extension;

                try {
                    if (move_uploaded_file($tmpName, $dir . '/' . $file_name)) {
                        $messages .= '<p class="success">L\'image "' . $name . '" a été uploadée correctement.</p>';
                        $image .= '<img src="' . $dir . '/' . $file_name . '">';
                    }
                } catch (Exception $e) {
                    $messages .= '<p class="error">Erreur : ' . $e->getMessage() . '</p>';
                }
            } else {
                $messages .= '<p class="error">Extension non autorisée ou fichier trop volumineux pour "' . $name . '"</p>';
            }
        }

        $contenu = $_POST['contenu'] . $image;
    }

    if (isset($_POST['enregistrer'])) {
        $query2 = 'UPDATE page_contenu SET contenu = :contenu WHERE nom_page = :nom_page';
        $stmt2 = $dbh->prepare($query2);
        $stmt2->bindValue(':contenu', $_POST['contenu']);
        $stmt2->bindValue(':nom_page', $nom_page);

        try {
            $stmt2->execute();
            $messages .= '<p class="success">Le contenu a été modifié.</p>';
        } catch (Exception $e) {
            $messages .= '<p class="error">Erreur : ' . $e->getMessage() . '</p>';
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
        <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    </head>
    <body>
        <nav class="navbar">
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
        </nav>
        <main>
            <form method="post" enctype="multipart/form-data">
                <div>
                    <label for="editeur">Contenu de la page Projets :</label><br>
                    <textarea id="editeur" name="contenu">{$contenu}</textarea><br>
                </div>
                <div>
                    <label for="image">Ajouter des images :</label><br>
                    <input type="file" name="image[]" id="image" multiple><br>
                    <br><button type="submit" name="importer">Importer les images</button>
                </div>
                <button type="submit" name="enregistrer">Enregistrer</button>
            </form>
        </main>
        <div class="messages-container">{$messages}</div>
        <script>
            CKEDITOR.replace("editeur");
        </script>
    </body>
    </html>
    EOT;

    echo $HTML;
} else {
    header('Location: accueil.php');
    exit();
}
?>
