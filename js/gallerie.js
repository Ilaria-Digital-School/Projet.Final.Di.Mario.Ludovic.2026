// Écouteur d'événement qui s'assure que le code ne s'exécute qu'une fois que
// le DOM (Document Object Model) est entièrement chargé. Ceci est crucial pour
// s'assurer que tous les éléments HTML existent avant d'essayer de les manipuler avec JavaScript.
document.addEventListener('DOMContentLoaded', () => {

    // Récupère l'élément HTML qui contient toutes les cartes de produits de la galerie.
    // C'est le conteneur principal où les produits seront affichés et ajoutés.
    const galleryGrid = document.querySelector('.gallery-grid');

    // Si l'élément .gallery-grid n'est pas trouvé sur la page, cela signifie que nous
    // ne sommes pas sur la page de la galerie. Le script s'arrête alors pour éviter des erreurs.
    if (!galleryGrid) return;

    // Récupère toutes les cartes de produits (éléments avec la classe .product-card)
    // qui sont déjà chargées dans le DOM lors du chargement initial de la page (par PHP).
    const productCards = document.querySelectorAll('.product-card');

    // --- Effet d'opacité au défilement pour les cartes de produits ---
    // Utilise l'API Intersection Observer pour détecter quand les éléments entrent ou sortent du viewport.

    // Options pour l'Intersection Observer.
    const observerOptions = {
        root: null, // Le 'root' est le viewport (la fenêtre d'affichage du navigateur) par défaut.
        rootMargin: '0px', // Pas de marge autour du root.
        threshold: 0.2 // Le callback sera déclenché lorsque 20% de l'élément est visible dans le root.
                      // Une valeur plus petite (ex: 0.1) déclencherait l'effet plus tôt.
    };

    // Crée une nouvelle instance d'Intersection Observer.
    // Le callback est exécuté chaque fois qu'un élément observé change d'état d'intersection.
    const cardObserver = new IntersectionObserver((entries, observer) => {
        // Parcourt chaque "entry" (chaque élément observé dont l'état a changé).
        entries.forEach(entry => {
            // Si l'élément est en train d'intercepter (il est visible ou en train de le devenir)...
            if (entry.isIntersecting) {
                // Ajoute la classe 'visible' à l'élément cible.
                // Cette classe CSS peut être utilisée pour changer l'opacité (ex: de 0 à 1)
                // et potentiellement d'autres styles (ex: transition, transformation).
                entry.target.classList.add('visible');
                // Optionnel : Arrête d'observer l'élément une fois qu'il est devenu visible.
                // Utile si l'effet ne doit se produire qu'une seule fois.
                // observer.unobserve(entry.target);
            } else {
                // Optionnel : Retire la classe 'visible' si l'élément quitte le viewport.
                // Cela ferait en sorte que l'opacité se réinitialise si l'utilisateur scroll de nouveau.
                entry.target.classList.remove('visible');
            }
        });
    }, observerOptions); // Passe les options définies précédemment à l'observer.

    // Observe toutes les cartes de produits initialement chargées sur la page.
    productCards.forEach(card => {
        cardObserver.observe(card);
    });

    // --- Défilement Infini (Simulation Front-office) ---
    // Cette section gère le chargement dynamique de plus de produits lorsque l'utilisateur
    // atteint le bas de la page, donnant l'impression d'un défilement infini.

    const itemsPerPage = 12; // Nombre de produits à charger à chaque fois.
    // Initialise le compteur des éléments déjà chargés. Il correspond au nombre de cartes
    // générées initialement par PHP.
    let loadedItems = productCards.length;
    // Tableau qui stockera toutes les données des produits après les avoir récupérées du fichier JSON.
    let productsData = [];

    // Récupère les données de tous les produits à partir du fichier `products.json`.
    // `BASE_PATH` est une constante JavaScript (définie dans `header.php` ou `main.js`)
    // qui fournit le chemin de base du site, assurant que le chemin du fichier JSON est correct.
    fetch(BASE_PATH + 'data/products.json')
        // Une fois la réponse HTTP reçue, la convertit en JSON.
        .then(response => response.json())
        // Une fois les données JSON parsées, exécute cette fonction avec les données.
        .then(data => {
            productsData = data; // Stocke toutes les données des produits dans la variable `productsData`.

            // Vérifie s'il reste plus de produits à charger que ceux déjà affichés.
            if (loadedItems < productsData.length) {
                // Crée un indicateur de chargement qui sera affiché pendant le chargement des nouveaux produits.
                const loadingDiv = document.createElement('div');
                loadingDiv.id = 'loading-indicator'; // ID pour le styliser si nécessaire.
                loadingDiv.textContent = 'Chargement...'; // Texte affiché.
                loadingDiv.style.textAlign = 'center';
                loadingDiv.style.padding = '20px';
                loadingDiv.style.display = 'none'; // Cache l'indicateur par défaut.
                // Ajoute l'indicateur de chargement après la grille de la galerie.
                galleryGrid.parentNode.appendChild(loadingDiv);

                // Ajoute un écouteur d'événement au défilement de la fenêtre.
                window.addEventListener('scroll', () => {
                    // Condition pour déclencher le chargement de plus d'éléments :
                    // 1. L'utilisateur a défilé près du bas de la page (à moins de 500px du bas du corps du document).
                    //    `window.innerHeight`: Hauteur de la fenêtre visible.
                    //    `window.scrollY`: Nombre de pixels déjà défilés verticalement.
                    //    `document.body.offsetHeight`: Hauteur totale du contenu du corps du document.
                    // 2. Il reste encore des éléments à charger dans `productsData`.
                    // 3. L'indicateur de chargement n'est pas déjà affiché (pour éviter des requêtes multiples et rapides).
                    if ((window.innerHeight + window.scrollY >= document.body.offsetHeight - 500) &&
                        loadedItems < productsData.length && loadingDiv.style.display === 'none') {

                        loadingDiv.style.display = 'block'; // Affiche l'indicateur de chargement.
                        // Utilise un setTimeout pour simuler un délai de chargement (expérience utilisateur)
                        // et s'assurer que l'indicateur de chargement est visible un instant.
                        setTimeout(() => {
                            loadMoreItems(); // Appelle la fonction pour charger plus d'éléments.
                            loadingDiv.style.display = 'none'; // Cache l'indicateur une fois le chargement terminé.
                        }, 500); // Délai de 0.5 seconde.
                    }
                });
            }
        })
        // Gère les erreurs qui pourraient survenir lors de la récupération ou du parsing du JSON.
        .catch(error => console.error('Erreur lors du chargement des produits JSON:', error));

    // Fonction qui se charge d'ajouter plus d'éléments à la galerie.
    function loadMoreItems() {
        // Extrait la prochaine tranche d'éléments du tableau `productsData`.
        // `slice()` prend le début et la fin de l'index.
        const nextItems = productsData.slice(loadedItems, loadedItems + itemsPerPage);

        // Si des nouveaux éléments ont été trouvés...
        if (nextItems.length > 0) {
            // Pour chaque produit dans la tranche des prochains éléments...
            nextItems.forEach(product => {
                // Construit la structure HTML d'une carte produit en utilisant les données du produit.
                // Les chemins d'images utilisent `BASE_PATH` pour la cohérence.
                const productCardHtml = `
                    <div class="product-card">
                        <img src="${BASE_PATH}images/${product.image}" alt="${product.title}">
                        <div class="product-info">
                            <h3>${product.title}</h3>
                            <p>${product.description}</p>
                        </div>
                    </div>
                `;
                // Crée un élément div temporaire pour parser la chaîne HTML en un élément DOM.
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = productCardHtml.trim(); // `trim()` supprime les espaces inutiles.
                // Récupère le premier enfant de ce div temporaire, qui est la carte produit elle-même.
                const newCard = tempDiv.firstChild;
                // Ajoute la nouvelle carte produit à la grille de la galerie.
                galleryGrid.appendChild(newCard);
                // Observe la nouvelle carte ajoutée pour l'effet d'opacité au défilement.
                cardObserver.observe(newCard);
            });
            // Met à jour le compteur des éléments chargés.
            loadedItems += nextItems.length;
        }
    }
});
