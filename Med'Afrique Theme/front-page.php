<?php
/**
 * Template Name: Front Page
 */
get_header();
?>

<main>
<!-- HERO CONTAINER -->
<section class="hero d-flex align-items-center reveal-up">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 text-lg-start">
                <h1>
                    <?php echo wp_kses_post( get_theme_mod( 'hero_title', 'Sélection des Meilleures<br><span id="cpsf">Cliniques Privées pour se faire</span><br><span id="st">Soigner en Tunisie</span>' ) ); ?>
                </h1>
                <p class="text-black-50 mt-4">
                    <?php echo wp_kses_post( get_theme_mod( 'hero_desc', 'Accédez à des <strong>infrastructures hospitalières certifiées</strong> aux normes de sécurité internationales.' ) ); ?>
                </p>
                <div class="mt-4 pt-2 d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
                    <a class="vp" href="#estimateur"><?php echo esc_html( get_theme_mod( 'hero_btn1_text', 'Simuler mes Économies' ) ); ?></a>
                    <a class="devis" href="#devis-form"><?php echo esc_html( get_theme_mod( 'hero_btn2_text', 'Obtenir mon Devis' ) ); ?></a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="hero-img-wrapper">
                    <img src="<?php echo esc_url( get_theme_mod( 'hero_img', get_template_directory_uri() . '/assets/images/surgery-Bq6kbp9l.jpg' ) ); ?>" alt="Bloc opératoire" class="img-fluid rounded-4 hero-img">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TRUST & MEDICAL ACCREDITATIONS BANNER -->
<section class="accreditations-banner text-center">
    <div class="container">
        <div class="row g-4 align-items-center justify-content-center">
            <div class="col-6 col-md-3 accreditation-item"><?php echo esc_html( get_theme_mod( 'accred_text_1', 'Normes Sanitaires Européennes' ) ); ?></div>
            <div class="col-6 col-md-3 accreditation-item"><?php echo esc_html( get_theme_mod( 'accred_text_2', 'Suivi Post-Opératoire Garanti' ) ); ?></div>
        </div>
    </div>
</section>



<!-- MAIN EXPLANATORY EDITORIAL -->
<section class="soigner py-5">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 text-center">
        <img src="<?php echo esc_url( get_theme_mod( 'editorial_img', get_template_directory_uri() . '/assets/images/patient.webp' ) ); ?>" alt="Patient international" class="img-fluid rounded shadow-sm">
      </div>
      <div class="col-lg-6">
        <h2 class="hs h3 fw-bold mb-3"><?php echo esc_html( get_theme_mod( 'editorial_title', 'Votre Prise en Charge Médicale Globale en Tunisie' ) ); ?></h2>
        <p class="mb-3 text-muted">
          <?php echo wp_kses_post( get_theme_mod( 'editorial_p1', 'Vous prévoyez un voyage de soins...' ) ); ?>
        </p>
        <p class="text-muted">
          <?php echo wp_kses_post( get_theme_mod( 'editorial_p2', '' ) ); ?>
        </p>
      </div>
      <p class="text-muted">
          <?php echo wp_kses_post( get_theme_mod( 'editorial_p3', '' ) ); ?>
        </p>
  <div class="container text-center">
    <div class="last-cta p-5 bg-white max-width-800 mx-auto shadow-sm">
      <h3 class="h4 fw-bold">Demandez un devis gratuit dès aujourd’hui et laissez-nous vous guider vers la clinique qui répondra parfaitement à vos besoins.</h3>
      <a href="#" class="last-cta-btn mt-3 text-uppercase">Devis Gratuit</a>
    </div>
  </div>
    </div>
  </div>
</section>
<section class="parallax-section">

    <div class="parallax-bg"
         style="background-image:url('<?php echo esc_url(get_theme_mod('parallax_image')); ?>');">
    </div>

    <div class="overlay"></div>

    <div class="container">

        <h3 class="tunisie-title">
            <?php echo esc_html(get_theme_mod('parallax_title')); ?>
        </h3>

        <p class="tunisie-para">
            <?php echo esc_html(get_theme_mod('parallax_subtitle')); ?>
        </p>

    </div>

