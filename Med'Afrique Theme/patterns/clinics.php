<?php
/**
 * Title: Partner Clinics Grid
 * Slug: medafrique/clinics
 * Categories: medafrique
 * Description: 4-card grid of partner clinics with photo, location badge and a link.
 */
if ( ! function_exists( 'medafrique_pattern_clinic_card' ) ) :
function medafrique_pattern_clinic_card( $img, $badge, $name, $link ) {
    ob_start();
    ?>
<!-- wp:group {"className":"col-12 col-sm-6 col-md-4 col-lg-3"} -->
<div class="wp-block-group col-12 col-sm-6 col-md-4 col-lg-3">
<!-- wp:group {"className":"clinic-card card"} -->
<div class="wp-block-group clinic-card card">
<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $name ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"clinic-card-body"} -->
<div class="wp-block-group clinic-card-body">
<!-- wp:paragraph {"className":"badge-tag"} -->
<p class="badge-tag"><?php echo esc_html( $badge ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $name ); ?></h3>
<!-- /wp:heading -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"btn-card"} -->
<div class="wp-block-button btn-card"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $link ); ?>">Fiche Technique</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
    <?php
    return ob_get_clean();
}
endif;
?>
<!-- wp:group {"tagName":"section","className":"cliniques-section py-5 bg-light","align":"full"} -->
<section class="wp-block-group alignfull cliniques-section py-5 bg-light">
<!-- wp:group {"className":"container"} -->
<div class="wp-block-group container">
<!-- wp:group {"className":"text-center mb-5"} -->
<div class="wp-block-group text-center mb-5">
<!-- wp:paragraph {"className":"section-eyebrow"} -->
<p class="section-eyebrow">R&eacute;seau Hospitalier Agr&eacute;&eacute;</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"section-title"} -->
<h2 class="section-title">Les Cliniques Priv&eacute;es Partenaires &agrave; Tunis</h2>
<!-- /wp:heading -->
<!-- wp:spacer {"height":"12px"} -->
<div style="height:12px" class="wp-block-spacer"></div>
<!-- /wp:spacer -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"row g-4 justify-content-center"} -->
<div class="wp-block-group row g-4 justify-content-center">
<?php
echo medafrique_pattern_clinic_card(
    'https://images.unsplash.com/photo-1586773860418-d37222d8fce3?w=600&q=80',
    'Tunis, Ennasr',
    'Clinique El Ennasr',
    '#'
);
echo medafrique_pattern_clinic_card(
    'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=600&q=80',
    'Tunis, El Manar',
    'Clinique Manar',
    '#'
);
echo medafrique_pattern_clinic_card(
    'https://images.unsplash.com/photo-1512678080530-7760d81faba6?w=600&q=80',
    'Les Berges du Lac',
    'Clinique Myron',
    '#'
);
echo medafrique_pattern_clinic_card(
    esc_url( get_template_directory_uri() . '/assets/images/clinique-beausejour.jpg' ),
    'Tunis Centre',
    'Clinique Méditerranéenne',
    '#'
);
?>
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"text-center mt-5"} -->
<div class="wp-block-group text-center mt-5">
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"btn-see-all"} -->
<div class="wp-block-button btn-see-all"><a class="wp-block-button__link wp-element-button" href="#">Voir tout le R&eacute;seau Clinique</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
