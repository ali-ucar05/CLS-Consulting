<?php
session_start();
require_once('db_connection.php');

// Données des services
$services = [
    [
        'title' => 'Audit & Consulting En Énergies',
        'image' => 'images/consulting.jpg',
        'description' => 'Nos experts analysent vos installations électriques pour optimiser performance et sécurité.',
        'items' => [
            'Diagnostic complet des installations',
            'Vérification de la conformité NFC 15-100',
            'Préconisations d\'optimisation énergétique'
        ]
    ],
    [
        'title' => 'Installation Électrique Générale',
        'image' => 'images/elec_generale.jpg',
        'description' => 'Solutions complètes pour vos installations électriques résidentielles ou industrielles.',
        'items' => [
            'Tableaux électriques sécurisés',
            'Câblage neuf et rénovation',
            'Mise aux normes réglementaires'
        ]
    ],
    [
        'title' => 'Énergies Renouvelables',
        'image' => 'images/energie_renouvelable.jpg',
        'description' => 'Solutions écologiques pour une transition énergétique maîtrisée.',
        'items' => [
            'Installation photovoltaïque clé en main',
            'Bornes de recharge pour véhicules électriques',
            'Systèmes de stockage d\'énergie'
        ]
    ],
    [
        'title' => 'Accompagnement Projet Clé en Main',
        'image' => 'images/accomp.jpg',
        'description' => 'Gestion complète de votre projet électrique de l\'étude à la réalisation.',
        'items' => [
            'Étude technique préalable',
            'Coordination des intervenants',
            'Suivi qualité et SAV'
        ]
    ]
];

// Construction de la page HTML
$html = <<<EOT
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/service.css">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <title>CLS - Nos Services</title>
</head>
<body>
EOT;

// Construction de la navbar adaptative
$html .= '<div class="navbar">';
$html .= '<a href="';
$html .= (isset($_SESSION['access_level']) && $_SESSION['access_level'] == 1) ? 'accueiladminv2.php' : 'accueil.php';
$html .= '" class="logo">CLS</a>';
$html .= '<div class="nav-links"><ul>';
$html .= '
    <li><a href="contacter.php">Nous contacter</a></li>
    <li><a href="apropos.php">À propos</a></li>
    <li><a href="services_M.php">Services</a></li>
    <li><a href="projets.php">Projets</a></li>
    <li><a href="actualites.php">Actualités</a></li>';

// Gestion des liens spécifiques selon le statut
if (isset($_SESSION['access_level'])) {
    $html .= '
    <li><a href="postuler.php">Postuler</a></li>
    <li><a href="moncompte.php">Mon compte</a></li>
    <li><a href="deconnexion.php?logout">Se déconnecter</a></li>';
} else {
    $html .= '
    <li><a href="login.php">Se connecter</a></li>
    <li><a href="postuler.php">Postuler</a></li>';
}

$html .= '</ul></div></div>';

// Contenu principal
$html .= '<main><h1 class="main-title">Nos services</h1>';

foreach($services as $service) {
    $html .= <<<EOT
    <div class="service">
        <div class="service-image">
            <img src="{$service['image']}" alt="{$service['title']}">
        </div>
        <div class="service-content">
            <h2>{$service['title']}</h2>
            <p>{$service['description']}</p>
            <ul>
EOT;

    foreach($service['items'] as $item) {
        $html .= "<li>{$item}</li>";
    }

    $html .= <<<EOT
            </ul>
            <a href="contacter.php" class="contact-button">Nous contacter</a>
        </div>
    </div>
EOT;
}

// Pied de page
$html .= <<<EOT
    </main>
    <footer class="site-footer">
        <div class="footer-content">
            <div class="contact-info">
                <p>Téléphone: +32 222 22 22</p>
                <p>Email: cls-consulting@hotmail.com</p>
                <a href="contacter.php" class="footer-contact-btn">Nous contacter</a>
            </div>
            <div class="social-media">
                <a href="#" class="social-link"><img src="images/facebook-icon.png" alt="Facebook"></a>
                <a href="#" class="social-link"><img src="images/instagram-icon.png" alt="Instagram"></a>
                <a href="#" class="social-link"><img src="images/linkedin-icon.png" alt="Linkedin"></a>
            </div>
        </div>
    </footer>
</body>
</html>
EOT;

echo $html;
?>