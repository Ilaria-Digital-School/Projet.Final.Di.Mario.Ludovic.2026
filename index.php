<?php
// Inclut le fichier d'en-tête (header.php) qui contient le début de la structure HTML,
// les balises <head> (meta description, favicon, liens CSS), la barre de navigation
// et la définition de la variable $basePath qui est essentielle pour les chemins absolus.
$meta_title = "Porcelaine MDM | Créations artisanales par Magda DI MARIO";
$meta_description = "Découvrez l'univers de Porcelaine MDM : des pièces uniques et poétiques façonnées à la main. Art de la table et décoration en porcelaine fine.";
include 'html/includes/header.php';
?>

<!-- Section principale de la page d'accueil, "Hero Section" -->
<section class="hero-section">
    <!-- Conteneur du carrousel d'images -->
    <div class="carousel">
        <!-- Première diapositive du carrousel -->
        <!-- L'image de fond est définie via le style en ligne, en utilisant $basePath pour assurer le bon chemin. -->
        <!-- La classe 'active' indique que c'est la diapositive visible au chargement. -->
        <div class="carousel-slide active" style="background-image: url('<?php echo $basePath; ?>images/tampon-signature.jpeg');">
            <!-- Texte superposé à la diapositive, décrivant la création. -->
            <div class="carousel-text">Créations Uniques Façonnées à la main avec passion</div>
        </div>
        <!-- Deuxième diapositive du carrousel -->
        <div class="carousel-slide" style="background-image: url('<?php echo $basePath; ?>images/im14.jpeg');">
            <div class="carousel-text">Savoir-Faire Artisanal Chaque pièce raconte une histoire</div>
        </div>
        <!-- Troisième diapositive du carrousel -->
        <div class="carousel-slide" style="background-image: url('<?php echo $basePath; ?>images/im11.jpeg');">
            <div class="carousel-text">L’art de la Table Élégance et simplicité au quotidien</div>
        </div>
        <!-- Quatrième diapositive du carrousel -->
        <div class="carousel-slide" style="background-image: url('<?php echo $basePath; ?>images/im17.jpeg');">
            <div class="carousel-text">Céramique émaillée Forme libre et épurée</div>
        </div>
        <!-- Les boutons de navigation du carrousel (précédent/suivant) et les indicateurs
             sont ajoutés ici ou gérés par le JavaScript (carousel.js). -->
    </div>
</section>

<!-- Section de bienvenue, présentant une introduction au site et à l'art de Magda DI MARIO -->
<!-- La classe 'container' est utilisée pour centrer le contenu et limiter sa largeur. -->
<!-- La classe 'text-center' centre le texte à l'intérieur de la section. -->
<section class="welcome-section container text-center">
    <!-- Titre de la section de bienvenue -->
    <h2 class="section-title">Bienvenue chez Porcelaine MDM</h2>
    <!-- Paragraphes de présentation -->
    <p>Découvrez l'univers délicat et raffiné de la porcelaine artisanale. Chaque pièce est le fruit d'une passion, façonnée avec soin et dévotion.</p>
    <p>Explorez notre galerie pour admirer des créations uniques qui apporteront une touche d'élégance et de poésie à votre quotidien.</p>
</section>

<!-- Section affichant une sélection de produits phares ou les dernières créations -->
<!-- La classe 'margin-top-large' ajoute un espacement important en haut de la section. -->
<section class="featured-products-section container margin-top-large">
    <!-- Titre de la section des produits phares -->
    <h2 class="section-title">Nos Dernières Créations</h2>
    <!-- Conteneur pour la grille des produits affichés -->
    <div class="gallery-grid">
        <?php
        // Chemin absolu vers le fichier products.json.
        // __DIR__ est une constante magique PHP qui renvoie le répertoire du fichier actuel (index.php).
        // Cela garantit que le chemin est correct, quelle que soit la page qui l'inclut.
        $productsJson = file_get_contents(__DIR__ . '/data/products.json');

        // Décode la chaîne JSON en un tableau associatif PHP.
        // Le 'true' en second argument est crucial pour obtenir un tableau associatif.
        $products = json_decode($productsJson, true);

        // Affiche seulement les X premiers produits de la liste sur la page d'accueil.
        // array_slice() est utilisé pour extraire une partie du tableau. Ici, les 3 premiers produits (index 0 à 2).
        $featuredProducts = array_slice($products, 0, 3); // Exemple: affiche les 3 premières créations

        // Boucle sur le tableau des produits phares pour afficher chaque carte produit.
        foreach ($featuredProducts as $product) {
            // Inclut le template PHP 'product-card.php' pour chaque produit.
            // La variable $product est automatiquement disponible dans 'product-card.php'
            // car elle est définie dans la portée actuelle avant l'inclusion.
            // La variable $basePath est aussi disponible, provenant de header.php.
            include 'html/components/product-card.php';
        }
        ?>
    </div>
    <!-- Bouton pour naviguer vers la page complète de la galerie -->
    <div class="text-center margin-top-large">
        <!-- Le chemin du lien utilise $basePath pour pointer correctement vers la page galerie.php. -->
        <a href="<?php echo $basePath; ?>html/galerie.php" class="button">Voir toute la galerie</a>
    </div>
</section>

<?php
// Inclut le fichier de pied de page (footer.php) qui contient la fin de la structure HTML,
// les liens vers les scripts JavaScript (main.js, carousel.js), les informations de copyright,
// et les liens vers les réseaux sociaux.
include 'html/includes/footer.php';
?>
