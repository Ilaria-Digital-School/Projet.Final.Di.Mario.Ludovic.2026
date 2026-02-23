<?php
// Ce fichier 'header.php' est inclus au début de chaque page du site web.
// Son rôle est de fournir la structure HTML de base, les méta-informations,
// les liens vers les feuilles de style CSS, les scripts JavaScript globaux,
// et la barre de navigation principale du site.

// Définir le chemin de base (base path) du site.
// Cette variable est cruciale pour construire des chemins URL absolus corrects pour les ressources
// (CSS, JS, images, liens de navigation) quelle que soit la page PHP actuelle.
// Cela garantit que le site fonctionne correctement même s'il est déployé dans un sous-répertoire
// sur le serveur web (par exemple, 'http://localhost/porcelaine-mdm/').
// Il est important d'ajuster cette valeur en fonction de l'emplacement réel de votre dossier racine
// sur le serveur.
// Exemple :
// - Si 'porcelaine-mdm' est directement dans 'htdocs' (Apache) ou 'www' (Nginx), utilisez '/porcelaine-mdm/'.
// - Si mon site est à la racine du domaine (ex: 'http://mon-site.com/'), utilisez '/'.
$basePath = '/porcelaine-mdm26/'; 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo isset($meta_description) ? $meta_description : "Découvrez Porcelaine MDM, des créations uniques en porcelaine façonnées à la main avec passion par Magda DI MARIO."; ?>">
    <title><?php echo isset($meta_title) ? $meta_title : "Porcelaine MDM | Créations Artisanales"; ?></title>
    <link rel="icon" href="<?php echo $basePath; ?>images/favicon.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $basePath; ?>css/main.css">   
    <link rel="stylesheet" href="<?php echo $basePath; ?>css/components.css">
    <link rel="stylesheet" href="<?php echo $basePath; ?>css/responsive.css">

    <script>
        // Transmettre le chemin de base PHP au JavaScript.
        // Cela crée une constante JavaScript `BASE_PATH` qui peut être utilisée par les scripts JS
        // pour construire des URL dynamiques (par exemple, pour charger des images, faire des requêtes AJAX)
        // de manière cohérente avec le chemin de base défini en PHP.
        const BASE_PATH = '<?php echo $basePath; ?>';
    </script>
</head>
<!-- Balise <body> : Contient tout le contenu visible de la page web. -->
<!-- La classe 'light-mode' est appliquée initialement, indiquant le thème par défaut. -->
<!-- Un script JavaScript (main.js) peut basculer cette classe pour gérer un mode sombre. -->
<body class="light-mode">
    <!-- Balise <header> : Représente le contenu introductif ou un groupe d'aides à la navigation.
         Ici, il contient le logo, la navigation principale et le bouton de mode sombre. -->
    <header class="main-header">
        <!-- Div 'container' : Utilisé pour centrer le contenu du header et lui donner une largeur maximale. -->
        <div class="container">
            <!-- Lien du logo : Renvoie à la page d'accueil. -->
            <!-- Le chemin est construit avec `$basePath` pour être toujours valide. -->
            <a href="<?php echo $basePath; ?>index.php" class="logo">Porcelaine MDM</a>
            
            <!-- Balise <nav> : Contient les liens de navigation principaux du site. -->
            <nav class="main-nav">
                <ul>
                    <!-- Liste des liens de navigation -->
                    <li><a href="<?php echo $basePath; ?>index.php">Accueil</a></li>
                    <li><a href="<?php echo $basePath; ?>html/galerie.php">Galerie</a></li>
                    <li><a href="<?php echo $basePath; ?>html/a-propos.php">A propos</a></li>
                    <li><a href="<?php echo $basePath; ?>html/contact.php">Contact</a></li>
                </ul>
            </nav>
            
            <!-- Bouton pour activer/désactiver le mode sombre (dark mode) -->
            <!--
                - id="darkModeToggle": Utilisé par JavaScript pour interagir avec ce bouton.
                - class="dark-mode-toggle": Classe CSS pour le style du bouton.
                - aria-label: Attribut d'accessibilité qui fournit une description textuelle au bouton
                  pour les utilisateurs de lecteurs d'écran, expliquant sa fonction.
            -->
            <button id="darkModeToggle" class="dark-mode-toggle" aria-label="Activer ou désactiver le mode sombre">
                <span class="icon-moon"></span> <!-- Icône (par exemple, une lune) pour représenter le mode sombre -->
            </button>
            
            <!-- Menu hamburger pour la navigation sur les petits écrans (mobile) -->
            <!-- Ce div sera probablement manipulé par JavaScript pour afficher/masquer le menu de navigation. -->
            <div class="hamburger-menu">
                <span></span> <!-- Ligne supérieure de l'icône hamburger -->
                <span></span> <!-- Ligne du milieu de l'icône hamburger -->
                <span></span> <!-- Ligne inférieure de l'icône hamburger -->
            </div>
        </div>
    </header>
    <!-- Balise <main> : Représente le contenu principal et unique du document. -->
    <!-- Elle est ouverte ici et sera fermée dans 'footer.php'. -->
    <main>
