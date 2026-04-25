<?php
/**
 * Template for Archive Anuncios (and Silo Pages)
 */
get_header(); ?>

<div id="primary" <?php generate_do_element_classes( 'content' ); ?>>
    <main id="main" <?php generate_do_element_classes( 'main' ); ?>>
        <header class="page-header">
            <?php
            // We'll use the SEO Handler to filter these titles, but we can have a fallback here
            echo '<h1 class="page-title">' . get_the_archive_title() . '</h1>';
            ?>
        </header>

        <?php if ( have_posts() ) : ?>
            <div class="anuncios-grid">
                <?php while ( have_posts() ) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <header class="entry-header">
                            <?php the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>
                        </header>
                        <div class="entry-summary">
                            <?php the_excerpt(); ?>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
            <?php the_posts_navigation(); ?>
        <?php else : ?>
            <p><?php _e( 'No se encontraron anuncios.', 'plugin-clasificados' ); ?></p>
        <?php endif; ?>
    </main>
</div>

<?php
get_sidebar();
get_footer();
