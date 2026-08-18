<?php
session_start();
$access_level  = $_SESSION['access_level'];
$HTML = '';

if($access_level == 1)
{
  $HTML .= <<<EOT
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CLS - À propos</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: url('images/cls_consulting_image.png') no-repeat center center fixed;
      background-size: cover;
      color: #ffffff;
    }

    .navbar {
      background-color: #ffffff;
      color: #000000;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 40px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      position: sticky;
      top: 0;
      z-index: 1000;
      border-top: 5px solid #14800f;
    }

    .navbar .logo {
      font-size: 1.8em;
      font-weight: bold;
      color: #14800f;
      text-decoration: none;
    }

    .nav-links {
      display: flex;
      gap: 25px;
    }

    .nav-links a {
      text-decoration: none;
      color: #333333;
      font-size: 1em;
      transition: color 0.3s;
    }

    .nav-links a:hover {
      color: #14800f;
    }

    header {
      background-color: rgba(0, 0, 0, 0.7);
      padding: 40px;
      text-align: center;
    }

    header h1 {
      margin: 0;
      font-size: 3em;
      color: rgb(20, 127, 17);
    }

    main {
      max-width: 1200px;
      margin: 40px auto;
      padding: 30px;
    }

    .info-section {
      display: flex;
      background-color: rgba(0, 0, 0, 0.6);
      border-radius: 10px;
      overflow: hidden;
    }

    .info-section img {
      width: 35%;
      object-fit: cover;
    }

    .text-content {
      padding: 30px;
      width: 65%;
    }

    h2 {
      color: #ffffff;
    }

    ul {
      list-style-type: square;
      margin-left: 20px;
    }

    p, li {
      font-size: 1.1em;
      line-height: 1.6em;
    }

    footer {
      width: 100%;
      text-align: center;
      padding: 20px;
      background-color: rgba(0, 0, 0, 0.7);
      color: #ffffff;
    }

    @media screen and (max-width: 768px) {
      .info-section {
        flex-direction: column;
      }

      .info-section img,
      .text-content {
        width: 100%;
      }

      .info-section img {
        height: 250px;
      }
    }
  </style>
</head>
<body>

<nav class="navbar">
  <a href="accueiladminv2.php" class="logo">CLS</a>
  <div class="nav-links">
    <a href="apropos.php">À propos</a>
    <a href="services_M.php">Services</a>
    <a href="projets.php">Projets</a>
    <a href="projets_admin.php">Projets-admin</a>
    <a href="actualites.php">Actualités</a>
    <a href="actualites_admin.php">Actualités-admin</a>
    <a href="postuler.php">Postuler</a>
    <a href="moncompte.php">Mon compte</a>
    <a href="deconnexion.php?logout">Se déconnecter</a>
  </div>
</nav>

<header>
  <h1>À propos de Cls-Consulting</h1>
</header>

<main>
  <div class="info-section">
    <img src="images/cls_consulting_image.png" alt="Installateur CLS-Consulting">

    <div class="text-content">
      <section>
        <h2>Notre mission</h2>
        <p>
          Chez Cls-Consulting, nous sommes spécialisés dans l’installation de panneaux solaires, la maintenance de systèmes photovoltaïques, l’audit énergétique et le consulting en énergies renouvelables. 
          Notre mission est simple : rendre l’énergie solaire accessible à tous, permettre des économies durables, et accompagner chaque client dans la réussite de son projet énergétique.
        </p>
      </section>

      <section>
        <h2>Nos services</h2>
        <ul>
          <li>Installation de panneaux solaires</li>
          <li>Maintenance et dépannage</li>
          <li>Audit énergétique personnalisé</li>
          <li>Consulting en énergies vertes</li>
        </ul>
      </section>

      <section>
        <h2>Zone d’intervention</h2>
        <p>Cls-Consulting intervient sur l’ensemble du territoire belge, auprès des particuliers comme des professionnels.</p>
      </section>

      <section>
        <h2>Nos valeurs</h2>
        <ul>
          <li><strong>Écologie :</strong> agir concrètement pour un avenir plus vert</li>
          <li><strong>Économies d’énergie :</strong> optimiser votre consommation pour réduire vos coûts</li>
          <li><strong>Service client :</strong> écoute, transparence et accompagnement à chaque étape</li>
        </ul>
      </section>

      <section>
        <h2>Une équipe de professionnels</h2>
        <p>
          Notre force ? Une équipe de professionnels qualifiés dans chacun des services que nous proposons. 
          De l’installation à l’audit en passant par le conseil, nous garantissons fiabilité, sérieux et expertise.
        </p>
      </section>
    </div>
  </div>
</main>

<footer>
  <p>&copy; 2025 - Cls-Consulting. Tous droits réservés.</p>
</footer>

