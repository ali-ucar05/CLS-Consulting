<?php

require_once('conf.inc.php');

$dsn = "mysql:host={$sHost};dbname={$sDbName}";

try
{
    $dbh = new PDO($dsn, $sLogin, $sPwd);
    $dbh->exec('SET NAMES utf8');
}
catch(PDOException $e)
{
    die('Error : '.$e->getMessage() ); 
}
?>