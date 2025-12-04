<?php
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <div class="proud-partners">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <?php the_content(); ?>
                    </div>
                </div>
            </div>
        </div>

<?php endwhile;
endif; ?>
<?php get_footer() ?>