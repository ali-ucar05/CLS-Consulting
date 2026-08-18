<?php
require_once('db_connection.php');
session_start();
$access_level = $_SESSION['access_level'];
$login = $_SESSION['login'];
$id = $_SESSION['id'];

if (isset($_SESSION['access_level'])) {
    if ($access_level != 1) {
        $HTML = <<<EOT
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link rel="stylesheet" href="CSS/contacter.css">
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
            <title>CLS - Contact</title>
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
                <form action="" method="post">
                    <h1 class="titre">Formulaire de contact</h1>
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
                    <select name="service" id="service">
                        <option value="">--Sélectionnez un service --</option>
                        <option value="Audit et consulting en énergies">Audit et consulting en énergies</option>
                        <option value="Installation électrique générale">Installation électrique générale</option>
                        <option value="Énergies renouvelables">Énergies renouvelables</option>
                        <option value="Accompagnement projet clé en Main">Accompagnement projet clé en Main</option>
                        <option value="Autre">Autre</option>
                    </select><br>
                    <label for="description">Décrivez votre demande :</label>
                    <textarea name="description" rows="4"></textarea><br>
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
            <title>CLS - Contact</title>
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
            <section class="formulaire">
                <form action="" method="post">
                    <h1 class="titre">Formulaire de contact</h1>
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
                    <label for="service">Service concerné :</label>
                    <select name="service" id="service">
                        <option value="">--Sélectionnez un service --</option>
                        <option value="Audit et consulting en énergies">Audit et consulting en énergies</option>
                        <option value="Installation électrique générale">Installation électrique générale</option>
                        <option value="Énergies renouvelables">Énergies renouvelables</option>
                        <option value="Accompagnement projet clé en Main">Accompagnement projet clé en Main</option>
                        <option value="Autre">Autre</option>
                    </select><br>
                    <label for="description">Décrivez votre demande :</label>
                    <textarea name="description" rows="4" placeholder="Décrivez votre demande ici..."></textarea><br>
                    <input type="submit" value="Envoyer">
                </form>
        EOT;
    }

    if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['telephone']) && !empty($_POST['email']) && !empty($_POST['adresse']) && !empty($_POST['service']) && !empty($_POST['description'])) {
        $Query = 'INSERT INTO contact (nom, prenom, telephone, email, adresse,service, description, userid) VALUES (:nom,:prenom,:telephone,:email,:adresse,:service,:description,:userid)';
        $stmt = $dbh->prepare($Query);
        $stmt->bindValue(':nom', $_POST['nom']);
        $stmt->bindValue(':prenom', $_POST['prenom']);
        $stmt->bindValue(':telephone', $_POST['telephone']);
        $stmt->bindValue(':email', $_POST['email']);
        $stmt->bindValue(':adresse', $_POST['adresse']);
        $stmt->bindValue(':service', $_POST['service']);
        $stmt->bindValue(':description', $_POST['description']);
        $stmt->bindValue(':userid', $id);

        try {
            $stmt->execute();
            $HTML .= '<p style="color: green; text-align: center; margin-top: 20px;">Votre demande a été envoyée avec succès !</p>';
        } catch (PDOException $e) {
            $HTML .= '<p style="color: red; text-align: center; margin-top: 20px;">Erreur ...</p>';
        }
    } else {
        $HTML .= '<p style="color: red; text-align: center; margin-top: 20px;">Veuillez remplir tous les champs !</p>';
    }

    $HTML .= '</section></body></html>';
    echo $HTML;
} else {
    header('Location: login.php');
}
?>
