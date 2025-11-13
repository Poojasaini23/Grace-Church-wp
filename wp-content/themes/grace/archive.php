<?php get_header(); ?>

<main role="main">
    <!-- section -->

    <?php $option = get_field('choose_option', "options"); ?>
    <?php if ($option == "Full Width Image") { ?>
    <?php $banner = get_field('header_banner', "options");
        if ($banner == "" || $banner == null || $banner == false) {
            $banner = get_field('default_banner', "option");
        } ?>

    <div class="header-banner ministries-archieve-page">
        <img class="img3" src="<?php echo $banner; ?>" alt="" style="width: 100%;">
        <div class="header-banner-content">
            <div class="container">
                <div class="row index-section-1">
                    <div class="col-lg-6 col-md-8">
                        <h1><?php the_field("header_title", "options"); ?></h1>
                        <?php the_field("header_content", "options"); ?>
                        <div class="header-button-section">
                            <?php
                                $link = get_field('header_button', "options");
                                if ($link) :
                                    $link_url = $link['url'];
                                    $link_title = $link['title'];
                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                ?>
                            <div class="buttones header-btn">
                                <a href="<?php echo esc_url($link_url); ?>"
                                    target="<?php echo esc_attr($link_target); ?>">
                                    <?php echo esc_html($link_title); ?>
                                </a>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty(get_field('header_member_text', "options"))) : ?>
                            <div class="email-cards section-3-image">
                                <?php $option = get_field('header_member_option_button', "options"); ?>
                                <?php if ($option == "URL") { ?>
                                <div class="email-card-paly">
                                    <a data-fancybox="" href="<?php the_field("header_member_url", "options"); ?>"
                                        class="glightbox play-btn"></a>
                                    <a data-fancybox=""
                                        href="<?php the_field("header_member_url", "options"); ?>"><?php the_field("header_member_text", "options"); ?></a>
                                </div>
                                <?php } ?>
                                <?php if ($option == "MP4") { ?>
                                <div class="email-card-paly">
                                    <a data-fancybox="" href="<?php the_field("header_member_video", "options"); ?>"
                                        class="glightbox play-btn"></a>
                                    <a data-fancybox=""
                                        href="<?php the_field("header_member_video", "options"); ?>"><?php the_field("header_member_text", "options"); ?></a>
                                </div>
                                <?php } ?>
                                <?php // the_field("header_member_text", "options"); 
                                        ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-bg-gradiant"></div>
    </div>
    <?php } ?>

    <?php if ($option == "Half Image") { ?>
    <?php $banner = get_field('header_banner', "options");
        if ($banner == "" || $banner == null || $banner == false) {
            $banner = get_field('default_banner', "option");
        } ?>
    <div class="half-header-banner ministries-archieve-page">
        <div class="container-fluid">
            <div class="row half-header-banner-description index-section-1">
                <div class="col-md-1 half-header-banner-left">
                    <div class="half-header-banner-left-description">
                        <h1><?php the_field("header_title", "options"); ?></h1>
                        <?php the_field("header_content", "options"); ?>
                        <div class="header-button-section">
                            <?php
                                $link = get_field('header_button', "options");
                                if ($link) :
                                    $link_url = $link['url'];
                                    $link_title = $link['title'];
                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                ?>
                            <div class="buttones header-btn">
                                <a href="<?php echo esc_url($link_url); ?>"
                                    target="<?php echo esc_attr($link_target); ?>">
                                    <?php echo esc_html($link_title); ?>
                                </a>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty(get_field('header_member_text', "options"))) : ?>
                            <div class="email-cards section-3-image">
                                <?php $option = get_field('header_member_option_button', "options"); ?>
                                <?php if ($option == "URL") { ?>
                                <div class="email-card-paly">
                                    <a data-fancybox="" href="<?php the_field("header_member_url", "options"); ?>"
                                        class="glightbox play-btn"></a>
                                    <a data-fancybox=""
                                        href="<?php the_field("header_member_url", "options"); ?>"><?php the_field("header_member_text", "options"); ?></a>
                                </div>
                                <?php } ?>
                                <?php if ($option == "MP4") { ?>
                                <div class="email-card-paly">
                                    <a data-fancybox="" href="<?php the_field("header_member_video", "options"); ?>"
                                        class="glightbox play-btn"></a>
                                    <a data-fancybox=""
                                        href="<?php the_field("header_member_video", "options"); ?>"><?php the_field("header_member_text", "options"); ?></a>
                                </div>
                                <?php } ?>
                                <?php // the_field("header_member_text", "options"); 
                                        ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-11 px-0 half-header-banner-right">
                    <img class="img3" src="<?php echo $banner; ?>" alt="" style="width: 100%;">
                </div>

                <div class="about-sub-nav">
                    <div class="col-md-6 ml-auto about-navigation">
                        <div class="row about-navigation-description">
                            <?php $i = 1;
                                if (have_rows('navigation_repeater')) : ?>
                            <?php while (have_rows('navigation_repeater')) : the_row(); ?>
                            <div class="col-md-4 about-navigation-content-desc">
                                <a href="<?php the_sub_field("navigation_repeater_url"); ?>">
                                    <div class="about-navigation-content">
                                        <div class="about-navigation-number">
                                            <span>0</span><?php echo $i; ?>
                                        </div>
                                        <div class="about-navigation-text">
                                            <?php the_sub_field("navigation_repeater_text"); ?>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <?php $i++;
                                    endwhile; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>


    <?php if ($option == "Video") { ?>
    <div class="header-banners-video ministries-archieve-page"
        style="background-image: url(<?php the_field("default_banner", "option"); ?>)">
        <video autoplay muted loop playsinline preload="auto" id="myVideo"
            poster="<?php the_field("header_video", "options"); ?>">
            <source src="<?php the_field("header_video", "options"); ?>" type="video/mp4">
        </video>
        <div class="header-banner-content">
            <div class="container">
                <div class="row index-section-1">
                    <div class="col-lg-6 col-md-8">
                        <h1><?php the_field("header_title", "options"); ?></h1>
                        <?php the_field("header_content", "options"); ?>
                        <div class="header-button-section">
                            <?php
                                $link = get_field('header_button', "options");
                                if ($link) :
                                    $link_url = $link['url'];
                                    $link_title = $link['title'];
                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                ?>
                            <div class="buttones header-btn">
                                <a href="<?php echo esc_url($link_url); ?>"
                                    target="<?php echo esc_attr($link_target); ?>">
                                    <?php echo esc_html($link_title); ?>
                                </a>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty(get_field('header_member_text', "options"))) : ?>
                            <div class="email-cards section-3-image">
                                <?php $option = get_field('header_member_option_button', "options"); ?>
                                <?php if ($option == "URL") { ?>
                                <div class="email-card-paly">
                                    <a data-fancybox="" href="<?php the_field("header_member_url", "options"); ?>"
                                        class="glightbox play-btn"></a>
                                    <a data-fancybox=""
                                        href="<?php the_field("header_member_url", "options"); ?>"><?php the_field("header_member_text", "options"); ?></a>
                                </div>
                                <?php } ?>
                                <?php if ($option == "MP4") { ?>
                                <div class="email-card-paly">
                                    <a data-fancybox="" href="<?php the_field("header_member_video", "options"); ?>"
                                        class="glightbox play-btn"></a>
                                    <a data-fancybox=""
                                        href="<?php the_field("header_member_video", "options"); ?>"><?php the_field("header_member_text", "options"); ?></a>
                                </div>
                                <?php } ?>
                                <?php // the_field("header_member_text", "options"); 
                                        ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>

    <?php if ($option == "Hide") {
    } ?>


    <section>
        <div class="container">
            <div class="row ministries-section-post-repeater">
                <?php if (have_posts()): while (have_posts()) : the_post(); ?>
                <div class="col-md-4 col-sm-6 ministries-card prayers-repeater-section">
                    <div class="ministries-card-description">
                        <div class="ministries-card-image">
                            <a href="<?php echo the_permalink($id); ?>">
                                <?php
                                        the_post_thumbnail("thumbnail");
                                        ?>
                            </a>
                        </div>
                        <div class="ministries-card-content">
                            <a href="<?php echo the_permalink($id); ?>">
                                <h2><?php the_title(); ?></h2>
                            </a>
                            <p> <?php the_content();
                                        // echo wp_trim_words(get_the_content(), 20, '...');
                                        ?></p>


                            <div class="buttons">
                                <a href="<?php echo the_permalink($id); ?>">
                                    Learn More <span>></span>
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
                <?php else: ?>

                <div class="col-md-12">
                    <!-- article -->
                    <article>
                        <h2><?php _e('Sorry, nothing to display.', 'html5blank'); ?></h2>
                    </article>
                    <!-- /article -->
                </div>

                <?php endif; ?>
            </div>

            <div class="ministries-pagination">
                <div class="col-md-12">
                    <?php get_template_part('pagination'); ?>
                </div>
            </div>
        </div>
    </section>
    <!-- /section -->
</main>

<?php get_footer(); ?>