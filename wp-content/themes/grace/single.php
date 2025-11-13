<?php get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


<?php $fea = get_field("section_1_option_button");
        if ($fea == "Show") { ?>
<section id="senitta-conyers">
    <div class="container">
        <div class="row senitta-conyers-content">
            <div class="col-md-3 senitta-conyers-left">
                <?php $alt_text = get_field('children_minister_image');
                            if (!empty($alt_text)) : ?>
                <img src="<?php echo esc_url($alt_text['url']); ?>" title="<?php echo esc_attr($alt_text['title']); ?>"
                    alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                <?php endif; ?>
            </div>
            <div class="col-md-9 senitta-conyers-right">
                <h2><?php the_field("children_minister_title"); ?></h2>
                <div class="senitta-conyers-text">
                    <?php the_field("children_minister_text"); ?>
                </div>
                <?php the_field("children_minister_content"); ?>
            </div>
        </div>
    </div>
</section>
<?php }
        if ($fea == "Hide") { ?> <?php } ?>

<section id="ministries-slider">
    <div class="container-fluid">
        <div class="row ministries-slider">
            <?php if (have_rows('slider_image')) : ?>
            <?php while (have_rows('slider_image')) : the_row(); ?>
            <div class="col-md-12 px-0 ministries-slider-repeater">
                <div class="ministries-slider-description">
                    <?php $alt_text = get_sub_field('repeater_image');
                                if (!empty($alt_text)) : ?>
                    <img src="<?php echo esc_url($alt_text['url']); ?>"
                        title="<?php echo esc_attr($alt_text['title']); ?>"
                        alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php $fea = get_field("section_2_option_button");
        if ($fea == "Show") { ?>
<section id="about-children-ministry">
    <div class="container">
        <div class="row about-children-ministry-content">
            <div class="col-md-12 about-children-ministry-title">
                <h2><?php the_field("about_our_childrens_ministry_title"); ?></h2>
            </div>
            <div class="col-md-8 about-children-ministry-left">
                <?php the_field("about_our_childrens_ministry_content"); ?>
            </div>
            <div class="col-md-4 about-children-ministry-right">
                <div class="about-children-ministry-right-desc">
                    <?php $alt_text = get_field('about_our_childrens_ministry_image1');
                                if (!empty($alt_text)) : ?>
                    <img class="about-children-ministry-right-image1" src="<?php echo esc_url($alt_text['url']); ?>"
                        title="<?php echo esc_attr($alt_text['title']); ?>"
                        alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                    <?php endif; ?>

                    <?php $alt_text = get_field('about_our_childrens_ministry_image2');
                                if (!empty($alt_text)) : ?>
                    <img class="about-children-ministry-right-image2" src="<?php echo esc_url($alt_text['url']); ?>"
                        title="<?php echo esc_attr($alt_text['title']); ?>"
                        alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php }
        if ($fea == "Hide") { ?> <?php } ?>


<div class="ministries-section-4">
    <?php $cn = 0;
            if (have_rows('section_4_repeater')) : ?>
    <?php while (have_rows('section_4_repeater')) : the_row(); ?>
    <div class="<?php echo $cn % 2 == 0 ? 'cn-left' : 'cn-right ' ?>">

        <?php if ($cn % 2 === 0) { ?>
        <div class="ministries-section-4-description">
            <div class="container">
                <div class="row ministries-section-4-desc">
                    <div class="col-md-12 ministries-section-4-title">
                        <h2><?php the_sub_field("section_4_repeater_title"); ?></h2>
                    </div>
                    <div class="col-md-5 ministries-section-4-left">
                        <div class="ministries-section-4-left-description">
                            <?php the_sub_field("section_4_repeater_content"); ?>
                        </div>
                    </div>
                    <div class="col-md-7 ministries-section-4-right">
                        <?php $alt_text = get_sub_field('section_4_repeater_image');
                                            if (!empty($alt_text)) : ?>
                        <img src="<?php echo esc_url($alt_text['url']); ?>"
                            title="<?php echo esc_attr($alt_text['title']); ?>"
                            alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>

        <?php if ($cn % 2 !== 0) { ?>
        <div class="ministries-section-4-description">
            <div class="container">
                <div class="row ministries-section-4-desc">
                    <div class="col-md-12 ministries-section-4-title">
                        <h2><?php the_sub_field("section_4_repeater_title"); ?></h2>
                    </div>
                    <div class="col-md-7 ministries-section-4-right">
                        <?php $alt_text = get_sub_field('section_4_repeater_image');
                                            if (!empty($alt_text)) : ?>
                        <img src="<?php echo esc_url($alt_text['url']); ?>"
                            title="<?php echo esc_attr($alt_text['title']); ?>"
                            alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                        <?php endif; ?>
                    </div>
                    <div class="col-md-5 ministries-section-4-left">
                        <div class="ministries-section-4-left-description">
                            <?php the_sub_field("section_4_repeater_content"); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
    <?php $cn++ ?>
    <?php endwhile;  ?>
    <?php endif; ?>
</div>


<?php endwhile;
endif; ?>
<?php get_footer() ?>