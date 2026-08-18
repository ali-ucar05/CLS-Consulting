<?php
require_once('db_connection.php');
session_start();

if (!isset($_SESSION['id'])) {
    header('Location: connexion.php');
    exit;
}

$access_level = $_SESSION['access_level'];
$login = $_SESSION['login'];
$id = $_SESSION['id'];

$message = '';

if (!empty($_GET['contacts'])) {
    foreach ($_GET['contacts'] as $contact) {
        $Query2 = 'DELETE FROM contact WHERE id=:id AND userid=:userid';
        $stmt2 = $dbh->prepare($Query2);
        $stmt2->bindValue(':id', $contact);
        $stmt2->bindValue(':userid', $id); 
        
        try {
            $result = $stmt2->execute();
            if ($result) {
                $fp = fopen('logcontact.txt', 'ab');
                fwrite($fp, 'Date : ' . date('Y-m-d H:i:s') . ' | IP : ' . $_SERVER['REMOTE_ADDR'] . ' | La demande de contact : ' . $contact . ' a été supprimée !' . "\n");
                fclose($fp);
            }
        } catch (PDOException $e) {
            $fp = fopen('logcontact.txt', 'ab');
            fwrite($fp, 'Date : ' . date('Y-m-d H:i:s') . ' | IP : ' . $_SERVER['REMOTE_ADDR'] . ' | La demande de contact : ' . $contact . ' n\'a pas été supprimée ! Erreur: ' . $e->getMessage() . "\n");
            fclose($fp);
        }
    }

    header('Location: mesdemandes.php?contact&deleted=1');
    exit;
}

if (!empty($_GET['candidatures'])) {
    foreach ($_GET['candidatures'] as $candidature) {
        $Query2 = 'DELETE FROM candidature WHERE id=:id AND userid=:userid';
        $stmt2 = $dbh->prepare($Query2);
        $stmt2->bindValue(':id', $candidature);
        $stmt2->bindValue(':userid', $id); 
        
        try {
            $result = $stmt2->execute();
            if ($result) {
                $fp = fopen('logcandidature.txt', 'ab');
                fwrite($fp, 'Date : ' . date('Y-m-d H:i:s') . ' | IP : ' . $_SERVER['REMOTE_ADDR'] . ' | La demande de candidature : ' . $candidature . ' a été supprimée !' . "\n");
                fclose($fp);
            }
        } catch (PDOException $e) {
            $fp = fopen('logcandidature.txt', 'ab');
            fwrite($fp, 'Date : ' . date('Y-m-d H:i:s') . ' | IP : ' . $_SERVER['REMOTE_ADDR'] . ' | La demande de candidature : ' . $candidature . ' n\'a pas été supprimée ! Erreur: ' . $e->getMessage() . "\n");
            fclose($fp);
        }
    }

    header('Location: mesdemandes.php?candidature&deleted=1');
    exit;
}

if (isset($_GET['deleted']) && $_GET['deleted'] == 1) {
    $message = '<p style="color: green; text-align: center;">Les demandes ont été supprimées !</p>';
}


if ($access_level != 1) {
    echo <<<EOT
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="CSS/mesdemandes.css">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
        <title>CLS - Mes demandes</title>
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
                    <li><a href="moncompte.php">Mon compte</a></li>
                    <li><a href="deconnexion.php?logout">Se déconnecter</a></li>
                </ul>
            </nav>
        </header>
        <main>
            <nav>
                <ul>
                    <li><a href="mesdemandes.php?contact"><h1>Mes demandes de contact</h1></a></li>
                    <li><a href="mesdemandes.php?candidature"><h1>Mes demandes de candidature</h1></a></li>
                </ul>
            </nav>
    EOT;
} else {
    echo <<<EOT
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="CSS/mesdemandes.css">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
        <title>CLS - Mes demandes</title>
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
                    <li><a href="moncompte.php">Mon compte</a></li>
                    <li><a href="deconnexion.php?logout">Se déconnecter</a></li>
                </ul>
            </nav>
        </header>
        <main>
            <nav>
                <ul>
                    <li><a href="mesdemandes.php?contact"><h1>Mes demandes de contact</h1></a></li>
                    <li><a href="mesdemandes.php?candidature"><h1>Mes demandes de candidature</h1></a></li>
                </ul>
            </nav>
    EOT;
}


echo $message;

if (isset($_GET['contact'])) {
    echo <<<EOT
    <form action="" method="get">
        <input type="hidden" name="contact" value="1">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th>Adresse</th>
                    <th>Description</th>
                    <th>ID</th>
                    <th>Supprimer</th>
                    <th>Modifier</th>
                </tr>
            </thead>
            <tbody>
    EOT;

    $stmt = $dbh->prepare('SELECT * FROM contact WHERE userid = :userid');
    $stmt->bindValue(':userid', $id);
    $stmt->execute();
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($contacts) {
        foreach ($contacts as $row) {
            echo <<<EOT
            <tr>
                <td>{$row['nom']}</td>
                <td>{$row['prenom']}</td>
                <td>{$row['telephone']}</td>
                <td>{$row['email']}</td>
                <td>{$row['adresse']}</td>
                <td>{$row['description']}</td>
                <td>{$row['id']}</td>
                <td><input type="checkbox" name="contacts[]" value="{$row['id']}"></td>
                <td><a href="modifier_contact.php?id={$row['id']}">Modifier</a></td>
            </tr>
            EOT;
        }
    } else {
        echo '<tr><td colspan="9" style="text-align:center;">Aucune demande trouvée</td></tr>';
    }

    echo <<<EOT
            </tbody>
        </table>
        <input type="submit" value="Supprimer">
    </form>
    EOT;

} elseif (isset($_GET['candidature'])) {
    echo <<<EOT
    <form action="" method="get">
        <input type="hidden" name="candidature" value="1">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th>Adresse</th>
                    <th>Poste</th>
                    <th>Expérience</th>
                    <th>Formation</th>
                    <th>Compétences</th>
                    <th>Motivations</th>
                    <th>ID</th>
                    <th>Supprimer</th>
                    <th>Modifier</th>
                </tr>
            </thead>
            <tbody>
    EOT;

    $stmt = $dbh->prepare('SELECT * FROM candidature WHERE userid = :userid');
    $stmt->bindValue(':userid', $id);
    $stmt->execute();
    $candidatures = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($candidatures) {
        foreach ($candidatures as $row) {
            echo <<<EOT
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
                <td><a href="modifier_candidature.php?id={$row['id']}">Modifier</a></td>
            </tr>
            EOT;
        }
    } else {
        echo '<tr><td colspan="13" style="text-align:center;">Aucune candidature trouvée</td></tr>';
    }

    echo <<<EOT
            </tbody>
        </table>
        <input type="submit" value="Supprimer">
    </form>
    EOT;

} else {
    echo '<p style="text-align: center;">Veuillez sélectionner une catégorie pour voir vos demandes.</p>';
}

echo <<<EOT
        </main>
    </body>
</html>
EOT;
?>
