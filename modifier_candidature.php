<?php
require_once('db_connection.php');

session_start();
$access_level = $_SESSION['access_level'];
$login = $_SESSION['login'];
$id = $_SESSION['id'];

if ($access_level == 1) {
    if (isset($_GET['id'])) {
        $candidature_id = $_GET['id'];
        $Query = 'SELECT * FROM candidature WHERE id=:id AND userid=:userid';
        $stmt = $dbh->prepare($Query);
        $stmt->bindValue(':id', $candidature_id);
        $stmt->bindValue(':userid', $id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $html = <<<EOT
            <!DOCTYPE html>
            <html lang="fr">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <link rel="stylesheet" href="CSS/modifiercandidature.css">
                <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
                <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
                <title>CLS - Modifier la demande de candidature</title>
            </head>
            <body>
                <div class="top-bar"></div>
                <header>
                    <nav class="nav-links">
                        <a href="accueiladminv2.php"><h1 class="logo">CLS</h1></a>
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
                
                <main class="container">
                    <form action="mesdemandes.php" method="post">
                        <input type="hidden" name="id" value="{$row['id']}">
                        <label for="nom">Nom:</label>
                        <input type="text" id="nom" name="nom" value="{$row['nom']}" required>
                        <label for="prenom">Prénom:</label>
                        <input type="text" id="prenom" name="prenom" value="{$row['prenom']}" required>
                        <label for="telephone">Téléphone:</label>
                        <input type="text" id="telephone" name="telephone" value="{$row['telephone']}" required>
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" value="{$row['email']}" required>
                        <label for="adresse">Adresse:</label>
                        <input type="text" id="adresse" name="adresse" value="{$row['adresse']}" required>
                        <label for="poste">Poste:</label>
                        <input type="text" id="poste" name="poste" value="{$row['poste']}" required>
                        <label for="experience">Expérience professionnelle:</label>
                        <textarea id="experience" name="experience" required>{$row['experience']}</textarea>
                        <label for="formation">Formation et diplômes:</label>
                        <textarea id="formation" name="formation" required>{$row['formation']}</textarea>
                        <label for="competence">Compétences:</label>
                        <textarea id="competence" name="competence" required>{$row['competence']}</textarea>
                        <label for="motivation">Motivations:</label>
                        <textarea id="motivation" name="motivation" required>{$row['motivation']}</textarea>
                        <input type="submit" value="Mettre à jour">
                    </form>
                </main>
            </body>
            </html>
            EOT;
        } else {
            $html .= '<p style="color: red; text-align: center;">Candidature non trouvée.</p>';
        }
    } else {
        $html .= '<p style="color: red; text-align: center;">ID de candidature non spécifié.</p>';
    }

    echo $html;
}
else {
    if (isset($_GET['id'])) {
        $candidature_id = $_GET['id'];
        $Query = 'SELECT * FROM candidature WHERE id=:id AND userid=:userid';
        $stmt = $dbh->prepare($Query);
        $stmt->bindValue(':id', $candidature_id);
        $stmt->bindValue(':userid', $id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $html = <<<EOT
            <!DOCTYPE html>
            <html lang="fr">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <link rel="stylesheet" href="CSS/modifiercandidature.css">
                <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
                <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
                <title>CLS - Modifier la demande de candidature</title>
            </head>
            <body>
                <div class="top-bar"></div>
                <header>
                    <nav class="nav-links">
                        <a href="accueil.php"><h1 class="logo">CLS</h1></a>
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
                
                <main class="container">
                    <form action="mesdemandes.php" method="post">
                        <input type="hidden" name="id" value="{$row['id']}">
                        <label for="nom">Nom:</label>
                        <input type="text" id="nom" name="nom" value="{$row['nom']}" required>
                        <label for="prenom">Prénom:</label>
                        <input type="text" id="prenom" name="prenom" value="{$row['prenom']}" required>
                        <label for="telephone">Téléphone:</label>
                        <input type="text" id="telephone" name="telephone" value="{$row['telephone']}" required>
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" value="{$row['email']}" required>
                        <label for="adresse">Adresse:</label>
                        <input type="text" id="adresse" name="adresse" value="{$row['adresse']}" required>
                        <label for="poste">Poste:</label>
                        <input type="text" id="poste" name="poste" value="{$row['poste']}" required>
                        <label for="experience">Expérience professionnelle:</label>
                        <textarea id="experience" name="experience" required>{$row['experience']}</textarea>
                        <label for="formation">Formation et diplômes:</label>
                        <textarea id="formation" name="formation" required>{$row['formation']}</textarea>
                        <label for="competence">Compétences:</label>
                        <textarea id="competence" name="competence" required>{$row['competence']}</textarea>
                        <label for="motivation">Motivations:</label>
                        <textarea id="motivation" name="motivation" required>{$row['motivation']}</textarea>
                        <input type="submit" value="Mettre à jour">
                    </form>
                </main>
            </body>
            </html>
            EOT;
        } else {
             $html .= '<p style="color: red; text-align: center;">Candidature non trouvée.</p>';
        }
    } else {
        $html .= '<p style="color: red; text-align: center;">ID de candidature non spécifié.</p>';
    }

    echo $html;
}