<?php
$footer_location = get_theme_mod( 'feane_footer_location', 'Location' );
$footer_phone = get_theme_mod( 'feane_footer_phone', '+01 1234567890' );
$footer_email = get_theme_mod( 'feane_footer_email', 'demo@gmail.com' );
$social_facebook = get_theme_mod( 'feane_social_facebook', '#' );
$copyright_text = get_theme_mod( 'feane_footer_copyright_text', 'All Rights Reserved By <a href="https://html.design/">Free Html Templates</a>' );
?>
<footer class="footer_section">
    <div class="container">
        <div class="row">
            <div class="col-md-4 footer-col">
                <div class="footer_contact">
                    <h4>Contact Us</h4>
                    <div class="contact_link_box">
                        <a href="#">
                            <i class="fa fa-map-marker" aria-hidden="true"></i>
                            <span><?php echo esc_html( $footer_location ); ?></span>
                        </a>
                        <a href="tel:<?php echo esc_attr( str_replace(' ', '', $footer_phone) ); ?>">
                            <i class="fa fa-phone" aria-hidden="true"></i>
                            <span>Call <?php echo esc_html( $footer_phone ); ?></span>
                        </a>
                        <a href="mailto:<?php echo esc_attr( $footer_email ); ?>">
                            <i class="fa fa-envelope" aria-hidden="true"></i>
                            <span><?php echo esc_html( $footer_email ); ?></span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 footer-col">
                <div class="footer_detail">
                    <a href="<?php echo esc_url( home_url('/') ); ?>" class="footer-logo">
                        <?php echo get_theme_mod( 'feane_header_logo_text', 'Feane' ); ?>
                    </a>
                    <p>
                        Necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with
                    </p>
                    <div class="footer_social">
                        <a href="<?php echo esc_url( $social_facebook ); ?>"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 footer-col">
                <h4>Opening Hours</h4>
                <p>Everyday</p>
                <p>10.00 Am -10.00 Pm</p>
            </div>
        </div>
        <div class="footer-info">
            <p>
                &copy; <?php echo date('Y'); ?> <?php echo wp_kses_post( $copyright_text ); ?><br><br>
                &copy; <?php echo date('Y'); ?> Distributed By
                <a href="https://themewagon.com/" target="_blank">ThemeWagon</a>
            </p>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>