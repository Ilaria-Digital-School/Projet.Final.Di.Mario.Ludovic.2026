// Écouteur d'événement qui s'assure que le code ne s'exécute qu'une fois que
// le DOM (Document Object Model) est entièrement chargé. C'est une bonne pratique
// pour s'assurer que tous les éléments HTML sont disponibles avant d'essayer de les manipuler.
document.addEventListener('DOMContentLoaded', () => {

    // --- Fonctionnalité du Mode Sombre (Dark Mode Toggle) ---

    // Récupère l'élément du bouton de bascule du mode sombre par son ID.
    const darkModeToggle = document.getElementById('darkModeToggle');
    // Référence à l'élément <body> du document, sur lequel la classe 'dark-mode' sera ajoutée/retirée.
    const body = document.body;

    // Vérifie la préférence de thème enregistrée par l'utilisateur ou la préférence système.

    // Tente de récupérer la préférence de thème depuis le stockage local du navigateur.
    const savedTheme = localStorage.getItem('theme');

    // Si une préférence a été enregistrée :
    if (savedTheme === 'dark-mode') {
        // Applique le mode sombre si la préférence enregistrée est 'dark-mode'.
        body.classList.add('dark-mode');
    } else if (savedTheme === 'light-mode') {
        // S'assure que le mode sombre n'est pas appliqué si la préférence enregistrée est 'light-mode'.
        body.classList.remove('dark-mode');
    }
    // Si aucune préférence n'a été enregistrée, vérifie la préférence du système d'exploitation de l'utilisateur.
    // `window.matchMedia` permet de tester des requêtes média CSS en JavaScript.
    // `(prefers-color-scheme: dark)` est une requête média qui détecte si l'utilisateur a configuré
    // son système d'exploitation pour préférer un thème sombre.
    else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
        // Si la préférence système est sombre et qu'il n'y a pas de préférence enregistrée, active le mode sombre.
        body.classList.add('dark-mode');
    }

    // Ajoute un écouteur d'événement 'click' au bouton de bascule du mode sombre.
    darkModeToggle.addEventListener('click', () => {
        // Inverse la présence de la classe 'dark-mode' sur l'élément <body>.
        // Si la classe est présente, elle est retirée ; si elle est absente, elle est ajoutée.
        body.classList.toggle('dark-mode');

        // Enregistre la préférence de l'utilisateur dans le stockage local.
        // Cela permet de conserver le mode choisi même si l'utilisateur quitte et revient sur le site.
        if (body.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark-mode');
        } else {
            localStorage.setItem('theme', 'light-mode');
        }
    });

    // --- Fonctionnalité du Menu Hamburger pour Mobile ---

    // Récupère l'élément du menu hamburger (l'icône qui ouvre/ferme le menu).
    const hamburgerMenu = document.querySelector('.hamburger-menu');
    // Récupère l'élément de la navigation principale.
    const mainNav = document.querySelector('.main-nav');

    // Ajoute un écouteur d'événement 'click' au menu hamburger.
    hamburgerMenu.addEventListener('click', () => {
        // Inverse la présence de la classe 'active' sur l'icône du hamburger.
        // Cela peut changer l'apparence de l'icône (ex: de trois barres à une croix).
        hamburgerMenu.classList.toggle('active');
        // Inverse la présence de la classe 'active' sur la navigation principale.
        // Cette classe est utilisée en CSS pour afficher ou masquer le menu.
        mainNav.classList.toggle('active');
    });

    // Ferme le menu de navigation lorsque l'utilisateur clique sur un lien à l'intérieur du menu.
    // Ceci est utile pour les designs "single-page" ou pour une meilleure expérience utilisateur sur mobile.
    mainNav.querySelectorAll('a').forEach(link => {
        // Pour chaque lien à l'intérieur de la navigation principale...
        link.addEventListener('click', () => {
            // Si le menu est actuellement actif (ouvert)...
            if (mainNav.classList.contains('active')) {
                // Retire la classe 'active' de l'icône du hamburger et de la navigation principale,
                // ce qui ferme visuellement le menu.
                hamburgerMenu.classList.remove('active');
                mainNav.classList.remove('active');
            }
        });
    });
});
