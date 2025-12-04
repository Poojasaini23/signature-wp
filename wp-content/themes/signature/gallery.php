<?php /* Template Name: Gallery */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="container-fluid cc04">
    <div class="row">
        <div class="col col-sm-12">
            <div class="cctxt">
                <h1><?php the_field("gallery_title");?></h1>
            </div>
        </div>
    </div>
</div>



<div class="slider-container photoGallery">
    <div class="galler-for-slider">
        <div class="slider-for">
            <?php if (have_rows('gallery_repeater')) : ?>
            <?php while (have_rows('gallery_repeater')) : the_row(); ?>
                <?php $alt_text = get_sub_field('gallery_repeater_image');
                if (!empty($alt_text)) : ?>
                    <img src="<?php echo esc_url($alt_text['url']); ?>" title="<?php echo esc_attr($alt_text['title']); ?>" alt="<?php echo esc_attr($alt_text['caption']); ?>" width="720" height="500" border="0" />
                 <?php endif; ?>
            <?php endwhile; ?>
            <?php endif; ?>
        </div>
        <div class="slider-nav-arrows">
            <span class="prev">&#10094;</span>
            <span class="next">&#10095;</span>
        </div>
    </div>
    <div class="slider-nav">
        <?php if (have_rows('gallery_repeater')) : ?>
        <?php while (have_rows('gallery_repeater')) : the_row(); ?>
            <?php $alt_text = get_sub_field('gallery_repeater_image');
            if (!empty($alt_text)) : ?>
                <img src="<?php echo esc_url($alt_text['url']); ?>" title="<?php echo esc_attr($alt_text['title']); ?>" alt="<?php echo esc_attr($alt_text['caption']); ?>" width="720" height="500" border="0" />
             <?php endif; ?>
        <?php endwhile; ?>
        <?php endif; ?>
    </div>
</div>




<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Include Slick Slider -->
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.css"/>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.min.js"></script>

<script>
// jQuery(document).ready(function () {
    
//     jQuery('.slider-nav img:first').addClass('active');
//     jQuery('.slider-for img:first').addClass('active').fadeIn(); 

//     jQuery('.slider-nav img').on('click', function () {
//         const index = jQuery(this).index();

//       jQuery('.slider-for img.active').fadeOut(300, function() {
//           jQuery(this).removeClass('active'); 
//           jQuery('.slider-for img').eq(index).addClass('active').fadeIn(300);
//         });

//         jQuery('.slider-nav img').removeClass('active');
//         jQuery(this).addClass('active');
//     });
    
    
//     let currentIndex = 0;
//     const totalImages = jQuery('.slider-nav img').length;

//     function autoplay() {
//         currentIndex++;
//         if (currentIndex >= totalImages) {
//             currentIndex = 0;
//         }

//         jQuery('.slider-nav img').eq(currentIndex).trigger('click');
//     }

//     setInterval(autoplay, 5000);
    
    
//     jQuery('.slider-nav-arrows .next').on('click', function () {
//         currentIndex++;
//         if (currentIndex >= totalImages) {
//             currentIndex = 0;
//         }
//         jQuery('.slider-nav img').eq(currentIndex).trigger('click');
//     });

//     jQuery('.slider-nav-arrows .prev').on('click', function () {
//         currentIndex--;
//         if (currentIndex < 0) {
//             currentIndex = totalImages - 1;
//         }
//         jQuery('.slider-nav img').eq(currentIndex).trigger('click');
//     });
    
    
// });
</script>


<script>
jQuery(document).ready(function () {
    let currentIndex = 0;
    const totalImages = jQuery('.slider-nav img').length;
    let autoplayInterval;

    jQuery('.slider-nav img:first').addClass('active');
    jQuery('.slider-for img:first').addClass('active').fadeIn();

    jQuery('.slider-nav img').on('click', function () {
        const index = jQuery(this).index();

        jQuery('.slider-for img.active').fadeOut(300, function() {
            jQuery(this).removeClass('active');
            jQuery('.slider-for img').eq(index).addClass('active').fadeIn(300);
        });

        jQuery('.slider-nav img').removeClass('active');
        jQuery(this).addClass('active');
        resetAutoplay();
    });

    function startAutoplay() {
        autoplayInterval = setInterval(function () {
            currentIndex++;
            if (currentIndex >= totalImages) {
                currentIndex = 0;
            }

            jQuery('.slider-nav img').eq(currentIndex).trigger('click');
        }, 5000);
    }

    function resetAutoplay() {
        clearInterval(autoplayInterval);
        startAutoplay(); 
    }

    startAutoplay();

    jQuery('.slider-nav-arrows .next').on('click', function () {
        currentIndex++;
        if (currentIndex >= totalImages) {
            currentIndex = 0;
        }
        jQuery('.slider-nav img').eq(currentIndex).trigger('click');
        resetAutoplay();
    });

    jQuery('.slider-nav-arrows .prev').on('click', function () {
        currentIndex--;
        if (currentIndex < 0) {
            currentIndex = totalImages - 1;
        }
        jQuery('.slider-nav img').eq(currentIndex).trigger('click');
        resetAutoplay();
    });
});
</script>


<?php endwhile;
endif; ?>
<?php get_footer() ?>