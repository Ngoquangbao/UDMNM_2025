<?php
/* Template Name: Menu Page */
get_header(); ?>
<section class="food_section layout_padding">
    <div class="container">
        <div class="heading_container heading_center">
            <h2>Our Menu</h2>
        </div>
        <?php
        // Dynamic filter buttons from taxonomy 'food_category'
        $terms = get_terms( array(
            'taxonomy' => 'food_category',
            'hide_empty' => true,
        ) );
        ?>
        <ul class="filters_menu">
            <li class="active" data-filter="*">All</li>
            <?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
                <?php foreach ( $terms as $term ) : ?>
                    <li data-filter=".<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
        <div class="filters-content">
            <div class="row grid">
                <?php
                // Query food_menu posts
                $menu_query = new WP_Query( array(
                    'post_type' => 'food_menu',
                    'posts_per_page' => -1,
                    'post_status' => 'publish',
                ) );

                if ( $menu_query->have_posts() ) :
                    while ( $menu_query->have_posts() ) : $menu_query->the_post();
                        $post_id = get_the_ID();
                        $terms = wp_get_post_terms( $post_id, 'food_category' );
                        $term_classes = array( 'all' );
                        if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
                            foreach ( $terms as $t ) {
                                $term_classes[] = $t->slug;
                            }
                        }
                        $term_class_attr = implode( ' ', $term_classes );
                        $thumb = get_the_post_thumbnail_url( $post_id, 'medium' );
                        if ( ! $thumb ) {
                            $thumb = get_template_directory_uri() . '/images/f1.png';
                        }
                        $price = get_post_meta( $post_id, 'price', true );
                ?>
                <div class="col-sm-6 col-lg-4 <?php echo esc_attr( $term_class_attr ); ?>">
                    <div class="box">
                        <div class="img-box">
                            <img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
                        </div>
                        <div class="detail-box">
                            <h5><?php echo esc_html( get_the_title() ); ?></h5>
                            <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
                            <div class="options">
                                <h6><?php echo $price ? esc_html( "$" . $price ) : ''; ?></h6>
                                <a href="#" class="add-to-cart" data-id="<?php echo esc_attr( $post_id ); ?>"><svg><!-- icon --></svg></a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                ?>
                <div class="col-12">
                    <p><?php esc_html_e( 'No menu items found.', 'feane-theme' ); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="btn-box">
            <a href="">View More</a>
        </div>
    </div>
</section>
<?php get_footer(); ?>