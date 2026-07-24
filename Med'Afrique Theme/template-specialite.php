<?php
/**
 * Template Name: Page Spécialité
 * Template Post Type: post
 */
get_header();
?>

<main class="py-5">
  <article class="container my-5">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        
        <div class="mb-4">
          <a href="<?php echo esc_url( home_url('/#specialites') ); ?>" class="text-decoration-none fw-semibold">
            &larr; Voir toutes les spécialités
          </a>
        </div>

        <header class="mb-4">
          <?php if ( has_excerpt() ) : ?>
            <span class="badge-tag mb-2"><?php echo esc_html( get_the_excerpt() ); ?></span>
          <?php endif; ?>
          <h1 class="display-4 fw-bold text-dark"><?php the_title(); ?></h1>
        </header>

        <?php if ( has_post_thumbnail() ) : ?>
          <div class="mb-5 rounded-4 overflow-hidden shadow-sm" style="max-height: 420px;">
            <?php the_post_thumbnail( 'full', array( 'class' => 'img-fluid w-100 object-fit-cover' ) ); ?>
          </div>
        <?php endif; ?>

        <div class="content-body fs-5 text-muted lh-base">
          <?php
          while ( have_posts() ) :
              the_post();
              the_content();
          endwhile;
          ?>
        </div>

        <div class="mt-5 p-4 p-md-5 bg-light rounded-4 border text-center">
          <h3 class="fw-bold mb-3">Besoin d'informations sur cette intervention ?</h3>
          <p class="text-muted mb-4">Notre équipe médicale est à votre disposition pour analyser votre dossier.</p>
          <a href="<?php echo esc_url( home_url('/#devis-form') ); ?>" class="btn nav-cta px-4 py-2">Consulter un Spécialiste</a>
        </div>

      </div>
    </div>
  </article>
</main>

<?php get_footer(); ?>