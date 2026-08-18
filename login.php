<?php
require_once('db_connection.php');

if(isset($_GET['logout']))
{
    session_start();
    $_SESSION = array();
    session_destroy();
    header('Location: deconnexion.php');
    exit();
}

if(isset($_SESSION['access_level']))
{
    header('Location: accueil.php');
    exit();
}

session_start();
$HTML =<<<EOT
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>CLS - Login</title>
        <link rel="stylesheet" href="CSS/login_inscription.css">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    </head>
    <body>
        <a href="accueil.php"><h1 class="logo">CLS</h1></a>
        <section class="login">
            <form action="" method="post">
                <h1 class="Titre">Se connecter</h1>
                <label for="login">Nom d'utilisateur :</label>
                <input type="text" id="login" name="login"><br>
                <label for="password">Mot de passe :</label>
                <input type="password" id="password" name="password"><br>
                <input type="submit" value="Se connecter">
            </form>
            <center><a href="inscription.php">Pas encore inscrit ?</a></center>
EOT;

if(!empty($_POST['login']) AND !empty($_POST['password']))
{
    $Query = 'SELECT access_level, id FROM users WHERE login=:login AND password=:password';
    $stmt = $dbh->prepare($Query);
    $stmt->bindValue(':login',$_POST['login']);
    $stmt->bindValue(':password',$_POST['password']);
    $stmt->execute();

    $nbresultat = $stmt->rowCount();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if($nbresultat == 0)
    {
        $HTML .= '<p style="color: red; text-align: center;">Nom d\'utilisateur ou mot de passe incorrect !</p>';
        $fp = fopen('logauthentification.txt','ab');
        fwrite($fp, 'Date : '. date('Y-m-d H:i:s').' | IP : '. $_SERVER['REMOTE_ADDR'].' | connexion échoué : '.$_POST['login']."\n");
    }
    else
    {
        if($row['access_level'] != 1)
        {
            $_SESSION['access_level'] = 0;
            $_SESSION['id'] = $row['id'];
            $_SESSION['login'] = $_POST['login'];
            $fp = fopen('logauthentification.txt','ab');
            fwrite($fp, 'Date : '. date('Y-m-d H:i:s').' | IP : '. $_SERVER['REMOTE_ADDR'].' | connexion réussie : '.$_POST['login']."\n");
            header('Location: accueil.php');
            exit();
        }
        else
        {
            $_SESSION['access_level'] = $row['access_level'];
            $_SESSION['id'] = $row['id'];
            $_SESSION['login'] = $_POST['login'];
            $fp = fopen('logauthentification.txt','ab');
            fwrite($fp, 'Date : '. date('Y-m-d H:i:s').' | IP : '. $_SERVER['REMOTE_ADDR'].' | connexion réussie : '.$_POST['login']."\n");
            header('Location: accueiladminv2.php');
            exit();
        }
    }
}
else
{
    $HTML .= '<p style="color: red; text-align: center;">Veuillez remplir tous les champs !</p>';
}

$HTML .= '</section></body></html>';

echo $HTML;
?>

