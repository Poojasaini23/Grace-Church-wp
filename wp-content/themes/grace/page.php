<?php
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <section>
            <div class="container">
                <div class="row default-page">
                    <div class="col-lg-8 mx-auto default-page-content">
                        <h1><?php the_title(); ?></h1>
                        <?php the_content(); ?>
                    </div>
                </div>
            </div>
        </section>


<?php endwhile;
endif; ?>
<?php get_footer() ?>