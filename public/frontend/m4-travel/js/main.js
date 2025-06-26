(function ($) {
    "use strict";

    

    $(document).ready(function () {
        // Show or hide the sticky footer button
        $(window).on('scroll', function () {
            if ($(this).scrollTop() > 600) {
                $('.back-to-top').fadeIn(200)
            } else {
                $('.back-to-top').fadeOut(200)
            }
        });

        //Animate the scroll to yop
        $('.back-to-top').on('click', function (event) {
            event.preventDefault();

            $('html, body').animate({
                scrollTop: 0,
            }, 900);
        });
        
        $('.owl-carousel.slider2').owlCarousel({
            loop: true,
            margin: 10,
            items: 3,
            autoplay: true,
            autoplayTimeout: 5000,
            autoplayHoverPause: true,
            dots: false,
            nav: true,
            smartSpeed:3000,
               responsive:{
                0:{
                    items: 1,
                },
                576:{
                    items: 2,
                },
                992:{
                    items: 3
                },
                1200:{
                    items: 3,
                    margin: 30,
                },
            }
        });
        $('.owl-carousel.slider1').owlCarousel({
            loop: true,
            margin: 0,
            items: 1,
            autoplay: true,
            autoplayTimeout: 5000,
            autoplayHoverPause: true,
            dots: true,
            nav: false,
            smartSpeed:3000,
            navText:[
                '<i class="fal fa-long-arrow-left"></i>',
                '<i class="fal fa-long-arrow-right"></i>'],
        });
    });

})(jQuery);