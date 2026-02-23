<?php 
// Ce fichier PHP est responsable de l'affichage de la page de la galerie de produits.

// Inclut le fichier 'header.php'.
// Le header contient généralement le début du HTML (DOCTYPE, head, début du body),
// les balises <meta>, les liens vers les feuilles de style CSS, et potentiellement la barre de navigation.
// Il est également probable que 'header.php' définisse la variable `$basePath` qui est utilisée
// pour construire des chemins URL relatifs correctement dans l'application.
$meta_title = "Galerie de Créations | Porcelaine MDM";
$meta_description = "Explorez nos collections de porcelaine : vases, tasses et objets décoratifs uniques. Chaque pièce est une œuvre artisanale faite avec passion.";
include 'includes/header.php'; 
?>

<!-- Section d'en-tête de la page de galerie -->
<!-- Cette section fournit un titre et une brève description pour la page de la galerie. -->
<!-- La classe 'container' est généralement utilisée pour centrer le contenu et limiter sa largeur. -->
<section class="gallery-page-header container">
    <h1 class="section-title">Galerie</h1>
    <p class="text-center">Découvrez une sélection de pièces uniques, façonnées à la main.</p>
</section>

<!-- Section principale de la galerie où les produits seront affichés -->
<section class="gallery-section container">
    <!-- Conteneur pour la grille de la galerie. Son ID 'galleryGrid' est utilisé par JavaScript -->
    <!-- pour ajouter dynamiquement plus d'éléments via l'infinite scroll. -->
    <div class="gallery-grid" id="galleryGrid">
        <?php
        // --- Chargement initial des produits depuis un fichier JSON ---

        // Les chemins pour `file_get_contents` sont relatifs au script en cours d'exécution.
        // `__DIR__` est une constante magique qui renvoie le répertoire du fichier actuel (galerie.php).
        // Si `galerie.php` est dans `html/`, alors `../data/products.json` permet d'accéder à `data/products.json`
        // depuis le répertoire parent (`html/..` ce qui donne la racine du projet, puis `data/products.json`).
        $productsJson = file_get_contents(__DIR__ . '/../data/products.json');
        
        // Décode la chaîne JSON récupérée en un tableau associatif PHP.
        // Le second argument `true` indique que les objets JSON doivent être convertis en tableaux associatifs.
        $products = json_decode($productsJson, true);
        
        // Définit le nombre d'éléments à charger initialement sur la page par PHP.
        // Le reste sera chargé via JavaScript pour l'infinite scroll.
        $itemsPerPage = 12; 
        
        // Extrait une tranche du tableau des produits, commençant à l'index 0 et prenant `$itemsPerPage` éléments.
        // C'est la liste des produits qui seront affichés au chargement initial de la page.
        $initialProducts = array_slice($products, 0, $itemsPerPage);

        // --- Affichage des cartes produits initiales ---

        // Boucle sur chaque produit dans le tableau `$initialProducts`.
        foreach ($initialProducts as $product) {
            // Inclut le fichier 'product-card.php' pour chaque produit.
            // Ce fichier est un composant qui gère l'affichage HTML d'une seule carte produit.
            // La variable `$product` (qui contient les détails du produit actuel) est disponible
            // dans `product-card.php` en raison de la portée des variables en PHP lors de l'inclusion.
            // Il est important que `$basePath` soit également défini (par 'header.php') si 'product-card.php' en a besoin.
            include 'components/product-card.php';
        }
        ?>
    </div>
    <!-- Ce commentaire indique que d'autres éléments de la galerie seront chargés dynamiquement -->
    <!-- par le script JavaScript (galerie.js) lorsque l'utilisateur fera défiler la page (infinite scroll). -->
</section>

<?php 
// Inclut le fichier 'footer.php'.
// Le footer contient généralement la fin du HTML (fermeture du body et html),
// les liens vers les fichiers JavaScript et d'autres éléments de pied de page (copyright, liens additionnels).
include 'includes/footer.php'; 
?>
