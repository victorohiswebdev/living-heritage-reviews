// Self-executing function to avoid global scope conflicts
(function ($) {
  "use strict";

  $(document).ready(function () {
    const carousel = $("#lhr-carousel");
    if (carousel.length === 0) {
      return; // Don't run if the carousel isn't on the page
    }

    const slides = carousel.find(".lhr-slides");
    const slideCount = slides.find(".lhr-slide").length;
    const prevBtn = $("#lhr-prev-btn");
    const nextBtn = $("#lhr-next-btn");

    let currentIndex = 0;

    function goToSlide(index) {
      if (index < 0) {
        index = slideCount - 1;
      } else if (index >= slideCount) {
        index = 0;
      }

      slides.css("transform", `translateX(-${index * 100}%)`);
      currentIndex = index;
    }

    prevBtn.on("click", function () {
      goToSlide(currentIndex - 1);
    });

    nextBtn.on("click", function () {
      goToSlide(currentIndex + 1);
    });

    // Auto-play functionality
    let autoPlayInterval = setInterval(function () {
      goToSlide(currentIndex + 1);
    }, 7000); // Change slide every 7 seconds

    // Pause auto-play on hover
    carousel.on("mouseenter", () => clearInterval(autoPlayInterval));
    carousel.on("mouseleave", () => {
      autoPlayInterval = setInterval(function () {
        goToSlide(currentIndex + 1);
      }, 7000);
    });
  });
})(jQuery);
