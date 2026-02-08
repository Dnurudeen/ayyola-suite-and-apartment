(function ($) {
  "use strict";

  // PRE LOADER
  $(window).load(function () {
    $(".preloader").fadeOut(800);

    // Trigger animations after page load
    setTimeout(function () {
      animateOnScroll();
    }, 100);
  });

  // MENU - Enhanced with scroll effect
  $(".navbar-collapse a").on("click", function () {
    $(".navbar-collapse").collapse("hide");
  });

  $(window).scroll(function () {
    var scrollTop = $(window).scrollTop();

    if (scrollTop > 50) {
      $(".navbar-fixed-top").addClass("top-nav-collapse scrolled");
    } else {
      $(".navbar-fixed-top").removeClass("top-nav-collapse scrolled");
    }

    // Trigger scroll animations
    animateOnScroll();
  });

  // HOME SLIDER & COURSES & CLIENTS
  $(".home-slider").owlCarousel({
    animateOut: "fadeOut",
    animateIn: "fadeIn",
    items: 1,
    loop: true,
    dots: true,
    dotsClass: "owl-dots modern-dots",
    autoplayHoverPause: true,
    autoplay: true,
    autoplayTimeout: 6000,
    smartSpeed: 1200,
  });

  $(".owl-courses").owlCarousel({
    animateOut: "fadeOut",
    loop: true,
    autoplayHoverPause: false,
    autoplay: false,
    dots: false,
    nav: true,
    navText: [
      '<i class="fa fa-angle-left"></i>',
      '<i class="fa fa-angle-right"></i>',
    ],
    responsiveClass: true,
    responsive: {
      0: {
        items: 1,
      },
      1000: {
        items: 3,
      },
    },
  });

  $(".owl-client").owlCarousel({
    animateOut: "fadeOut",
    loop: true,
    autoplayHoverPause: true,
    autoplay: true,
    autoplayTimeout: 4000,
    smartSpeed: 800,
    margin: 20,
    responsiveClass: true,
    responsive: {
      0: {
        items: 1,
      },
      768: {
        items: 2,
      },
      1000: {
        items: 3,
      },
    },
  });

  // SCROLL ANIMATIONS - Intersection Observer Style
  function animateOnScroll() {
    var windowHeight = $(window).height();
    var windowTop = $(window).scrollTop();
    var windowBottom = windowTop + windowHeight;

    $(".fade-in, .fade-in-left, .fade-in-right, .scale-in").each(function () {
      var elementTop = $(this).offset().top;
      var elementHeight = $(this).outerHeight();
      var elementBottom = elementTop + elementHeight;

      // Check if element is in viewport
      if (elementTop < windowBottom - 100 && elementBottom > windowTop) {
        $(this).addClass("visible");
      }
    });
  }

  // Initial animation check
  $(document).ready(function () {
    animateOnScroll();

    // Add animation classes to elements
    addAnimationClasses();
  });

  // Add animation classes to elements
  function addAnimationClasses() {
    // Section titles
    $(".section-title").addClass("fade-in");

    // Apartment cards with stagger
    $(".courses-thumb").each(function (index) {
      $(this).addClass("fade-in stagger-" + ((index % 4) + 1));
    });

    // Gallery images with stagger
    $("#gallery .col-lg-4, #gallery .col-md-6").each(function (index) {
      $(this).addClass("scale-in stagger-" + ((index % 6) + 1));
    });

    // About section
    $("#aboutus .col-md-6:first-child").addClass("fade-in-left");
    $("#aboutus .col-md-6:last-child").addClass("fade-in-right");

    // Contact section
    $("#contact .col-md-6:first-child").addClass("fade-in-left");
    $("#contact .col-md-6:last-child").addClass("fade-in-right");

    // Footer columns
    $("footer .col-md-4").each(function (index) {
      $(this).addClass("fade-in stagger-" + (index + 1));
    });
  }

  // SMOOTHSCROLL - Enhanced
  $(function () {
    $('.custom-navbar a[href*="#"], #home a[href*="#"]').on(
      "click",
      function (event) {
        var target = $(this.hash);
        if (target.length) {
          event.preventDefault();
          $("html, body")
            .stop()
            .animate(
              {
                scrollTop: target.offset().top - 70,
              },
              1000,
              "easeInOutCubic",
            );
        }
      },
    );
  });

  // Custom easing function
  $.easing.easeInOutCubic = function (x, t, b, c, d) {
    if ((t /= d / 2) < 1) return (c / 2) * t * t * t + b;
    return (c / 2) * ((t -= 2) * t * t + 2) + b;
  };

  // COUNTER ANIMATION (for future stats section)
  function animateCounter(element, target, duration) {
    var start = 0;
    var increment = target / (duration / 16);

    var timer = setInterval(function () {
      start += increment;
      if (start >= target) {
        element.text(Math.floor(target));
        clearInterval(timer);
      } else {
        element.text(Math.floor(start));
      }
    }, 16);
  }

  // IMAGE LAZY LOADING
  $(document).ready(function () {
    $("img[data-src]").each(function () {
      var img = $(this);
      var src = img.data("src");

      var observer = new IntersectionObserver(
        function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              img.attr("src", src).css("opacity", 1);
              observer.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.1 },
      );

      observer.observe(this);
    });
  });

  // HOVER EFFECTS FOR CARDS
  $(".courses-thumb, .team-thumb").hover(
    function () {
      $(this).find("img").css("transform", "scale(1.1)");
    },
    function () {
      $(this).find("img").css("transform", "scale(1)");
    },
  );

  // FORM VALIDATION FEEDBACK
  $("form input, form textarea")
    .on("focus", function () {
      $(this).parent().addClass("focused");
    })
    .on("blur", function () {
      if (!$(this).val()) {
        $(this).parent().removeClass("focused");
      }
    });

  // MOBILE MENU ANIMATION
  $(".navbar-toggle").on("click", function () {
    $(this).toggleClass("active");
  });

  // BACK TO TOP BUTTON (can be added)
  $(window).scroll(function () {
    if ($(this).scrollTop() > 500) {
      $(".back-to-top").fadeIn();
    } else {
      $(".back-to-top").fadeOut();
    }
  });

  $(".back-to-top").on("click", function (e) {
    e.preventDefault();
    $("html, body").animate({ scrollTop: 0 }, 800, "easeInOutCubic");
  });

  // GALLERY LIGHTBOX
  $(document).ready(function () {
    // Create lightbox HTML structure
    var lightboxHTML =
      '<div class="lightbox-overlay">' +
      '<div class="lightbox-content">' +
      '<button class="lightbox-close"><i class="fa fa-times"></i></button>' +
      '<button class="lightbox-nav lightbox-prev"><i class="fa fa-chevron-left"></i></button>' +
      '<button class="lightbox-nav lightbox-next"><i class="fa fa-chevron-right"></i></button>' +
      '<img src="" alt="Gallery Image">' +
      "</div>" +
      "</div>";

    $("body").append(lightboxHTML);

    var $lightbox = $(".lightbox-overlay");
    var $lightboxImg = $lightbox.find("img");
    var galleryImages = [];
    var currentIndex = 0;

    // Collect all gallery images
    $("#gallery .gallery-item img").each(function (index) {
      galleryImages.push($(this).attr("src"));
    });

    // Open lightbox on gallery item click
    $("#gallery .gallery-item").on("click", function () {
      var imgSrc = $(this).find("img").attr("src");
      currentIndex = galleryImages.indexOf(imgSrc);
      $lightboxImg.attr("src", imgSrc);
      $lightbox.addClass("active");
      $("body").css("overflow", "hidden");
    });

    // Close lightbox
    $(".lightbox-close, .lightbox-overlay").on("click", function (e) {
      if (e.target === this || $(e.target).closest(".lightbox-close").length) {
        $lightbox.removeClass("active");
        $("body").css("overflow", "");
      }
    });

    // Prevent closing when clicking on image
    $(".lightbox-content").on("click", function (e) {
      e.stopPropagation();
    });

    // Navigate to previous image
    $(".lightbox-prev").on("click", function (e) {
      e.stopPropagation();
      currentIndex =
        currentIndex === 0 ? galleryImages.length - 1 : currentIndex - 1;
      $lightboxImg.attr("src", galleryImages[currentIndex]);
    });

    // Navigate to next image
    $(".lightbox-next").on("click", function (e) {
      e.stopPropagation();
      currentIndex =
        currentIndex === galleryImages.length - 1 ? 0 : currentIndex + 1;
      $lightboxImg.attr("src", galleryImages[currentIndex]);
    });

    // Keyboard navigation
    $(document).on("keydown", function (e) {
      if (!$lightbox.hasClass("active")) return;

      if (e.key === "Escape") {
        $lightbox.removeClass("active");
        $("body").css("overflow", "");
      } else if (e.key === "ArrowLeft") {
        $(".lightbox-prev").click();
      } else if (e.key === "ArrowRight") {
        $(".lightbox-next").click();
      }
    });
  });
})(jQuery);
