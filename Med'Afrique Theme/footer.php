<!-- SEMANTIC FOOTER -->
<footer class="py-5 text-white">
  <div class="container text-center">
    <h3>Les Meilleures Cliniques pour Se Faire Soigner En Tunisie</h3>
    <div class="footer d-flex flex-wrap justify-content-center gap-4">
        <?php
        wp_nav_menu( array(
            'theme_location' => 'footer',
            'container'      => false,
            'menu_class'     => 'd-flex flex-wrap justify-content-center gap-4 list-unstyled mb-0',
            'fallback_cb'    => false,
        ) );
        ?>
    </div>
    <hr class="my-4 border-secondary opacity-25">
    <p class="small mb-0">&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. Tous droits réservés. Agence d'assistance et de logistique médicale agréée en Tunisie.</p>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>