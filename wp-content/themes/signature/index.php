<?php /* Template Name: Home page */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


<div class="container">
                <div class="row arrow-section click-section">
                    <div class="col-md-12">
                        <div class="arrow">
                            <a href="#main">
                                <img src="<?php the_field("arrow");?>" alt="">
                            </a>
                        </div>
                    </div>
                </div>
            </div>

<div id="main" class="clearfix">
    <div class="area02 clearfix">
        <div class="container-fluid sc06 sc06a scmarg">
            <div class="row">
                <div class="col col-md-8">
                    <div class="sctxt sctxt1 text-right">
                        <?php the_field("hours_left_content");?>
                    </div>
                </div>
                <div class="col col-md-4 vcenter" style="margin-top: 15px;">
                    <div class="sctxt sctxt2">
                        <h2><?php the_field("hours_right_title");?></h2>
                        <?php the_field("hours_right_content");?>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid sc01 sc01a scmarg">
            <div class="row">
                <div class="col col-sm-12">
                    <div class="sctxt sccenter">
                        <div class="sctxt sccenter">
                            <ol>
                                <li>
                                    <h1>
                                        <?php $link = get_field('hours_button');
                                        if ($link) :
                                                    $link_url = $link['url'];
                                                    $link_title = $link['title'];
                                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                                ?>
                                            <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                                <?php echo esc_html($link_title); ?>
                                            </a>
                                        <?php endif; ?>
                                    </h1>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hm04">
            <div class="group module">
                <div class="hm04-headers">
                    <h3><?php the_field("explore_our_heading");?></h3>
                    <h2><?php the_field("explore_our_title");?></h2>
                </div>
                
                
                <?php if (have_rows('explore_our_repeater')) : $cn = 1?>
                <?php while (have_rows('explore_our_repeater')) : the_row(); ?>
                <div class="callout callout<?php echo $cn;?>">
                    <div class="txt">
                        <div class="pad">
                            <div class="title">
                                <div class="pad"><a href="javascript:;">
                                        <h3><?php the_sub_field("explore_our_repeater_title");?></h3>
                                    </a></div>
                            </div>
                            <div class="tag">
                                <ol>
                                    <?php  $option = get_sub_field('explore_our_repeater_choose_button');?>
                                        <li>
                                            <?php if ($option == "URL") { ?>
                                                <a href="<?php the_sub_field('explore_our_repeater_button_url'); ?>" target="_blank">
                                                    <?php the_sub_field('explore_our_repeater_button_text'); ?>
                                                </a>
                                            <?php } elseif ($option == "PDF") { ?>
                                                <a href="<?php the_sub_field('explore_our_repeater_button_pdf'); ?>" target="_blank">
                                                    <?php the_sub_field('explore_our_repeater_button_text'); ?>
                                                </a>
                                            <?php } ?>
                                        </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="img scaleme"><img
                            src="<?php the_sub_field("explore_our_repeater_image");?>"
                            alt="" width="700" height="700" border="0"></div>
                </div>
                <?php $cn++;  endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
        <div class=" cc03" style="background-image: url('<?php the_field("image_slider_background_image");?>');">
            <div class="container-fluid scmarg">
                <div class="row">
                    <div class="col col-sm-12">
                        <div class="cycle-slideshow" style="position: relative;">
                            <?php if (have_rows('image_slider_repeater')) : ?>
                            <?php while (have_rows('image_slider_repeater')) : the_row(); ?>
                                <div class="home-slider-image header-banner">
                                    <?php $alt_text = get_sub_field('image_slider_repeater_image');
                                        if (!empty($alt_text)) : ?>
                                        <img class="cycle-slide" src="<?php echo esc_url($alt_text['url']); ?>" title="<?php echo esc_attr($alt_text['title']); ?>" alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                                    <?php endif; ?>
                                </div>
                            <?php endwhile; ?>
                        <?php endif; ?>
                                
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php endwhile;
endif; ?>
<?php get_footer() ?>