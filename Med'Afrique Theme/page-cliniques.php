<?php
/**
 * Template Name: Galerie Cliniques
 */
get_header();
?>

<main class="py-5 bg-light">
  <div class="container my-5">
    
    <div class="text-center mb-5">
      <span class="section-eyebrow d-block">Réseau Hospitalier Agréé</span>
      <h1 class="display-5 fw-bold text-dark">Toutes Nos Cliniques Partenaires</h1>
      <div class="section-divider mx-auto mt-3"></div>
    </div>

    <div class="row g-4 justify-content-center">
      <?php
      // Bulletproof query by category
     $all_clinics = new WP_Query( array(
    'post_type'      => array( 'post', 'clinique' ), // Checks regular posts & custom post type
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'meta_query'     => array(
        'relation' => 'OR',
        array(
            'key'     => '_wp_page_template',
            'value'   => 'template-clinique.php',
            'compare' => '=',
        ),
        array(
            'key'     => '_wp_page_template',
            'compare' => 'NOT EXISTS', // Also catches default posts if template wasn't saved
        ),
    ),
) );

      if ( $all_clinics->have_posts() ) :
          while ( $all_clinics->have_posts() ) : $all_clinics->the_post();
              $thumb_url = has_post_thumbnail() 
                  ? get_the_post_thumbnail_url( get_the_ID(), 'medium_large' ) 
                  : 'https://images.unsplash.com/photo-1586773860418-d37222d8fce3?w=600&q=80';
              ?>

              <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="clinic-card card h-100">
                  <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php the_title_attribute(); ?>">
                  <div class="clinic-card-body d-flex flex-column">
                    <span class="badge-tag">Clinique</span>
                    <h3><?php the_title(); ?></h3>
                    <a href="<?php the_permalink(); ?>" class="btn-card mt-auto">Fiche Technique</a>
                  </div>
                </div>
              </div>

          <?php 
          endwhile;
          wp_reset_postdata();
      else :
          echo '<div class="col-12 text-center text-muted"><p>Aucune clinique trouvée dans la catégorie "Cliniques".</p></div>';
      endif;
      ?>
    </div>

  </div>
</main>

<?php get_footer(); ?>