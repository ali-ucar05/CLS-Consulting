<?php
require_once('db_connection.php');

function login($a ,$b,$dbh)
{
    $Query = 'SELECT access_level FROM users WHERE login=:login AND password=:password';
    $stmt = $dbh->prepare($Query);
    $stmt->bindValue(':login',$a);
    $stmt->bindValue(':password',$b);
    $stmt->execute();

    $nbresultat = $stmt->rowCount();

    if($nbresultat == 0)
    {
        return 'Login / Mot de passe incorrect !';
    }
    else
    {
        header('Location: accueil.php');
    }
}