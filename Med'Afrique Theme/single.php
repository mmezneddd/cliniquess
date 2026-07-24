<?php
/**
 * Template for displaying individual blog posts / clinics
 */
get_header();
?>

<main class="py-5">
  <article class="container my-5">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        
        <!-- Breadcrumb / Back Link -->
        <div class="mb-4">
          <a href="<?php echo esc_url( home_url('/#cliniques') ); ?>" class="text-decoration-none fw-semibold">
            &larr; Retour aux cliniques
          </a>
        </div>

        <!-- Clinic Title & Meta -->
        <header class="mb-4">
          <?php 
          $categories = get_the_category();
          if ( ! empty( $categories ) ) : ?>
            <span class="badge-tag mb-2"><?php echo esc_html( $categories[0]->name ); ?></span>
          <?php endif; ?>
          <h1 class="display-4 fw-bold text-dark"><?php the_title(); ?></h1>
        </header>

        <!-- Featured Image -->
        <?php if ( has_post_thumbnail() ) : ?>
          <div class="mb-5 rounded-4 overflow-hidden shadow-sm" style="max-height: 450px;">
            <?php the_post_thumbnail( 'full', array( 'class' => 'img-fluid w-100 object-fit-cover' ) ); ?>
          </div>
        <?php endif; ?>

        <!-- Post Content -->
        <div class="content-body fs-5 text-muted lh-base">
          <?php
          while ( have_posts() ) :
              the_post();
              the_content();
          endwhile;
          ?>
        </div>

        <!-- CTA Box -->
        <div class="mt-5 p-4 p-md-5 bg-light rounded-4 border text-center">
          <h3 class="fw-bold mb-3">Souhaitez-vous planifier un séjour dans cette clinique ?</h3>
          <p class="text-muted mb-4">Obtenez une évaluation personnalisée et un devis estimatif sous 24h.</p>
          <a href="<?php echo esc_url( home_url('/#devis-form') ); ?>" class="btn nav-cta px-4 py-2">Demander un Devis</a>
        </div>

      </div>
    </div>
  </article>
</main>

<?php get_footer(); ?>