</section>
<section class="medical-section">

    <div class="container">

        <h2 class="hs h3 fw-bold mb-3"><?php echo esc_html(get_theme_mod('medical_main_title', 'Pourquoi choisir une clinique en Tunisie ?')); ?></h2>

        <p><?php echo esc_html(get_theme_mod('medical_intro_1', 'La Tunisie s’impose comme une destination de choix pour le tourisme médical, attirant chaque année des centaines de milliers de patients du monde entier, notamment d’Afrique francophone.')); ?></p>

        <p><?php echo esc_html(get_theme_mod('medical_intro_2', 'Avec des cliniques modernes, des spécialistes renommés et des technologies de pointe, la Tunisie offre une alternative fiable et abordable pour des soins de haut niveau.')); ?></p>

        <div class="medical-block">

            <h3><?php echo esc_html(get_theme_mod('medical_title_1', 'Des cliniques accréditées et modernes')); ?></h3>

            <p><?php echo esc_html(get_theme_mod('medical_text_1', 'Les meilleures cliniques privées sont souvent accréditées par des organismes internationaux tels que Qmentum International du Canada ou certifiées ISO, garantissant des normes de qualité et de sécurité élevées.')); ?></p>

            <p><?php echo esc_html(get_theme_mod('medical_text_2', 'Ces cliniques disposent d’équipements de pointe et de technologies innovantes, comparables à celles des pays occidentaux, mais à des tarifs bien plus accessibles.')); ?></p>

        </div>

        <div class="medical-block">

            <h3><?php echo esc_html(get_theme_mod('medical_title_2', 'Des spécialistes reconnus internationalement')); ?></h3>

            <p><?php echo esc_html(get_theme_mod('medical_text_3', 'La qualité des soins dépend certes de la qualité des plateaux techniques mais en parallèle et principalement des médecins spécialistes et des chirurgiens capables de mener des diagnostics et des soins médicaux efficaces.')); ?></p>

            <p><?php echo esc_html(get_theme_mod('medical_text_4', 'Que ce soit en chirurgie esthétique, dentisterie, fertilité, cardiologie ou orthopédie, les spécialistes tunisiens offrent des soins de qualité avec des résultats probants.')); ?></p>

            <p><?php echo esc_html(get_theme_mod('medical_text_5', 'Nos médecins et chirurgiens en Tunisie sont diplômés des meilleures facultés de médecine et ayant travaillé dans des grands hôpitaux et cliniques en Tunisie et en France, ils ont été sélectionnés pour leurs capacités à apporter une valeur ajoutée à nos patients.')); ?></p>

        </div>

        <div class="medical-block">

            <h3><?php echo esc_html(get_theme_mod('medical_title_3', 'Des tarifs compétitifs')); ?></h3>

            <p><?php echo esc_html(get_theme_mod('medical_text_6', 'L’un des principaux avantages de choisir une clinique en Tunisie est le rapport qualité-prix.')); ?></p>

            <p><?php echo esc_html(get_theme_mod('medical_text_7', 'Les tarifs des soins médicaux sont jusqu’à 50 % moins chers qu’en Europe sans compromis sur la qualité. Une chirurgie esthétique ou un implant dentaire en Tunisie coûte souvent une fraction du prix pratiqué ailleurs.')); ?></p>

        </div>

        <div class="medical-block">

            <h3><?php echo esc_html(get_theme_mod('medical_title_4', 'Les avantages d’un voyage médical en Tunisie')); ?></h3>

            <h4><?php echo esc_html(get_theme_mod('medical_feature_1', 'Proximité culturelle et géographique')); ?></h4>

            <p><?php echo esc_html(get_theme_mod('medical_feature_1_text_1', 'La Tunisie est facilement accessible depuis l’Europe, le Maghreb, le Moyen Orient et l’Afrique subsaharienne, avec des vols directs et des formalités simplifiées.')); ?></p>

            <p><?php echo esc_html(get_theme_mod('medical_feature_1_text_2', 'De plus, la langue française est largement parlée, ce qui facilite la communication entre les patients et les médecins.')); ?></p>

            <h4><?php echo esc_html(get_theme_mod('medical_feature_2', 'Un séjour médical tout compris')); ?></h4>

            <p><?php echo esc_html(get_theme_mod('medical_feature_2_text', 'De nombreuses cliniques en Tunisie proposent des packages tout compris, incluant les soins médicaux et l’hébergement. Ces packages simplifient l’organisation du séjour et offrent une expérience fluide sans stress.')); ?></p>

            <h4><?php echo esc_html(get_theme_mod('medical_feature_3', 'Suivi médical personnalisé')); ?></h4>

            <p><?php echo esc_html(get_theme_mod('medical_feature_3_text', 'Les médecins et les cliniques tunisiennes accordent une grande importance au suivi post-opératoire, les patients seront accompagnés même après leur retour dans leur pays d’origine.')); ?></p>

        </div>

    </div>

</section>

