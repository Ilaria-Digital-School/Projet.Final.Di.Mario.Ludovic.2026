<?php 
// Ce fichier PHP est dédié à l'affichage de la page "À Propos" du site web.

// Inclut le fichier 'header.php'.
// Ce fichier est essentiel car il contient la structure HTML de base de la page (DOCTYPE, <head>, début du <body>),
// les balises <meta> pour le SEO, les liens vers les feuilles de style CSS, l'icône de l'onglet (favicon),
// et la barre de navigation principale du site.
// L'inclusion du header définit également la variable `$basePath`, qui est cruciale pour
// construire correctement les chemins des images et autres ressources, assurant leur bon affichage
// quelle que soit l'URL de la page.
$meta_title = "À Propos de Magda DI MARIO | Porcelaine MDM";
$meta_description = "Découvrez l'histoire derrière Porcelaine MDM et le savoir-faire de Magda DI MARIO, artisane céramiste passionnée par le travail de la porcelaine.";
include 'includes/header.php'; 
?>

<!-- Section principale de la page "À Propos" -->
<!-- La classe 'about-section' est utilisée pour styliser spécifiquement cette section. -->
<!-- La classe 'container' est une convention courante pour limiter la largeur du contenu -->
<!-- et le centrer sur la page, améliorant ainsi la lisibilité. -->
<section class="about-section container">
    <!-- Div pour le bandeau d'arrière-plan avec l'image "tampon-signature.jpeg" -->
    <!-- Le style 'background-image' est défini dynamiquement en utilisant la variable PHP `$basePath` -->
    <!-- pour s'assurer que le chemin de l'image est correct, même si l'application est déployée dans un sous-répertoire. -->
    <div class="about-banner" style="background-image: url('<?php echo $basePath; ?>images/tampon-signature.jpeg');"></div>
    
    <!-- Conteneur principal du contenu textuel et de l'image de profil -->
    <div class="about-content">
        <!-- Conteneur pour l'image de profil et le texte "À Propos", potentiellement pour un agencement flexible -->
        <div class="profile-container">
            <!-- Wrapper pour l'image de profil, permettant un style spécifique comme un cadre ou un alignement -->
            <div class="profile-image-wrapper">
                <!-- Image de profil de Magda DI MARIO -->
                <!-- La source de l'image (src) est construite avec `$basePath` pour un chemin absolu correct. -->
                <!-- L'attribut 'alt' est essentiel pour l'accessibilité (décrit l'image aux lecteurs d'écran) -->
                <!-- et pour le SEO (si l'image ne se charge pas). -->
                <img src="<?php echo $basePath; ?>images/improfil.png" alt="Portrait de la créatrice Magda DI MARIO présentant une coupe blanche aux bords ondulés">
            </div>
            <!-- Conteneur pour le texte de la section "À Propos" -->
            <div class="about-text">
                <!-- Titre principal de la section -->
                <h2>L'Art de la Porcelaine, une Passion Façonnée à la Main</h2>
                <!-- Paragraphes décrivant la philosophie et l'approche de Magda DI MARIO -->
                <p>Pour Magda DI MARIO, la porcelaine n'est pas seulement une matière ; c'est un dialogue, une toile blanche où la patience et l'émotion prennent forme. Sa rencontre avec la terre fut une évidence, le début d'une exploration infinie entre la douceur de l'argile et l'exigence de la cuisson à haute température.</p>
                <p>Chaque pièce qui naît dans son atelier est le fruit d'un savoir-faire patient et d'une recherche constante de l'harmonie. Loin de la production de masse, elle privilégie les formes pures, les lignes délicates et l'imperfection subtile qui rend chaque objet vivant et unique.</p>
                <p>Inspirée par la simplicité de la nature et la poésie du quotidien, Magda cherche à créer des objets qui ne sont pas seulement beaux, mais qui racontent une histoire. Une tasse qui tient parfaitement dans la main, une assiette qui sublime un plat, un vase qui accueille une fleur avec grâce.</p>
                <p>Explorer sa galerie, c'est découvrir un univers où la simplicité devient poésie et où chaque création est une invitation à ralentir et à apprécier la beauté des petites choses.</p>
            </div>
        </div>
    </div>
</section>

<?php 
// Inclut le fichier 'footer.php'.
// Ce fichier contient la fin de la structure HTML de la page (fermeture du <body> et du <html>),
// les liens vers les scripts JavaScript (qui peuvent inclure des fonctionnalités interactives),
// les informations de copyright, et les icônes des réseaux sociaux.
// Il assure la cohérence du pied de page sur toutes les pages du site.
include 'includes/footer.php'; 
?>
