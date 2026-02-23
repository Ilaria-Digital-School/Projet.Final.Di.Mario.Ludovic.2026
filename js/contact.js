// Écouteur d'événement qui s'assure que le code ne s'exécute qu'une fois que
// le DOM (Document Object Model) est entièrement chargé. C'est essentiel pour
// garantir que tous les éléments du formulaire existent avant que le script n'essaie de les manipuler.
document.addEventListener('DOMContentLoaded', () => {

    // --- Récupération des éléments du DOM ---

    // Récupère l'élément du formulaire de contact par son ID.
    const contactForm = document.getElementById('contactForm');
    // Si le formulaire n'est pas trouvé (par exemple, si le script est chargé sur une autre page),
    // le script s'arrête ici pour éviter des erreurs.
    if (!contactForm) return;

    // Récupère les éléments des champs de saisie du formulaire par leurs ID respectifs.
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const subjectInput = document.getElementById('subject');
    const messageInput = document.getElementById('message');
    // Récupère l'élément où les messages d'erreur ou de succès seront affichés à l'utilisateur.
    const formMessage = document.getElementById('formMessage');

    // --- Définition des utilitaires de validation ---

    // Expression régulière (regex) pour valider le format d'une adresse e-mail.
    // Elle vérifie qu'il y a des caractères, un '@', des caractères, un '.', et des caractères.
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    /**
     * Valide un champ de formulaire donné et applique un retour visuel.
     * @param {HTMLElement} inputElement - L'élément input HTML à valider.
     * @param {function(string): boolean} validationFn - La fonction de validation à appliquer (prend la valeur du champ et retourne true si valide).
     * @param {string} errorMessage - Le message d'erreur à afficher si la validation échoue.
     * @returns {boolean} - Vrai si le champ est valide, faux sinon.
     */
    function validateField(inputElement, validationFn, errorMessage) {
        // Appelle la fonction de validation sur la valeur nettoyée du champ.
        if (!validationFn(inputElement.value.trim())) {
            // Si la validation échoue :
            inputElement.classList.add('error'); // Ajoute une classe 'error' pour le styliser (ex: bordure rouge).
            inputElement.setCustomValidity(errorMessage); // Définit un message d'erreur pour la validation HTML5 native.
            return false; // Indique que le champ est invalide.
        } else {
            // Si la validation réussit :
            inputElement.classList.remove('error'); // Retire la classe 'error'.
            inputElement.setCustomValidity(''); // Efface tout message d'erreur personnalisé.
            return true; // Indique que le champ est valide.
        }
    }

    /**
     * Affiche un message de feedback à l'utilisateur (succès ou erreur).
     * @param {string} message - Le texte du message à afficher.
     * @param {boolean} isSuccess - Vrai si le message est un succès, faux pour une erreur.
     */
    function showFormMessage(message, isSuccess = false) {
        formMessage.textContent = message; // Définit le texte du message.
        // Applique la classe CSS 'success' ou 'error' pour styliser le message.
        formMessage.className = isSuccess ? 'form-message success' : 'form-message error';
        formMessage.style.display = 'block'; // Rend le message visible.
        // Cache le message après 5 secondes.
        setTimeout(() => {
            formMessage.style.display = 'none';
        }, 5000); // 5000 millisecondes = 5 secondes.
    }

    // --- Écouteurs d'événements pour la validation en temps réel ---
    // Ces écouteurs déclenchent la validation chaque fois que l'utilisateur tape dans un champ ('input' event).
    // Ils offrent un feedback instantané.

    nameInput.addEventListener('input', () =>
        validateField(nameInput, val => val.length > 2, "Le nom doit contenir au moins 3 caractères."));

    emailInput.addEventListener('input', () =>
        validateField(emailInput, val => emailPattern.test(val), "Veuillez entrer une adresse email valide."));

    subjectInput.addEventListener('input', () =>
        validateField(subjectInput, val => val.length > 5, "Le sujet doit contenir au moins 6 caractères."));

    messageInput.addEventListener('input', () =>
        validateField(messageInput, val => val.length > 9, "Le message doit contenir au moins 10 caractères.")); // Note: 9 pour > 10 caractères

    // --- Écouteurs d'événements pour un effet visuel subtil au survol ---
    // Ces écouteurs ajoutent un "box-shadow" aux champs lors du survol de la souris.

    // Parcourt tous les champs de saisie et ajoute les écouteurs.
    [nameInput, emailInput, subjectInput, messageInput].forEach(input => {
        // Au survol de la souris (mouseover)...
        input.addEventListener('mouseover', () => {
            // Ajoute une ombre légère (couleur et taille) pour indiquer l'interactivité.
            input.style.boxShadow = '0 0 0 2px rgba(106, 142, 115, 0.4)'; // Ombre claire sur le survol.
        });
        // Quand la souris quitte le champ (mouseout)...
        input.addEventListener('mouseout', () => {
            // Retire l'ombre.
            input.style.boxShadow = 'none'; // Supprime l'ombre au départ de la souris.
        });
    });

    // --- Écouteur d'événement pour la soumission du formulaire (AJAX) ---
    // Gère la soumission du formulaire pour empêcher le rechargement de la page et envoyer les données via JavaScript.

    contactForm.addEventListener('submit', async (e) => {
        e.preventDefault(); // Empêche le comportement par défaut de soumission du formulaire (qui rechargerait la page).

        // Effectue une re-validation complète de tous les champs juste avant la soumission.
        // Cela garantit que toutes les validations sont passées même si l'utilisateur n'a pas déclenché
        // les événements 'input' sur tous les champs ou a modifié un champ après validation.
        let isValid = true;
        isValid = validateField(nameInput, val => val.length > 2, "Le nom doit contenir au moins 3 caractères.") && isValid;
        isValid = validateField(emailInput, val => emailPattern.test(val), "Veuillez entrer une adresse email valide.") && isValid;
        isValid = validateField(subjectInput, val => val.length > 5, "Le sujet doit contenir au moins 6 caractères.") && isValid;
        isValid = validateField(messageInput, val => val.length > 9, "Le message doit contenir au moins 10 caractères.") && isValid;

        // Si toutes les validations côté client sont passées :
        if (isValid) {
            // Si la validation passe, soumet le formulaire via AJAX.
            // FormData est un objet qui construit une paire clé/valeur pour les données du formulaire,
            // prête à être envoyée dans une requête HTTP.
            const formData = new FormData(contactForm);

            try {
                // Utilise l'API Fetch pour envoyer les données du formulaire au script PHP.
                // Le chemin 'php/send_email.php' est relatif à la racine du projet ou à l'emplacement du script.
                const response = await fetch('php/send_email.php', {
                    method: 'POST', // Spécifie la méthode HTTP POST.
                    body: formData // Les données du formulaire.
                });

                // Attend la réponse du serveur et la parse comme JSON.
                const result = await response.json();

                // Vérifie la propriété 'success' de la réponse JSON du serveur.
                if (result.success) {
                    // Affiche un message de succès et vide le formulaire.
                    showFormMessage("Votre message a été envoyé avec succès !", true);
                    contactForm.reset(); // Efface tous les champs du formulaire en cas de succès.
                } else {
                    // Affiche le message d'erreur renvoyé par le serveur PHP, ou un message générique.
                    showFormMessage(result.message || "Une erreur est survenue lors de l'envoi du message.");
                }
            } catch (error) {
                // Gère les erreurs réseau (ex: serveur injoignable, problème de connexion).
                console.error('Erreur lors de l\'envoi du formulaire:', error);
                showFormMessage("Impossible de se connecter au serveur. Veuillez réessayer plus tard.");
            }
        } else {
            // Si la validation côté client échoue, affiche un message d'erreur général.
            showFormMessage("Veuillez corriger les erreurs dans le formulaire.");
        }
    });
});
