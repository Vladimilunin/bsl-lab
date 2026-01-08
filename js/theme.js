(function($) {
'use strict';

  $(window).on('scroll', function () {
      if ($(window).scrollTop() > 70) {
          $('.main-navigation').addClass('header-white');
      } else {
          $('.main-navigation').removeClass('header-white');
      }
  });

  // SCROLL TO TOP
  $(window).on('scroll', function () {
    if ($(window).scrollTop() > 70) {
        $('.scroll-to-top').addClass('reveal');
    } else {
        $('.scroll-to-top').removeClass('reveal');
    }
  });

  AOS.init({
        disable: false, 
        initClassName: 'aos-init', 
        animatedClassName: 'aos-animate',
        useClassNames: false,
        debounceDelay: 50, 
        throttleDelay: 99, 
        easing: 'ease',
        once: false, 
        mirror: false, 
    });

    function showLoadingMessage() {
        var loadingText = (window.siteTranslations && window.siteTranslations.loading) || 'Loading...';
        // $('#some-element').text(loadingText); // Example usage
        console.log(loadingText);
    }

    // showLoadingMessage(); // Uncomment to use

})(jQuery);

$(document).ready(function() {
	const elem = document.querySelector('.event_box');
	const filtersElem = document.querySelector('.event_filter');
	if (elem && typeof Isotope !== 'undefined') {
		const rdn_events_list = new Isotope(elem, {
			itemSelector: '.event_outer',
			layoutMode: 'masonry'
		});
		if (filtersElem) {
			filtersElem.addEventListener('click', function(event) {
				if (!event.target.matches('a')) {
					return;
				}
				const filterValue = event.target.getAttribute('data-filter');
				rdn_events_list.arrange({
					filter: filterValue
				});
                const activeLink = filtersElem.querySelector('.is_active');
                if (activeLink) {
                    activeLink.classList.remove('is_active');
                }
				event.target.classList.add('is_active');
				event.preventDefault();
			});
		}
        // Trigger initial filter
        setTimeout(function(){
            const activeFilter = filtersElem.querySelector('.is_active');
            if(activeFilter) activeFilter.click();
        }, 500);
	}
});

// Инициализация Swiper для отзывов (если элемент существует на странице)
if (document.querySelector(".reviewSwiper") && typeof Swiper !== 'undefined') {
    var swiperReviewInstance = new Swiper(".reviewSwiper", {
        slidesPerView: 1,
        spaceBetween: 10,
        loop: true,
        autoplay: {
            delay: 3500,
            disableOnInteraction: false,
        },
        observer: true,
        observeParents: true,
        observeSlideChildren: true,
        breakpoints: {
            640: { slidesPerView: 1, spaceBetween: 20 },
            768: { slidesPerView: 1, spaceBetween: 40 },
            1024: { slidesPerView: 2, spaceBetween: 50 },
        },
    });
}

// Инициализация для .mainSwiper (баннер)
if (document.querySelector(".mainSwiper") && typeof Swiper !== 'undefined') {
    var swiperMain = new Swiper(".mainSwiper", {
        grabCursor: true,
        effect: "creative",
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        creativeEffect: {
            prev: {
                shadow: true,
                translate: [0, 0, -800],
                rotate: [180, 0, 0],
            },
            next: {
                shadow: true,
                translate: [0, 0, -800],
                rotate: [-180, 0, 0],
            },
        },
        loop: true,
    });
}

// Инициализация для .prodSwiper (Популярные товары)
if (document.querySelector(".prodSwiper") && typeof Swiper !== 'undefined') {
    var swiperProd = new Swiper(".prodSwiper", {
        slidesPerView: 1,
        spaceBetween: 10,
        loop: true,
        autoplay: {
            delay: 2800,
            disableOnInteraction: false,
        },
        breakpoints: {
            450: { slidesPerView: 1, spaceBetween: 30 },
            550: { slidesPerView: 2, spaceBetween: 20 },
            850: { slidesPerView: 2, spaceBetween: 30 },
            995: { slidesPerView: 3, spaceBetween: 25 },
        },
    });
}

// Инициализация для .testsSwiper (Тестирование нашего реометра)
if (document.querySelector(".testsSwiper") && typeof Swiper !== 'undefined') {
    var swiperTests = new Swiper(".testsSwiper", {
        loop: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        observer: true,
        observeParents: true,
        slidesPerView: 1,
        spaceBetween: 15,
        breakpoints: {
            320: {
                slidesPerView: 1,
                spaceBetween: 10,
            },
            768: {
                slidesPerView: 1,
                spaceBetween: 20,
            },
            992: {
                slidesPerView: 2,
                spaceBetween: 25,
            },
            1200: {
                slidesPerView: 2,
                spaceBetween: 30,
            }
        },
    });
}

// Инициализация Venobox (видео)
$(document).ready(function(){
    if (document.querySelector('.videobox')) {
        $('.videobox').venobox();
    }
});

// Инициализация Swiper для .manufactureSwiper (страница О компании)
if (document.querySelector(".manufactureSwiper") && typeof Swiper !== 'undefined') {
    var swiperManufacture = new Swiper(".manufactureSwiper", {
        slidesPerView: 1,
        spaceBetween: 10,
        loop: true,
        autoplay: { delay: 2700, disableOnInteraction: false },
        observer: true,
        observeParents: true,
        breakpoints: {
            640: { slidesPerView: 1, spaceBetween: 20 },
            768: { slidesPerView: 2, spaceBetween: 30 },
            1024: { slidesPerView: 3, spaceBetween: 40 },
        },
    });
}
