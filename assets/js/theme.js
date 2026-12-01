/**
 * Berggranit front-end behaviour.
 * Vanilla, no dependencies.
 */
(function () {
	'use strict';

	var doc = document;
	var body = doc.body;
	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* ------------------------- Header state ------------------------- */
	var header = doc.querySelector('[data-header]');

	function updateHeader() {
		if (!header) {
			return;
		}
		header.classList.toggle('is-scrolled', window.scrollY > 24);
	}

	updateHeader();
	window.addEventListener('scroll', updateHeader, { passive: true });

	/* -------------------------- Mobile menu ------------------------- */
	var menu = doc.getElementById('mobile-menu');
	var toggle = doc.querySelector('.menu-toggle');
	var close = doc.querySelector('.mobile-menu__close');
	var lastFocus = null;

	function setMenu(open) {
		if (!menu || !toggle) {
			return;
		}

		body.classList.toggle('menu-open', open);
		menu.setAttribute('aria-hidden', open ? 'false' : 'true');
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');

		if (open) {
			lastFocus = doc.activeElement;
			window.setTimeout(function () {
				if (close) {
					close.focus();
				}
			}, 60);
		} else if (lastFocus) {
			lastFocus.focus();
		}
	}

	if (toggle) {
		toggle.addEventListener('click', function () {
			setMenu(!body.classList.contains('menu-open'));
		});
	}

	if (close) {
		close.addEventListener('click', function () {
			setMenu(false);
		});
	}

	if (menu) {
		menu.addEventListener('click', function (event) {
			if (event.target.closest('a')) {
				setMenu(false);
			}
		});
	}

	doc.addEventListener('keydown', function (event) {
		if ('Escape' === event.key && body.classList.contains('menu-open')) {
			setMenu(false);
		}
	});

	window.addEventListener('resize', function () {
		if (window.innerWidth > 1080 && body.classList.contains('menu-open')) {
			setMenu(false);
		}
	});

	/* ---------------------------- Reveals --------------------------- */
	var revealTargets = doc.querySelectorAll(
		'.section-head, .intro__copy, .intro__figure, .work-tile, .process__figure, .process-step, .material__copy, .material__figure, .quote__inner, .contact__intro, .contact__form-wrap, .work-card, .archive-figure, .page-figure'
	);

	if (revealTargets.length) {
		revealTargets.forEach(function (el, index) {
			el.classList.add('reveal');
			el.style.setProperty('--delay', (Math.min(index % 4, 3) * 70) + 'ms');
		});

		if (reduceMotion || !('IntersectionObserver' in window)) {
			revealTargets.forEach(function (el) {
				el.classList.add('is-inview');
			});
		} else {
			var observer = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-inview');
						observer.unobserve(entry.target);
					}
				});
			}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

			revealTargets.forEach(function (el) {
				observer.observe(el);
			});
		}
	}

	/* --------------------------- Hero entry ------------------------- */
	window.requestAnimationFrame(function () {
		body.classList.add('is-loaded');
	});

	/* ---------------------------- Lightbox -------------------------- */
	var dialog = doc.getElementById('berggranit-lightbox');
	var triggers = Array.prototype.slice.call(doc.querySelectorAll('[data-lightbox]'));

	if (dialog && triggers.length && typeof dialog.showModal === 'function') {
		var image = dialog.querySelector('[data-lightbox-image]');
		var caption = dialog.querySelector('[data-lightbox-caption]');
		var current = dialog.querySelector('[data-lightbox-current]');
		var total = dialog.querySelector('[data-lightbox-total]');
		var btnPrev = dialog.querySelector('.lightbox__prev');
		var btnNext = dialog.querySelector('.lightbox__next');
		var btnClose = dialog.querySelector('.lightbox__close');
		var items = [];
		var index = 0;
		var opener = null;

		function groupFor(trigger) {
			var group = trigger.closest('.wp-block-gallery, .entry, .work-figure, .gallery');
			if (!group) {
				group = doc;
			}
			return Array.prototype.slice.call(group.querySelectorAll('[data-lightbox]'));
		}

		function show(i) {
			if (!items.length) {
				return;
			}
			index = (i + items.length) % items.length;
			var item = items[index];
			image.src = item.href;
			image.alt = item.alt;
			caption.textContent = item.caption;
			caption.hidden = !item.caption;
			current.textContent = String(index + 1);
			total.textContent = String(items.length);
			btnPrev.hidden = items.length < 2;
			btnNext.hidden = items.length < 2;
			dialog.querySelector('.lightbox__count').hidden = items.length < 2;
		}

		function open(trigger) {
			opener = trigger;
			items = groupFor(trigger).map(function (el) {
				var img = el.tagName === 'IMG' ? el : el.querySelector('img');
				return {
					href: el.getAttribute('href') || (img ? img.currentSrc || img.src : ''),
					alt: img ? img.alt : '',
					caption: el.getAttribute('data-caption') || (img ? img.alt : '')
				};
			});
			index = Math.max(0, items.findIndex(function (item) {
				return item.href === trigger.getAttribute('href');
			}));
			show(index);
			dialog.showModal();
			body.classList.add('lightbox-open');
			btnClose.focus();
		}

		triggers.forEach(function (trigger) {
			trigger.addEventListener('click', function (event) {
				event.preventDefault();
				open(trigger);
			});
		});

		btnPrev.addEventListener('click', function () { show(index - 1); });
		btnNext.addEventListener('click', function () { show(index + 1); });
		btnClose.addEventListener('click', function () { dialog.close(); });

		dialog.addEventListener('click', function (event) {
			if (event.target === dialog) {
				dialog.close();
			}
		});

		dialog.addEventListener('keydown', function (event) {
			if ('ArrowLeft' === event.key) {
				show(index - 1);
			} else if ('ArrowRight' === event.key) {
				show(index + 1);
			}
		});

		dialog.addEventListener('close', function () {
			body.classList.remove('lightbox-open');
			image.src = '';
			if (opener) {
				opener.focus();
			}
		});
	}

	/* ----------------------------- To top --------------------------- */
	doc.querySelectorAll('[data-to-top]').forEach(function (link) {
		link.addEventListener('click', function (event) {
			event.preventDefault();
			window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
		});
	});
})();
