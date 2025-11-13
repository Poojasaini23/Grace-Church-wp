<?php /* Template Name: Sermons */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <div class="sermons-page">
            <section>
                <div class="container">
                    <div class="row mission-section sermons-section">
                        <div class="col-md-10 mx-auto">
                            <h1><?php the_title(); ?></h1>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="container">
                    <div class="row mission-section sermons-section">
                        <div class="col-md-10 mx-auto">
                            <?php the_content(); ?>
                        </div>
                    </div>
                </div>
            </section>
            <section>
                <div class="container">
                    <div class="row sermons_repeater">
                        <?php if (have_rows('sermons_repeater')) : ?>
                            <?php while (have_rows('sermons_repeater')) : the_row(); ?>
                                <div class="col-md-10 mx-auto sermons_repeater-content">
                                    <div class="sermons_repeater-description">
                                        <div class="email-cards why-grace-image">
                                            <!-- <img src="<?php // the_sub_field("sermons_repeater_image"); 
                                                            ?>" alt=""> -->
                                            <?php $option = get_sub_field('sermons_repeater_choose_option'); ?>
                                            <?php if ($option == "URL") { ?>
                                                <a data-fancybox="" href="<?php the_sub_field("sermons_repeater_video_url"); ?>"><img src="<?php the_sub_field("sermons_repeater_image"); ?>" alt=""></a>
                                                <div class="email-card-paly">
                                                    <a data-fancybox="" href="<?php the_sub_field("sermons_repeater_video_url"); ?>" class="glightbox play-btn"></a>
                                                </div>
                                            <?php } ?>
                                            <?php if ($option == "MP4") { ?>
                                                <a data-fancybox="" href="<?php the_sub_field("sermons_repeater_video_mp4"); ?>"><img src="<?php the_sub_field("sermons_repeater_image"); ?>" alt=""></a>
                                                <div class="email-card-paly">
                                                    <a data-fancybox="" href="<?php the_sub_field("sermons_repeater_video_mp4"); ?>" class="glightbox play-btn"></a>
                                                </div>
                                            <?php } ?>
                                        </div>
                                        <div class="prayers-repeater-content">
                                            <div class="prayers-repeater-format">
                                                <?php the_sub_field("sermons_repeater_title"); ?>
                                            </div>
                                            <h3><?php the_sub_field("sermons_repeater_name"); ?></h3>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile;  ?>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </div>

<?php endwhile;
endif; ?>
<?php get_footer() ?>