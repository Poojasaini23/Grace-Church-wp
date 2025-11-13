<?php /* Template Name: Home page */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


        <div class="homepage">

            <?php $fea = get_field("worship_times_option_button");
            if ($fea == "Show") { ?>
                <section class="content-bottom">
                    <div class="solution-promo">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="solution-image">

                                        <?php
                                        $alt_text = get_field('worship_times_image');

                                        if (!empty($alt_text)) : ?>
                                            <img src="<?php echo esc_url($alt_text['url']); ?>" title="<?php echo esc_attr($alt_text['title']); ?>" alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                                        <?php endif; ?>

                                    </div>
                                </div>

                                <div class="solution-description-parent col-md-7">
                                    <div class="solution-description">
                                        <h2 class="case-study-and"><?php the_field("worship_times_title"); ?></h2>
                                        <div class="we-worship-in"><?php the_field("worship_times_content"); ?></div>
                                    </div>
                                    <div class="row solution-details">
                                        <div class="col-md-6 solution-action">
                                            <div class="solution-what">
                                                <div class="what-we-did-parent">
                                                    <div class="worship-times-text"><?php the_field("worship_times_left_text"); ?></div>
                                                </div>
                                            </div>
                                            <div class="solution-join">
                                                <h3 class="worship-times-title"><?php the_field("worship_times_left_title"); ?></h3>
                                            </div>
                                            <div class="solution-learn-more">
                                                <?php
                                                $link = get_field('worship_times_left_button');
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
                                        </div>
                                        <div class="col-md-6 solution-used">
                                            <div class="what-we-used-parent">
                                                <div class="worship-times-text"><?php the_field("worship_times_right_text"); ?></div>
                                            </div>
                                            <h3 class="worship-times-title"><?php the_field("worship_times_right_title"); ?></h3>
                                            <div class="solution-buttons">
                                                <div class="solution-button-left">
                                                    <?php
                                                    $link = get_field('worship_times_right_button_1');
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

                                                    <?php
                                                    $link = get_field('worship_times_right_button_2');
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
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </section>
            <?php }
            if ($fea == "Hide") { ?> <?php } ?>


            <?php $fea = get_field("why_grace_option_button");
            if ($fea == "Show") { ?>
                <section class="why-grace-section">
                    <div class="why-grace-bg-section"></div>
                    <div class="container">
                        <div class="row why-grace-description">
                            <div class="col-md-2 rectangle-parent">
                                <div class="why-grace-left-content">
                                    <div class="rectangle-div"></div>
                                    <h2 class="video-overview"><?php the_field("why_grace_title"); ?></h2>
                                    <div class="listen-to-aubrey"><?php the_field("why_grace_content"); ?></div>
                                </div>
                            </div>
                            <div class="col-md-10 why-grace-content">
                                <div class="email-cards why-grace-image">
                                    <img src="<?php the_field("why_grace_background_image"); ?>" alt="">
                                    <?php $option = get_field('why_grace_pop_option_button'); ?>
                                    <?php if ($option == "URL") { ?>
                                        <div class="email-card-paly">
                                            <a data-fancybox="" href="<?php the_field("why_grace_pop_url"); ?>" class="glightbox play-btn"></a>
                                        </div>
                                    <?php } ?>
                                    <?php if ($option == "MP4") { ?>
                                        <div class="email-card-paly">
                                            <a data-fancybox="" href="<?php the_field("why_grace_pop_mp4"); ?>" class="glightbox play-btn"></a>
                                        </div>
                                    <?php } ?>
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