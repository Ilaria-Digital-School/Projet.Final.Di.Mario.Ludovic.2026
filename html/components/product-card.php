<?php
// Ce fichier n'est pas une page PHP complète en soi, mais un "template part" ou un "partial".
// Il est conçu pour être inclus et réutilisé dynamiquement, généralement au sein d'une boucle
// (par exemple, sur une page de galerie ou de catalogue de produits) pour afficher
// les détails de chaque produit individuel.
// Il suppose qu'une variable `$product` (un tableau associatif ou un objet) est disponible
// dans le scope où ce fichier est inclus, et qu'elle contient les informations
// spécifiques à un produit (image, titre, description).
?>

<!-- Conteneur principal d'une carte de produit. -->
<!-- La classe 'product-card' est utilisée pour appliquer un style CSS spécifique à chaque carte, -->
<!-- incluant souvent des bordures, ombres, espacements, et un comportement de flexbox/grid. -->
<div class="product-card">
    <!-- Balise <img> pour afficher l'image du produit. -->
    <!--
        - src: Le chemin de l'image est construit dynamiquement :
            - `<?php echo $basePath; ?>`: Inclut le chemin de base du site, défini dans `header.php`.
              Ceci est essentiel pour que l'image s'affiche correctement quelle que soit la page
              où la carte est incluse.
            - `images/`: Le sous-dossier où les images des produits sont stockées.
            - `<?php echo htmlspecialchars($product['image']); ?>`: Récupère le nom du fichier image
              depuis la clé 'image' du tableau `$product`. `htmlspecialchars()` est utilisé pour
              échapper les caractères spéciaux HTML, prévenant ainsi les attaques de type XSS
              (Cross-Site Scripting) si le nom de l'image venait d'une source non fiable.
        - alt: Le texte alternatif de l'image, crucial pour l'accessibilité (lecteurs d'écran)
          et le référencement (SEO). Il décrit l'image si elle ne peut pas être affichée.
          `htmlspecialchars($product['title'])` est utilisé pour la même raison de sécurité.
    -->
    <img src="<?php echo $basePath; ?>images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['title']); ?>">
    
    <!-- Conteneur pour les informations textuelles du produit (titre et description). -->
    <!-- La classe 'product-info' est utilisée pour styliser ce bloc de texte. -->
    <div class="product-info">
        <!-- Titre du produit. -->
        <!-- La balise <h3> est souvent utilisée pour les titres de produits dans un catalogue. -->
        <!-- `htmlspecialchars($product['title'])` est utilisé pour afficher le titre de manière sécurisée. -->
        <h3><?php echo htmlspecialchars($product['title']); ?></h3>
        
        <!-- Description courte du produit. -->
        <!-- La balise <p> est utilisée pour le texte descriptif. -->
        <!-- `htmlspecialchars($product['description'])` est utilisé pour afficher la description de manière sécurisée. -->
        <p><?php echo htmlspecialchars($product['description']); ?></p>
    </div>
</div>
