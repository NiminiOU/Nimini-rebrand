(function () {
	'use strict';

	var sliderSelector = '[data-nimini-logo-slider]';
	var trackSelector = '[data-nimini-logo-slider-track]';

	function initializeSlider(slider) {
		if (!slider || slider.dataset.niminiLogoSliderInitialized === 'true') {
			return;
		}

		var track = slider.querySelector(trackSelector);

		if (!track || track.children.length < 2) {
			return;
		}

		slider.dataset.niminiLogoSliderInitialized = 'true';

		var originalSlides = Array.prototype.slice.call(track.children);
		var originalWidth = track.scrollWidth;
		var cloneCount = 0;

		function cloneOriginalSlides() {
			originalSlides.forEach(function (slide) {
				var clone = slide.cloneNode(true);
				clone.setAttribute('aria-hidden', 'true');
				clone.setAttribute('tabindex', '-1');
				track.appendChild(clone);
			});

			cloneCount += 1;
		}

		if (!originalWidth) {
			return;
		}

		cloneOriginalSlides();

		if (track.children[originalSlides.length]) {
			originalWidth = track.children[originalSlides.length].offsetLeft - originalSlides[0].offsetLeft;
		}

		while (track.scrollWidth < track.clientWidth + originalWidth * 3 && cloneCount < 12) {
			cloneOriginalSlides();
		}

		track.scrollLeft = originalWidth;

		var isDragging = false;
		var isPaused = false;
		var hasDragged = false;
		var startX = 0;
		var startScrollLeft = 0;
		var previousTime = 0;
		var frame = 0;
		var speed = 34;

		function normalizeScrollPosition() {
			if (!originalWidth) {
				return;
			}

			if (track.scrollLeft <= 0) {
				track.scrollLeft += originalWidth;
			} else if (track.scrollLeft >= originalWidth * 2) {
				track.scrollLeft -= originalWidth;
			}
		}

		function animate(time) {
			if (!previousTime) {
				previousTime = time;
			}

			var delta = Math.min(64, time - previousTime);
			previousTime = time;

			if (!isPaused && !isDragging) {
				track.scrollLeft += (speed * delta) / 1000;
				normalizeScrollPosition();
			}

			frame = window.requestAnimationFrame(animate);
		}

		function endDrag() {
			if (!isDragging) {
				return;
			}

			isDragging = false;
			track.classList.remove('is-dragging');
			normalizeScrollPosition();
		}

		track.addEventListener('pointerdown', function (event) {
			if (event.button !== 0) {
				return;
			}

			isDragging = true;
			hasDragged = false;
			startX = event.clientX;
			startScrollLeft = track.scrollLeft;
			track.classList.add('is-dragging');

			if (track.setPointerCapture) {
				track.setPointerCapture(event.pointerId);
			}
		});

		track.addEventListener('pointermove', function (event) {
			if (!isDragging) {
				return;
			}

			var walk = event.clientX - startX;

			if (Math.abs(walk) > 4) {
				hasDragged = true;
			}

			track.scrollLeft = startScrollLeft - walk;
			normalizeScrollPosition();
		});

		track.addEventListener('pointerup', endDrag);
		track.addEventListener('pointercancel', endDrag);
		track.addEventListener('pointerleave', endDrag);

		track.addEventListener(
			'click',
			function (event) {
				if (hasDragged) {
					event.preventDefault();
					event.stopPropagation();
				}
			},
			true
		);

		slider.addEventListener('mouseenter', function () {
			isPaused = true;
		});

		slider.addEventListener('mouseleave', function () {
			isPaused = false;
		});

		slider.addEventListener('focusin', function () {
			isPaused = true;
		});

		slider.addEventListener('focusout', function () {
			isPaused = false;
		});

		document.addEventListener('visibilitychange', function () {
			if (document.hidden && frame) {
				window.cancelAnimationFrame(frame);
				frame = 0;
				previousTime = 0;
			} else if (!frame) {
				frame = window.requestAnimationFrame(animate);
			}
		});

		frame = window.requestAnimationFrame(animate);
	}

	function initializeLogoSliders() {
		document.querySelectorAll(sliderSelector).forEach(initializeSlider);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initializeLogoSliders);
	} else {
		initializeLogoSliders();
	}
})();
