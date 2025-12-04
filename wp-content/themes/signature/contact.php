<?php /* Template Name: Contact Us */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


<div id="main" class="clearfix">
    <div class="area03 clearfix">
        <div class="container-fluid cc04">
            <div class="row">
                <div class="col col-sm-12">
                    <div class="cctxt">
                        <h1><?php the_field("contact_us_title");?></h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="cc05 cc05b clearfix">
            <div class="img">
                <div class="pad">
                    <div class="scaleme animated fadeInRight delay-2s">
                            <?php $alt_text = get_field('contact_us_right_image');
                                if (!empty($alt_text)) : ?>
                                <img src="<?php echo esc_url($alt_text['url']); ?>" title="<?php echo esc_attr($alt_text['title']); ?>" alt="<?php echo esc_attr($alt_text['caption']); ?>" width="720" height="500" border="0" />
                            <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="txt tblc1">
                <div class="pad tblc2">
                    <div class="text-right">
                        <h3><?php the_field("contact_us_left_title");?></h3>
                        <?php the_field("contact_us_left_content");?>
                        <ol>
                            <li>
                                <?php $link = get_field('contact_us_left_button');
                                    if ($link) :
                                        $link_url = $link['url'];
                                        $link_title = $link['title'];
                                        $link_target = $link['target'] ? $link['target'] : '_self';
                                    ?>
                                    <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                        <?php echo esc_html($link_title); ?>
                                    </a>
                                <?php endif; ?>  
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php endwhile;
endif; ?>
<?php get_footer() ?>