<!-- CLINICS GRID (Filtered by "Fiche Clinique" Template) -->
<section id="cliniques" class="cliniques-section py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
        <span class="section-eyebrow d-block">Liste de nos cliniques en Tunisie</span>
        <h2 class="section-title">
            <?php echo esc_html( get_theme_mod( 'clinics_title', 'Les Cliniques Privées Partenaires à Tunis' ) ); ?>
        </h2>
        <div class="section-divider mx-auto mt-3"></div>
    </div>

    <div class="row g-4 justify-content-center">
      <?php
      // Fetch only posts assigned to 'template-clinique.php'
      $clinics_query = new WP_Query( array(
          'post_type'      => 'post',
          'posts_per_page' => 4,
          'meta_query'     => array(
              array(
                  'key'     => '_wp_page_template',
                  'value'   => 'template-clinique.php',
                  'compare' => '=',
              ),
          ),
      ) );

      if ( $clinics_query->have_posts() ) :
          while ( $clinics_query->have_posts() ) : $clinics_query->the_post(); 
              $thumb_url = has_post_thumbnail() 
                  ? get_the_post_thumbnail_url( get_the_ID(), 'medium_large' ) 
                  : 'https://images.unsplash.com/photo-1586773860418-d37222d8fce3?w=600&q=80';
              ?>
              
              <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="clinic-card card">
                  <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php the_title_attribute(); ?>">
                  <div class="clinic-card-body">
                    <span class="badge-tag">
                        <?php 
                        $categories = get_the_category();
                        echo ! empty( $categories ) ? esc_html( $categories[0]->name ) : 'Tunis';
                        ?>
                    </span>
                    <h3><?php the_title(); ?></h3>
                    <a href="<?php the_permalink(); ?>" class="btn-card">Fiche Technique</a>
                  </div>
                </div>
              </div>

          <?php 
          endwhile;
          wp_reset_postdata();
      else :
          echo '<p class="text-center text-muted">Aucune clinique trouvée. Créez un article et attribuez-lui le modèle "Fiche Clinique".</p>';
      endif;
      ?>
  
    </div>
  </div>
</section>
<!-- DYNAMIC SPECIALTIES GRID -->
<!-- SPECIALTIES GRID (Filtered by "Page Spécialité" Template) -->
<section id="specialites" class="cliniques-section py-5">
  <div class="container">
    <div class="text-center mb-5">
        <span class="section-eyebrow d-block">Pôles d'Excellence Chirurgicaux</span>
        <h2 class="section-title">Nos Spécialités Médico-Chirurgicales</h2>
        <div class="section-divider mx-auto mt-3"></div>
    </div>

    <div class="row g-4 justify-content-center">
      <?php
      // Fetch only posts assigned to 'template-specialite.php'
      $specialties_query = new WP_Query( array(
          'post_type'      => 'post',
          'posts_per_page' => 6,
          'meta_query'     => array(
              array(
                  'key'     => '_wp_page_template',
                  'value'   => 'template-specialite.php',
                  'compare' => '=',
              ),
          ),
      ) );

      if ( $specialties_query->have_posts() ) :
          while ( $specialties_query->have_posts() ) : $specialties_query->the_post();
              $thumb_url = has_post_thumbnail() 
                  ? get_the_post_thumbnail_url( get_the_ID(), 'medium_large' ) 
                  : get_template_directory_uri() . '/assets/images/urologie.webp';
              
              $badge_tag = has_excerpt() ? get_the_excerpt() : 'Pôle Chirurgical';
              ?>

              <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="clinic-card card">
                  <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php the_title_attribute(); ?>">
                  <div class="clinic-card-body">
                    <span class="badge-tag"><?php echo esc_html( $badge_tag ); ?></span>
                    <h3><?php the_title(); ?></h3>
                    <a href="<?php the_permalink(); ?>" class="btn-card">En Savoir Plus</a>
                  </div>
                </div>
              </div>

          <?php 
          endwhile;
          wp_reset_postdata();
      else :
          echo '<p class="text-center text-muted">Aucune spécialité trouvée. Créez un article et attribuez-lui le modèle "Page Spécialité".</p>';
      endif;
      ?>
    </div>
  </div>
