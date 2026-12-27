jQuery(function ($) {
	$('.slider__activation__wrap').each(function () {
		$(this).owlCarousel({ items: 1, loop: $(this).children().length > 1, autoplay: true, autoplayTimeout: 6000, dots: true });
	});
	$('.search__open a').on('click', function (e) { e.preventDefault(); $('.search__area').toggleClass('is-open').find('input[type=text]').trigger('focus'); });
	$('.search__close__btn').on('click', function () { $('.search__area').removeClass('is-open'); });
	$('.menu__toggle').on('click', function () { $(this).attr('aria-expanded', $('#mobile_dropdown').toggleClass('is-open').hasClass('is-open')); });
	$('.accordion__hide').on('click', function () { $(this).next('.accordion__body').slideToggle(200); });
});
