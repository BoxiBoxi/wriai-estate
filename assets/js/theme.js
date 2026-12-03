/* Wriai Estate: JS nhỏ, không phụ thuộc thư viện. Gồm dải giá chạy, tab lọc khu vực, máy tính khoản vay, chia sẻ. */
(function () {
	'use strict';

	/* ---------- Dải "Giá hôm nay": nhân đôi nội dung để chạy vòng liên tục ---------- */
	function initTicker() {
		var box = document.querySelector('.wes-ticker-items');
		if (!box || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			return;
		}
		var inner = box.firstElementChild;
		if (!inner) {
			return;
		}
		var clone = inner.cloneNode(true);
		clone.setAttribute('aria-hidden', 'true');
		clone.querySelectorAll('a').forEach(function (a) { a.tabIndex = -1; });
		box.appendChild(clone);
		box.classList.add('is-marquee');
	}

	/* ---------- Tab lọc theo khu vực (thẻ Hà Nội, TP.HCM, Tỉnh) ---------- */
	function initTabs() {
		document.querySelectorAll('[data-wes-tabs]').forEach(function (nav) {
			var grid = document.getElementById(nav.getAttribute('data-wes-tabs'));
			if (!grid) {
				return;
			}
			var limit = parseInt(grid.getAttribute('data-limit'), 10) || 3;
			var empty = grid.querySelector('.wes-empty');
			nav.addEventListener('click', function (e) {
				var a = e.target.closest('a[data-region]');
				if (!a) {
					return;
				}
				e.preventDefault();
				var region = a.getAttribute('data-region');
				nav.querySelectorAll('a').forEach(function (x) {
					x.classList.toggle('is-on', x === a);
					if (x === a) { x.setAttribute('aria-current', 'true'); } else { x.removeAttribute('aria-current'); }
				});
				var shown = 0;
				grid.querySelectorAll('.wes-card').forEach(function (card) {
					var regions = (card.getAttribute('data-region') || '').split(' ');
					var ok = !region || regions.indexOf(region) !== -1;
					if (ok && shown < limit) {
						card.hidden = false;
						shown++;
					} else {
						card.hidden = true;
					}
				});
				if (empty) { empty.hidden = shown > 0; }
			});
		});
	}

	/* ---------- Máy tính khoản vay ---------- */
	/**
	 * Tính khoản trả. Đơn vị: triệu đồng.
	 * annuity: mỗi tháng trả M = P*r / (1 - (1+r)^-n) (r = lãi tháng, n = số kỳ). r = 0 thì M = P/n.
	 * declining: gốc đều P/n mỗi tháng, lãi tính trên dư nợ còn lại. Tháng đầu = P/n + P*r, tháng cuối = P/n + (P/n)*r.
	 *   Tổng lãi = r * P * (n + 1) / 2.
	 */
	function calcLoan(p, ratePct, years, method) {
		var n = Math.round(years * 12);
		var r = ratePct / 100 / 12;
		if (!(p > 0) || !(n > 0) || ratePct < 0) {
			return null;
		}
		var first, last, total;
		if (method === 'declining') {
			var g = p / n;
			first = g + p * r;
			last = g + g * r;
			total = p + r * p * (n + 1) / 2;
		} else {
			first = r ? p * r / (1 - Math.pow(1 + r, -n)) : p / n;
			last = first;
			total = first * n;
		}
		return { first: first, last: last, total: total, interest: total - p, n: n };
	}
	window.wesCalcLoan = calcLoan;

	function money(v) {
		// Dưới 1.000 triệu hiện "triệu", từ 1.000 triệu hiện "tỷ".
		if (v >= 1000) {
			return (v / 1000).toLocaleString('vi-VN', { maximumFractionDigits: 2 }) + ' tỷ';
		}
		return v.toLocaleString('vi-VN', { maximumFractionDigits: 1 }) + ' triệu';
	}

	function initLoan() {
		document.querySelectorAll('[data-wes-loan]').forEach(function (form) {
			var out = {};
			form.querySelectorAll('[data-out]').forEach(function (el) { out[el.getAttribute('data-out')] = el; });
			var lastRow = form.querySelector('[data-row="last"]');
			var label = form.querySelector('[data-out-label]');
			function update() {
				var method = (form.querySelector('input[name="method"]:checked') || {}).value || 'annuity';
				var res = calcLoan(
					parseFloat(form.elements.amt.value),
					parseFloat(form.elements.rate.value),
					parseInt(form.elements.years.value, 10),
					method
				);
				if (!res) {
					Object.keys(out).forEach(function (k) { out[k].textContent = '–'; });
					return;
				}
				if (method === 'declining') {
					label.textContent = 'Tháng đầu tiên (giảm dần về sau)';
					out.first.textContent = money(res.first) + '/tháng';
					lastRow.hidden = false;
					out.last.textContent = money(res.last);
				} else {
					label.textContent = 'Trả hàng tháng (ước tính)';
					out.first.textContent = money(res.first) + '/tháng';
					lastRow.hidden = true;
				}
				out.interest.textContent = money(res.interest);
				out.total.textContent = money(res.total);
			}
			form.addEventListener('input', update);
			form.addEventListener('change', update);
			update();
		});
	}

	/* ---------- Chia sẻ ---------- */
	document.addEventListener('click', function (e) {
		var b = e.target.closest('[data-wes-share]');
		if (!b) {
			return;
		}
		var box = b.closest('.wes-share');
		var url = box.getAttribute('data-url');
		var title = box.getAttribute('data-title');
		var kind = b.getAttribute('data-wes-share');
		var msg = box.querySelector('.wes-share-msg');
		function say(t) {
			if (msg) {
				msg.textContent = t;
				setTimeout(function () { msg.textContent = ''; }, 4000);
			}
		}
		function copy() {
			return navigator.clipboard ? navigator.clipboard.writeText(url) : Promise.reject();
		}
		if (kind === 'copy') {
			e.preventDefault();
			copy().then(function () { say(box.getAttribute('data-copied')); }).catch(function () {});
		} else if (kind === 'zalo') {
			e.preventDefault();
			if (navigator.share) {
				navigator.share({ title: title, url: url }).catch(function () {});
			} else {
				copy().then(function () { say(box.getAttribute('data-zalo')); }).catch(function () {}).finally(function () { window.open('https://chat.zalo.me/', '_blank', 'noopener'); });
			}
		}
	});

	function init() {
		initTicker();
		initTabs();
		initLoan();
	}
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
