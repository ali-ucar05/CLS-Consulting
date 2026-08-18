<?php
require_once('db_connection.php');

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
    <a href="accueil.php" class="logo">CLS</a>  
    <section class="login">
        <form action="" method="post">
            <h1 class="Titre">Inscription</h1>
            <label for="login">Nom d'utilisateur :</label>
            <input type="text" id="login" name="login"><br>
            <label for="email">Adresse email :</label>
            <input type="text" id="email" name="email"><br>
            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password"><br>
            <label for="password">Confirmer le mot de passe :</label>
            <input type="password" id="password" name="password2"><br>
            <input type="submit" value="S'inscrire">
        </form>
        <center><a href="login.php">Déja inscrit ?</a></center>
EOT;

if(!empty($_POST['login']) AND !empty($_POST['password']) AND !empty($_POST['password2']) AND !empty($_POST['email']))
{
    
    $QueryLogin = 'SELECT id FROM users WHERE login=:login';
    $stmtLogin = $dbh->prepare($QueryLogin);
    $stmtLogin->bindValue(':login', $_POST['login']); // verifier si le login existe déjà 
    $stmtLogin->execute();

    
    $QueryEmail = 'SELECT id FROM users WHERE email=:email';
    $stmtEmail = $dbh->prepare($QueryEmail);                // vérifier si le mail existe déjà 
    $stmtEmail->bindValue(':email', $_POST['email']);
    $stmtEmail->execute();

    if($stmtLogin->rowCount() > 0)
    {
        $HTML .= '<p style="color: red; text-align: center; margin-top: 10px;">Login déjà utilisé !</p>';
        $fp = fopen('loginscription.txt','ab');
        fwrite($fp, 'Date : '. date('Y-m-d H:i:s').' | IP : '. $_SERVER['REMOTE_ADDR'].' | Inscription échouée (login existant) : '.$_POST['login']."\n");
    }
    elseif($stmtEmail->rowCount() > 0)
    {
        $HTML .= '<p style="color: red; text-align: center; margin-top: 10px;">Email déjà utilisé !</p>';
        $fp = fopen('loginscription.txt','ab');
        fwrite($fp, 'Date : '. date('Y-m-d H:i:s').' | IP : '. $_SERVER['REMOTE_ADDR'].' | Inscription échouée (email existant) : '.$_POST['email']."\n");
    }
    elseif($_POST['password'] === $_POST['password2'])
    {
        $Query2 = 'INSERT INTO users (login, email, password) VALUES (:login, :email, :password)';
        $stmt2 = $dbh->prepare($Query2);
        $stmt2->bindValue(':login', $_POST['login']);
        $stmt2->bindValue(':email', $_POST['email']);
        $stmt2->bindValue(':password', $_POST['password']);
        $stmt2->execute();
        $HTML .= '<p style="color: green; text-align: center; margin-top: 10px;">Inscription réussie !</p>';
        $fp = fopen('loginscription.txt','ab');
        fwrite($fp, 'Date : '. date('Y-m-d H:i:s').' | IP : '. $_SERVER['REMOTE_ADDR'].' | Inscription réussie : '.$_POST['login']." | Email: ".$_POST['email']."\n");
    }
    else
    {
        $HTML .= '<p style="color: red; text-align: center; margin-top: 10px;">Les mots de passe ne correspondent pas !</p>';
        $fp = fopen('loginscription.txt','ab');
        fwrite($fp, 'Date : '. date('Y-m-d H:i:s').' | IP : '. $_SERVER['REMOTE_ADDR'].' | Les mots de passe ne correspondent pas : '.$_POST['login']."\n");
    }
}
else
{
    $HTML .= '<p style="color: red; text-align: center; margin-top: 10px;">Veuillez remplir tous les champs !</p>';
}

$HTML .= '</section></body></html>';

echo $HTML;
?>