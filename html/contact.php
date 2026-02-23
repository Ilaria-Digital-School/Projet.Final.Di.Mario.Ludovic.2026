<?php 
// Ce fichier PHP est responsable de l'affichage de la page "Contact".

// Inclut le fichier 'header.php'.
// Ce fichier contient le début de la structure HTML (DOCTYPE, <head>, début du <body>),
// les balises <meta> pour le référencement, les liens vers les feuilles de style CSS,
// l'icône de l'onglet (favicon) et la barre de navigation (header).
// Il est crucial pour la cohérence du site et définit probablement `$basePath`,
// une variable utilisée pour gérer les chemins absolus dans l'application web.
$meta_title = "Contactez-nous | Porcelaine MDM";
$meta_description = "Une question sur une pièce ou une commande personnalisée ? Contactez Magda DI MARIO pour toute demande d'information sur nos porcelaines.";
include 'includes/header.php'; 
?>

<!-- Section principale de la page de contact -->
<!-- La classe 'container' est généralement utilisée pour centrer le contenu et lui donner une largeur maximale. -->
<section class="contact-section container">
    <!-- Conteneur pour les informations de contact statiques (téléphone, email, adresse) -->
    <div class="contact-info">
        <h2>Contactez-nous</h2>
        <div class="contact-details">
            <!-- Paragraphe pour le numéro de téléphone, avec une icône Unicode -->
            <p><span class="icon">&#128222;</span> <strong>Téléphone :</strong> +33 6 XX XX XX XX</p>
            <!-- Paragraphe pour l'adresse e-mail, avec une icône Unicode -->
            <p><span class="icon">&#9993;</span> <strong>Email :</strong> contact@porcelainemdm.com</p>
            <!-- Paragraphe pour l'adresse physique, avec une icône Unicode -->
            <p><span class="icon">&#128205;</span> <strong>Adresse :</strong> Votre Adresse, Ville, Code Postal</p>
            <!-- Message incitatif pour le contact -->
            <p>N'hésitez pas à nous contacter pour toute question, commande personnalisée ou collaboration.</p>
        </div>
    </div>
    
    <!-- Conteneur pour le formulaire de contact -->
    <div class="contact-form-container">
        <h2>Envoyez-nous un message</h2>
        <!-- Formulaire de contact HTML -->
        <!--
            - id="contactForm": Utilisé par JavaScript (contact.js) pour manipuler le formulaire.
            - class="contact-form": Classe CSS pour le style du formulaire.
            - action="<php echo $basePath; ?>php/send_email.php": Spécifie l'URL vers laquelle les données du formulaire
              seront envoyées. `$basePath` assure que le chemin est correct quelle que soit la page.
              Le script `send_email.php` traitera l'envoi de l'e-mail.
            - method="POST": Les données du formulaire seront envoyées via la méthode POST, ce qui est recommandé
              pour l'envoi de données (plus sécurisé et supporte plus de données que GET).
        -->
        <form id="contactForm" class="contact-form" action="<?php echo $basePath; ?>php/send_email.php" method="POST">
            <!-- Groupe de formulaire pour le champ "Nom" -->
            <div class="form-group">
                <label for="name">Nom :</label>
                <!--
                    - id="name": Identifiant unique pour l'input, lié à la balise <label> via 'for'.
                    - name="name": Nom du champ utilisé pour récupérer sa valeur côté serveur (en PHP, via $_POST['name']).
                    - required: Indique que ce champ est obligatoire.
                    - aria-required="true": Attribut d'accessibilité pour les lecteurs d'écran, indiquant un champ requis.
                    - aria-label="Votre nom": Fournit une étiquette textuelle accessible pour les lecteurs d'écran.
                -->
                <input type="text" id="name" name="name" required aria-required="true" aria-label="Votre nom">
            </div>
            
            <!-- Groupe de formulaire pour le champ "Email" -->
            <div class="form-group">
                <label for="email">Email :</label>
                <!-- type="email": Indique au navigateur que ce champ attend une adresse e-mail,
                     ce qui peut activer une validation native du navigateur et un clavier adapté sur mobile. -->
                <input type="email" id="email" name="email" required aria-required="true" aria-label="Votre adresse email">
            </div>
            
            <!-- Groupe de formulaire pour le champ "Sujet" -->
            <div class="form-group">
                <label for="subject">Sujet :</label>
                <input type="text" id="subject" name="subject" required aria-required="true" aria-label="Sujet de votre message">
            </div>
            
            <!-- Groupe de formulaire pour le champ "Message" (zone de texte) -->
            <div class="form-group">
                <label for="message">Message :</label>
                <!-- rows="6": Spécifie le nombre initial de lignes visibles de la zone de texte. -->
                <textarea id="message" name="message" rows="6" required aria-required="true" aria-label="Votre message"></textarea>
            </div>
            
            <!-- Bouton pour soumettre le formulaire -->
            <button type="submit">Envoyer le message</button>
            
            <!-- Élément pour afficher les messages de succès ou d'erreur du formulaire -->
            <!--
                - id="formMessage": Utilisé par JavaScript (contact.js) pour injecter des messages.
                - class="form-message": Classe CSS pour styliser les messages.
                - role="alert": Attribut d'accessibilité qui indique aux lecteurs d'écran que le contenu
                  de cet élément est important et doit être annoncé immédiatement à l'utilisateur.
            -->
            <div id="formMessage" class="form-message" role="alert"></div>
        </form>
    </div>
</section>

<?php 
// Inclut le fichier 'footer.php'.
// Ce fichier contient la fin de la structure HTML (fermeture du <body> et du <html>),
// les liens vers les scripts JavaScript (y compris `contact.js` qui gère la validation et l'envoi AJAX du formulaire),
// ainsi que les informations de copyright et les icônes de réseaux sociaux.
include 'includes/footer.php'; 
?>
