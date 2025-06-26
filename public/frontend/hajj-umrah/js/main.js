(function ($) {
    "use strict";

    $(window).on('load', function(){
        //===== Prealoder
        $("#preloader").delay(400).fadeOut();

    });

    $(document).ready(function () {
       //05. sticky header
        function sticky_header(){
            var wind = $(window);
            var sticky = $('header');
            function checkSticky() {
                var scroll = wind.scrollTop();
                if (scroll < 100) {
                    sticky.removeClass('sticky');
                } else {
                    sticky.addClass('sticky');
                }
            }
            checkSticky();
            wind.on('scroll', checkSticky);
        }
        sticky_header();
        //===== Back to top

        // Show or hide the sticky footer button
        $(window).on('scroll', function () {
            if ($(this).scrollTop() > 600) {
                $('.back-to-top').fadeIn(200)
            } else {
                $('.back-to-top').fadeOut(200)
            }
        });

        // quantity minus plus
        $(document).ready(function() {
            const minus = $('.quantity__minus');
            const plus = $('.quantity__plus');
            const input = $('.quantity__input');
            minus.click(function(e) {
              e.preventDefault();
              var value = input.val();
              if (value > 1) {
                value--;
              }
              input.val(value);
            });
            
            plus.click(function(e) {
              e.preventDefault();
              var value = input.val();
              value++;
              input.val(value);
            })
          });
        $(document).ready(function() {
            const minus = $('.quantity__minus_1');
            const plus = $('.quantity__plus_1');
            const input = $('.quantity__input_1');
            minus.click(function(e) {
              e.preventDefault();
              var value = input.val();
              if (value > 1) {
                value--;
              }
              input.val(value);
            });
            
            plus.click(function(e) {
              e.preventDefault();
              var value = input.val();
              value++;
              input.val(value);
            })
          });
        $(document).ready(function() {
            const minus = $('.quantity__minus_2');
            const plus = $('.quantity__plus_2');
            const input = $('.quantity__input_2');
            minus.click(function(e) {
              e.preventDefault();
              var value = input.val();
              if (value > 1) {
                value--;
              }
              input.val(value);
            });
            
            plus.click(function(e) {
              e.preventDefault();
              var value = input.val();
              value++;
              input.val(value);
            })
          });

        //Animate the scroll to yop
        $('.back-to-top').on('click', function (event) {
            event.preventDefault();

            $('html, body').animate({
                scrollTop: 0,
            }, 900);
        });
        // Hamburger-menu
        $('.hamburger-menu').on('click', function () {
            $('.hamburger-menu .line-top, .menu_wrapp').toggleClass('current');
            $('.hamburger-menu .line-center').toggleClass('current');
            $('.hamburger-menu .line-bottom').toggleClass('current');
        }); 
        
        $(document).ready(function () {
          $(".select2").select2();
        });

        $('.owl-carousel.slider3').owlCarousel({
            loop: true,
            margin: 0,
            items: 1,
            autoplay: true,
            autoplayTimeout: 5000,
            autoplayHoverPause: true,
            dots: false,
            nav: false,
            animateOut: 'fadeOut',
            animateIn: 'fadeIn',
            smartSpeed:1500,
        });
        $('.owl-carousel.slider2').owlCarousel({
          loop: true,
          items: 4,
          margin: 20,
          autoplay: true,
          autoplayTimeout: 3000,
          autoplayHoverPause: true,
          dots: false,
          nav: true,
           navText: [
                  '<i class="far fa-angle-left"></i>', 
                  '<i class="far fa-angle-right"></i>'
              ],
          responsive:{
              0:{
                  items: 1,
              },
              576:{
                  items: 2,
              },
              992:{
                  items: 4,
              },
              1200:{
                  items: 4,
              },
          }
      });
      $('.owl-carousel.slider1').owlCarousel({
        loop: true,
        items: 3,
        margin: 30,
        autoplay: false,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
        dots: false,
        nav: true,
         navText: [
                '<i class="far fa-angle-left"></i>', 
                '<i class="far fa-angle-right"></i>'
            ],
        responsive:{
            0:{
                items: 1,
            },
            576:{
                items: 2,
            },
            992:{
                items: 3,
            },
            1200:{
                items: 3,
            },
        }
    });
        //11. Video Popup Initialize
        function videoPopupInit() {
            $('#play-video').magnificPopup({
                type: 'iframe',
                iframe: {
                    patterns: {
                        youtube: {
                          index: 'youtube.com/', 

                          id: 'v=',
                          src: 'https://www.youtube.com/embed/%id%?autoplay=1'
                        },
                    },

                  srcAction: 'iframe_src',
                }
            });
        }
        videoPopupInit();
    });
    

})(jQuery);

// booking step form js
$(document).ready(function(){
    var current_fs, next_fs, previous_fs; //fieldsets
    var opacity;
    var current = 1;
    var steps = $("fieldset").length;
    var isFilled = true;
    
    setProgressBar(current);
    
    $(".next").click(function(){
        current_fs = $(this).parent();
        next_fs = $(this).parent().next();

        $('.valid_input').each(function(){
            if($(this).val() == ''){
                isFilled = false;
                return false;
            }
        });
        if(!isFilled){
            alert('Please fill all required fields');
            return;
        }

        //Add Class Active
        $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
        
        //show the next fieldset
        next_fs.show();
        //hide the current fieldset with style
        current_fs.animate({opacity: 0}, {
            step: function(now) {
            // for making fielset appear animation
                opacity = 1 - now;
                
                current_fs.css({
                    'display': 'none',
                    'position': 'relative'
                });
                next_fs.css({'opacity': opacity});
            },
            duration: 500
        });
        setProgressBar(++current);
    });
    
    $(".previous").click(function(){
    
        current_fs = $(this).parent();
        previous_fs = $(this).parent().prev();
        
        //Remove class active
        $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");
        
        //show the previous fieldset
        previous_fs.show();
        
        //hide the current fieldset with style
        current_fs.animate({opacity: 0}, {
            step: function(now) {
            // for making fielset appear animation
                opacity = 1 - now;
                current_fs.css({
                    'display': 'none',
                    'position': 'relative'
                });
                previous_fs.css({'opacity': opacity});
            },
            duration: 500
        });
        setProgressBar(--current);
    });
    
    function setProgressBar(curStep){
        var percent = parseFloat(100 / steps) * curStep;
        percent = percent.toFixed();
        $(".progress-bar")
        .css("width",percent+"%")
    }
    
    // $(".submit").click(function(){
    //     return false;
    // })
  
});