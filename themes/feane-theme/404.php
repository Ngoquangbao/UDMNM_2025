<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package feane_theme
 */

get_header();
?>
    <main id="primary" class="site-main">
        <section class="error-404 not-found">
            <header class="page-header">
                <h1 class="page-title"><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'feane-theme' ); ?></h1>
            </header>
            <div class="page-content">
                <p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'feane-theme' ); ?></p>
                <?php
                get_search_form();
                the_widget( 'WP_Widget_Recent_Posts' );
                ?>
            </div>
        </section>
    </main>
<?php
get_footer();