<?php
require_once('db_connection.php');
session_start();
$login = $_SESSION['login'];
$error_message = '';
$success_message = '';

if(isset($_SESSION['access_level']))
{
    if ($_SESSION['access_level'] != 1) {
        $HTML = <<<EOT
            <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link rel="stylesheet" href="CSS/moncompte.css">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
            <link rel="stylesheet" href="CSS/logo.css">
            <title>CLS - Mon compte</title>
        </head>
        <body>
            <header>
                <a href="accueil.php"><h1 class="logo">CLS</h1></a>
                <nav>
                    <ul>
                        <li><a href="apropos.php">A propos</a></li>
                        <li><a href="services_M.php">Services</a></li>
                        <li><a href="projets.php">Projets</a></li>
                        <li><a href="actualites.php">Actualités</a></li>
                        <li><a href="postuler.php">Postuler</a></li>
                        <li><a href="deconnexion.php?logout">Se déconnecter</a></li>
                    </ul>
                </nav>
            </header>
            
            <main>
                <h2>Mon profil</h2>
                <div class="message-container">
        EOT;
    } else {
        $HTML = <<<EOT
            <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link rel="stylesheet" href="CSS/moncompte.css">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
            <link rel="stylesheet" href="CSS/logo.css">
            <title>CLS - Mon compte</title>
        </head>
        <body>
            <header>
                <a href="accueiladminv2.php"><h1 class="logo">CLS</h1></a>
                <nav>
                    <ul>
                        <li><a href="apropos.php">A propos</a></li>
                        <li><a href="services_M.php">Services</a></li>
                        <li><a href="projets.php">Projets</a></li>
                        <li><a href="projetsadmin.php">Projets-admin</a></li>
                        <li><a href="actualites.php">Actualités</a></li>
                        <li><a href="actualitesadmin.php">Actualités-admin</a></li>
                        <li><a href="postuler.php">Postuler</a></li>
                        <li><a href="deconnexion.php?logout">Se déconnecter</a></li>
                    </ul>
                </nav>
            </header>
            
            <main>
                <h2>Mon profil</h2>
                <div class="message-container">
        EOT;
    }
    
    
    if (!empty($_POST['oldpwd']) && !empty($_POST['newpwd']) && !empty($_POST['newpwd2'])) {
        if ($_POST['newpwd'] === $_POST['newpwd2']) {
            $Query = 'UPDATE users SET password=:newpwd WHERE login=:login AND password=:oldpwd';
            $stmt = $dbh->prepare($Query);
            $stmt->bindValue(':newpwd', $_POST['newpwd']);
            $stmt->bindValue(':login', $login);
            $stmt->bindValue(':oldpwd', $_POST['oldpwd']);
    
            try {
                $stmt->execute();
                if ($stmt->rowCount() > 0) {
                    $success_message = '<p class="success-message">Le mot de passe a été changé avec succès !</p>';
                } else {
                    $error_message = '<p class="error-message">Ancien mot de passe incorrect.</p>';
                }
            } catch (PDOException $e) {
                $error_message = '<p class="error-message">Une erreur est survenue lors de la mise à jour du mot de passe.</p>';
            }
        } else {
            $error_message = '<p class="error-message">Les nouveaux mots de passe ne correspondent pas.</p>';
        }
    } elseif (isset($_POST['oldpwd']) || isset($_POST['newpwd']) || isset($_POST['newpwd2'])) {
        $error_message = '<p class="error-message">Veuillez remplir tous les champs obligatoires.</p>';
    }
    

    
    if (isset($_POST['data'])) {
        header('Location: mesdemandes.php');
        exit();
    }
    
    if (isset($_POST['suprimmer'])) {
        $Query = 'DELETE FROM users WHERE login=:login';
        $stmt = $dbh->prepare($Query);
        $stmt->bindValue(':login', $login);
        if ($stmt->execute()) {
            $_SESSION = array();
            session_destroy();
            header('Location: suprimmer.php');
            exit();
        }
    }
    
    $HTML .= $error_message . $success_message;
    $HTML .= <<<EOT
                </div>
                
               
                <form method="post" action="">
                    <label for="oldpwd">Ancien mot de passe :</label>
                    <input type="password" id="oldpwd" name="oldpwd"><br>
                    
                    <label for="newpwd">Nouveau mot de passe :</label>
                    <input type="password" id="newpwd" name="newpwd"><br>
                    
                    <label for="newpwd2">Confirmer le mot de passe :</label>
                    <input type="password" id="newpwd2" name="newpwd2"><br>
                    
                    <button type="submit">Mettre à jour le mot de passe</button>
                </form>
                
                
                <div class="account-actions">
                    <form method="post">
                        <button type="submit" name="data">Mes demandes</button>
                    </form>
                    <form action="changement_email.php" method="get">
                        <button type="submit">Changer mon email</button>
                    </form>
                    <form method="post">
                        <button type="submit" name="suprimmer">Supprimer mon compte</button>
                    </form>
                </div>
            </main>
            
            <footer>
                <p>&copy; 2025 CLS. Tous droits réservés.</p>
            </footer>
        </body>
        </html>
    EOT;
    
    echo $HTML;
}
else
{
    header('Location: login.php');
}
?>