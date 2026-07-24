<?php
/**
 * Customizer Controls
 */
function medafrique_full_customizer_register( $wp_customize ) {

    // 1. HERO SECTION
    $wp_customize->add_section( 'medafrique_hero_sec', array(
        'title'    => __( '1. Hero Section', 'medafrique' ),
        'priority' => 10,
    ) );

    $wp_customize->add_setting( 'hero_title', array(
        'default'           => 'Sélection des Meilleures<br><span id="cpsf">Cliniques Privées pour se faire</span><br><span id="st">Soigner en Tunisie</span>',
        'sanitize_callback' => 'wp_kses_post',
    ) );
    $wp_customize->add_control( 'hero_title', array(
        'label'    => __( 'Hero Title', 'medafrique' ),
        'section'  => 'medafrique_hero_sec',
        'type'     => 'textarea',
    ) );

    $wp_customize->add_setting( 'hero_desc', array(
        'default'           => 'Accédez à des <strong>infrastructures hospitalières certifiées</strong> aux normes de sécurité internationales.',
        'sanitize_callback' => 'wp_kses_post',
    ) );
    $wp_customize->add_control( 'hero_desc', array(
        'label'    => __( 'Hero Description', 'medafrique' ),
        'section'  => 'medafrique_hero_sec',
        'type'     => 'textarea',
    ) );

    $wp_customize->add_setting( 'hero_img', array(
        'default'           => get_template_directory_uri() . '/assets/images/surgery-Bq6kbp9l.jpg',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'hero_img', array(
        'label'    => __( 'Hero Image', 'medafrique' ),
        'section'  => 'medafrique_hero_sec',
    ) ) );

    $wp_customize->add_setting( 'hero_btn1_text', array( 'default' => 'Simuler mes Économies', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'hero_btn1_text', array( 'label' => __( 'Button 1 Text', 'medafrique' ), 'section' => 'medafrique_hero_sec', 'type' => 'text' ) );

    $wp_customize->add_setting( 'hero_btn2_text', array( 'default' => 'Obtenir mon Devis', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'hero_btn2_text', array( 'label' => __( 'Button 2 Text', 'medafrique' ), 'section' => 'medafrique_hero_sec', 'type' => 'text' ) );

    // 2. ACCREDITATIONS
    $wp_customize->add_section( 'medafrique_accred_sec', array(
        'title'    => __( '2. Accreditations Banner', 'medafrique' ),
        'priority' => 20,
    ) );

    $wp_customize->add_setting( 'accred_text_1', array( 'default' => 'Normes Sanitaires Européennes', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'accred_text_1', array( 'label' => __( 'Item 1 Text', 'medafrique' ), 'section' => 'medafrique_accred_sec', 'type' => 'text' ) );

    $wp_customize->add_setting( 'accred_text_2', array( 'default' => 'Suivi Post-Opératoire Garanti', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'accred_text_2', array( 'label' => __( 'Item 2 Text', 'medafrique' ), 'section' => 'medafrique_accred_sec', 'type' => 'text' ) );

    // 3. EDITORIAL
    $wp_customize->add_section( 'medafrique_editorial_sec', array(
        'title'    => __( '3. Editorial Section', 'medafrique' ),
        'priority' => 30,
    ) );

    $wp_customize->add_setting( 'editorial_title', array( 'default' => 'Votre Prise en Charge Médicale Globale en Tunisie', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'editorial_title', array( 'label' => __( 'Editorial Heading', 'medafrique' ), 'section' => 'medafrique_editorial_sec', 'type' => 'text' ) );

    $wp_customize->add_setting( 'editorial_p1', array(
        'default'           => 'Vous prévoyez un voyage de soins ou devez organiser en urgence une <strong>évacuation sanitaire vers la Tunisie</strong> ?',
        'sanitize_callback' => 'wp_kses_post',
    ) );
    $wp_customize->add_control( 'editorial_p1', array( 'label' => __( 'Paragraph 1', 'medafrique' ), 'section' => 'medafrique_editorial_sec', 'type' => 'textarea' ) );
    
    $wp_customize->add_setting( 'editorial_p3', array(
        'default'           => 'Vous prévoyez un voyage de soins ou devez organiser en urgence une <strong>évacuation sanitaire vers la Tunisie</strong> ?',
        'sanitize_callback' => 'wp_kses_post',
    ) );
    $wp_customize->add_control( 'editorial_p3', array( 'label' => __( 'Paragraph 3', 'medafrique' ), 'section' => 'medafrique_editorial_sec', 'type' => 'textarea' ) );

    $wp_customize->add_setting( 'editorial_img', array(
        'default'           => get_template_directory_uri() . '/assets/images/patient.webp',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'editorial_img', array(
        'label'    => __( 'Editorial Image', 'medafrique' ),
        'section'  => 'medafrique_editorial_sec',
    ) ) );

    // 4. CTA
    $wp_customize->add_section( 'medafrique_cta_sec', array(
        'title'    => __( '4. Bottom CTA Section', 'medafrique' ),
        'priority' => 40,
    ) );

    $wp_customize->add_setting( 'cta_title', array( 'default' => 'Prêt à confier votre parcours de santé aux meilleurs spécialistes ?', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'cta_title', array( 'label' => __( 'CTA Title', 'medafrique' ), 'section' => 'medafrique_cta_sec', 'type' => 'text' ) );

    $wp_customize->add_setting( 'cta_btn_text', array( 'default' => 'Recevoir Mon Plan de Traitement', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'cta_btn_text', array( 'label' => __( 'Button Label', 'medafrique' ), 'section' => 'medafrique_cta_sec', 'type' => 'text' ) );
}
add_action( 'customize_register', 'medafrique_full_customizer_register' );