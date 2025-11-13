<?php /* Template Name: About Us */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <div class="about-page">
            <section id="mission">
                <?php if (!empty(get_field('mission_title'))) : ?>
                    <div class="sermons-page">
                        <div class="container">
                            <div class="row hopes-dreams-page-title">
                                <div class="col-md-12">
                                    <h1><?php the_field("mission_title"); ?></h1>
                                </div>
                            </div>
                        </div>
                        <hr>
                    </div>
                <?php endif; ?>
                <div class="container">
                    <div class="row mission-section">
                        <div class="col-md-10">
                            <?php the_content(); ?>
                        </div>
                    </div>
                </div>
            </section>


            <?php $fea = get_field("vision_option_button");
            if ($fea == "Show") { ?>
                <section id="vision">
                    <div class="vision-background-image" style="background-image: url('<?php the_field("vision_background_image"); ?>');">
                        <img src="<?php the_field("vision_background_image"); ?>" alt="" style="visibility: hidden; width: 100%;">
                        <div class="vision-description">
                            <div class="container">
                                <div class="row vision-content">
                                    <div class="col-md-12">
                                        <h2><?php the_field("vision_title"); ?></h2>
                                        <?php the_field("vision_content"); ?>

                                        <?php if (!empty(get_field('vision_text'))) : ?>
                                            <div class="email-cards vision-popup-title">
                                                <?php $option = get_field('popup_section'); ?>
                                                <?php if ($option == "URL") { ?>
                                                    <div class="email-card-paly">
                                                        <a data-fancybox="" href="<?php the_field("vision_popup_url"); ?>" class="glightbox play-btn"></a>
                                                    </div>
                                                <?php } ?>
                                                <?php if ($option == "MP4") { ?>
                                                    <div class="email-card-paly">
                                                        <a data-fancybox="" href="<?php the_field("vision_popup_mp4"); ?>" class="glightbox play-btn"></a>
                                                    </div>
                                                <?php } ?>
                                                <?php the_field("vision_text"); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            <?php }
            if ($fea == "Hide") { ?> <?php } ?>

            <?php $fea = get_field("vision_church_option_button");
            if ($fea == "Show") { ?>
                <section id="vision-church">
                    <?php if (!empty(get_field('vision_church_title'))) : ?>
                        <div class="sermons-page">
                            <div class="container">
                                <div class="row hopes-dreams-page-title">
                                    <div class="col-md-12">
                                        <h1><?php the_field("vision_church_title"); ?></h1>
                                    </div>
                                </div>
                            </div>
                            <hr>
                        </div>
                    <?php endif; ?>
                    <div class="container">
                        <div class="row vision-church-section">
                            <div class="col-md-6 vision-church-left mission-section">
                                <?php the_field("vision_church_left_content"); ?>
                                <?php $alt_text = get_field('vision_church_left_image');
                                if (!empty($alt_text)) : ?>
                                    <img src="<?php echo esc_url($alt_text['url']); ?>" title="<?php echo esc_attr($alt_text['title']); ?>" alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6 vision-church-right  mission-section">
                                <?php $alt_text = get_field('vision_church_right_image');
                                if (!empty($alt_text)) : ?>
                                    <img src="<?php echo esc_url($alt_text['url']); ?>" title="<?php echo esc_attr($alt_text['title']); ?>" alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                                <?php endif; ?>
                                <?php the_field("vision_church_right_content"); ?>
                            </div>
                        </div>
                    </div>
                    <div class="vision-church-bg">
                        <div class="container">
                            <div class="row vision-church-bottom-section">
                                <div class="col-md-6 ml-auto vision-church-bottom-content">
                                    <div class="vision-church-title">
                                        <?php the_field("vision_church_title"); ?>
                                    </div>
                                    <?php the_field("vision_church_content"); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            <?php }
            if ($fea == "Hide") { ?> <?php } ?>



            <?php $fea = get_field("four_core_values_option_button");
            if ($fea == "Show") { ?>
                <section id="four-core-values">
                    <?php if (!empty(get_field('four_core_values_title'))) : ?>
                        <div class="sermons-page">
                            <div class="container">
                                <div class="row hopes-dreams-page-title">
                                    <div class="col-md-12">
                                        <h1><?php the_field("four_core_values_title"); ?></h1>
                                    </div>
                                </div>
                            </div>
                            <hr>
                        </div>
                    <?php endif; ?>
                    <div class="container">
                        <div class="row four-core-values">
                            <div class="col-md-10">
                                <div class="four-core-values-repeater">
                                    <?php if (have_rows('four_core_values_repeater')) : ?>
                                        <?php while (have_rows('four_core_values_repeater')) : the_row(); ?>
                                            <div class="four-core-values-content">
                                                <h3><?php the_sub_field("four_core_values_repeater_title"); ?></h3>
                                                <?php the_sub_field("four_core_values_repeater_content"); ?>
                                            </div>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                </div>

                            </div>
                        </div>
                    </div>
                </section>
            <?php }
            if ($fea == "Hide") { ?> <?php } ?>

        </div>

<?php endwhile;
endif; ?>
<?php get_footer() ?>