/**
 * Add to bag — animated.
 *
 * Shop cards and simple product pages add to the bag without a page load:
 *   1. the button squeezes and shows a spinner ("Adding"),
 *   2. the product photo lifts off and flies in an arc to the header bag,
 *   3. the bag catches it (bounce + ripple) and the count ticks over,
 *   4. the button turns into a tick ("Added") and a small toast offers
 *      "View bag", then both settle back.
 *
 * Progressive: with JS off, or if anything fails (a product that needs
 * options, a stock error, a network error), the normal Woo link or form
 * submission runs instead. Reduced-motion visitors get a short, straight
 * glide to the bag in place of the full flight.
 */
(function () {
	'use strict';

	var cfg = window.cofifiBag;
	if (!cfg || !window.fetch || !window.FormData) { return; }

	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var toastTimer;

	function endpoint() {
		return cfg.ajaxUrl.replace('%%endpoint%%', 'add_to_cart');
	}

	function bagTarget() {
		var links = document.querySelectorAll('.cart-link');
		for (var i = 0; i < links.length; i++) {
			var r = links[i].getBoundingClientRect();
			if (r.width && r.height) { return links[i]; }
		}
		return null;
	}

	/* -- 1. Button states -------------------------------------------------- */
	function setState(btn, state) {
		if (!btn.dataset.label) { btn.dataset.label = btn.textContent.trim(); }
		btn.classList.remove('is-adding', 'is-added');
		if (state === 'adding') {
			btn.classList.add('is-adding');
			btn.setAttribute('aria-busy', 'true');
			btn.innerHTML = '<span class="bag-spin" aria-hidden="true"></span><span>' + cfg.i18n.adding + '</span>';
		} else if (state === 'added') {
			btn.classList.add('is-added');
			btn.removeAttribute('aria-busy');
			btn.innerHTML = '<svg class="bag-tick" viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M4 12.6l5 5L20 5.6" fill="none" stroke="currentColor" stroke-width="2"/></svg><span>' + cfg.i18n.added + '</span>';
		} else {
			btn.removeAttribute('aria-busy');
			btn.textContent = btn.dataset.label;
		}
	}

	/* -- 2. The flight ----------------------------------------------------- */
	function fly(img, bag) {
		if (!img || !bag || !img.animate) { return Promise.resolve(); }
		var from = img.getBoundingClientRect();
		var to = bag.getBoundingClientRect();
		if (!from.width) { return Promise.resolve(); }

		var size = Math.min(from.width, from.height, 220);
		var ghost = document.createElement('div');
		ghost.className = 'bag-ghost';
		ghost.style.width = size + 'px';
		ghost.style.height = size + 'px';
		ghost.style.left = (from.left + from.width / 2 - size / 2) + 'px';
		ghost.style.top = (from.top + from.height / 2 - size / 2) + 'px';
		ghost.style.backgroundImage = 'url("' + (img.currentSrc || img.src) + '")';
		document.body.appendChild(ghost);

		var dx = (to.left + to.width / 2) - (from.left + from.width / 2);
		var dy = (to.top + to.height / 2) - (from.top + from.height / 2);

		// Reduced motion: a short, straight glide that shrinks and fades —
		// no arc, spin or sparks.
		if (reduce) {
			return ghost.animate([
				{ transform: 'translate(0,0) scale(.6)', borderRadius: '8px', opacity: 0.9 },
				{ transform: 'translate(' + dx + 'px,' + dy + 'px) scale(.1)', borderRadius: '50%', opacity: 0 }
			], { duration: 450, easing: 'ease-in-out', fill: 'forwards' })
				.finished.then(function () { ghost.remove(); }, function () { ghost.remove(); });
		}

		var lift = Math.min(160, Math.abs(dy) * 0.35 + 60);

		var flight = ghost.animate([
			{ transform: 'translate(0,0) scale(1) rotate(0deg)', borderRadius: '4px', opacity: 1, offset: 0 },
			{ transform: 'translate(0,-18px) scale(1.06) rotate(-3deg)', borderRadius: '10px', opacity: 1, offset: 0.14 },
			{ transform: 'translate(' + dx * 0.45 + 'px,' + (dy * 0.45 - lift) + 'px) scale(.55) rotate(8deg)', borderRadius: '40%', opacity: 1, offset: 0.55 },
			{ transform: 'translate(' + dx + 'px,' + dy + 'px) scale(.08) rotate(20deg)', borderRadius: '50%', opacity: 0.4, offset: 1 }
		], { duration: 900, easing: 'cubic-bezier(.45,.05,.35,1)', fill: 'forwards' });

		// A short trail of sparks behind the photo.
		for (var i = 0; i < 6; i++) { spark(from, dx, dy, lift, i); }

		return flight.finished.then(function () { ghost.remove(); }, function () { ghost.remove(); });
	}

	function spark(from, dx, dy, lift, i) {
		var s = document.createElement('span');
		s.className = 'bag-spark';
		s.style.left = (from.left + from.width / 2) + 'px';
		s.style.top = (from.top + from.height / 2) + 'px';
		document.body.appendChild(s);
		var t = 0.35 + i * 0.1;
		var jitter = (i % 2 ? 1 : -1) * (8 + i * 3);
		s.animate([
			{ transform: 'translate(0,0) scale(0)', opacity: 0 },
			{ transform: 'translate(' + (dx * t * 0.9 + jitter) + 'px,' + (dy * t - lift * (1 - Math.abs(0.55 - t)) + jitter) + 'px) scale(1)', opacity: 0.9, offset: 0.6 },
			{ transform: 'translate(' + (dx * t + jitter * 2) + 'px,' + (dy * t - lift * 0.4 + jitter * 2) + 'px) scale(0)', opacity: 0 }
		], { duration: 760, delay: 120 + i * 70, easing: 'ease-out', fill: 'forwards' }).finished.then(function () { s.remove(); }, function () { s.remove(); });
	}

	/* -- 3. The catch -------------------------------------------------------- */
	function applyFragments(fragments) {
		if (!fragments) { return; }
		Object.keys(fragments).forEach(function (sel) {
			document.querySelectorAll(sel).forEach(function (el) {
				var wrap = document.createElement('div');
				wrap.innerHTML = fragments[sel];
				if (wrap.firstElementChild) { el.replaceWith(wrap.firstElementChild); }
			});
		});
		if (window.jQuery) {
			window.jQuery(document.body).trigger('wc_fragments_refreshed');
		}
	}

	function catchIt() {
		var bag = bagTarget();
		if (!bag) { return; }
		bag.classList.remove('is-catching');
		void bag.offsetWidth; // restart the animation
		bag.classList.add('is-catching');
		var ring = document.createElement('span');
		ring.className = 'bag-ripple';
		bag.appendChild(ring);
		window.setTimeout(function () { ring.remove(); bag.classList.remove('is-catching'); }, 900);
	}

	/* -- 4. Toast ------------------------------------------------------------ */
	function toast(name) {
		var el = document.querySelector('.bag-toast');
		if (!el) {
			el = document.createElement('div');
			el.className = 'bag-toast';
			el.setAttribute('role', 'status');
			el.setAttribute('aria-live', 'polite');
			document.body.appendChild(el);
		}
		el.innerHTML = '';
		var img = document.createElement('span');
		img.className = 'bag-toast__dot';
		var text = document.createElement('span');
		text.className = 'bag-toast__text';
		text.textContent = name ? cfg.i18n.addedNamed.replace('%s', name) : cfg.i18n.addedPlain;
		var link = document.createElement('a');
		link.href = cfg.cartUrl;
		link.className = 'bag-toast__link';
		link.textContent = cfg.i18n.view;
		el.appendChild(img); el.appendChild(text); el.appendChild(link);
		var header = document.querySelector('.site-header');
		if (header && window.innerWidth > 700) {
			el.style.top = Math.max(16, header.getBoundingClientRect().bottom + 14) + 'px';
		}
		el.classList.remove('is-shown');
		void el.offsetWidth;
		el.classList.add('is-shown');
		window.clearTimeout(toastTimer);
		toastTimer = window.setTimeout(function () { el.classList.remove('is-shown'); }, 4200);
	}

	/* -- The run ------------------------------------------------------------- */
	function add(opts) {
		var btn = opts.button;
		if (btn.classList.contains('is-adding')) { return; }
		setState(btn, 'adding');

		var body = new FormData();
		body.append('product_id', opts.productId);
		body.append('quantity', opts.quantity || 1);

		var request = fetch(endpoint(), { method: 'POST', body: body, credentials: 'same-origin' })
			.then(function (r) { return r.json(); });
		var flight = fly(opts.image, bagTarget());

		Promise.all([request, flight]).then(function (res) {
			var data = res[0];
			if (!data || data.error) { throw new Error('not added'); }
			applyFragments(data.fragments);
			catchIt();
			setState(btn, 'added');
			toast(opts.name);
			if (window.jQuery) {
				window.jQuery(document.body).trigger('added_to_cart', [data.fragments, data.cart_hash]);
			}
			window.setTimeout(function () { setState(btn, 'idle'); }, 2600);
		}).catch(function () {
			setState(btn, 'idle');
			opts.fallback();
		});
	}

	// Shop cards (and any loop button Woo prints for a simple product).
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('a[data-product_id][href*="add-to-cart="]');
		if (!btn || e.metaKey || e.ctrlKey || e.shiftKey || e.button > 0) { return; }
		e.preventDefault();
		var card = btn.closest('.prod, li.product');
		var title = card && card.querySelector('.t-card, .woocommerce-loop-product__title');
		add({
			button: btn,
			productId: btn.getAttribute('data-product_id'),
			quantity: btn.getAttribute('data-quantity') || 1,
			image: card && card.querySelector('.prod__media img, img'),
			name: title ? title.textContent.trim() : '',
			fallback: function () { window.location.href = btn.href; }
		});
	});

	// Single product page, simple products only (variable ones need options).
	document.querySelectorAll('form.cart:not(.variations_form):not(.grouped_form)').forEach(function (form) {
		var btn = form.querySelector('button[name="add-to-cart"]');
		if (!btn) { return; }
		form.addEventListener('submit', function (e) {
			if (form.dataset.native) { return; }
			e.preventDefault();
			var qty = form.querySelector('input.qty');
			var page = form.closest('.product');
			var title = page && page.querySelector('.product_title');
			add({
				button: btn,
				productId: btn.value,
				quantity: qty ? qty.value : 1,
				image: page && page.querySelector('.woocommerce-product-gallery__image img, .woocommerce-product-gallery img'),
				name: title ? title.textContent.trim() : '',
				fallback: function () { form.dataset.native = '1'; btn.click(); }
			});
		});
	});
	// Keep the header bag in step with the block cart and checkout, which
	// change quantities through the Store API and never fire Woo's fragments.
	// Runs on load: this file can be printed before wp-data is.
	window.addEventListener('load', function () {
		if (!window.wp || !window.wp.data || !window.wp.data.subscribe) { return; }
		var lastCount = null;
		window.wp.data.subscribe(function () {
			var store = window.wp.data.select('wc/store/cart');
			if (!store || !store.getCartData || !store.hasFinishedResolution || !store.hasFinishedResolution('getCartData')) { return; }
			var count = store.getCartData().itemsCount;
			if (typeof count !== 'number' || count === lastCount) { return; }
			lastCount = count;
			document.querySelectorAll('.cart-link').forEach(function (link) {
				var el = link.querySelector('.cart-link__count');
				if (el) { el.textContent = count; }
				link.dataset.count = count;
				link.classList.toggle('has-items', count > 0);
			});
		});
	});
}());
