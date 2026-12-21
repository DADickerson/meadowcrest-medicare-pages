/* Meadowcrest Medicare landing pages - small helpers (UIkit only, no jQuery) */
(function () {
	'use strict';
	function ready(fn) { if (document.readyState !== 'loading') fn(); else document.addEventListener('DOMContentLoaded', fn); }

	ready(function () {
		document.querySelectorAll('[data-current-year]').forEach(function (el) { el.textContent = new Date().getFullYear(); });

		// ---- Enrollment countdown (index.html) ----------------------------------------
		// Annual Enrollment runs October 15 - December 7. Inside that window the box counts
		// the days left; the rest of the year it counts down to the next October 15.
		var OPEN = { month: 9, day: 15 }, CLOSE = { month: 11, day: 7 };   // months start at 0
		var numEl = document.querySelector('[data-deadline-days]');
		if (numEl) {
			var unitEl = document.querySelector('[data-deadline-unit]'), labelEl = document.querySelector('[data-deadline-label]');
			var now = new Date(), today = new Date(now.getFullYear(), now.getMonth(), now.getDate()), y = today.getFullYear();
			var open = new Date(y, OPEN.month, OPEN.day), close = new Date(y, CLOSE.month, CLOSE.day), day = 86400000, d;
			if (today >= open && today <= close) {
				d = Math.round((close - today) / day);
				numEl.textContent = d === 0 ? 'Last' : d;
				unitEl.textContent = d <= 1 ? 'Day' : 'Days';
				labelEl.textContent = d === 0 ? 'to Enroll!' : 'Left to Enroll';
			} else {
				var next = today < open ? open : new Date(y + 1, OPEN.month, OPEN.day);
				d = Math.round((next - today) / day);
				numEl.textContent = d; unitEl.textContent = d === 1 ? 'Day' : 'Days';
				labelEl.textContent = 'Until Enrollment Opens';
				document.querySelectorAll('[data-deadline-text]').forEach(function (h) {
					h.innerHTML = 'Medicare Advantage Open Enrollment runs <span style="color:#ffd800">October 15 – December 7</span>';
				});
			}
		}

		// ---- Phone menu: close it when a link is tapped -----------------------------------
		var menu = document.getElementById('mobile-menu');
		if (menu && window.UIkit) {
			menu.querySelectorAll('a[href^="#"]').forEach(function (a) {
				a.addEventListener('click', function (e) {
					var t = document.querySelector(a.getAttribute('href'));
					if (!t) return;
					e.preventDefault(); UIkit.offcanvas(menu).hide();
					setTimeout(function () { t.scrollIntoView({ behavior: 'smooth' }); }, 320);
				});
			});
		}

		// ---- Forms --------------------------------------------------------------------------
		// Checks required fields. While a form still has data-demo (no email service connected)
		// it shows a thank-you note - or, with data-thanks="page.html", opens that page.
		document.querySelectorAll('form.lp-form').forEach(function (form) {
			var status = form.querySelector('.lp-status');
			var valid = function (el) {
				var v = el.value.trim();
				if (!v) return false;
				if (el.type === 'email') return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
				if (el.type === 'tel') return v.replace(/\D/g, '').length >= 10;
				return true;
			};
			form.addEventListener('submit', function (e) {
				var bad = [];
				form.querySelectorAll('[required]').forEach(function (el) {
					var ok = valid(el); el.classList.toggle('is-invalid', !ok); el.setAttribute('aria-invalid', ok ? 'false' : 'true'); if (!ok) bad.push(el);
				});
				if (bad.length) {
					e.preventDefault();
					status.hidden = false; status.className = 'lp-status is-error';
					status.textContent = 'Please complete the highlighted fields' + (form.querySelector('[type=tel][required]') ? ' (phone needs 10 digits).' : '.');
					bad[0].focus(); return;
				}
				if (form.hasAttribute('data-demo')) {
					e.preventDefault();
					if (form.dataset.thanks) { location.href = form.dataset.thanks; return; }
					status.hidden = false; status.className = 'lp-status is-ok';
					status.textContent = form.dataset.ok || 'Thank you! We will contact you soon to schedule an appointment. (Demo: this form is not connected yet - please call us.)';
					form.reset();
				}
			});
			form.querySelectorAll('[required]').forEach(function (el) {
				el.addEventListener('input', function () { if (valid(el)) { el.classList.remove('is-invalid'); el.setAttribute('aria-invalid', 'false'); } });
			});
		});
	});
})();
