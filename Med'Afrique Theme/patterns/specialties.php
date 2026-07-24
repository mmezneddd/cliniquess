<?php
/**
 * Title: Medical Specialties Grid
 * Slug: medafrique/specialties
 * Categories: medafrique
 * Description: 3-card grid highlighting surgical specialties.
 */
if ( ! function_exists( 'medafrique_pattern_specialty_card' ) ) :
function medafrique_pattern_specialty_card( $img, $badge, $name, $link ) {
    ob_start();
    ?>
<!-- wp:group {"className":"col-12 col-sm-6 col-md-4 col-lg-4"} -->
<div class="wp-block-group col-12 col-sm-6 col-md-4 col-lg-4">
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
<div class="wp-block-button btn-card"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $link ); ?>">En Savoir Plus</a></div>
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
<!-- wp:group {"tagName":"section","className":"cliniques-section py-5","align":"full"} -->
<section class="wp-block-group alignfull cliniques-section py-5">
<!-- wp:group {"className":"container"} -->
<div class="wp-block-group container">
<!-- wp:group {"className":"text-center mb-5"} -->
<div class="wp-block-group text-center mb-5">
<!-- wp:paragraph {"className":"section-eyebrow"} -->
<p class="section-eyebrow">P&ocirc;les d'Excellence Chirurgicaux</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"section-title"} -->
<h2 class="section-title">Nos Sp&eacute;cialit&eacute;s M&eacute;dico-Chirurgicales</h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"row g-4 justify-content-center"} -->
<div class="wp-block-group row g-4 justify-content-center">
<?php
echo medafrique_pattern_specialty_card(
    esc_url( get_template_directory_uri() . '/assets/images/urologie.webp' ),
    'Chirurgie Urologique',
    'Urologie',
    home_url( '/urologie/' )
);
echo medafrique_pattern_specialty_card(
    esc_url( get_template_directory_uri() . '/assets/images/shutterstock_777375721-Large.webp' ),
    'Arthroplastie & Rachis',
    'Chirurgie Orthopédique',
    home_url( '/orthopedie/' )
);
echo medafrique_pattern_specialty_card(
    esc_url( get_template_directory_uri() . '/assets/images/neurochirurgie.png' ),
    'Neurochirurgie',
    'Chirurgie Des Neurones',
    '#'
);
?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
