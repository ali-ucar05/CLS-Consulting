<?php
require_once('db_connection.php');

session_start();
$access_level = $_SESSION['access_level'];
$login = $_SESSION['login'];
$id = $_SESSION['id'];


$accueil_url = ($access_level == 1) ? 'accueiladmin.php' : 'accueil.php';

$logo_html = <<<EOT
<a href="$accueil_url">
    <h1 class="logo">CLS</h1>
</a>
EOT;


$HTML = <<<EOT
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/moncompte.css">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/logo.css">
    <title>CLS - Mise à jour de candidature</title>
</head>
<body>
    $logo_html
    <div class="content">
EOT;

if ($access_level == 1) {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $candidature_id = $_POST['id'];
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $telephone = $_POST['telephone'];
        $email = $_POST['email'];
        $adresse = $_POST['adresse'];
        $poste = $_POST['poste'];
        $experience = $_POST['experience'];
        $formation = $_POST['formation'];
        $competence = $_POST['competence'];
        $motivation = $_POST['motivation'];

        $Query = 'UPDATE candidature SET 
                  nom=:nom, 
                  prenom=:prenom, 
                  telephone=:telephone, 
                  email=:email, 
                  adresse=:adresse, 
                  poste=:poste, 
                  experience=:experience, 
                  formation=:formation, 
                  competence=:competence, 
                  motivation=:motivation 
                  WHERE id=:id AND userid=:userid';
        $stmt = $dbh->prepare($Query);
        $stmt->bindValue(':nom', $nom);
        $stmt->bindValue(':prenom', $prenom);
        $stmt->bindValue(':telephone', $telephone);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':adresse', $adresse);
        $stmt->bindValue(':poste', $poste);
        $stmt->bindValue(':experience', $experience);
        $stmt->bindValue(':formation', $formation);
        $stmt->bindValue(':competence', $competence);
        $stmt->bindValue(':motivation', $motivation);
        $stmt->bindValue(':id', $candidature_id);
        $stmt->bindValue(':userid', $id);

        try {
            $stmt->execute();
            $HTML .= '<p style="color: green; text-align: center;">La candidature a été mise à jour avec succès !</p>';
            $fp = fopen('logcandidature.txt', 'ab');
            fwrite($fp, 'Date : '. date('Y-m-d H:i:s').' | IP : '. $_SERVER['REMOTE_ADDR'].' | La candidature : '.$candidature_id.' a été mise à jour !'."\n");
        } catch (PDOException $e) {
            $HTML .= '<p style="color: red; text-align: center;">Erreur lors de la mise à jour de la candidature.</p>';
            $fp = fopen('logcandidature.txt', 'ab');
            fwrite($fp, 'Date : '. date('Y-m-d H:i:s').' | IP : '. $_SERVER['REMOTE_ADDR'].' | La candidature : '.$candidature_id.' n\'a pas été mise à jour !'."\n");
        }
    } else {
        $HTML .= '<p style="color: red; text-align: center;">Méthode de requête invalide.</p>';
    }
} else {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $candidature_id = $_POST['id'];
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $telephone = $_POST['telephone'];
        $email = $_POST['email'];
        $adresse = $_POST['adresse'];
        $poste = $_POST['poste'];
        $experience = $_POST['experience'];
        $formation = $_POST['formation'];
        $competence = $_POST['competence'];
        $motivation = $_POST['motivation'];

        $Query = 'UPDATE candidature SET 
                  nom=:nom, 
                  prenom=:prenom, 
                  telephone=:telephone, 
                  email=:email, 
                  adresse=:adresse, 
                  poste=:poste, 
                  experience=:experience, 
                  formation=:formation, 
                  competence=:competence, 
                  motivation=:motivation 
                  WHERE id=:id AND userid=:userid';
        $stmt = $dbh->prepare($Query);
        $stmt->bindValue(':nom', $nom);
        $stmt->bindValue(':prenom', $prenom);
        $stmt->bindValue(':telephone', $telephone);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':adresse', $adresse);
        $stmt->bindValue(':poste', $poste);
        $stmt->bindValue(':experience', $experience);
        $stmt->bindValue(':formation', $formation);
        $stmt->bindValue(':competence', $competence);
        $stmt->bindValue(':motivation', $motivation);
        $stmt->bindValue(':id', $candidature_id);
        $stmt->bindValue(':userid', $id);

        try {
            $stmt->execute();
            $HTML .= '<p style="color: green; text-align: center;">La candidature a été mise à jour avec succès !</p>';
            $fp = fopen('logcandidature.txt', 'ab');
            fwrite($fp, 'Date : '. date('Y-m-d H:i:s').' | IP : '. $_SERVER['REMOTE_ADDR'].' | La candidature : '.$candidature_id.' a été mise à jour !'."\n");
        } catch (PDOException $e) {
            $HTML .= '<p style="color: red; text-align: center;">Erreur lors de la mise à jour de la candidature.</p>';
            $fp = fopen('logcandidature.txt', 'ab');
            fwrite($fp, 'Date : '. date('Y-m-d H:i:s').' | IP : '. $_SERVER['REMOTE_ADDR'].' | La candidature : '.$candidature_id.' n\'a pas été mise à jour !'."\n");
        }
    } else {
        $HTML .= '<p style="color: red; text-align: center;">Méthode de requête invalide.</p>';
    }
}


$HTML .= <<<EOT
    </div>
</body>
</html>
EOT;


echo $HTML;