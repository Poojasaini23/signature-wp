<?php /* Template Name: About Us */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div id="main" class="clearfix">
    <div class="area03 clearfix">
    <?php
        if (have_rows('content_section')) :
            while (have_rows('content_section')) : the_row(); ?>
            <?php if (get_row_layout() == 'title_with_content') : ?>
        
                <div class="container-fluid cc04">
                    <div class="row">
                        <div class="col col-sm-12">
                            <div class="cctxt">
                                <?php if (!empty(get_sub_field('title_with_content_section_title'))) : ?>
                                   <h1><?php the_sub_field("title_with_content_section_title");?></h1>
                                <?php endif; ?>
                                
                                <?php if (!empty(get_sub_field('title_with_content_section_content'))) : ?>
                                   <?php the_sub_field("title_with_content_section_content");?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
        
        
            <?php elseif (get_row_layout() == 'left_image_with_content') : ?> 
        
            <?php if (have_rows('left_image_with_content_repeater')) : ?>
            <?php while (have_rows('left_image_with_content_repeater')) : the_row(); ?>
            <div class="cc05 cc05a clearfix">
                <div class="img">
                    <div class="pad">
                        <div class="scaleme animated fadeInLeft delay-2s">
                            <?php $alt_text = get_sub_field('left_image_with_content_repeater_image');
                                if (!empty($alt_text)) : ?>
                                <img src="<?php echo esc_url($alt_text['url']); ?>" title="<?php echo esc_attr($alt_text['title']); ?>" alt="<?php echo esc_attr($alt_text['caption']); ?>" width="720" height="500" border="0" />
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="txt tblc1">
                    <div class="pad tblc2">
                        <div>
                            <?php if (!empty(get_sub_field('left_image_with_content_repeater_title'))) : ?>
                                <h2><?php the_sub_field("left_image_with_content_repeater_title");?></h2>
                            <?php endif; ?>
                            
                            <?php if (!empty(get_sub_field('left_image_with_content_repeater_content'))) : ?>
                                <?php the_sub_field("left_image_with_content_repeater_content");?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
            <?php endif; ?>
                
                
            <?php elseif (get_row_layout() == 'button_section') : ?>            
            
            <div class="sc03 sc03a button-repeater">
                <?php if (have_rows('button_repeater')) : ?>
                    <ul>
                        <?php 
                        $count = 0;
                        while (have_rows('button_repeater')) : the_row(); 
                            $option = get_sub_field('button_repeater_choose_option');
                            
                            if ($count % 4 === 0 && $count > 0) {
                                // Close previous row and start a new row
                                echo '</ul><p>&nbsp;</p><ul>';
                            }
                        ?>
                            <li>
                                <?php if ($option == "URL") { ?>
                                    <a href="<?php the_sub_field('button_repeater_url'); ?>" target="_blank">
                                        <?php the_sub_field('button_repeater_text'); ?>
                                    </a>
                                <?php } elseif ($option == "PDF") { ?>
                                    <a href="<?php the_sub_field('button_repeater_pdf'); ?>" target="_blank">
                                        <?php the_sub_field('button_repeater_text'); ?>
                                    </a>
                                <?php } ?>
                            </li>
                        <?php 
                            $count++;
                        endwhile; 
                        ?>
                    </ul>
                <?php endif; ?>
            </div>

            
            
            <?php elseif (get_row_layout() == 'content_with_right_image') : ?>
            
            <div id="main" class="clearfix">
                <div class="area03 clearfix">
                    <?php if (have_rows('content_with_right_image_repeater')) : ?>
                    <?php while (have_rows('content_with_right_image_repeater')) : the_row(); ?>
                    <div class="cc05 cc05b clearfix">
                        <div class="img">
                            <div class="pad">
                                <div class="scaleme animated fadeInRight delay-2s">
                                    <?php $alt_text = get_sub_field('content_with_right_image_repeater_image');
                                    if (!empty($alt_text)) : ?>
                                        <img  width="720" height="500" border="0" src="<?php echo esc_url($alt_text['url']); ?>" title="<?php echo esc_attr($alt_text['title']); ?>" alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="txt tblc1">
                            <div class="pad tblc2">
                                <div class="text-right">
                                    
                                    <?php if (!empty(get_sub_field('content_with_right_image_repeater_title'))) : ?>
                                        <h2><?php the_sub_field("content_with_right_image_repeater_title");?></h2>
                                    <?php endif; ?>
                            
                                    <?php if (!empty(get_sub_field('content_with_right_image_repeater_content'))) : ?>
                                        <?php the_sub_field("content_with_right_image_repeater_content");?>
                                    <?php endif; ?>
                            
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            
        
            <?php endif;
                    endwhile;
                else :
                endif;
            ?>
    </div>
</div>



<?php endwhile;
endif; ?>
<?php get_footer() ?>