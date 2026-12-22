/* ==========================================================================
   script.js - WashMitra Laundry & Dry Care
   Everything is driven by config.js (window.SITE_CONFIG).
   Sections in this file:
     1. Helpers
     2. Fill the page from config (services, prices, policies, contact...)
     3. Cart (add / change / remove, totals)
     4. Booking form validation
     5. Review summary + WhatsApp message
   Orders are saved through api/order.php (PHP + MySQL).
   ========================================================================== */
(function () {
  'use strict';

  var C = window.SITE_CONFIG;
  if (!C) { console.error('config.js.php did not load. Check the database settings in includes/config.php.'); return; }

  /* ---------------------------------------------------------------- 1. Helpers */
  var $ = function (sel, root) { return (root || document).querySelector(sel); };
  var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };
  var pad = function (n) { return String(n).padStart(2, '0'); };
  var r2 = function (n) { return Math.round(n * 100) / 100; };

  function esc(s) {
    return String(s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  function money(n) {
    n = r2(n);
    return '₹' + n.toLocaleString('en-IN', {
      minimumFractionDigits: Number.isInteger(n) ? 0 : 2, maximumFractionDigits: 2
    });
  }
  function isoLocal(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); }
  function prettyDate(iso) {
    var p = iso.split('-');
    return new Date(+p[0], +p[1] - 1, +p[2]).toLocaleDateString('en-IN',
      { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' });
  }
  function oneLine(s) { return String(s).replace(/\s*[\r\n]+\s*/g, ' / ').trim(); }

  // Is the WhatsApp number in config.js a real number (digits only, 10-15 long)?
  var WA_NUMBER = String(C.whatsappNumber || '').replace(/[\s+]/g, '');
  var WA_OK = /^\d{10,15}$/.test(WA_NUMBER);

  // Official wa.me link. Text is URL-encoded. If the number is still the
  // placeholder, we open WhatsApp without a recipient so you can test.
  function waLink(text) {
    var base = 'https://wa.me/' + (WA_OK ? WA_NUMBER : '');
    return text ? base + '?text=' + encodeURIComponent(text) : base;
  }

  var unitCfg = function (u) { return C.units[u] || { short: u, word: u, step: 1, min: 1 }; };
  var priceText = function (o) {
    return (o.startingAt ? 'Starting at ' : '') + money(o.price) + '/' + unitCfg(o.unit).short;
  };

  // Flat lookup of every priced option: id -> { opt, service }
  var OPTIONS = {};
  C.services.forEach(function (s) { s.options.forEach(function (o) { OPTIONS[o.id] = { opt: o, service: s }; }); });

  /* ------------------------------------------------- 2. Fill the page from config */
  function fillStatic() {
    document.title = C.brandName + ' | Laundry Pickup & Delivery';

    $$('[data-cfg]').forEach(function (el) { el.textContent = C[el.getAttribute('data-cfg')] || ''; });
    $$('[data-cfg-tel]').forEach(function (el) {
      el.href = 'tel:' + String(C.contactNumber).replace(/[^\d+]/g, '');
    });
    $$('[data-wa-link]').forEach(function (el) { el.href = waLink(''); });
    $$('[data-hours]').forEach(function (el) {
      el.innerHTML = (C.openingHours || []).map(function (h) {
        return '<div class="hours-row"><span>' + esc(h.days) + '</span><span>' + esc(h.hours) + '</span></div>';
      }).join('');
    });
    $('#year').textContent = new Date().getFullYear();

    $$('[data-sample-notice]').forEach(function (el) {
      el.classList.toggle('d-none', !C.showSamplePriceNotice);
    });

    // Social links (only the ones filled in config.js)
    var icons = { instagram: 'bi-instagram', facebook: 'bi-facebook', googleBusiness: 'bi-google' };
    var names = { instagram: 'Instagram', facebook: 'Facebook', googleBusiness: 'Google Business' };
    var html = '';
    Object.keys(icons).forEach(function (k) {
      if (C.social && C.social[k]) {
        html += '<a href="' + esc(C.social[k]) + '" target="_blank" rel="noopener" aria-label="' + names[k] +
          '"><i class="bi ' + icons[k] + '" aria-hidden="true"></i></a>';
      }
    });
    $('#socialLinks').innerHTML = html ||
      '<span class="small">Social media links coming soon.</span>';
  }

  function renderServices() {
    $('#serviceGrid').innerHTML = C.services.map(function (s) {
      var multi = s.options.length > 1;
      var select = multi
        ? '<label class="visually-hidden" for="opt-' + esc(s.id) + '">Choose type for ' + esc(s.name) + '</label>' +
          '<select class="form-select" id="opt-' + esc(s.id) + '" data-opt-select>' +
          s.options.map(function (o) {
            return '<option value="' + esc(o.id) + '">' + esc(o.label) + ' - ' + esc(priceText(o)) + '</option>';
          }).join('') + '</select>'
        : '';
      return '<div class="col-sm-6 col-lg-4"><article class="service-card" data-service="' + esc(s.id) + '">' +
        '<div class="service-icon" aria-hidden="true"><i class="bi ' + esc(s.icon) + '"></i></div>' +
        '<h3>' + esc(s.name) + '</h3><p>' + esc(s.description) + '</p>' + select +
        '<div class="service-price" data-price></div>' +
        '<button type="button" class="btn btn-accent w-100" data-add><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Add to Order</button>' +
        '</article></div>';
    }).join('');
    $$('.service-card').forEach(updateCardPrice);
  }

  function selectedOption(card) {
    var sel = $('[data-opt-select]', card);
    var service = C.services.filter(function (s) { return s.id === card.getAttribute('data-service'); })[0];
    return sel ? OPTIONS[sel.value].opt : service.options[0];
  }
  function updateCardPrice(card) {
    var o = selectedOption(card);
    var note = o.startingAt ? 'Final price confirmed after inspection'
      : (o.unit === 'kg' ? 'Estimated by weight - confirmed after weighing' : '');
    $('[data-price]', card).innerHTML = esc(priceText(o)) + (note ? '<small>' + esc(note) + '</small>' : '');
  }

  function renderPricing() {
    $('#priceTable').innerHTML = C.services.map(function (s) {
      return s.options.map(function (o) {
        return '<tr><td>' + esc(o.label) + (o.startingAt ? '<span class="tag">starting price</span>' : '') +
          '</td><td class="text-end fw-semibold">' + esc(priceText(o)) + '</td></tr>';
      }).join('');
    }).join('');

    var fees = Object.keys(C.pinCodes).map(function (k) { return C.pinCodes[k].fee; });
    var minFee = Math.min.apply(null, fees), maxFee = Math.max.apply(null, fees);
    var notes = [];
    if (C.minimumOrder > 0) notes.push('Minimum order: ' + money(C.minimumOrder) + '. Smaller orders are charged ' + money(C.minimumOrder) + ' for the items.');
    if (fees.length) {
      notes.push(maxFee === 0 ? 'Pickup and delivery is free in our listed PIN codes.'
        : 'Pickup & delivery fee: ' + (minFee === 0 ? 'free to ' : money(minFee) + ' to ') + money(maxFee) + ', depending on your PIN code.');
    }
    notes.push('Prices by weight are estimates until your clothes are weighed.');
    notes.push('"Starting price" items are confirmed after inspection and may cost more.');
    notes.push('Final amount is always confirmed by us on WhatsApp.');
    $('#pricingNotes').innerHTML = notes.map(function (n) { return '<li>' + esc(n) + '</li>'; }).join('');
  }

  function renderServiceArea() {
    $('#serviceAreaIntro').textContent = 'We currently serve: ' + C.serviceAreaName + '. Pickup and delivery fees are listed by PIN code.';
    $('#areaTable').innerHTML = Object.keys(C.pinCodes).map(function (pin) {
      var p = C.pinCodes[pin];
      return '<tr><td class="fw-semibold">' + esc(pin) + '</td><td>' + esc(p.area) + '</td><td class="text-end">' +
        (p.fee === 0 ? 'Free' : esc(money(p.fee))) + '</td></tr>';
    }).join('');
    $('#areaHelpLink').href = waLink('Hi, can you pick up laundry from my area? PIN code: ');
  }

  function renderPolicies() {
    $('#policyAccordion').innerHTML = C.policies.map(function (p, i) {
      return '<div class="accordion-item"><h3 class="accordion-header">' +
        '<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pol-' + esc(p.id) +
        '" aria-expanded="false" aria-controls="pol-' + esc(p.id) + '">' + esc(p.title) + '</button></h3>' +
        '<div id="pol-' + esc(p.id) + '" class="accordion-collapse collapse" data-bs-parent="#policyAccordion">' +
        '<div class="accordion-body">' + p.body.map(function (t) { return '<p>' + esc(t) + '</p>'; }).join('') + '</div></div></div>';
    }).join('');
    // Footer links "Privacy policy" / "Terms" open the matching item
    $$('[data-open-policy]').forEach(function (a) {
      a.addEventListener('click', function () {
        var el = $('#pol-' + a.getAttribute('data-open-policy'));
        if (el && window.bootstrap) window.bootstrap.Collapse.getOrCreateInstance(el, { toggle: false }).show();
      });
    });
  }

  /* ------------------------------------------------------------- 3. Cart */
  var cart = new Map();                 // optionId -> quantity (kept in memory only)

  function snap(qty, unit) {
    var u = unitCfg(unit);
    qty = parseFloat(qty);
    if (!isFinite(qty)) qty = u.min;
    qty = Math.round(qty / u.step) * u.step;
    qty = Math.min(Math.max(qty, u.min), 999);
    return Number(qty.toFixed(2));
  }
  function fmtQty(qty, unit) { return qty + ' ' + unitCfg(unit).short + (unitCfg(unit).short !== 'kg' && qty !== 1 ? 's' : ''); }

  function addToCart(optId) {
    var o = OPTIONS[optId].opt, u = unitCfg(o.unit);
    cart.set(optId, cart.has(optId) ? snap(cart.get(optId) + u.step, o.unit) : u.min);
    render();
    $('#cartLive').textContent = o.label + ' added. ' + cart.size + (cart.size === 1 ? ' service' : ' services') + ' in your order.';
  }

  function getCoupon() {
    var code = $('#coupon').value.trim().toUpperCase();
    if (!code) return null;
    var def = Object.prototype.hasOwnProperty.call(C.coupons || {}, code) ? C.coupons[code] : null;
    return { code: code, def: def };
  }

  // All price maths lives here.
  function calc() {
    var lines = [], subtotal = 0, hasEstimate = false;
    cart.forEach(function (qty, id) {
      var o = OPTIONS[id].opt, total = r2(o.price * qty);
      subtotal += total;
      if (o.startingAt) hasEstimate = true;
      lines.push({ opt: o, qty: qty, total: total });
    });
    subtotal = r2(subtotal);

    var has = lines.length > 0;
    var minOrder = C.minimumOrder || 0;
    var minAdj = has && subtotal < minOrder ? r2(minOrder - subtotal) : 0;
    var itemsTotal = subtotal + minAdj;

    var coupon = getCoupon(), discount = 0;
    if (coupon && coupon.def && has) {
      discount = coupon.def.type === 'percent' ? itemsTotal * coupon.def.value / 100 : coupon.def.value;
      if (coupon.def.maxDiscount) discount = Math.min(discount, coupon.def.maxDiscount);
      discount = r2(Math.min(discount, itemsTotal));
    }

    var pin = $('#pin').value.trim();
    var pinInfo = Object.prototype.hasOwnProperty.call(C.pinCodes, pin) ? C.pinCodes[pin] : null;
    var fee = has ? (pinInfo ? pinInfo.fee : C.defaultDeliveryFee) : 0;

    return {
      lines: lines, subtotal: subtotal, minAdj: minAdj, discount: discount, coupon: coupon,
      fee: fee, feeKnown: !!pinInfo, hasEstimate: hasEstimate,
      total: r2(itemsTotal - discount + fee)
    };
  }

  function totalsHTML(c) {
    var rows = '<div class="trow"><dt>Subtotal</dt><dd>' + esc(money(c.subtotal)) + '</dd></div>';
    if (c.minAdj > 0) rows += '<div class="trow"><dt>Minimum order top-up <small>(minimum ' + esc(money(C.minimumOrder)) + ')</small></dt><dd>' + esc(money(c.minAdj)) + '</dd></div>';
    if (c.discount > 0) rows += '<div class="trow discount"><dt>Coupon ' + esc(c.coupon.code) + '</dt><dd>-' + esc(money(c.discount)) + '</dd></div>';
    rows += '<div class="trow"><dt>Pickup &amp; delivery fee' + (c.feeKnown ? '' : ' <small>(set by PIN code)</small>') + '</dt><dd>' +
      (c.fee === 0 ? 'Free' : esc(money(c.fee))) + '</dd></div>';
    rows += '<div class="trow grand"><dt>Estimated total</dt><dd>' + esc(money(c.total)) + '</dd></div>';
    return rows;
  }

  // "busy" stops a second redraw from starting while one is running. This can
  // happen when the browser fires a 'change' event as the old quantity box is removed.
  var busy = false;
  function render(focusSel) {
    if (busy) return;
    busy = true;
    try { draw(focusSel); } finally { busy = false; }
  }
  function draw(focusSel) {
    var c = calc(), has = c.lines.length > 0;
    $('#cartEmpty').classList.toggle('d-none', has);
    $('#cartTotals').classList.toggle('d-none', !has);

    $('#cartList').innerHTML = c.lines.map(function (l) {
      var u = unitCfg(l.opt.unit), id = esc(l.opt.id);
      return '<li data-id="' + id + '"><div class="d-flex justify-content-between gap-2">' +
        '<div><div class="cart-line-name">' + esc(l.opt.label) + '</div>' +
        '<div class="cart-line-unit">' + esc(priceText(l.opt)) + (l.opt.startingAt ? ' (to be confirmed)' : '') + '</div></div>' +
        '<div class="cart-line-total">' + esc(money(l.total)) + '</div></div>' +
        '<div class="d-flex align-items-center justify-content-between mt-2">' +
        '<div class="d-flex align-items-center"><div class="qty" role="group" aria-label="' + esc(u.word) + ' for ' + esc(l.opt.label) + '">' +
        '<button type="button" data-act="dec" data-id="' + id + '" aria-label="Decrease ' + esc(u.word) + '">&minus;</button>' +
        '<input type="number" inputmode="decimal" min="' + u.min + '" step="' + u.step + '" value="' + l.qty + '" data-act="set" data-id="' + id + '" aria-label="' + esc(u.word) + ' for ' + esc(l.opt.label) + '">' +
        '<button type="button" data-act="inc" data-id="' + id + '" aria-label="Increase ' + esc(u.word) + '">+</button></div>' +
        '<span class="qty-unit">' + esc(u.short) + '</span></div>' +
        '<button type="button" class="remove-btn" data-act="remove" data-id="' + id + '" aria-label="Remove ' + esc(l.opt.label) + '"><i class="bi bi-trash3" aria-hidden="true"></i> Remove</button>' +
        '</div></li>';
    }).join('');

    $('#totalsList').innerHTML = totalsHTML(c);
    $('#estimateNote').textContent = (c.hasEstimate
      ? 'This includes starting prices. The final amount for those items is confirmed after inspection. '
      : 'This is an estimate. ') + 'The business confirms the final amount.';

    // Coupon feedback
    var msg = $('#coupon-msg'), cp = c.coupon;
    msg.className = 'form-text';
    if (!cp) msg.textContent = '';
    else if (!cp.def) { msg.textContent = 'This coupon code is not recognised.'; msg.classList.add('bad'); }
    else if (!has) { msg.textContent = 'Add a service to use this coupon.'; }
    else { msg.textContent = 'Coupon applied. The business will verify it when your order is received.'; msg.classList.add('ok'); }

    // Sticky mobile button count
    var badge = $('#stickyCount');
    badge.textContent = c.lines.length;
    badge.classList.toggle('d-none', !has);

    if (focusSel) { var f = $(focusSel); if (f) f.focus(); }
  }

  /* ---- cart events ---- */
  $('#serviceGrid').addEventListener('click', function (e) {
    var btn = e.target.closest('[data-add]');
    if (!btn) return;
    var card = btn.closest('.service-card');
    addToCart(selectedOption(card).id);
    var old = btn.innerHTML;
    btn.innerHTML = '<i class="bi bi-check-lg me-1" aria-hidden="true"></i>Added';
    setTimeout(function () { btn.innerHTML = old; }, 1100);
  });
  $('#serviceGrid').addEventListener('change', function (e) {
    if (e.target.matches('[data-opt-select]')) updateCardPrice(e.target.closest('.service-card'));
  });

  $('#cartList').addEventListener('click', function (e) {
    var b = e.target.closest('button[data-act]');
    if (!b) return;
    var id = b.getAttribute('data-id'), o = OPTIONS[id].opt, step = unitCfg(o.unit).step, act = b.getAttribute('data-act');
    if (act === 'remove') { cart.delete(id); render(); $('#cartLive').textContent = o.label + ' removed.'; return; }
    var cur = cart.get(id);
    if (act === 'inc') cart.set(id, snap(cur + step, o.unit));
    if (act === 'dec') {
      if (cur - step < unitCfg(o.unit).min) { cart.delete(id); render(); $('#cartLive').textContent = o.label + ' removed.'; return; }
      cart.set(id, snap(cur - step, o.unit));
    }
    render('button[data-act="' + act + '"][data-id="' + id + '"]');
  });
  $('#cartList').addEventListener('change', function (e) {
    if (!e.target.matches('input[data-act="set"]')) return;
    var id = e.target.getAttribute('data-id');
    cart.set(id, snap(e.target.value, OPTIONS[id].opt.unit));   // fixes bad or too-small values
    render();
  });

  /* --------------------------------------------------- 4. Booking form */
  var form = $('#bookingForm');
  var FIELDS = ['fullName', 'mobile', 'address', 'area', 'pin', 'pickupDate', 'timeSlot', 'delivery', 'notes', 'understand'];
  var todayISO = function () { return isoLocal(new Date()); };

  function fillFormOptions() {
    var d = $('#delivery');
    d.innerHTML = '<option value="">Select delivery preference</option>' + C.deliveryOptions.map(function (o) {
      return '<option value="' + esc(o.id) + '">' + esc(o.label) + '</option>';
    }).join('');

    var min = new Date(), max = new Date();
    max.setDate(max.getDate() + (C.bookingWindowDays || 30));
    $('#pickupDate').min = isoLocal(min);
    $('#pickupDate').max = isoLocal(max);
    refreshSlots();
  }

  // Slots for today that start too soon are disabled.
  function refreshSlots() {
    var sel = $('#timeSlot'), keep = sel.value, date = $('#pickupDate').value, now = new Date();
    var nowMin = now.getHours() * 60 + now.getMinutes(), lead = (C.minLeadHours || 0) * 60;
    sel.innerHTML = '<option value="">Select a time slot</option>' + C.timeSlots.map(function (s) {
      var gone = date === todayISO() && (s.startHour * 60 - nowMin) < lead;
      return '<option value="' + esc(s.id) + '"' + (gone ? ' disabled' : '') + '>' + esc(s.label) + (gone ? ' - not available today' : '') + '</option>';
    }).join('');
    if (keep && !$('#timeSlot option[value="' + keep + '"]').disabled) sel.value = keep;
  }

  function normMobile(v) {
    var d = String(v).replace(/\D/g, '');
    if (d.length === 12 && d.indexOf('91') === 0) d = d.slice(2);
    else if (d.length === 11 && d.charAt(0) === '0') d = d.slice(1);
    return d;
  }

  // Each validator returns '' (OK) or an error message. pin may return {html:...}.
  var VALIDATE = {
    fullName: function (v) {
      v = v.trim();
      if (!v) return 'Please enter your full name.';
      if (!/^[\p{L}][\p{L}\s.'-]{1,59}$/u.test(v)) return 'Please use letters only (2 to 60 characters).';
      return '';
    },
    mobile: function (v) {
      if (!v.trim()) return 'Please enter your mobile number.';
      if (!/^[6-9]\d{9}$/.test(normMobile(v))) return 'Enter a valid 10-digit Indian mobile number starting with 6, 7, 8 or 9.';
      return '';
    },
    address: function (v) {
      v = v.trim();
      if (!v) return 'Please enter your pickup address.';
      if (v.length < 10) return 'Please enter the full address (at least 10 characters).';
      return '';
    },
    area: function (v) {
      v = v.trim();
      if (!v) return 'Please enter your area or locality.';
      if (v.length < 2) return 'Please enter a longer area name.';
      return '';
    },
    pin: function (v) {
      v = v.trim();
      if (!v) return 'Please enter your PIN code.';
      if (!/^[1-9]\d{5}$/.test(v)) return 'A PIN code has 6 digits and does not start with 0.';
      if (!Object.prototype.hasOwnProperty.call(C.pinCodes, v)) {
        return { html: 'Sorry, we do not list PIN code ' + esc(v) + ' in our service area yet. ' +
          '<a href="' + esc(waLink('Hi, can you pick up laundry from PIN code ' + v + '?')) + '" target="_blank" rel="noopener">Message us on WhatsApp</a> and we will see how we can help.' };
      }
      return '';
    },
    pickupDate: function (v) {
      if (!v) return 'Please choose a pickup date.';
      if (!/^\d{4}-\d{2}-\d{2}$/.test(v) || isNaN(new Date(v + 'T00:00:00'))) return 'Please enter a valid date.';
      if (v < todayISO()) return 'Pickup date cannot be in the past.';
      if (v > $('#pickupDate').max) return 'Please choose a date within the next ' + (C.bookingWindowDays || 30) + ' days.';
      return '';
    },
    timeSlot: function (v) {
      if (!v) return 'Please choose a pickup time slot.';
      var opt = $('#timeSlot option[value="' + v + '"]');
      if (opt && opt.disabled) return 'That slot is no longer available today. Please choose another.';
      return '';
    },
    delivery: function (v) {
      return v ? '' : 'Please choose a delivery preference.';
    },
    notes: function (v) {
      var d = C.deliveryOptions.filter(function (o) { return o.id === $('#delivery').value; })[0];
      if (d && d.needsNote && v.trim().length < 10) return 'Please write the delivery address here, since it is different from the pickup address.';
      return '';
    },
    understand: function () {
      return $('#understand').checked ? '' : 'Please tick this box to continue.';
    }
  };

  function setError(id, err) {
    var el = $('#' + id), box = $('#' + id + '-err');
    if (!box) return;
    if (err) {
      if (typeof err === 'object') box.innerHTML = err.html; else box.textContent = err;
      el.classList.add('is-invalid');
      el.setAttribute('aria-invalid', 'true');
      el.setAttribute('aria-describedby', id + '-err');
    } else {
      el.classList.remove('is-invalid');
      el.removeAttribute('aria-invalid');
      el.removeAttribute('aria-describedby');
      box.textContent = '';
    }
  }
  function validateField(id) {
    var el = $('#' + id), err = VALIDATE[id](el.value);
    setError(id, err);
    return !err;
  }
  function validateAll() {
    var firstBad = null;
    FIELDS.forEach(function (id) {
      if (!validateField(id) && !firstBad) firstBad = id;
    });
    var alertBox = $('#formAlert'), msg = '';
    if (cart.size === 0) msg = 'Please add at least one service to your order. <a href="#services">Browse services</a>.';
    else if (firstBad) msg = 'Please check the highlighted fields and try again.';
    if (msg) { alertBox.innerHTML = msg; alertBox.classList.remove('d-none'); }
    else alertBox.classList.add('d-none');
    return { ok: !msg && !firstBad, firstBad: firstBad };
  }

  // Live feedback: validate on blur (if filled) and re-check while fixing
  FIELDS.forEach(function (id) {
    var el = $('#' + id);
    el.addEventListener('blur', function () { if (el.type === 'checkbox' || el.value.trim()) validateField(id); });
    el.addEventListener(el.type === 'checkbox' || el.tagName === 'SELECT' ? 'change' : 'input', function () {
      if (el.classList.contains('is-invalid')) validateField(id);
    });
  });
  $('#pin').addEventListener('input', function (e) { e.target.value = e.target.value.replace(/\D/g, ''); render(); });
  $('#coupon').addEventListener('input', function () { render(); });
  $('#pickupDate').addEventListener('change', function () {
    refreshSlots();
    if ($('#timeSlot').classList.contains('is-invalid')) validateField('timeSlot');
  });
  $('#delivery').addEventListener('change', function () {
    if ($('#notes').classList.contains('is-invalid')) validateField('notes');
  });

  /* ----------------------------------- 5. Review summary + WhatsApp */
  var reviewModal = null;
  var lastKey = '', lastRef = '', lastMessage = '', lastUrl = '';

  function readForm() {
    var del = C.deliveryOptions.filter(function (o) { return o.id === $('#delivery').value; })[0];
    var slot = C.timeSlots.filter(function (s) { return s.id === $('#timeSlot').value; })[0];
    return {
      name: $('#fullName').value.trim().replace(/\s+/g, ' '),
      mobile: normMobile($('#mobile').value),
      address: oneLine($('#address').value),
      area: oneLine($('#area').value),
      pin: $('#pin').value.trim(),
      date: $('#pickupDate').value,
      slot: slot ? slot.label : '',
      delivery: del ? del.label : '',
      notes: oneLine($('#notes').value)
    };
  }

  function reviewHTML(d, c) {
    var dl = function (rows) {
      return '<dl>' + rows.filter(function (r) { return r[1]; }).map(function (r) {
        return '<dt>' + esc(r[0]) + '</dt><dd>' + esc(r[1]) + '</dd>';
      }).join('') + '</dl>';
    };
    var warn = WA_OK ? '' :
      '<div class="alert alert-warning small">Test mode: the business WhatsApp number is not set in <code>config.js</code> yet, so WhatsApp will open without a recipient.</div>';
    return warn +
      '<div class="summary-block"><h3>Your details</h3>' + dl([['Name', d.name], ['Mobile', '+91 ' + d.mobile],
        ['Address', d.address], ['Area', d.area], ['PIN code', d.pin]]) + '</div>' +
      '<div class="summary-block"><h3>Pickup &amp; delivery</h3>' + dl([['Pickup date', prettyDate(d.date)], ['Time slot', d.slot],
        ['Delivery', d.delivery], ['Instructions', d.notes], ['Coupon', c.coupon && c.coupon.def ? c.coupon.code : '']]) + '</div>' +
      '<div class="summary-block"><h3>Services</h3><ul class="summary-lines">' + c.lines.map(function (l) {
        return '<li><span>' + esc(l.opt.label) + '<br><small class="text-muted">' + esc(fmtQty(l.qty, l.opt.unit)) + ' &times; ' + esc(priceText(l.opt)) +
          (l.opt.startingAt ? ' (to be confirmed)' : '') + '</small></span><strong>' + esc(money(l.total)) + '</strong></li>';
      }).join('') + '</ul></div>' +
      '<div class="totals mt-0"><dl class="mb-0">' + totalsHTML(c) + '</dl></div>' +
      '<p class="small text-muted mt-3 mb-0">This is an estimate. Pressing the button opens WhatsApp with this message ready. You still need to press Send, and the order is accepted only when the business confirms it.</p>';
  }

  function makeRef() {
    var chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789', out = '', n = new Date();
    var arr = new Uint8Array(4);
    if (window.crypto && window.crypto.getRandomValues) window.crypto.getRandomValues(arr);
    else for (var i = 0; i < 4; i++) arr[i] = Math.floor(Math.random() * 256);
    for (var j = 0; j < 4; j++) out += chars[arr[j] % chars.length];
    return (C.referencePrefix || 'ORD') + '-' + String(n.getFullYear()).slice(2) + pad(n.getMonth() + 1) + pad(n.getDate()) + '-' + out;
  }

  // Builds the WhatsApp text. "{REF}" is replaced once the reference is known.
  function buildTemplate(d, c) {
    var L = [];
    L.push('*New order request - ' + C.brandName + '*');
    L.push('Reference: {REF}');
    L.push('');
    L.push('*Customer*');
    L.push('Name: ' + d.name);
    L.push('Mobile: +91 ' + d.mobile);
    L.push('');
    L.push('*Pickup*');
    L.push('Address: ' + d.address);
    L.push('Area: ' + d.area);
    L.push('PIN code: ' + d.pin);
    L.push('Date: ' + prettyDate(d.date));
    L.push('Time slot: ' + d.slot);
    L.push('Delivery: ' + d.delivery);
    L.push('');
    L.push('*Services*');
    c.lines.forEach(function (l, i) {
      L.push((i + 1) + '. ' + l.opt.label + ': ' + fmtQty(l.qty, l.opt.unit) + ' x ' + money(l.opt.price) + '/' + unitCfg(l.opt.unit).short +
        ' = ' + money(l.total) + (l.opt.startingAt ? ' (starting price, to be confirmed)' : ''));
    });
    L.push('');
    L.push('Subtotal: ' + money(c.subtotal));
    if (c.minAdj > 0) L.push('Minimum order top-up: ' + money(c.minAdj));
    if (c.discount > 0) L.push('Coupon ' + c.coupon.code + ': -' + money(c.discount));
    L.push('Pickup & delivery fee: ' + (c.fee === 0 ? 'Free' : money(c.fee)));
    L.push('*Estimated total: ' + money(c.total) + '*');
    if (c.coupon && !c.coupon.def) L.push('Coupon entered (not recognised): ' + c.coupon.code);
    if (d.notes) { L.push(''); L.push('Special instructions: ' + d.notes); }
    L.push('');
    L.push('_Estimate only. Final price to be confirmed after inspection');
    return L.join('\n');
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var res = validateAll();
    if (!res.ok) {
      var target = res.firstBad ? $('#' + res.firstBad) : $('#formAlert');
      target.focus();
      return;
    }
    var d = readForm(), c = calc();
    $('#reviewBody').innerHTML = reviewHTML(d, c);
    if (window.bootstrap) {
      reviewModal = reviewModal || window.bootstrap.Modal.getOrCreateInstance($('#reviewModal'));
      reviewModal.show();
    } else if (window.confirm('Send this order request on WhatsApp?\n\n' + $('#reviewBody').textContent.replace(/\s+/g, ' '))) {
      sendOrder();
    }
  });

  function sendOrder() {
    var res = validateAll();                           // 1. validate again
    if (!res.ok) { if (reviewModal) reviewModal.hide(); return; }
    var d = readForm(), c = calc();
    var template = buildTemplate(d, c);
    if (template === lastKey) { finish(template); return; }   // same order already saved: just reopen WhatsApp
    var btn = $('#confirmWhatsapp'); btn.disabled = true;
    // 2. save the order in the database (server recalculates every price)
    fetch('api/order.php', {
      method: 'POST', headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ name: d.name, mobile: d.mobile, address: d.address, area: d.area, pin: d.pin, date: d.date,
        slot: $('#timeSlot').value, delivery: $('#delivery').value, notes: d.notes, coupon: $('#coupon').value.trim(),
        items: c.lines.map(function (l) { return { id: l.opt.id, qty: l.qty }; }) })
    }).then(function (r) { return r.json(); }).then(function (j) {
      btn.disabled = false;
      if (!j.ok) { failSave(j.error); return; }
      lastRef = j.ref; lastKey = template; finish(template);
    }).catch(function () { btn.disabled = false; failSave('Could not reach the server. Please check your internet and try again.'); });
  }
  function failSave(msg) {
    if (reviewModal) reviewModal.hide();
    var box = $('#formAlert'); box.textContent = msg; box.classList.remove('d-none'); box.focus();
  }
  function finish(template) {
    lastMessage = template.replace('{REF}', lastRef);                         // 3. readable message
    lastUrl = waLink(lastMessage);                                            // 4+5. wa.me link, URL-encoded
    window.open(lastUrl, '_blank', 'noopener');
    if (reviewModal) reviewModal.hide();

    // 6. show the reference on the page. Never says "order placed".
    $('#orderRef').textContent = lastRef;
    $('#reopenWhatsapp').href = lastUrl;
    var warn = $('#configWarn');
    if (!WA_OK) {
      if (!warn) {
        warn = document.createElement('p');
        warn.id = 'configWarn';
        warn.className = 'alert alert-warning small';
        warn.textContent = 'Test mode: the business WhatsApp number is not set in config.js yet. WhatsApp opened without a recipient, so this request will not reach the business.';
        $('#orderReadyNote').after(warn);
      }
    } else if (warn) warn.remove();
    var box = $('#orderReady');
    box.classList.remove('d-none');
    box.scrollIntoView({ block: 'center' });
    box.focus({ preventScroll: true });
  }
  $('#confirmWhatsapp').addEventListener('click', sendOrder);

  $('#copyMessage').addEventListener('click', function () {
    var status = $('#copyStatus');
    function done(ok) { status.textContent = ok ? 'Message copied. You can paste it into WhatsApp.' : 'Could not copy. Please use the Open WhatsApp button.'; }
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(lastMessage).then(function () { done(true); }, function () { done(false); });
    } else {
      var t = document.createElement('textarea');
      t.value = lastMessage; document.body.appendChild(t); t.select();
      var ok = false; try { ok = document.execCommand('copy'); } catch (err) { /* ignore */ }
      t.remove(); done(ok);
    }
  });

  $('#startNew').addEventListener('click', function () {
    form.reset();
    cart.clear();
    FIELDS.forEach(function (id) { setError(id, ''); });
    $('#formAlert').classList.add('d-none');
    $('#orderReady').classList.add('d-none');
    $('#copyStatus').textContent = '';
    lastKey = ''; lastRef = ''; lastMessage = ''; lastUrl = '';
    refreshSlots(); render();
    $('#booking').scrollIntoView();
  });

  /* ------------------------------------------------------------ Start-up */
  // Close the mobile menu after tapping a link
  $$('#mainNav a').forEach(function (a) {
    a.addEventListener('click', function () {
      var nav = $('#mainNav');
      if (window.bootstrap && nav.classList.contains('show')) window.bootstrap.Collapse.getOrCreateInstance(nav).hide();
    });
  });

  // Hide the sticky mobile button while the booking section is on screen
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (entries) {
      $('#stickyBook').classList.toggle('is-hidden', entries[0].isIntersecting);
    }).observe($('#booking'));
  }

  fillStatic();
  renderServices();
  renderPricing();
  renderServiceArea();
  renderPolicies();
  fillFormOptions();
  render();
})();
