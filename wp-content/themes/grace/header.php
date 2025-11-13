<!doctype html>
<html <?php language_attributes(); ?> class="no-js">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <title><?php wp_title(''); ?><?php if (wp_title('', false)) {
                                        echo ' :';
                                    } ?> <?php bloginfo('name'); ?></title>

    <link href="//www.google-analytics.com" rel="dns-prefetch">
    <link rel="shortcut icon" href="<?php echo $logo_image = get_field('favicon_ico', 'option'); ?>">
    <link rel="shortcut icon" href="<?php echo $logo_image = get_field('favicon_png', 'option'); ?>">

    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <meta name="theme-color" content="#db6237">
    <meta name="format-detection" content="telephone=no">

    <script type="text/javascript" src="<?php bloginfo('template_url'); ?>/js/wow.min.js"></script>
    <script>
    new WOW().init({
        mobile: false
    });
    </script>
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/animate.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/bootstrap.min.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/slick.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/slick-theme.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/jquery.fancybox.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/style.css?v=1.16" />

    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css"
        integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">

    <link
        href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Helvetica:wght@400&display=swap" />

    <?php wp_head(); ?>

    <style>
    <?php echo get_field('css_text_area', 'option');
    ?>
    </style>
</head>

<body <?php body_class(); ?>>
    <a id="back-to-top" class="" href="#"><i class="fa fa-angle-up"></i></a>
    <header>
        <nav class="navbar navbar-expand-lg navbar-light">
            <a class="navbar-brand mr-auto rotate " href="<?php echo get_home_url(); ?>">
                <img src="<?php the_field("header_logo", "options"); ?>" alt="" />
            </a>
            <input type="checkbox" id="toggle" style="display:none;">
            <label class="toggle-btn toggle-btn__cross" for="toggle">

                <div class="cross-btn-image">
                    <div class="bar"></div>
                    <div class="bar"></div>
                    <div class="bar"></div>
                </div>
            </label>
            <div class="navbar-collapse collapse " id="navbarMobile">
                <div class="navbar_content">
                    <div class="mobile-logo" href="<?php echo get_home_url(); ?>">
                        <img src="<?php the_field("header_logo", "options"); ?>" alt="" />
                    </div>
                    <?php
                    $defaults = array(
                        'menu' => 'header menu',
                        'menu_class' => 'nav navbar-nav'
                    );
                    wp_nav_menu($defaults);
                    ?>
                </div>
            </div>
        </nav>
    </header>

    <?php $option = get_field('choose_option'); ?>
    <?php if ($option == "Full Width Image") { ?>
    <?php $banner = get_field('header_banner');
        if ($banner == "" || $banner == null || $banner == false) {
            $banner = get_field('default_banner', "option");
        } ?>

    <div class="header-banner">
        <img class="img3" src="<?php echo $banner; ?>" alt="" style="width: 100%;">
        <div class="header-banner-content">
            <div class="container">
                <div class="row index-section-1">
                    <div class="col-lg-6 col-md-8">
                        <h1><?php the_field("header_title"); ?></h1>
                        <?php the_field("header_content"); ?>
                        <div class="header-button-section">
                            <?php
                                $link = get_field('header_button');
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
                            <?php if (!empty(get_field('header_member_text'))) : ?>
                            <div class="email-cards section-3-image">
                                <?php $option = get_field('header_member_option_button'); ?>
                                <?php if ($option == "URL") { ?>
                                <div class="email-card-paly">
                                    <a data-fancybox="" href="<?php the_field("header_member_url"); ?>"
                                        class="glightbox play-btn"></a>
                                    <a data-fancybox=""
                                        href="<?php the_field("header_member_url"); ?>"><?php the_field("header_member_text"); ?></a>
                                </div>
                                <?php } ?>
                                <?php if ($option == "MP4") { ?>
                                <div class="email-card-paly">
                                    <a data-fancybox="" href="<?php the_field("header_member_video"); ?>"
                                        class="glightbox play-btn"></a>
                                    <a data-fancybox=""
                                        href="<?php the_field("header_member_video"); ?>"><?php the_field("header_member_text"); ?></a>
                                </div>
                                <?php } ?>
                                <?php // the_field("header_member_text"); 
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
    <?php $banner = get_field('header_banner');
        if ($banner == "" || $banner == null || $banner == false) {
            $banner = get_field('default_banner', "option");
        } ?>
    <div class="half-header-banner header-banner">
        <div class="container-fluid">
            <div class="row half-header-banner-description index-section-1">
                <div class="col-md-1 half-header-banner-left">
                    <div class="half-header-banner-left-description">
                        <h1><?php the_field("header_title"); ?></h1>
                        <?php the_field("header_content"); ?>
                        <div class="header-button-section">
                            <?php
                                $link = get_field('header_button');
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
                            <?php if (!empty(get_field('header_member_text'))) : ?>
                            <div class="email-cards section-3-image">
                                <?php $option = get_field('header_member_option_button'); ?>
                                <?php if ($option == "URL") { ?>
                                <div class="email-card-paly">
                                    <a data-fancybox="" href="<?php the_field("header_member_url"); ?>"
                                        class="glightbox play-btn"></a>
                                    <a data-fancybox=""
                                        href="<?php the_field("header_member_url"); ?>"><?php the_field("header_member_text"); ?></a>
                                </div>
                                <?php } ?>
                                <?php if ($option == "MP4") { ?>
                                <div class="email-card-paly">
                                    <a data-fancybox="" href="<?php the_field("header_member_video"); ?>"
                                        class="glightbox play-btn"></a>
                                    <a data-fancybox=""
                                        href="<?php the_field("header_member_video"); ?>"><?php the_field("header_member_text"); ?></a>
                                </div>
                                <?php } ?>
                                <?php // the_field("header_member_text"); 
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
    <div class="header-banners-video header-banner"
        style="background-image: url(<?php the_field("default_banner", "option"); ?>)">
        <video autoplay muted loop playsinline preload="auto" id="myVideo" poster="<?php the_field("header_video"); ?>">
            <source src="<?php the_field("header_video"); ?>" type="video/mp4">
        </video>
        <div class="header-banner-content">
            <div class="container">
                <div class="row index-section-1">
                    <div class="col-lg-6 col-md-8">
                        <h1><?php the_field("header_title"); ?></h1>
                        <?php the_field("header_content"); ?>
                        <div class="header-button-section">
                            <?php
                                $link = get_field('header_button');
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
                            <?php if (!empty(get_field('header_member_text'))) : ?>
                            <div class="email-cards section-3-image">
                                <?php $option = get_field('header_member_option_button'); ?>
                                <?php if ($option == "URL") { ?>
                                <div class="email-card-paly">
                                    <a data-fancybox="" href="<?php the_field("header_member_url"); ?>"
                                        class="glightbox play-btn"></a>
                                    <a data-fancybox=""
                                        href="<?php the_field("header_member_url"); ?>"><?php the_field("header_member_text"); ?></a>
                                </div>
                                <?php } ?>
                                <?php if ($option == "MP4") { ?>
                                <div class="email-card-paly">
                                    <a data-fancybox="" href="<?php the_field("header_member_video"); ?>"
                                        class="glightbox play-btn"></a>
                                    <a data-fancybox=""
                                        href="<?php the_field("header_member_video"); ?>"><?php the_field("header_member_text"); ?></a>
                                </div>
                                <?php } ?>
                                <?php // the_field("header_member_text"); 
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

    <?php if ($option == "Slider") { ?>
    <div class="header-banner">
        <div class="header-slider">
            <?php if (have_rows('header_slider')) : ?>
            <?php while (have_rows('header_slider')) : the_row(); ?>
            <div class="header-slider-image">
                <img src="<?php the_sub_field("header_slider_image");?>" alt="">
                <div class="header-banner-content">
                    <div class="container">
                        <div class="row index-section-1">
                            <div class="col-lg-6 col-md-8">
                                <h1><?php the_field("header_title"); ?></h1>
                                <?php the_field("header_content"); ?>
                                <div class="header-button-section">
                                    <?php
                                $link = get_field('header_button');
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
                                    <?php if (!empty(get_field('header_member_text'))) : ?>
                                    <div class="email-cards section-3-image">
                                        <?php $option = get_field('header_member_option_button'); ?>
                                        <?php if ($option == "URL") { ?>
                                        <div class="email-card-paly">
                                            <a data-fancybox="" href="<?php the_field("header_member_url"); ?>"
                                                class="glightbox play-btn"></a>
                                            <a data-fancybox=""
                                                href="<?php the_field("header_member_url"); ?>"><?php the_field("header_member_text"); ?></a>
                                        </div>
                                        <?php } ?>
                                        <?php if ($option == "MP4") { ?>
                                        <div class="email-card-paly">
                                            <a data-fancybox="" href="<?php the_field("header_member_video"); ?>"
                                                class="glightbox play-btn"></a>
                                            <a data-fancybox=""
                                                href="<?php the_field("header_member_video"); ?>"><?php the_field("header_member_text"); ?></a>
                                        </div>
                                        <?php } ?>
                                        <?php // the_field("header_member_text"); 
                                        ?>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
    <?php  } ?>

    <?php if ($option == "Hide") {
    } ?>