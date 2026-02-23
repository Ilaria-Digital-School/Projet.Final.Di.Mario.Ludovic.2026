// Écouteur d'événement qui s'assure que le code ne s'exécute qu'une fois que
// le DOM (Document Object Model) est entièrement chargé. C'est une bonne pratique
// pour garantir que tous les éléments HTML du carrousel sont disponibles avant
// que le script n'essaie de les manipuler.
document.addEventListener('DOMContentLoaded', () => {

    // --- Initialisation du Carrousel ---

    // Sélectionne tous les éléments qui représentent une "slide" (diapositive) du carrousel.
    // Il s'attend à ce que ces éléments aient la classe CSS 'carousel-slide'.
    const carouselSlides = document.querySelectorAll('.carousel-slide');

    // Vérifie si des diapositives ont été trouvées. Si ce n'est pas le cas (longueur est 0),
    // cela signifie qu'il n'y a pas de carrousel sur la page, et le script s'arrête.
    if (carouselSlides.length === 0) return;

    // Initialise une variable pour garder une trace de l'index de la diapositive actuellement affichée.
    // Le carrousel commencera par la première diapositive (index 0).
    let currentSlide = 0;

    // --- Fonctions de Gestion des Diapositives ---

    /**
     * Affiche une diapositive spécifique du carrousel en ajoutant/retirant la classe 'active'.
     * @param {number} index - L'index de la diapositive à afficher.
     */
    function showSlide(index) {
        // Parcourt toutes les diapositives du carrousel.
        carouselSlides.forEach((slide, i) => {
            // Retire la classe 'active' de toutes les diapositives.
            // Cela s'assure qu'une seule diapositive est active à la fois.
            slide.classList.remove('active');
            // Si l'index de la diapositive actuelle correspond à l'index de la diapositive à montrer...
            if (i === index) {
                // Ajoute la classe 'active' à cette diapositive.
                // Cette classe est utilisée en CSS pour la rendre visible ou animée.
                slide.classList.add('active');
            }
        });
    }

    /**
     * Avance le carrousel à la diapositive suivante.
     * Si c'est la dernière diapositive, elle revient à la première.
     */
    function nextSlide() {
        // Calcule l'index de la prochaine diapositive.
        // L'opérateur modulo (%) permet de revenir à 0 une fois que l'index dépasse la longueur des diapositives.
        // Exemple: (2 + 1) % 3 = 0 (si 3 diapositives, après la 2ème, on revient à la 0ème)
        currentSlide = (currentSlide + 1) % carouselSlides.length;
        // Affiche la diapositive correspondant au nouvel index.
        showSlide(currentSlide);
    }

    // --- Démarrage du Carrousel ---

    // Affiche la première diapositive dès que le carrousel est initialisé.
    showSlide(currentSlide);
    // Configure un intervalle pour changer automatiquement de diapositive toutes les 5 secondes (5000 millisecondes).
    // La fonction `nextSlide` sera appelée à chaque intervalle.
    setInterval(nextSlide, 5000); // Change de diapositive toutes les 5 secondes.

    // Des améliorations possibles incluraient :
    // - Des boutons "précédent" et "suivant".
    // - Des indicateurs de diapositives (petits points) pour la navigation directe.
    // - Gérer la pause du carrousel au survol de la souris.
    // - Des animations plus complexes via CSS ou JavaScript.
});
