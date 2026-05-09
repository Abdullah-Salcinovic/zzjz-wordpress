(function () {
	'use strict';

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initAll, { once: true });
	} else {
		initAll();
	}

	function initAll() {
		document.querySelectorAll('.zzjz-hero-carousel').forEach(initCarousel);
	}

	function initCarousel(root) {
		if (!root || root.dataset.zzjzCarouselReady === 'true') {
			return;
		}

		root.dataset.zzjzCarouselReady = 'true';

		const slides = Array.from(root.querySelectorAll('.zzjz-carousel-slide'));

		if (!slides.length) {
			return;
		}

		const prevButton = root.querySelector('.zzjz-carousel-prev');
		const nextButton = root.querySelector('.zzjz-carousel-next');
		let dotsWrap = root.querySelector('.zzjz-carousel-dots');

		if (!dotsWrap) {
			dotsWrap = document.createElement('div');
			dotsWrap.className = 'zzjz-carousel-dots';
			root.appendChild(dotsWrap);
		}

		root.setAttribute('role', 'region');
		root.setAttribute('aria-roledescription', 'carousel');
		root.setAttribute('aria-label', root.getAttribute('aria-label') || 'Izdvojene novosti');

		const autoplayAttr = String(root.getAttribute('data-autoplay') || 'true').toLowerCase();
		const autoplay = autoplayAttr === 'true' || autoplayAttr === '1';
		const speed = Math.max(2000, parseInt(root.getAttribute('data-speed') || '6000', 10));

		let currentIndex = Math.max(
			0,
			slides.findIndex((slide) => slide.classList.contains('active'))
		);

		let timer = null;
		const dots = [];

		slides.forEach((_, index) => {
			const dot = document.createElement('button');

			dot.type = 'button';
			dot.className = 'zzjz-carousel-dot';
			dot.setAttribute('aria-label', 'Prikaži slajd ' + (index + 1));
			dot.addEventListener('click', () => goTo(index));

			dotsWrap.appendChild(dot);
			dots.push(dot);
		});

		function setActive(index) {
			slides.forEach((slide, slideIndex) => {
				const isActive = slideIndex === index;

				slide.classList.toggle('active', isActive);
				slide.setAttribute('aria-hidden', isActive ? 'false' : 'true');
			});

			dots.forEach((dot, dotIndex) => {
				const isActive = dotIndex === index;

				dot.classList.toggle('active', isActive);
				dot.setAttribute('aria-current', isActive ? 'true' : 'false');
			});
		}

		function goTo(index) {
			currentIndex = (index + slides.length) % slides.length;
			setActive(currentIndex);
			restartAutoplay();
		}

		function next() {
			goTo(currentIndex + 1);
		}

		function previous() {
			goTo(currentIndex - 1);
		}

		function stopAutoplay() {
			if (timer) {
				clearInterval(timer);
				timer = null;
			}
		}

		function restartAutoplay() {
			stopAutoplay();

			if (autoplay && slides.length > 1 && !document.hidden) {
				timer = window.setInterval(next, speed);
			}
		}

		if (nextButton) {
			nextButton.addEventListener('click', next);
		}

		if (prevButton) {
			prevButton.addEventListener('click', previous);
		}

		root.addEventListener('mouseenter', stopAutoplay);
		root.addEventListener('mouseleave', restartAutoplay);
		root.addEventListener('focusin', stopAutoplay);
		root.addEventListener('focusout', restartAutoplay);

		root.addEventListener('keydown', (event) => {
			if (event.key === 'ArrowRight') {
				next();
			}

			if (event.key === 'ArrowLeft') {
				previous();
			}
		});

		document.addEventListener('visibilitychange', restartAutoplay);

		setActive(currentIndex);
		restartAutoplay();
	}
})();