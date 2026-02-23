    </main>
    <!-- La balise </main> est fermée ici. Elle a été ouverte dans le fichier header.php. -->
    <footer class="main-footer">
        <!-- Div 'container' : Utilisé pour centrer le contenu du footer et lui donner une largeur maximale, -->
        <!-- assurant une cohérence de la mise en page avec le reste du site. -->
        <div class="container">
            <!-- Div 'footer-content' : Un conteneur interne pour organiser les éléments du pied de page -->
            <!-- tels que les liens sociaux et les informations de copyright. -->
            <div class="footer-content">
                <!-- Div 'social-links' : Contient les liens vers les profils de réseaux sociaux. -->
                <div class="social-links">
                    <!-- Lien vers la page Facebook de Porcelaine MDM -->
                    <!--
                        - href: L'URL complète de la page Facebook.
                        - target="_blank": Ouvre le lien dans un nouvel onglet ou une nouvelle fenêtre du navigateur.
                        - aria-label: Attribut d'accessibilité qui fournit une description textuelle pour les
                          utilisateurs de lecteurs d'écran, décrivant la destination du lien.
                        - src="<?php echo $basePath; ?>images/icon-facebook.png": Chemin de l'icône Facebook.
                          `$basePath` est crucial pour que le chemin soit correct quelle que soit la page.
                        - alt="Facebook": Texte alternatif pour l'image, important pour l'accessibilité
                          et si l'image ne se charge pas.
                    -->
                    <a href="https://www.facebook.com/PorcelaineMDM" target="_blank" aria-label="Page Facebook de Porcelaine MDM"><img src="<?php echo $basePath; ?>images/icon-facebook.png" alt="Facebook"></a>
                    
                    <!-- Lien vers la page Instagram de Porcelaine MDM -->
                    <!--
                        - href: L'URL complète de la page Instagram.
                        - target="_blank": Ouvre le lien dans un nouvel onglet ou une nouvelle fenêtre.
                        - aria-label: Attribut d'accessibilité pour les lecteurs d'écran.
                        - src="<?php echo $basePath; ?>images/icon-instagram.png": Chemin de l'icône Instagram.
                        - alt="Instagram": Texte alternatif pour l'image.
                    -->
                    <a href="https://www.instagram.com/PorcelaineMDM" target="_blank" aria-label="Page Instagram de Porcelaine MDM"><img src="<?php echo $basePath; ?>images/icon-instagram.png" alt="Instagram"></a>
                </div>
                <!-- Paragraphe de copyright : Affiche les informations de droit d'auteur. -->
                <!-- '&copy;' est l'entité HTML pour le symbole de copyright. -->
                <p>&copy; 2025 Porcelaine MDM - Magda DI MARIO. Tous droits réservés.</p>
            </div>
        </div>
    </footer>
    
    <!-- Script principal du site : Contient les fonctionnalités JavaScript globales, -->
    <!-- comme la gestion du mode sombre, le menu hamburger, etc. -->
    <!-- Le chemin est construit avec `$basePath`. -->
    <script src="<?php echo $basePath; ?>js/main.js"></script>
    
    <!-- Script spécifique au carrousel : Gère la logique et l'interactivité d'un carrousel d'images. -->
    <script src="<?php echo $basePath; ?>js/carousel.js"></script>
    
    <!-- Script spécifique à la galerie : Contient les fonctionnalités JavaScript pour la page galerie, -->
    <!-- comme le filtrage, l'affichage lightbox, etc. -->
    <script src="<?php echo $basePath; ?>js/gallerie.js"></script>
    
    <!-- Script spécifique au formulaire de contact : Gère la validation du formulaire de contact, -->
    <!-- l'envoi des données via AJAX, et l'affichage des messages de succès/erreur. -->
    <script src="<?php echo $basePath; ?>js/contact.js"></script>
</body>
<!-- La balise </body> ferme le corps du document HTML. -->
</html>
<!-- La balise </html> ferme le document HTML. -->