</body>
</html>
EOT;
}
else
{
    $HTML .= <<<EOT
  <!DOCTYPE html>
  <html lang="fr">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CLS - À propos</title>
    <style>
      * {
        box-sizing: border-box;
      }

      body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: url('images/cls_consulting_image.png') no-repeat center center fixed;
        background-size: cover;
        color: #ffffff;
      }

      .navbar {
        background-color: #ffffff;
        color: #000000;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 40px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        position: sticky;
        top: 0;
        z-index: 1000;
        border-top: 5px solid #14800f;
      }

      .navbar .logo {
        font-size: 1.8em;
        font-weight: bold;
        color: #14800f;
        text-decoration: none;
      }

      .nav-links {
        display: flex;
        gap: 25px;
      }

      .nav-links a {
        text-decoration: none;
        color: #333333;
        font-size: 1em;
        transition: color 0.3s;
      }

      .nav-links a:hover {
        color: #14800f;
      }

      header {
        background-color: rgba(0, 0, 0, 0.7);
        padding: 40px;
        text-align: center;
      }

      header h1 {
        margin: 0;
        font-size: 3em;
        color: rgb(20, 127, 17);
      }

      main {
        max-width: 1200px;
        margin: 40px auto;
        padding: 30px;
      }

      .info-section {
        display: flex;
        background-color: rgba(0, 0, 0, 0.6);
        border-radius: 10px;
        overflow: hidden;
      }

      .info-section img {
        width: 35%;
        object-fit: cover;
      }

      .text-content {
        padding: 30px;
        width: 65%;
      }

      h2 {
        color: #ffffff;
      }

      ul {
        list-style-type: square;
        margin-left: 20px;
      }

      p, li {
        font-size: 1.1em;
        line-height: 1.6em;
      }

      footer {
        width: 100%;
        text-align: center;
        padding: 20px;
        background-color: rgba(0, 0, 0, 0.7);
        color: #ffffff;
      }

      @media screen and (max-width: 768px) {
        .info-section {
          flex-direction: column;
        }

        .info-section img,
        .text-content {
          width: 100%;
        }

        .info-section img {
          height: 250px;
        }
      }
    </style>
  </head>
  <body>

  <nav class="navbar">
    <a href="accueil.php" class="logo">CLS</a>
    <div class="nav-links">
      <a href="apropos.php">À propos</a>
      <a href="services_M.php">Services</a>
      <a href="projets.php">Projets</a>
      <a href="actualites.php">Actualités</a>
      <a href="postuler.php">Postuler</a>
      <a href="moncompte.php">Mon compte</a>
      <a href="deconnexion.php?logout">Se déconnecter</a>
    </div>
  </nav>

  <header>
    <h1>À propos de Cls-Consulting</h1>
  </header>

  <main>
    <div class="info-section">
      <img src="images/cls_consulting_image.png" alt="Installateur CLS-Consulting">

      <div class="text-content">
        <section>
          <h2>Notre mission</h2>
          <p>
            Chez Cls-Consulting, nous sommes spécialisés dans l’installation de panneaux solaires, la maintenance de systèmes photovoltaïques, l’audit énergétique et le consulting en énergies renouvelables. 
            Notre mission est simple : rendre l’énergie solaire accessible à tous, permettre des économies durables, et accompagner chaque client dans la réussite de son projet énergétique.
          </p>
        </section>

        <section>
          <h2>Nos services</h2>
          <ul>
            <li>Installation de panneaux solaires</li>
            <li>Maintenance et dépannage</li>
            <li>Audit énergétique personnalisé</li>
            <li>Consulting en énergies vertes</li>
          </ul>
        </section>

        <section>
          <h2>Zone d’intervention</h2>
          <p>Cls-Consulting intervient sur l’ensemble du territoire belge, auprès des particuliers comme des professionnels.</p>
        </section>

        <section>
          <h2>Nos valeurs</h2>
          <ul>
            <li><strong>Écologie :</strong> agir concrètement pour un avenir plus vert</li>
            <li><strong>Économies d’énergie :</strong> optimiser votre consommation pour réduire vos coûts</li>
            <li><strong>Service client :</strong> écoute, transparence et accompagnement à chaque étape</li>
          </ul>
        </section>

        <section>
          <h2>Une équipe de professionnels</h2>
          <p>
            Notre force ? Une équipe de professionnels qualifiés dans chacun des services que nous proposons. 
            De l’installation à l’audit en passant par le conseil, nous garantissons fiabilité, sérieux et expertise.
          </p>
        </section>
      </div>
    </div>
  </main>

  <footer>
    <p>&copy; 2025 - Cls-Consulting. Tous droits réservés.</p>
  </footer>

  </body>
  </html>
  EOT;
}



echo $HTML;
?>
