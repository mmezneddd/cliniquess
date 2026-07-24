<?php
/**
 * Template Name: Galerie Spécialités
 */
get_header();
?>

<main class="py-5 bg-light">
  <div class="container my-5">
    
    <div class="text-center mb-5">
      <span class="section-eyebrow d-block">Pôles d'Excellence Chirurgicaux</span>
      <h1 class="display-5 fw-bold text-dark">Toutes Nos Spécialités Médicales</h1>
      <div class="section-divider mx-auto mt-3"></div>
    </div>

    <div class="row g-4 justify-content-center">
      <?php
      // Bulletproof query by category
      $all_specs = new WP_Query( array(
    'post_type'      => array( 'post', 'specialite' ), // Checks both post types
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'meta_query'     => array(
        'relation' => 'OR',
        array(
            'key'     => '_wp_page_template',
            'value'   => 'template-specialite.php',
            'compare' => '=',
        ),
        array(
            'key'     => '_wp_page_template',
            'compare' => 'NOT EXISTS',
        ),
    ),
) );

      if ( $all_specs->have_posts() ) :
          while ( $all_specs->have_posts() ) : $all_specs->the_post();
              $thumb_url = has_post_thumbnail() 
                  ? get_the_post_thumbnail_url( get_the_ID(), 'medium_large' ) 
                  : get_template_directory_uri() . '/assets/images/urologie.webp';
              
              $badge_tag = has_excerpt() ? get_the_excerpt() : 'Pôle Chirurgical';
              ?>

              <div class="col-12 col-sm-6 col-md-4 col-lg-4">
                <div class="clinic-card card h-100">
                  <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php the_title_attribute(); ?>">
                  <div class="clinic-card-body d-flex flex-column">
                    <span class="badge-tag"><?php echo esc_html( $badge_tag ); ?></span>
                    <h3><?php the_title(); ?></h3>
                    <a href="<?php the_permalink(); ?>" class="btn-card mt-auto">En Savoir Plus</a>
                  </div>
                </div>
              </div>

          <?php 
          endwhile;
          wp_reset_postdata();
      else :
          echo '<div class="col-12 text-center text-muted"><p>Aucune spécialité trouvée dans la catégorie "Spécialités".</p></div>';
      endif;
      ?>
    </div>

  </div>
</main>

<?php get_footer(); ?>