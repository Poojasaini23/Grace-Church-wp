<!-- footer -->
<?php wp_footer(); ?>
<footer>

    <div class="container">
        <div class="row footer-top-section">
            <div class="col-md-3 footer-left1-section footer-section">
                <?php the_field("footer_left_content", "options"); ?>
            </div>
            <div class="col-md-3 footer-left2-section footer-section">
                <?php
                $defaults = array(
                    'menu' => 'footer menu',
                    'menu_class' => 'nav navbar-nav'
                );
                wp_nav_menu($defaults);
                ?>
            </div>
            <div class="col-md-3 footer-left3-section footer-section">
                <?php the_field("footer_center_content", "options"); ?>

                <?php
                $link = get_field('footer_buttton', "options");
                if ($link) :
                    $link_url = $link['url'];
                    $link_title = $link['title'];
                    $link_target = $link['target'] ? $link['target'] : '_self';
                ?>
                    <div class="buttons">
                        <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                            <?php echo esc_html($link_title); ?><span>></span>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-md-3 footer-left4-section footer-section">
                <div class="socia-site-icons row">
                    <?php $Case = get_field('social_media_repeater', "options");
                    if (is_array($Case)) {
                        foreach ($Case as $Case_list) {
                    ?>
                            <div class="social-icon-app">
                                <a target="_blank" href="<?php echo $Case_list['social_media_repeater_link']; ?>">
                                    <?php echo $Case_list['social_media_repeater_icons']; ?>
                                </a>
                            </div>
                    <?php
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-background-image inner-footer-image">
        <img src="<?php the_field("footer_background_image"); ?>" alt="">
    </div>

    <div class="footer-background-image inner-ministries-footer-image">
        <img src="<?php the_field("footer_background_image", "option"); ?>" alt="">
    </div>

</footer>
</body>

</html>