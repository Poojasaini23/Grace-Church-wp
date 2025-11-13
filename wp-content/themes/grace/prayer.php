<?php /* Template Name: Prayer */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <div class="prayer-page">

            <?php $fea = get_field("section_1_option_button");
            if ($fea == "Show") { ?>
                <section id="Prayer-request">
                    <div class="container">
                        <div class="row prayer-section-1">
                            <div class="col-md-6 prayer-section-1-left">
                                <div class="prayer-section-1-left-description">
                                    <?php the_field("section_1_left_content"); ?>
                                </div>
                            </div>
                            <div class="col-md-6 prayer-section-1-right">
                                <div class="prayer-section-1-right-description">
                                    <?php $alt_text = get_field('scan_image');
                                    if (!empty($alt_text)) : ?>
                                        <img src="<?php echo esc_url($alt_text['url']); ?>" title="<?php echo esc_attr($alt_text['title']); ?>" alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                                    <?php endif; ?>
                                    <h2><?php the_field("install_app_text"); ?></h2>
                                    <div class="prayer-section-1-app">
                                        <?php the_field("content"); ?>
                                    </div>
                                    <div class="prayer-section-1-right-image">
                                        <div class="prayer-section-1-right-image1">
                                            <a target="_blank" href="<?php the_field("app_store_image_url"); ?>">
                                                <?php $alt_text = get_field('app_store_image');
                                                if (!empty($alt_text)) : ?>
                                                    <img src="<?php echo esc_url($alt_text['url']); ?>" title="<?php echo esc_attr($alt_text['title']); ?>" alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                                                <?php endif; ?>
                                            </a>
                                        </div>
                                        <div class="prayer-section-1-right-image2">
                                            <a target="_blank" href="<?php the_field("google_image_url"); ?>">
                                                <?php $alt_text = get_field('google_image');
                                                if (!empty($alt_text)) : ?>
                                                    <img src="<?php echo esc_url($alt_text['url']); ?>" title="<?php echo esc_attr($alt_text['title']); ?>" alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                                                <?php endif; ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            <?php }
            if ($fea == "Hide") { ?> <?php } ?>


            <section id="prayers">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 prayers-title">
                            <?php
                            if (!empty(get_field('section_2_title'))) : ?>
                                <h2><?php the_field("section_2_title"); ?></h2>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="row prayers-repeater">
                        <?php if (have_rows('section_2_repeater')) : ?>
                            <?php while (have_rows('section_2_repeater')) : the_row(); ?>
                                <div class="col-md-4 prayers-repeater-section">
                                    <div class="prayers-repeater-description">
                                        <?php $alt_text = get_sub_field('section_2_repeater_image');
                                        if (!empty($alt_text)) : ?>
                                            <img src="<?php echo esc_url($alt_text['url']); ?>" title="<?php echo esc_attr($alt_text['title']); ?>" alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                                        <?php endif; ?>
                                        <div class="prayers-repeater-content">
                                            <div class="prayers-repeater-format">
                                                <?php the_sub_field("section_2_repeater_format"); ?>
                                            </div>
                                            <h3><?php the_sub_field("section_2_repeater_title"); ?></h3>
                                            <?php
                                            $link = get_sub_field('section_2_repeater_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                                                <div class="buttons">
                                                    <a target="_blank" href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                                        <?php echo esc_html($link_title); ?><span>></span>
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php endif; ?>

                    </div>
                </div>
            </section>


        </div>




<?php endwhile;
endif; ?>
<?php get_footer() ?>