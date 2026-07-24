<?php
/**
 * Title: 4-Step Journey
 * Slug: medafrique/journey
 * Categories: medafrique
 * Description: Step-by-step patient journey, 4 numbered cards.
 */
if ( ! function_exists( 'medafrique_pattern_step_card' ) ) :
function medafrique_pattern_step_card( $number, $label, $title, $text ) {
    ob_start();
    ?>
<!-- wp:group {"className":"col-md-3"} -->
<div class="wp-block-group col-md-3">
<!-- wp:group {"className":"step-card h-100"} -->
<div class="wp-block-group step-card h-100">
<!-- wp:paragraph {"className":"icon"} -->
<p class="icon"><?php echo esc_html( $number ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"step-number"} -->
<p class="step-number"><?php echo esc_html( $label ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"h5 fw-bold"} -->
<h3 class="h5 fw-bold"><?php echo esc_html( $title ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"small text-muted"} -->
<p class="small text-muted"><?php echo esc_html( $text ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
    <?php
    return ob_get_clean();
}
endif;
?>
<!-- wp:group {"tagName":"section","className":"journey py-5","align":"full"} -->
<section class="wp-block-group alignfull journey py-5">
<!-- wp:group {"className":"container"} -->
<div class="wp-block-group container">
<!-- wp:group {"className":"text-center mb-5"} -->
<div class="wp-block-group text-center mb-5">
<!-- wp:paragraph {"className":"section-tag"} -->
<p class="section-tag">ORGANISATION SIMPLIFI&Eacute;E</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"fw-bold"} -->
<h2 class="fw-bold">Votre Parcours M&eacute;dical en 4 &Eacute;tapes</h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"row g-4"} -->
<div class="wp-block-group row g-4">
<?php
echo medafrique_pattern_step_card( '1', 'ÉTAPE 01', 'Dossier en Ligne', html_entity_decode( 'Soumettez de fa&ccedil;on s&eacute;curis&eacute;e vos examens, comptes-rendus ou photos m&eacute;dicales.', ENT_QUOTES ) );
echo medafrique_pattern_step_card( '2', 'ÉTAPE 02', 'Avis du Spécialiste', html_entity_decode( 'Un chirurgien expert analyse vos pi&egrave;ces et valide le protocole chirurgical sous 48h.', ENT_QUOTES ) );
echo medafrique_pattern_step_card( '3', 'ÉTAPE 03', 'Plan de Voyage', html_entity_decode( "Coordination compl&egrave;te des billets d'avion, de l'admission en clinique et de l'h&ocirc;tel.", ENT_QUOTES ) );
echo medafrique_pattern_step_card( '4', 'ÉTAPE 04', 'Suivi Convalescence', html_entity_decode( 'Soins m&eacute;dicaux continus pendant votre s&eacute;jour et suivi &agrave; distance &agrave; votre retour.', ENT_QUOTES ) );
?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
