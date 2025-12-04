jQuery(document).ready(function () {

    if (jQuery("#back-to-top").length) {
        var scrollTrigger = 100, // px
            backToTop = function () {
                var scrollTop = jQuery(window).scrollTop();
                if (scrollTop > scrollTrigger) {
                    jQuery("#back-to-top").addClass("show");
                } else {
                    jQuery("#back-to-top").removeClass("show");
                }
            };
        backToTop();
        jQuery(window).on("scroll", function () {
            backToTop();
        });
        jQuery("#back-to-top").on("click", function (e) {
            e.preventDefault();
            jQuery("html,body").animate({
                scrollTop: 0,
            },
                700
            );
        });
    }

    if (jQuery("header").length) {
        var scrollTrigger = 100, // px
            activeTop = function () {
                var scrollTop = jQuery(window).scrollTop();
                if (scrollTop > scrollTrigger) {
                    jQuery("header").addClass("active");
                } else {
                    jQuery("header").removeClass("active");
                }
            };
        activeTop();
        jQuery(window).on("scroll", function () {
            activeTop();
        });
    }

    
    jQuery('.header-slider').slick({
      dots: false,
      arrows: true,
      autoplay: true,
      speed: 500,
      fade: true,
      infinite: true,
      slidesToShow: 1,
      slidesToScroll: 1,
    });

    jQuery('.cycle-slideshow').slick({
      dots: false,
      arrows: false,
      autoplay: true,
      speed: 500,
      fade: true,
      infinite: true,
      slidesToShow: 1,
      slidesToScroll: 1,
    });
    

    if('ontouchstart' in document.documentElement){
        //touch device
        jQuery(function() {
            jQuery('.hm04 .callout').on('click', function(e) {
                jQuery(this).toggleClass('active');
            });
        });
    } else {
        //others
        jQuery(document).ready(function(){
            jQuery('.hm04 .callout').hover(
                function () {
                    jQuery(this).addClass('active');
                }, function () {
                    jQuery(this).removeClass('active');
                }
            );
        });
    }
    
    
    jQuery('.click-section a[href^="#"]').on("click", function (e) {
        e.preventDefault();
        var target = this.hash;
        var $target = jQuery(target);
        var offset = (jQuery(window).width() <= 991) ? $target.offset().top - 130 : $target.offset().top - 150;
        jQuery("html, body")
            .stop()
            .animate(
                {
                    scrollTop: offset,
                },
                900,
                "swing",
                function () {
                    // window.location.hash = target;
                }
            );
    });
    
});