(function ($) {
    "use strict";
    
   

// banner-slider



$('.banner_ntech_slider').slick({
  slidesToShow: 1,
  slidesToScroll: 1,
  autoplay: true,
    arrows:true,
   prevArrow: '<button type="button" class=" btn slick_prev_text slick_01 "><i class="fas fa-chevron-left"></i></button>',
    nextArrow: '<button type="button" class=" btn  slick_next_text slick_01"><i class="fas fa-chevron-right"></i></button>',
    dots: true,
  autoplaySpeed: 3000
});



// aos
 AOS.init(
  {
     duration: 1200,
  });


   
    
})(jQuery);
