$(document).ready(function(){
    $('.customer-logos').slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 1500,
        arrows: true,
        dots: false,
        pauseOnHover: true,
        responsive: [{
            breakpoint: 1025,
            settings: {
                slidesToShow: 3
            }
        }, {
			breakpoint: 768,
            settings: {
                slidesToShow: 1
            }
        }, {
            breakpoint: 414,
            settings: {
                slidesToShow: 1
            }
        }]
    });
});
$(document).ready(function(){
    $('.testimonial-lists').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 1500,
        arrows: false,
        dots: true,
        pauseOnHover: true,
        responsive: [{
            breakpoint: 768,
            settings: {
                slidesToShow: 1
            }
        }, {
            breakpoint: 414,
            settings: {
                slidesToShow: 1
            }
        }]
    });
});