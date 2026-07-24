<?php
/**
 * Title: Editorial (Image + Text)
 * Slug: medafrique/editorial
 * Categories: medafrique
 * Description: Two-column explainer section with a patient photo and supporting copy.
 */
$img = esc_url( get_template_directory_uri() . '/assets/images/patient.webp' );
?>
<!-- wp:group {"tagName":"section","className":"soigner py-5","align":"full"} -->
<section class="wp-block-group alignfull soigner py-5">
<!-- wp:group {"className":"container"} -->
<div class="wp-block-group container">
<!-- wp:group {"className":"row align-items-center g-5"} -->
<div class="wp-block-group row align-items-center g-5">

<!-- wp:group {"className":"col-lg-6 text-center"} -->
<div class="wp-block-group col-lg-6 text-center">
<!-- wp:image {"sizeSlug":"large","className":"img-fluid rounded shadow-sm"} -->
<figure class="wp-block-image size-large img-fluid rounded shadow-sm"><img src="<?php echo $img; ?>" alt="Patient international en convalescence b&eacute;n&eacute;ficiant d'une assistance personnalis&eacute;e"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"col-lg-6"} -->
<div class="wp-block-group col-lg-6">
<!-- wp:heading {"level":2,"className":"hs h3 fw-bold mb-3"} -->
<h2 class="hs h3 fw-bold mb-3">Votre Prise en Charge M&eacute;dicale Globale en Tunisie</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"mb-3 text-muted"} -->
<p class="mb-3 text-muted">Vous pr&eacute;voyez un voyage de soins ou devez organiser en urgence une <strong>&eacute;vacuation sanitaire vers la Tunisie</strong>&nbsp;? L'agence de facilitation <strong>Med'Afrique</strong> orchestre l'ensemble de votre parcours clinique au c&oelig;ur des plus grands p&ocirc;les d'excellence de Tunis.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"text-muted"} -->
<p class="text-muted">Gr&acirc;ce &agrave; des partenariats conclus uniquement avec des cliniques disposant de plateaux techniques de derni&egrave;re g&eacute;n&eacute;ration, nous mettons &agrave; votre service des protocoles d'intervention de niveau europ&eacute;en. Vous profitez d'une convalescence encadr&eacute;e dans des conditions optimales, avec l'assurance d'un accompagnement m&eacute;dical de proximit&eacute;.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
