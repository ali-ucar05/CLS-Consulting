<?php
require_once('db_connection.php');
session_start();
$access_level = $_SESSION['access_level'];
$id = $_SESSION['id'];

if (isset($_SESSION['access_level'])) {
    if ($access_level != 1) {
        $HTML = <<<EOT
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link rel="stylesheet" href="CSS/contact_candidature.css">
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
            <title>CLS - Candidature</title>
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
            <section class="formulaire">
                <form action="" method="post" enctype="multipart/form-data">
                    <h1 class="titre">Formulaire de candidature</h1>
                    <label for="nom">Nom :</label>
                    <input type="text" name="nom"><br>
                    <label for="prenom">Prénom :</label>
                    <input type="text" name="prenom"><br>
                    <label for="telephone">Téléphone :</label>
                    <input type="text" name="telephone"><br>
                    <label for="email">Email :</label>
                    <input type="text" name="email"><br>
                    <label for="adresse">Adresse :</label>
                    <input type="text" name="adresse"><br>
                    <label for="poste">Poste :</label>
                    <input type="text" name="poste"><br>
                    <label for="experience">Expérience professionnelle :</label>
                    <textarea name="experience"></textarea><br>
                    <label for="formation">Formation et diplômes :</label>
                    <textarea name="formation"></textarea><br>
                    <label for="competence">Compétences :</label>
                    <textarea name="competence"></textarea><br>
                    <label for="motivation">Motivations :</label>
                    <textarea name="motivation"></textarea><br>
                    <input type="submit" value="Envoyer">
                </form>
        EOT;
    } else {
        $HTML = <<<EOT
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link rel="stylesheet" href="CSS/contact_candidature.css">
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
            <title>CLS - Candidature</title>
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
            <section class="formulaire">
                <form action="" method="post" enctype="multipart/form-data">
                    <h1 class="titre">Formulaire de candidature</h1>
                    <label for="nom">Nom :</label>
                    <input type="text" name="nom"><br>
                    <label for="prenom">Prénom :</label>
                    <input type="text" name="prenom"><br>
                    <label for="telephone">Téléphone :</label>
                    <input type="text" name="telephone"><br>
                    <label for="email">Email :</label>
                    <input type="text" name="email"><br>
                    <label for="adresse">Adresse :</label>
                    <input type="text" name="adresse"><br>
                    <label for="poste">Poste :</label>
                    <input type="text" name="poste"><br>
                    <label for="experience">Expérience professionnelle :</label>
                    <textarea name="experience"></textarea><br>
                    <label for="formation">Formation et diplômes :</label>
                    <textarea name="formation"></textarea><br>
                    <label for="competence">Compétences :</label>
                    <textarea name="competence"></textarea><br>
                    <label for="motivation">Motivations :</label>
                    <textarea name="motivation"></textarea><br>
                    <input type="submit" value="Envoyer">
                </form>
        EOT;
    }

    if (
        !empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['telephone']) &&
        !empty($_POST['email']) && !empty($_POST['adresse']) && !empty($_POST['poste']) &&
        !empty($_POST['experience']) && !empty($_POST['formation']) &&
        !empty($_POST['competence']) && !empty($_POST['motivation'])
    ) {
        try {
            $Query = 'INSERT INTO candidature (nom, prenom, telephone, email, adresse, poste, experience, formation, competence, motivation, userid) 
                      VALUES (:nom, :prenom, :telephone, :email, :adresse, :poste, :experience, :formation, :competence, :motivation, :userid)';
            $stmt = $dbh->prepare($Query);
            $stmt->bindValue(':nom', $_POST['nom']);
            $stmt->bindValue(':prenom', $_POST['prenom']);
            $stmt->bindValue(':telephone', $_POST['telephone']);
            $stmt->bindValue(':email', $_POST['email']);
            $stmt->bindValue(':adresse', $_POST['adresse']);
            $stmt->bindValue(':poste', $_POST['poste']);
            $stmt->bindValue(':experience', $_POST['experience']);
            $stmt->bindValue(':formation', $_POST['formation']);
            $stmt->bindValue(':competence', $_POST['competence']);
            $stmt->bindValue(':motivation', $_POST['motivation']);
            $stmt->bindValue(':userid', $id);

            $stmt->execute();
            $HTML .= '<p style="color: green; text-align: center; margin-top: 20px;">Votre candidature a été envoyée avec succès !</p>';
        } catch (PDOException $e) {
            $HTML .= '<p style="color: red; text-align: center; margin-top: 20px;">Erreur lors de l\'envoi</p>';
        }
    } else {
        $HTML .= '<p style="color: red; text-align: center; margin-top: 20px;">Veuillez remplir tous les champs obligatoires !</p>';
    }

    $HTML .= '</section></body></html>';
    echo $HTML;
} else {
    header('Location: login.php');
}
?>