</section>
<hr>
<!-- TESTIMONIALS (LONG-TAIL SEO GEOTARGETING DATA) -->
<section class="testimonials py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <span class="subtitle text-uppercase">Retours d'Expérience</span>
            <h2 class="fw-bold">Ils nous ont fait confiance</h2>
        </div>

        <div class="cards row g-4 justify-content-center">
            <!-- Testimonial 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="card p-4 h-100 border-0 shadow-sm">
                    <div class="stars mb-2" aria-hidden="true">★★★★★</div>
                    <span class="tag align-self-start mb-3">Prothèse de Genou</span>
                    <p class="text-muted small">
                        "Je suis venue avec ma sœur pour une chirurgie orthopédique (Prothèse de genou). Rester à l'hôtel pendant 3 semaines ne nous disait rien, Med'Afrique nous a trouvé un appartement meublé très propre à Ennasr pour profiter un peu de la Tunisie. Le kinésithérapeute passait chaque après-midi au salon pour ma rééducation."
                    </p>
                    <div class="author mt-auto pt-3">
                        <div class="avatar">A</div>
                        <div>
                            <h4 class="mb-0">Mme Aminata D.</h4>
                            <span class="small">Douala - Cameroun</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Testimonial 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="card p-4 h-100 border-0 shadow-sm">
                    <div class="stars mb-2" aria-hidden="true">★★★★★</div>
                    <span class="tag align-self-start mb-3">Gynécologie</span>
                    <p class="text-muted small">
                        "Je suis venue seule pour une intervention gynécologique et j'avais peur de me retrouver isolée à l'hôtel juste après l'opération. L'équipe Med'Afrique a immédiatement arrangé une prolongation d'hospitalisation de 5 jours. Être entourée par les infirmières 24h/24 m'a beaucoup rassurée."
                    </p>
                    <div class="author mt-auto pt-3">
                        <div class="avatar">A</div>
                        <div>
                            <h4 class="mb-0">Mme Aminata D.</h4>
                            <span class="small">Saint-Louis - Sénégal</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Testimonial 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="card p-4 h-100 border-0 shadow-sm">
                    <div class="stars mb-2" aria-hidden="true">★★★★★</div>
                    <span class="tag align-self-start mb-3">Ophtalmologie</span>
                    <p class="text-muted small">
                        "Pour mes soins des yeux, je voulais éviter l'ambiance hôpital classique. J'ai choisi un hôtel dans le quartier de la clinique El Manar. L'infirmier dépêché par l'agence passait dans ma chambre tous les matins pour les pansements et contrôles médicaux."
                    </p>
                    <div class="author mt-auto pt-3">
                        <div class="avatar">G</div>
                        <div>
                            <h4 class="mb-0">M. George K.</h4>
                            <span class="small">Abidjan - Côte d'Ivoire</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="faq" class="faq-section py-5 bg-white">
  <div class="container" style="max-width: 850px;">
    <div class="text-center mb-5">
        <span class="section-tag">QUESTIONS / RÉPONSES</span>
        <h2 class="h3 fw-bold">Foire aux Questions du Séjour Médical</h2>
        <div class="section-divider mx-auto mt-3"></div>
    </div>
    
    <div class="accordion shadow-sm" id="seoFaq">
      <div class="accordion-item">
        <h3 class="accordion-header">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqItem1">
            Quels sont les documents indispensables pour obtenir une tarification ferme ?
          </button>
        </h3>
        <div id="faqItem1" class="accordion-collapse collapse" data-bs-parent="#seoFaq">
          <div class="accordion-body text-muted small">
            Pour que nos équipes chirurgicales partenaires établissent un devis contractuel définitif, vous devez nous fournir vos bilans biologiques récents, imageries médicales pertinentes (radiographies, IRM, scanners) ou photos nettes dans le cas d'une procédure de chirurgie plastique.
          </div>
        </div>
      </div>
      <div class="accordion-item">
        <h3 class="accordion-header">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqItem2">
            Comment s'organise l'accueil et la prise en charge à mon arrival à l'aéroport de Tunis ?
          </button>
        </h3>
        <div id="faqItem2" class="accordion-collapse collapse" data-bs-parent="#seoFaq">
          <div class="accordion-body text-muted small">
            Dès le passage de la douane à l'aéroport international de Tunis-Carthage, un chauffeur privé de Med'Afrique vous attend avec une pancarte à votre nom. Il assure votre transfert sécurisé direct vers la clinique d'admission ou votre hôtel de convalescence selon votre calendrier de soins.
          </div>
        </div>
      </div>
      <div class="accordion-item">
        <h3 class="accordion-header">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqItem3">
            Quelles garanties offrez-vous concernant l'hygiène des cliniques tunisiennes ?
          </button>
        </h3>
        <div id="faqItem3" class="accordion-collapse collapse" data-bs-parent="#seoFaq">
          <div class="accordion-body text-muted small">
            Toutes nos structures d'hospitalisation partenaires répondent scrupuleusement aux cahiers des charges rigoureux imposés par le Ministère de la Santé de Tunisie et sont certifiées ISO ou accréditées internationalement. Les taux d'infections nosocomiales y font l'objet de contrôles drastiques continus.
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- FINAL CTA BLOCK -->
<section id="devis-form" class="py-5 bg-light">
  <div class="container text-center">
    <div class="last-cta p-5 bg-white max-width-800 mx-auto shadow-sm">
      <h3 class="h4 fw-bold"><?php echo esc_html( get_theme_mod( 'cta_title', 'Prêt à confier votre parcours de santé aux meilleurs spécialistes ?' ) ); ?></h3>
      <a href="#" class="last-cta-btn mt-3 text-uppercase"><?php echo esc_html( get_theme_mod( 'cta_btn_text', 'Recevoir Mon Plan de Traitement' ) ); ?></a>
    </div>
  </div>
</section>
</main>

<?php get_footer(); ?>