<?php
/**
 * Med'Afrique Theme Functions
 */

function medafrique_enqueue_scripts() {
    // 1. External Fonts & Bootstrap
    wp_enqueue_style( 'google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap', array(), null );
    wp_enqueue_style( 'bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css', array(), '5.3.8' );

    // 2. Modular CSS Files (loaded in correct order)
    $css_dir = get_template_directory_uri() . '/assets/css/';

    wp_enqueue_style( 'medafrique-variables',  $css_dir . 'variables.css', array(), '1.0.0' );
    wp_enqueue_style( 'medafrique-base',       $css_dir . 'base.css', array( 'medafrique-variables' ), '1.0.0' );
    wp_enqueue_style( 'medafrique-layout',     $css_dir . 'layout.css', array( 'medafrique-base' ), '1.0.0' );
    wp_enqueue_style( 'medafrique-components', $css_dir . 'components.css', array( 'medafrique-layout' ), '1.0.0' );
    wp_enqueue_style( 'medafrique-sections',   $css_dir . 'sections.css', array( 'medafrique-components' ), '1.0.0' );
    wp_enqueue_style( 'medafrique-responsive', $css_dir . 'responsive.css', array( 'medafrique-sections' ), '1.0.0' );
    // Bridges native Gutenberg blocks (Group, Columns, Details, Image...) into the
    // existing look by mapping the theme's classic classnames onto block markup.
    wp_enqueue_style( 'medafrique-blocks',     $css_dir . 'blocks.css', array( 'medafrique-responsive' ), '1.0.1' );

    // 3. Main Theme Stylesheet (style.css)
    wp_enqueue_style( 'medafrique-style', get_stylesheet_uri(), array( 'medafrique-blocks' ), '1.0.0' );

    // 4. JavaScripts
    wp_enqueue_script( 'bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js', array(), '5.3.8', true );
    wp_enqueue_script( 'medafrique-home', get_template_directory_uri() . '/assets/js/home.js', array(), '1.0.0', true );
    wp_enqueue_script( 'medafrique-animations', get_template_directory_uri() . '/assets/js/animations.js', array(), '1.0.0', true );
    wp_enqueue_script( 'medafrique-app', get_template_directory_uri() . '/assets/js/app.js', array(), '1.0.0', true );
    wp_enqueue_script( 'medafrique-calculator', get_template_directory_uri() . '/assets/js/calculator.js', array(), '1.0.0', true );
    wp_enqueue_script( 'medafrique-utils', get_template_directory_uri() . '/assets/js/utils.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'medafrique_enqueue_scripts' );

function medafrique_setup() {
    // Dynamic <title> tag support
    add_theme_support( 'title-tag' );

    // Featured images
    add_theme_support( 'post-thumbnails' );

    // --- Everything below is new: it's what makes the block editor (the Page
    // editor you already have in wp-admin) able to control logo, colors,
    // fonts, wide/full-width sections, and per-block styling. ---

    // Logo becomes editable from Appearance > Customize > Site Identity
    // (and from Site Editor if you ever switch to a block theme).
    add_theme_support( 'custom-logo', array(
        'height'      => 42,
        'width'       => 160,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Lets sections use "wide" / "full" width alignment in the editor.
    add_theme_support( 'align-wide' );

    // Turns on default/core block styling so patterns render correctly.
    add_theme_support( 'wp-block-styles' );

    // Editor <-> front-end parity: load the real site CSS inside the block
    // editor too, so what you see while editing matches the live page.
    add_theme_support( 'editor-styles' );
    add_editor_style( array(
        'assets/css/variables.css',
        'assets/css/base.css',
        'assets/css/layout.css',
        'assets/css/components.css',
        'assets/css/sections.css',
        'assets/css/blocks.css',
    ) );

    // Responsive embeds or custom <img> markup you might paste in.
    add_theme_support( 'responsive-embeds' );

    // Register primary/footer navigation menus (unchanged - Appearance > Menus).
    register_nav_menus( array(
        'primary' => __( 'Primary Navigation', 'medafrique' ),
        'footer'  => __( 'Footer Links', 'medafrique' ),
    ) );
}
add_action( 'after_setup_theme', 'medafrique_setup' );

/**
 * Register a "Med'Afrique" category in the block-pattern inserter so all the
 * homepage sections (hero, calculator, testimonials, FAQ...) show up grouped
 * together, ready to drag into any Page.
 */
function medafrique_register_pattern_category() {
    register_block_pattern_category( 'medafrique', array(
        'label' => __( "Sections Med'Afrique", 'medafrique' ),
    ) );
}
add_action( 'init', 'medafrique_register_pattern_category' );
/**
 * Register WordPress Native Customizer Controls
 */
function medafrique_customize_register( $wp_customize ) {

    // 1. Add a Panel/Section for Homepage Options
    $wp_customize->add_section( 'medafrique_hero_section', array(
        'title'    => __( 'Med\'Afrique - Hero Section', 'medafrique' ),
        'priority' => 30,
    ) );

    // --- HERO TITLE ---
    $wp_customize->add_setting( 'hero_title', array(
        'default'           => 'Sélection des Meilleures Cliniques Privées pour se faire Soigner en Tunisie',
        'sanitize_callback' => 'wp_kses_post', // Allows <span> or <br> tags
    ) );

    $wp_customize->add_control( 'hero_title', array(
        'label'    => __( 'Hero Main Title', 'medafrique' ),
        'section'  => 'medafrique_hero_section',
        'type'     => 'textarea',
    ) );

    // --- HERO SUBTITLE ---
    $wp_customize->add_setting( 'hero_subtitle', array(
        'default'           => 'Accédez à des infrastructures hospitalières certifiées aux normes de sécurité internationales.',
        'sanitize_callback' => 'wp_kses_post',
    ) );

    $wp_customize->add_control( 'hero_subtitle', array(
        'label'    => __( 'Hero Paragraph Text', 'medafrique' ),
        'section'  => 'medafrique_hero_section',
        'type'     => 'textarea',
    ) );

    // --- HERO IMAGE ---
    $wp_customize->add_setting( 'hero_image', array(
        'default'           => get_template_directory_uri() . '/assets/images/surgery-Bq6kbp9l.jpg',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'hero_image', array(
        'label'    => __( 'Hero Banner Image', 'medafrique' ),
        'section'  => 'medafrique_hero_section',
    ) ) );

    // --- CTA BUTTON TEXT ---
    $wp_customize->add_setting( 'hero_btn_text', array(
        'default'           => 'Obtenir mon Devis',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'hero_btn_text', array(
        'label'    => __( 'Primary Button Text', 'medafrique' ),
        'section'  => 'medafrique_hero_section',
        'type'     => 'text',
    ) );
}
add_action( 'customize_register', 'medafrique_customize_register' );
// Include Customizer settings
require get_template_directory() . '/inc/customizer.php';
// Register Custom Post Type for Specialties
function medafrique_register_specialties_cpt() {
    $labels = array(
        'name'               => 'Spécialités',
        'singular_name'      => 'Spécialité',
        'menu_name'          => 'Spécialités',
        'add_new'            => 'Ajouter une Spécialité',
        'add_new_item'       => 'Ajouter une Nouvelle Spécialité',
        'edit_item'          => 'Éditer la Spécialité',
        'new_item'           => 'Nouvelle Spécialité',
        'view_item'          => 'Voir la Spécialité',
        'search_items'       => 'Rechercher des Spécialités',
        'not_found'          => 'Aucune spécialité trouvée',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'menu_icon'          => 'dashicons-medical', // Stethoscope icon in WP admin
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'rewrite'            => array( 'slug' => 'specialites' ),
    );

    register_post_type( 'specialite', $args );
}
add_action( 'init', 'medafrique_register_specialties_cpt' );
function medafrique_register_menus() {
    register_nav_menus( array(
        'primary-menu' => __( 'Primary Menu', 'medafrique' ),
    ) );
}
add_action( 'after_setup_theme', 'medafrique_register_menus' );
function medical_tunisia_shortcode($atts){

    $atts = shortcode_atts(array(

        'main_title' => 'Pourquoi choisir une clinique en Tunisie ?',

        'intro1' => 'La Tunisie s’impose comme une destination de choix pour le tourisme médical, attirant chaque année des centaines de milliers de patients du monde entier, notamment d’Afrique francophone.',

        'intro2' => 'Avec des cliniques modernes, des spécialistes renommés et des technologies de pointe, la Tunisie offre une alternative fiable et abordable pour des soins de haut niveau.',

        'title1' => 'Des cliniques accréditées et modernes',

        'text1' => 'Les meilleures cliniques privées sont souvent accréditées par des organismes internationaux tels que Qmentum International du Canada ou certifiées ISO, garantissant des normes de qualité et de sécurité élevées.',

        'text2' => 'Ces cliniques disposent d’équipements de pointe et de technologies innovantes, comparables à celles des pays occidentaux, mais à des tarifs bien plus accessibles.',

        'title2' => 'Des spécialistes reconnus internationalement',

        'text3' => 'La qualité des soins dépend certes de la qualité des plateaux techniques mais en parallèle et principalement des médecins spécialistes et des chirurgiens capables de mener des diagnostics et des soins médicaux efficaces.',

        'text4' => 'Que ce soit en chirurgie esthétique, dentisterie, fertilité, cardiologie ou orthopédie, les spécialistes tunisiens offrent des soins de qualité avec des résultats probants.',

        'text5' => 'Nos médecins et chirurgiens en Tunisie sont diplômés des meilleures facultés de médecine et ayant travaillé dans des grands hôpitaux et cliniques en Tunisie et en France, ils ont été sélectionnés pour leurs capacités à apporter une valeur ajoutée à nos patients.',

        'title3' => 'Des tarifs compétitifs',

        'text6' => 'L’un des principaux avantages de choisir une clinique en Tunisie est le rapport qualité-prix.',

        'text7' => 'Les tarifs des soins médicaux sont jusqu’à 50 % moins chers qu’en Europe sans compromis sur la qualité. Une chirurgie esthétique ou un implant dentaire en Tunisie coûte souvent une fraction du prix pratiqué ailleurs.',

        'title4' => 'Les avantages d’un voyage médical en Tunisie',

        'feature1' => 'Proximité culturelle et géographique',

        'feature1_text1' => 'La Tunisie est facilement accessible depuis l’Europe, le Maghreb, le Moyen-Orient et l’Afrique subsaharienne, avec des vols directs et des formalités simplifiées.',

        'feature1_text2' => 'De plus, la langue française est largement parlée, ce qui facilite la communication entre les patients et les médecins.',

        'feature2' => 'Un séjour médical tout compris',

        'feature2_text' => 'De nombreuses cliniques en Tunisie proposent des packages tout compris, incluant les soins médicaux et l’hébergement. Ces packages simplifient l’organisation du séjour et offrent une expérience fluide sans stress.',

        'feature3' => 'Suivi médical personnalisé',

        'feature3_text' => 'Les médecins et les cliniques tunisiennes accordent une grande importance au suivi post-opératoire. Les patients seront accompagnés même après leur retour dans leur pays d’origine.'

    ),$atts);

    ob_start();

    include get_template_directory().'/template-parts/medical-tunisia.php';

    return ob_get_clean();
}

add_shortcode('medical_tunisia','medical_tunisia_shortcode');
function mytheme_parallax_customize($wp_customize) {

    $wp_customize->add_section('parallax_section', array(
        'title'    => __('Parallax Section', 'mytheme'),
        'priority' => 40,
    ));

    // Title
    $wp_customize->add_setting('parallax_title', array(
        'default' => 'LA TUNISIE, DESTINATION IDÉALE POUR SE FAIRE SOIGNER',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('parallax_title', array(
        'label'   => 'Title',
        'section' => 'parallax_section',
        'type'    => 'text',
    ));

    // Subtitle
    $wp_customize->add_setting('parallax_subtitle', array(
        'default' => 'Pays à vocation touristique offrant une médecine de qualité européenne...',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));

    $wp_customize->add_control('parallax_subtitle', array(
        'label'   => 'Subtitle',
        'section' => 'parallax_section',
        'type'    => 'textarea',
    ));

    // Background Image
    $wp_customize->add_setting('parallax_image');

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'parallax_image',
            array(
                'label'   => 'Background Image',
                'section' => 'parallax_section',
            )
        )
    );

}
add_action('customize_register', 'mytheme_parallax_customize');
/**
 * WordPress 6.0+ auto-registers any .php file placed in /patterns/ as a block
 * pattern, using the header comment (Title/Slug/Categories) inside each file.
 * No manual register_block_pattern() calls needed - nothing further required here.
 */
