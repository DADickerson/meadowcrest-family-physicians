/* Meadowcrest Family Physicians — site scripts (no dependencies beyond UIkit) */
(function () {
	'use strict';

	function ready(fn) {
		if (document.readyState !== 'loading') fn();
		else document.addEventListener('DOMContentLoaded', fn);
	}

	ready(function () {

		/* Service cards: expand / collapse the blue overlay */
		document.querySelectorAll('.svc-card__toggle').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var card = btn.closest('.svc-card');
				var open = card.classList.toggle('is-open');
				btn.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
		});

		/* Filter bars: <ul class="filter-bar" data-filter-target="#id"> with
		   <button data-filter="all|key">; items carry data-tags="key other" */
		document.querySelectorAll('.filter-bar').forEach(function (bar) {
			var target = document.querySelector(bar.getAttribute('data-filter-target'));
			if (!target) return;
			var buttons = bar.querySelectorAll('button[data-filter]');
			buttons.forEach(function (btn) {
				btn.addEventListener('click', function () {
					var key = btn.getAttribute('data-filter');
					buttons.forEach(function (b) { b.classList.toggle('is-active', b === btn); });
					target.querySelectorAll('[data-tags]').forEach(function (item) {
						var tags = (item.getAttribute('data-tags') || '').split(' ');
						item.classList.toggle('is-hidden', key !== 'all' && tags.indexOf(key) === -1);
					});
					/* let UIkit sliders re-measure after items are hidden/shown */
					if (window.UIkit && UIkit.update) UIkit.update(target);
				});
			});
		});

		/* Footer year */
		document.querySelectorAll('[data-year]').forEach(function (el) {
			el.textContent = new Date().getFullYear();
		});
	});
})();
