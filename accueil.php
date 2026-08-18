<?php
session_start();

if (isset($_SESSION['access_level']) && isset($_SESSION['login'])) {
    $login = $_SESSION['login'];
    $id = $_SESSION['access_level'];

    $HTML = <<<EOT
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>CLS - accueil</title>
        <link rel="stylesheet" href="CSS/accueil.css">
    </head>
    <body>
        <div class="top-bar"></div>

        <!-- Navbar -->
        <nav class="navbar">
            <a href="#" class="logo">CLS</a>
            <div class="nav-links">
                <ul>
                    <li><a href="contacter.php">Nous contacter</a><li>
                    <li><a href="apropos.php">À propos</a></li>
                    <li><a href="services_M.php">Services</a></li>
                    <li><a href="projets.php">Projets</a></li>
                    <li><a href="actualites.php">Actualités</a></li>
                    <li><a href="postuler.php">Postuler</a></li>
                    <li><a href="moncompte.php">Mon compte</a></li>
                    <li><a href="deconnexion.php?logout">Se déconnecter</a></li>
                </ul>
            </div>
        </nav>

        <!-- Conteneur principal avec image de fond -->
        <div class="main-container">
            <!-- Header -->
            <header>
                <div class="header-content">
                    <h1 class="slogan">CLS Consulting, votre expert en électricité et énergies renouvelables</h1>
                    <h3 class="sous-slogan">Électricité générale - panneaux photovoltaïques - bornes de recharge - Audit et consulting</h3>
                    <div class="boutons">
                        <form action="projets.php" method="get">
                            <button type="submit">Nos Projets</button>
                        </form>
                        <form action="contacter.php" method="get">
                            <button type="submit">Nous Contacter</button>
                        </form>
                    </div>
                </div>
                
            

            <!-- Nouvelle section "à propos" -->

                <div class="about-section">
                    <div class="header-content">
                        <h3 class="sous-slogan">Qui sommes nous ?</h3>
                        <div class="boutons">
                            <form action="apropos.php" method="get">
                                <button type="submit">Cliquez ici</button>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- Nouvelle section "Nos services" -->
                <div class="services-section">
                    <div class="header-content">
                        <h3 class="sous-slogan">Pour plus d'infos sur nos services</h3>
                        <div class="boutons">
                            <form action="services_M.php" method="get">
                                <button type="submit">Cliquez ici</button>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- Nouvelle section pour "Nos projets" -->
                <div class="projects-section">
                    <div class="header-content">
                        <h3 class="sous-slogan">Pour découvrir nos projets réalisés</h3>
                        <div class="boutons">
                            <form action="projet.php" method="get">
                                <button type="submit">Cliquez ici</button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Nouvelle section pour "Actualités" -->
                <div class="news-section">
                    <div class="header-content">
                        <h3 class="sous-slogan">Pour vous tenir au courant de l'actualité autour des énergies renouvelables</h3>
                        <div class="boutons">
                            <form action="actualites.php" method="get">
                                <button type="submit">Cliquez ici</button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Nouvelle section pour "Postuler" -->
                <div class="apply-section">
                    <div class="header-content">
                        <h3 class="sous-slogan">Pour postuler chez nous</h3>
                        <div class="boutons">
                            <form action="postuler.php" method="get">
                                <button type="submit">Cliquez ici</button>
                            </form>
                        </div>
                    </div>
                </div>
                
            </header>
            
            <p class="message">Bienvenue, {$login} !</p> 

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

    echo $HTML;
} else {
    $HTML = <<<EOT
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>CLS - accueil</title>
        <link rel="stylesheet" href="CSS/accueil.css">
    </head>
    <body>
        <div class="top-bar"></div>

        <!-- Navbar -->
        <nav class="navbar">
            <a href="#" class="logo">CLS</a>
            <div class="nav-links">
                <ul>
                    <li><a href="contacter.php">Nous contacter</a><li>
                    <li><a href="apropos.php">À propos</a></li>
                    <li><a href="services_M.php">Services</a></li>
                    <li><a href="projets.php">Projets</a></li>
                    <li><a href="actualites.php">Actualités</a></li>
                    <li><a href="postuler.php">Postuler</a></li>
                    <li><a href="moncompte.php">Mon compte</a></li>
                    <li><a href="login.php">Se connecter</a></li>
                </ul>
            </div>
        </nav>

        
        <div class="main-container">
            <!-- Header -->
            <header>
                <div class="header-content">
                    <h1 class="slogan">CLS Consulting, votre expert en électricité et énergies renouvelables</h1>
                    <h3 class="sous-slogan">Électricité générale - panneaux photovoltaïques - bornes de recharge - batteries solaires</h3>
                    <div class="boutons">
                        <form action="projets.php" method="get">
                            <button type="submit">Nos Projets</button>
                        </form>
                        <form action="contacter.php" method="get">
                            <button type="submit">Nous Contacter</button>
                        </form>
                    </div>
                </div>
                
            

            <!-- Nouvelle section pour "à propos"-->

                <div class="about-section">
                    <div class="header-content">
                        <h3 class="sous-slogan">Qui sommes nous ?</h3>
                        <div class="boutons">
                            <form action="apropos.php" method="get">
                                <button type="submit">Cliquez ici</button>
                            </form>
                        </div>
                    </div>
                </div>

            <!-- Nouvelle section pour "Nos services" -->

                <div class="services-section">
                    <div class="header-content">
                        <h3 class="sous-slogan">Pour plus d'infos sur nos services</h3>
                        <div class="boutons">
                            <form action="services_M.php" method="get">
                                <button type="submit">Cliquez ici</button>
                            </form>
                        </div>
                    </div>
                </div>
            <!-- Nouvelle section pour "Nos projets" -->
                <div class="projects-section">
                    <div class="header-content">
                        <h3 class="sous-slogan">Pour découvrir nos projets réalisés</h3>
                        <div class="boutons">
                            <form action="projet.php" method="get">
                                <button type="submit">Cliquez ici</button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Nouvelle section pour "Actualités" -->
                <div class="news-section">
                    <div class="header-content">
                        <h3 class="sous-slogan">Pour vous tenir au courant de l'actualité autour des énergies renouvelables</h3>
                        <div class="boutons">
                            <form action="actualites.php" method="get">
                                <button type="submit">Cliquez ici</button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Nouvelle section pour "Postuler" -->
                <div class="apply-section">
                    <div class="header-content">
                        <h3 class="sous-slogan">Pour postuler chez nous</h3>
                        <div class="boutons">
                            <form action="postuler.php" method="get">
                                <button type="submit">Cliquez ici</button>
                            </form>
                        </div>
                    </div>
                </div>
                
            </header>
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

    echo $HTML;
}
?>