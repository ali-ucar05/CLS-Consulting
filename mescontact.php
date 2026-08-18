<?php
require_once('db_connection.php');

session_start();
$access_level =  $_SESSION['access_level'];

if($access_level == 1)
{
    $htmldebut =<<<EOT
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="CSS/mescontactsGreen.css"> 
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
        <title>CLS - Mes contacts</title>
    </head>
    <body>
        <div class="page-container"> 
        <a href="accueiladminv2.php"><h1 class="logo">CLS</h1></a>
        <div class="links-container"> 
            <a href="mescontact.php?contact" class="link-btn">Show contact</a>
            <a href="mescontact.php?candidature" class="link-btn">Show candidature</a>
            <a href="categories.php"?categories class="link-btn">Show categories</a>
    </div>
EOT;    
   


$finhtml_contact =<<<EOT
            </tbody>
        </table>
        <div class="buttons-container">
            <button type="submit" formaction="categories.php">Valider les catégories</button>
            <button type="submit" name="delete"> Supprimer les sélections</button>
        </div>
    </form>
    </div>
</body>

EOT;

$finhtml_candidature =<<<EOT
            </tbody>
        </table>
        <div class="buttons-container">
            <button type="submit" name="delete"> Supprimer les sélections</button>
        </div>
    </form>
    </div>
</body>

EOT;

    if(isset($_GET['contact']))
    {
        $body =<<<EOT
        <form method="post">
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Téléphone</th>
                        <th>Email</th>
                        <th>Adresse</th>
                        <th>Service</th>
                        <th>Description</th>
                        <th>ID</th>
                        <th>Catégorie</th>
                        <th>Supprimer</th>
                    </tr>
                </thead>
                <tbody>
        EOT;

        $Query = 'SELECT * FROM contact';
        $stmt = $dbh->prepare($Query);
        $stmt->execute();
        while($row = $stmt->fetch(PDO::FETCH_ASSOC))
        {
            // j'initialise les variables selected
            $ImportantUrgent = '';
            $NonImportantUrgent ='';
            $ImportantNonUrgent ='';
            $NonImportantNonUrgent='';

            // utilisation des switch case pour le choix des catégories
            switch($row['priority_category']){
                case 'Important Urgent':
                    $ImportantUrgent = 'selected';
                    break;
                case 'Non Important Urgent':
                    $NonImportantUrgent ='selected';
                    break;
                case 'Important Non Urgent':
                    $ImportantNonUrgent ='selected';
                    break;
                case 'Non Important Non Urgent':
                    $NonImportantNonUrgent ='selected';
                    break;
            }


            $body .=<<<EOT
                <tr>
                    <td>{$row['nom']}</td>
                    <td>{$row['prenom']}</td>
                    <td>{$row['telephone']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['adresse']}</td>
                    <td>{$row['service']}</td>
                    <td>{$row['description']}</td>
                    <td>{$row['id']}</td>
                    
                    <td>
                        <select name="priority[{$row['id']}]">
                            <option value="">-- Catégorie --</option>
                            <option value="Important Urgent" $ImportantUrgent>Important Urgent</option>
                            <option value="Non Important Urgent" $NonImportantUrgent>Non Important Urgent</option>
                            <option value="Important Non Urgent" $ImportantNonUrgent>Important Non Urgent</option>
                            <option value="Non Important Non Urgent" $NonImportantNonUrgent>Non Important Non Urgent</option>
                        </select>
                    </td>
                    <td><input type="checkbox" name="contacts[]" value="{$row['id']}"></td>
                </tr>
            EOT;
        }
        echo $body.$finhtml_contact;
    }

    if(isset($_GET['candidature']))
    {
        $body =<<<EOT
        <form action="" method="get">
            <table>
                <thead>
                    <th>Nom</th>
                    <th>Prenom</th>
                    <th>Télephone</th>
                    <th>Email</th>
                    <th>Adresse</th>
                    <th>Poste</th>
                    <th>Expérience professionnelle</th>
                    <th>Formation et diplômes</th>
                    <th>Compétences</th>
                    <th>Motivations</th>
                    <th>ID</th>
                    <th>Supprimer</th>
                </thead>
                <tbody>
        EOT;

        $Query = 'SELECT * FROM candidature';
        $stmt = $dbh->prepare($Query);
        $stmt->execute();
        while($row = $stmt->fetch(PDO::FETCH_ASSOC))
        {
            $body .=<<<EOT
                <tr>
                    <td>{$row['nom']}</td>
                    <td>{$row['prenom']}</td>
                    <td>{$row['telephone']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['adresse']}</td>
                    <td>{$row['poste']}</td>
                    <td>{$row['experience']}</td>
                    <td>{$row['formation']}</td>
                    <td>{$row['competence']}</td>
                    <td>{$row['motivation']}</td>
                    <td>{$row['id']}</td>
                    <td><input type="checkbox" name="candidatures[]" value="{$row['id']}"></td>
                </tr>
            EOT;
        }
        echo $body.$finhtml_candidature;
    }
    



    if(!empty($_POST['contacts']))

        {
            foreach($_POST['contacts'] as $contact)
            {
                $Query2 = 'DELETE FROM contact WHERE id=:id';
                $stmt2 = $dbh->prepare($Query2);
                $stmt2->bindValue(':id',$contact);
                try {
                    $stmt2->execute();
                    echo '<p style="color: green; text-align: center ;">Les demandes ont étés supprimes !</p>';
                    $fp = fopen('logcontact.txt','ab');
                    fwrite($fp, 'Date : '. date('Y-m-d H:i:s').' | IP : '. $_SERVER['REMOTE_ADDR'].' | La demande de contact : '.$contact.' à été supprimée !'."\n");
                } catch (PDOException $e) {
                    echo '<p style="color: red; text-align: center;">Erreur ...</p>';
                    $fp = fopen('logcontact.txt','ab');
                    fwrite($fp, 'Date : '. date('Y-m-d H:i:s').' | IP : '. $_SERVER['REMOTE_ADDR'].' | La demande de contact : '.$contact.' n\'a  pas été supprimée !'."\n");
                }
            }
        }


    if(!empty($_GET['candidatures']))
    {
        foreach($_GET['candidatures'] as $candidature)
        {
            $Query2 = 'DELETE FROM candidature WHERE id=:id';
            $stmt2 = $dbh->prepare($Query2);
            $stmt2->bindValue(':id',$candidature);
            try {
                $stmt2->execute();
                echo '<p style="color: green; text-align: center ;">Les demandes ont étés supprimes !</p>';
                $fp = fopen('logcandidature.txt','ab');
                fwrite($fp, 'Date : '. date('Y-m-d H:i:s').' | IP : '. $_SERVER['REMOTE_ADDR'].' | La demande de candidature : '.$candidature.' à été supprimée !'."\n");
            } catch (PDOException $e) {
                echo '<p style="color: red; text-align: center;">Erreur ...</p>';
                $fp = fopen('logcandidature.txt','ab');
                    fwrite($fp, 'Date : '. date('Y-m-d H:i:s').' | IP : '. $_SERVER['REMOTE_ADDR'].' | La demande de contact : '.$candidature.' n\'a  pas été supprimée !'."\n");

            }
        }
    }

    echo $htmldebut;
}   

else
{
    header('Location: accueil.php');
}