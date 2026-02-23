<?php
// Définit l'en-tête Content-Type de la réponse HTTP à 'application/json'.
// Cela indique au client (navigateur ou JavaScript) que la réponse du serveur
// est au format JSON et non du HTML ou du texte brut.
header('Content-Type: application/json');

// Initialise un tableau associatif qui contiendra la réponse que le serveur
// renverra au client. Par défaut, 'success' est à false et 'message' est vide.
// Ces valeurs seront mises à jour en fonction du résultat du traitement du formulaire.
$response = ['success' => false, 'message' => ''];

// Vérifie si la requête HTTP a été faite via la méthode POST.
// Le formulaire de contact doit toujours envoyer ses données via POST pour des raisons de sécurité et de bonne pratique.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupère les données envoyées par le formulaire de contact.
    // $_POST est un tableau associatif contenant les données POST.
    // L'opérateur de fusion null est utilisé pour s'assurer qu'une chaîne vide est utilisée
    // si la clé n'existe pas, évitant ainsi des erreurs "undefined index".
    // trim() supprime les espaces blancs (espaces, tabulations, retours à la ligne)
    // en début et fin de chaîne, ce qui est une bonne pratique pour le nettoyage des entrées utilisateur.
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // --- Validation côté serveur ---
    // Ces validations sont cruciales car les validations JavaScript côté client
    // peuvent être contournées. Le serveur doit toujours valider les données reçues.

    // Vérifie si l'un des champs obligatoires est vide.
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $response['message'] = 'Tous les champs sont requis.';
    }
    // Vérifie si l'adresse email est valide en utilisant la fonction intégrée filter_var avec FILTER_VALIDATE_EMAIL.
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Adresse email invalide.';
    }
    // Vérifie la longueur minimale du nom.
    elseif (strlen($name) < 3) {
        $response['message'] = 'Le nom doit contenir au moins 3 caractères.';
    }
    // Vérifie la longueur minimale du sujet.
    elseif (strlen($subject) < 6) {
        $response['message'] = 'Le sujet doit contenir au moins 6 caractères.';
    }
    // Vérifie la longueur minimale du message.
    elseif (strlen($message) < 10) {
        $response['message'] = 'Le message doit contenir au moins 10 caractères.';
    }
    // Si toutes les validations passent, procède à l'envoi de l'email.
    else {
        // --- Préparation de l'email ---

        // L'adresse email du destinataire.
        // TRÈS IMPORTANT : REMPLACEZ 'votre_email@exemple.com' PAR L'ADRESSE EMAIL OÙ VOUS SOUHAITEZ RECEVOIR LES MESSAGES.
        $to = 'votre_email@exemple.com';

        // Le sujet de l'email que vous recevrez. Il inclut le sujet fourni par l'utilisateur.
        $email_subject = "Message de Porcelaine MDM : " . $subject;

        // Le corps de l'email, formaté pour être lisible.
        // Les '\n' créent des retours à la ligne dans le corps de l'email.
        $email_body = "Vous avez reçu un nouveau message du formulaire de contact de votre site.\n\n" .
                      "Nom: " . $name . "\n" .
                      "Email: " . $email . "\n" .
                      "Sujet: " . $subject . "\n" .
                      "Message:\n" . $message;

        // --- Configuration des en-têtes de l'email ---
        // Les en-têtes sont des informations supplémentaires envoyées avec l'email.
        // 'From' : L'adresse email qui apparaîtra comme l'expéditeur.
        // Il est recommandé d'utiliser une adresse du domaine du site
        // (ex: no-reply@votre-domaine.com) pour éviter que les emails soient marqués comme spam.
        // TRÈS IMPORTANT : REMPLACEZ 'no-reply@porcelainemdm.com' PAR UNE ADRESSE EMAIL VALIDE DE VOTRE PROPRE DOMAINE.
        $headers = "From: no-reply@porcelainemdm.com\r\n";
        // 'Reply-To' : Spécifie l'adresse à laquelle les réponses doivent être envoyées.
        // Ici, c'est l'email de l'utilisateur qui a rempli le formulaire,
        // ce qui permet de répondre directement à l'expéditeur du message.
        $headers .= "Reply-To: " . $email . "\r\n";
        // 'MIME-Version' et 'Content-Type' : Indiquent que le contenu de l'email est du texte brut
        // et utilise l'encodage UTF-8, ce qui est essentiel pour gérer correctement les caractères spéciaux et accents.
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        // --- Envoi de l'email ---
        // La fonction mail() de PHP tente d'envoyer l'email.
        // Elle nécessite une configuration préalable d'un serveur SMTP sur le serveur XAMPP/Apache
        // pour fonctionner correctement (via php.ini et sendmail.ini).
        if (mail($to, $email_subject, $email_body, $headers)) {
            // Si l'email est envoyé avec succès, met à jour la réponse.
            $response['success'] = true;
            $response['message'] = 'Votre message a été envoyé avec succès !';
        } else {
            // Si l'envoi échoue, met à jour la réponse avec un message d'erreur.
            $response['message'] = "Une erreur est survenue lors de l'envoi de l'email. Veuillez réessayer plus tard.";
            // Enregistre l'erreur dans le journal d'erreurs du serveur.
            // Ceci est très utile pour le débogage si l'email ne s'envoie pas.
            error_log("Failed to send email from contact form. Details: To=$to, Subject=$email_subject, From=$email");
        }
    }
} else {
    // Si la requête n'est pas de type POST (par exemple, quelqu'un essaie d'accéder directement au fichier via l'URL),
    // renvoie un message d'erreur approprié.
    $response['message'] = 'Méthode de requête non autorisée.';
}

// Encode le tableau $response en une chaîne JSON et l'affiche.
// C'est cette chaîne JSON que le JavaScript côté client va recevoir et analyser.
echo json_encode($response);
?>
