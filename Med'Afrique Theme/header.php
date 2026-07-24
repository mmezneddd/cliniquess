<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- ==========================================================================
       SEO METADATA & OPEN GRAPH AUTHORITY KEYS
       ========================================================================== -->
    <title><?php wp_title( '|', true, 'right' ); ?><?php bloginfo( 'name' ); ?></title>
    <meta name="description" content="Organisez votre séjour médical en Tunisie avec Med'Afrique. Accès exclusif aux meilleures cliniques privées accréditées à Tunis. Devis chirurgical sur-mesure sous 24h.">
    <meta name="keywords" content="clinique tunisie, séjour médical tunisie, évacuation sanitaire tunisie, chirurgie esthétique tunis, hôpital privé tunis, tourisme médical tunisie">
    <link rel="canonical" href="<?php echo esc_url( home_url( '/' ) ); ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Med'Afrique | Cliniques & Séjours Médicaux en Tunisie">
    <meta property="og:description" content="Profitez de soins de haute qualité jusqu'à 70% moins chers qu'en Europe au sein des hôpitaux privés certifiés de Tunis.">
    <meta property="og:url" content="<?php echo esc_url( home_url( '/' ) ); ?>">

    <!-- Google Fonts Inter & Bootstrap -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    
    <!-- Theme CSS -->
    <link rel="stylesheet" href="<?php echo esc_url( get_template_directory_uri() . '/assets/css/main.css' ); ?>">

    <!-- Structured Data (Schema Markup) -->
    <script src="<?php echo esc_url( get_template_directory_uri() . '/data/schema.jsonld' ); ?>" type="application/ld+json"></script>

    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- NAVIGATION BAR -->
<header>
<nav class="navbar navbar-expand-lg fixed-top py-3" aria-label="Navigation principale">
    <div class="container">
        <!-- LOGO -->
        <a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/medafrique.svg' ); ?>" alt="MedAfrique - Organisation de séjours médicaux en Tunisie">
        </a>

        <!-- MOBILE TOGGLE BUTTON -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Ouvrir le menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- DYNAMIC WORDPRESS MENU -->
        <div class="collapse navbar-collapse" id="mainNav">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary-menu',
                'container'      => false,
                'menu_class'     => 'navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2 text-center',
                'fallback_cb'    => false,
                'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                'depth'          => 2,
            ) );
            ?>

            <!-- CTA BUTTON -->
            <div class="text-center">
                <a href="<?php echo esc_url( home_url( '/#devis-form' ) ); ?>" class="btn nav-cta">Devis Gratuit</a>
            </div>
        </div>
    </div>
</nav>
</header>