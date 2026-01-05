// Self-executing function to avoid global scope conflicts
(function ($) {
  "use strict";

  $(document).ready(function () {
    // Modal elements
    const openModalBtn = $("#lhr-open-modal-btn");
    const closeModalBtn = $("#lhr-close-modal-btn");
    const modalOverlay = $("#lhr-modal-overlay");

    // Form elements
    const reviewForm = $("#lhr-review-form");
    const formMessage = $("#lhr-form-message");
    const submitBtn = reviewForm.find('button[type="submit"]');

    // --- Modal Visibility ---
    openModalBtn.on("click", function () {
      modalOverlay.addClass("active");
    });

    closeModalBtn.on("click", function () {
      modalOverlay.removeClass("active");
    });

    // Close modal if clicking on the dark background
    modalOverlay.on("click", function (e) {
      if (e.target === this) {
        modalOverlay.removeClass("active");
      }
    });

    // --- AJAX Form Submission ---
    reviewForm.on("submit", function (e) {
      e.preventDefault(); // Stop the normal page reload

      // Clear previous messages and disable the button
      formMessage.hide().removeClass("success error");
      submitBtn.prop("disabled", true).text("Submitting...");

      // Collect form data
      const formData = {
        action: "lhr_submit_review", // This is our PHP hook
        security: lhr_ajax_obj.nonce, // The nonce we passed from PHP
        name: $("#lhr_name").val(),
        review: $("#lhr_review").val(),
        rating: $('input[name="rating"]:checked').val(),
      };

      // Send the data to the server
      $.post(lhr_ajax_obj.ajax_url, formData, function (response) {
        if (response.success) {
          // Show success message
          formMessage
            .addClass("success")
            .text("Thank you! Your review is pending approval.")
            .show();
          reviewForm.trigger("reset"); // Clear the form
          // Hide the modal after a short delay
          setTimeout(function () {
            modalOverlay.removeClass("active");
            formMessage.hide(); // Reset for next time
            submitBtn.prop("disabled", false).text("Submit Review");
          }, 3000);
        } else {
          // Show error message
          formMessage
            .addClass("error")
            .text(response.data.message || "An unknown error occurred.")
            .show();
          submitBtn.prop("disabled", false).text("Submit Review");
        }
      }).fail(function () {
        // Handle server errors
        formMessage
          .addClass("error")
          .text("A server error occurred. Please try again later.")
          .show();
        submitBtn.prop("disabled", false).text("Submit Review");
      });
    });
  });
})(jQuery);
