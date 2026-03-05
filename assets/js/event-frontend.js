(function($) {
    'use strict';

    $(document).ready(function() {
        initCarousels();
    });

    function initCarousels() {
        $('.lhe-carousel').each(function() {
            var $carousel = $(this);
            var $slides = $carousel.find('.lhe-slides');
            var $slideItems = $carousel.find('.lhe-slide');
            var totalSlides = $slideItems.length;
            var currentIndex = 0;
            var slidesToScroll = getSlidesToScroll();

            // Handle window resize
            $(window).on('resize', function() {
                slidesToScroll = getSlidesToScroll();
                updateCarousel();
            });

            function getSlidesToScroll() {
                if (window.innerWidth >= 1024) return 3;
                if (window.innerWidth >= 768) return 2;
                return 1;
            }

            function updateCarousel() {
                var offset = -(currentIndex * (100 / slidesToScroll));
                $slides.css('transform', 'translateX(' + offset + '%)');
            }

            $carousel.find('.next').on('click', function() {
                if (currentIndex < totalSlides - slidesToScroll) {
                    currentIndex++;
                } else {
                    currentIndex = 0; // Loop back
                }
                updateCarousel();
            });

            $carousel.find('.prev').on('click', function() {
                if (currentIndex > 0) {
                    currentIndex--;
                } else {
                    currentIndex = totalSlides - slidesToScroll;
                }
                updateCarousel();
            });

            // Autoplay
            var interval = setInterval(function() {
                $carousel.find('.next').trigger('click');
            }, 5000);

            $carousel.hover(
                function() { clearInterval(interval); },
                function() {
                    interval = setInterval(function() {
                        $carousel.find('.next').trigger('click');
                    }, 5000);
                }
            );
        });
    }

})(jQuery);
