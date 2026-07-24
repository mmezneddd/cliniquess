<?php
/**
 * Title: Hero
 * Slug: medafrique/hero
 * Categories: medafrique
 * Description: Homepage hero banner with headline, intro paragraph, and two CTA buttons.
 */
$img = esc_url( get_template_directory_uri() . '/assets/images/surgery-Bq6kbp9l.jpg' );
?>
<!-- wp:group {"tagName":"section","className":"hero d-flex align-items-center reveal-up","align":"full","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull hero d-flex align-items-center reveal-up">
<!-- wp:group {"className":"container"} -->
<div class="wp-block-group container">
<!-- wp:group {"className":"row align-items-center g-5"} -->
<div class="wp-block-group row align-items-center g-5">

<!-- wp:group {"className":"col-lg-6 text-lg-start"} -->
<div class="wp-block-group col-lg-6 text-lg-start">

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">S&eacute;lection des Meilleures</h1>
<!-- /wp:heading -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Cliniques Priv&eacute;es pour se faire</h1>
<!-- /wp:heading -->

<!-- wp:heading {"level":1,"textColor":"blue-primary"} -->
<h1 class="wp-block-heading has-blue-primary-color has-text-color">Soigner en Tunisie</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"text-black-50 mt-4"} -->
<p class="text-black-50 mt-4">Acc&eacute;dez &agrave; des <strong>infrastructures hospitali&egrave;res certifi&eacute;es</strong> aux normes de s&eacute;curit&eacute; internationales. Comparez les chirurgiens tunisiens de premier plan et profitez d'un pack complet tout compris, jusqu'&agrave; 70% moins cher qu'en Europe.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"mt-4 pt-2 justify-content-center justify-content-lg-start"} -->
<div class="wp-block-buttons mt-4 pt-2 justify-content-center justify-content-lg-start">
<!-- wp:button {"className":"vp"} -->
<div class="wp-block-button vp"><a class="wp-block-button__link wp-element-button" href="#estimateur">Simuler mes &Eacute;conomies</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"devis"} -->
<div class="wp-block-button devis"><a class="wp-block-button__link wp-element-button" href="#devis-form">Obtenir mon Devis</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"col-lg-6 text-center"} -->
<div class="wp-block-group col-lg-6 text-center">
<!-- wp:group {"className":"hero-img-wrapper"} -->
<div class="wp-block-group hero-img-wrapper">
<!-- wp:image {"sizeSlug":"large","className":"img-fluid rounded-4 hero-img","style":{"border":{"radius":"24px"}}} -->
<figure class="wp-block-image size-large img-fluid rounded-4 hero-img"><img src="<?php echo $img; ?>" alt="Bloc op&eacute;ratoire st&eacute;rile et &eacute;quipements technologiques de pointe en Tunisie" style="border-radius:24px"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
