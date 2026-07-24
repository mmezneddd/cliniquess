<?php
/**
 * Title: Testimonials
 * Slug: medafrique/testimonials
 * Categories: medafrique
 * Description: 3-card patient testimonial grid with star rating, quote, and author.
 */
if ( ! function_exists( 'medafrique_pattern_testimonial_card' ) ) :
function medafrique_pattern_testimonial_card( $tag, $quote, $initial, $name, $location ) {
    ob_start();
    ?>
<!-- wp:group {"className":"col-lg-4 col-md-6"} -->
<div class="wp-block-group col-lg-4 col-md-6">
<!-- wp:group {"className":"card p-4 h-100 border-0 shadow-sm"} -->
<div class="wp-block-group card p-4 h-100 border-0 shadow-sm">
<!-- wp:paragraph {"className":"stars mb-2"} -->
<p class="stars mb-2" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"tag"} -->
<p class="tag"><?php echo esc_html( $tag ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"text-muted small"} -->
<p class="text-muted small">&laquo; <?php echo $quote; ?> &raquo;</p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"author mt-auto pt-3"} -->
<div class="wp-block-group author mt-auto pt-3">
<!-- wp:paragraph {"className":"avatar"} -->
<p class="avatar"><?php echo esc_html( $initial ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group -->
<div class="wp-block-group">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php echo esc_html( $name ); ?></h4>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"small"} -->
<p class="small"><?php echo esc_html( $location ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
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
<!-- wp:group {"tagName":"section","className":"testimonials py-5 bg-light","align":"full"} -->
<section class="wp-block-group alignfull testimonials py-5 bg-light">
<!-- wp:group {"className":"container"} -->
<div class="wp-block-group container">
<!-- wp:group {"className":"text-center mb-5"} -->
<div class="wp-block-group text-center mb-5">
<!-- wp:paragraph {"className":"subtitle text-uppercase"} -->
<p class="subtitle text-uppercase">Retours d'Exp&eacute;rience</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Ils nous ont fait confiance</h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"cards row g-4 justify-content-center"} -->
<div class="wp-block-group cards row g-4 justify-content-center">
<?php
echo medafrique_pattern_testimonial_card(
    'Prothèse de Genou',
    "Je suis venue avec ma s&oelig;ur pour une chirurgie orthop&eacute;dique (Proth&egrave;se de genou). Rester &agrave; l'h&ocirc;tel pendant 3 semaines ne nous disait rien, Med'Afrique nous a trouv&eacute; un appartement meubl&eacute; tr&egrave;s propre &agrave; Ennasr pour profiter un peu de la Tunisie. Le kin&eacute;sith&eacute;rapeute passait chaque apr&egrave;s-midi au salon pour ma r&eacute;&eacute;ducation.",
    'A',
    'Mme Aminata D.',
    'Douala - Cameroun'
);
echo medafrique_pattern_testimonial_card(
    'Gynécologie',
    "Je suis venue seule pour une intervention gyn&eacute;cologique et j'avais peur de me retrouver isol&eacute;e &agrave; l'h&ocirc;tel juste apr&egrave;s l'op&eacute;ration. L'&eacute;quipe Med'Afrique a imm&eacute;diatement arrang&eacute; une prolongation d'hospitalisation de 5 jours. &Ecirc;tre entour&eacute;e par les infirmi&egrave;res 24h/24 m'a beaucoup rassur&eacute;e.",
    'A',
    'Mme Aminata D.',
    'Saint-Louis - Sénégal'
);
echo medafrique_pattern_testimonial_card(
    'Ophtalmologie',
    "Pour mes soins des yeux, je voulais &eacute;viter l'ambiance h&ocirc;pital classique. J'ai choisi un h&ocirc;tel dans le quartier de la clinique El Manar. L'infirmier d&eacute;p&ecirc;ch&eacute; par l'agence passait dans ma chambre tous les matins pour les pansements et contr&ocirc;les m&eacute;dicaux.",
    'G',
    'M. George K.',
    'Abidjan - Côte d\'Ivoire'
);
?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
