<?php
/**
 * Fallback template for any view that isn't the front page (single posts,
 * search results, 404, etc.). This file was empty before - meaning those
 * pages rendered completely blank. It now at least shows the header, content,
 * and footer, all fully block-editable like the homepage.
 */
get_header();
?>

<main class="container py-5">
<?php
if ( have_posts() ) :
    while ( have_posts() ) :
        the_post();
        ?>
        <article <?php post_class(); ?>>
            <h1><?php the_title(); ?></h1>
            <?php the_content(); ?>
        </article>
        <?php
    endwhile;
else :
    ?>
    <p><?php esc_html_e( 'Aucun contenu trouvé.', 'medafrique' ); ?></p>
    <?php
endif;
?>
</main>

<?php get_footer(); ?>
