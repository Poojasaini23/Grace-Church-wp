<?php /* Template Name: Hopes & Dreams */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <div class="hopes-dreams-page sermons-page">

            <section id="hopes-dreams-page">
                <?php if (!empty(get_field('hopes_&_dreams_title'))) : ?>
                    <div class="container">
                        <div class="row hopes-dreams-page-title">
                            <div class="col-md-12">
                                <h1><?php the_field("hopes_&_dreams_title"); ?></h1>
                            </div>
                        </div>
                    </div>
                    <hr>
                <?php endif; ?>
                <div class="container">
                    <div class="row four-core-values">
                        <div class="col-md-10">
                            <div class="four-core-values-repeater">
                                <?php if (have_rows('hopes_&_dreams_repeater')) : ?>
                                    <?php while (have_rows('hopes_&_dreams_repeater')) : the_row(); ?>
                                        <div class="four-core-values-content">
                                            <h3><?php the_sub_field("hopes_&_dreams_repeater_title"); ?></h3>
                                            <?php the_sub_field("hopes_&_dreams_repeater_content"); ?>
                                        </div>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        </div>

<?php endwhile;
endif; ?>
<?php get_footer() ?>