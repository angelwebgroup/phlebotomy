/**
 * Maxis Clinic Booking — Lightweight Vanilla JS (Zero jQuery)
 * Handles:
 *  1. Rotating Top Notification Bar + Live Rolling Countdown (no currency clutter)
 *  2. Persistent PPC UTM / GCLID / FBCLID / Referrer / Source-Page tracking
 *  3. Interactive Monthly Calendar & Dynamic Per-Date Custom Time Slots
 *  4. Multi-PayPal Link auto-selection by Course
 *  5. Single Global Booking Form submission (inline & drawer) + dataLayer / Google Ads events
 *  6. Google Reviews 3-card interactive carousel + FAQ accordions + Mobile menu
 */
(function () {
  'use strict';

  var CFG = window.MCBookingConfig || {};

  /* =========================================================================
   * 1. ROTATING TOP NOTIFICATION BAR & ROLLING COUNTDOWN
   * ========================================================================= */
  (function initTopBar() {
    var slides = document.querySelectorAll('.mc-notif-slide');
    var prev = document.getElementById('mc-notif-prev');
    var next = document.getElementById('mc-notif-next');
    if (slides.length > 1) {
      var idx = 0;
      var show = function (n) {
        idx = (n + slides.length) % slides.length;
        slides.forEach(function (s, i) { s.classList.toggle('is-active', i === idx); });
      };
      if (prev) prev.addEventListener('click', function () { show(idx - 1); });
      if (next) next.addEventListener('click', function () { show(idx + 1); });
      setInterval(function () { show(idx + 1); }, 7000);
    }

    // Supports both Fixed End Date & Evergreen Rolling Hours per notification slide.
    document.querySelectorAll('.mc-notif-timer').forEach(function (timerEl) {
      var valEl = timerEl.querySelector('.mc-notif-timer-val') || timerEl;
      var fixedIso = timerEl.getAttribute('data-countdown-end') || '';
      var rollHrs = parseInt(timerEl.getAttribute('data-rolling-hours') || '0', 10);
      var nid = timerEl.getAttribute('data-notif-id') || 'default';
      var endTs = 0;

      if (fixedIso) {
        endTs = Date.parse(fixedIso) || 0;
      } else if (rollHrs > 0) {
        var key = 'mc_notif_roll_' + nid + '_' + rollHrs;
        endTs = parseInt(localStorage.getItem(key) || '0', 10);
        if (!endTs || endTs < Date.now() + 60000) {
          endTs = Date.now() + rollHrs * 3600 * 1000;
          try { localStorage.setItem(key, String(endTs)); } catch (e) { }
        }
      }

      if (!endTs) return;

      var tick = function () {
        var diff = Math.max(0, Math.floor((endTs - Date.now()) / 1000));
        if (diff === 0 && !fixedIso && rollHrs > 0) {
          endTs = Date.now() + rollHrs * 3600 * 1000;
          diff = rollHrs * 3600;
        }
        var d = Math.floor(diff / 86400);
        var h = String(Math.floor((diff % 86400) / 3600)).padStart(2, '0');
        var m = String(Math.floor((diff % 3600) / 60)).padStart(2, '0');
        var s = String(diff % 60).padStart(2, '0');
        valEl.textContent = d > 0
          ? ('Ends in ' + d + 'd ' + h + 'h : ' + m + 'm : ' + s + 's')
          : ('Ends in ' + h + 'h : ' + m + 'm : ' + s + 's');
      };
      tick();
      setInterval(tick, 1000);
    });
  })();

  /* =========================================================================
   * 2. PERSISTENT PPC ATTRIBUTION (survives clicking across pages)
   * ========================================================================= */
  var PPC_KEY = 'mc_ppc_attribution_v1';

  function capturePPCAttribution() {
    var params = new URLSearchParams(window.location.search);
    var stored = {};
    try { stored = JSON.parse(sessionStorage.getItem(PPC_KEY) || '{}') || {}; } catch (e) { stored = {}; }

    ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid'].forEach(function (k) {
      var val = params.get(k);
      if (val) stored[k] = val;
    });

    if (!stored.landing_url) stored.landing_url = window.location.href;
    if (!stored.referrer_url && document.referrer && document.referrer.indexOf(window.location.origin) !== 0) {
      stored.referrer_url = document.referrer;
    }
    try { sessionStorage.setItem(PPC_KEY, JSON.stringify(stored)); } catch (e) { }
    return stored;
  }

  var ppcData = capturePPCAttribution();

  /* =========================================================================
   * 3. BOOKING WIDGET CONTROLLER
   * ========================================================================= */
  var monthCache = {};
  if (CFG.initialCalendar && CFG.initialCalendar.month) {
    monthCache[CFG.initialCalendar.month + '|0'] = CFG.initialCalendar;
  }

  function fetchMonth(ym, courseId, cb) {
    var key = ym + '|' + (courseId || 0);
    if (monthCache[key]) { cb(monthCache[key]); return; }
    var fd = new FormData();
    fd.append('action', 'mc_get_calendar_month');
    fd.append('nonce', CFG.nonce || '');
    fd.append('month', ym);
    fd.append('course_id', courseId || 0);

    fetch(CFG.ajaxUrl, { method: 'POST', body: fd })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (res && res.success && res.data) {
          monthCache[key] = res.data;
          cb(res.data);
        }
      })
      .catch(function () { });
  }

  function escapeHtml(str) {
    return String(str || '')
      .replace(/&/g, '&amp;').replace(/</g, '&lt;')
      .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  function initWidget(root) {
    var form = root.querySelector('.mc-booking-form');
    if (!form) return;

    var calGrid = root.querySelector('.mc-bcal-grid');
    var calTitle = root.querySelector('.mc-bcal-month');
    var prevBtn = root.querySelector('.mc-bcal-prev');
    var nextBtn = root.querySelector('.mc-bcal-next');
    var slotsBox = root.querySelector('.mc-slots-box');
    var dtTrigger = root.querySelector('.mc-dt-trigger');
    var dtPanel = root.querySelector('.mc-dt-panel');
    var dtValueEl = root.querySelector('.mc-dt-value');
    var dtSubEl = root.querySelector('.mc-dt-sub');
    var dtDoneBtn = root.querySelector('.mc-dt-done');
    var dateInput = form.querySelector('input[name="booking_date"]');
    var slotInput = form.querySelector('input[name="slot_id"]');
    var paypalSelect = form.querySelector('select[name="paypal_link_id"]');
    var errorBox = form.querySelector('.mc-form-error');
    var submitBtn = form.querySelector('.mc-submit-btn');
    var successBox = root.querySelector('.mc-inline-success');

    var state = {
      month: CFG.initialMonth || new Date().toISOString().slice(0, 7),
      monthData: null,
      courseId: parseInt(form.getAttribute('data-default-course') || '0', 10) || 0,
      selectedDate: '',
      selectedSlotId: 0,
      selectedTimeLabel: ''
    };

    function setPickerOpen(open) {
      if (!dtPanel || !dtTrigger) return;
      dtPanel.hidden = !open;
      dtTrigger.classList.toggle('is-open', open);
      dtTrigger.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    function updateDtTriggerSummary() {
      if (!dtTrigger || !dtValueEl || !dtSubEl) return;
      if (state.selectedDate && state.selectedSlotId) {
        var dtObj = new Date(state.selectedDate + 'T12:00:00');
        var niceDate = dtObj.toLocaleDateString('en-GB', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' });
        dtValueEl.textContent = niceDate + (state.selectedTimeLabel ? ' • ' + state.selectedTimeLabel : '');
        dtSubEl.textContent = 'Click to change clinic date or time slot';
        dtTrigger.classList.add('has-value');
      } else {
        dtValueEl.textContent = 'Select Date & Time';
        dtSubEl.textContent = 'Click to open live clinic calendar & custom time slots';
        dtTrigger.classList.remove('has-value');
      }
    }

    if (dtTrigger) {
      dtTrigger.addEventListener('click', function () {
        setPickerOpen(dtPanel && dtPanel.hidden);
      });
    }
    if (dtDoneBtn) {
      dtDoneBtn.addEventListener('click', function () {
        setPickerOpen(false);
      });
    }

    function syncHiddenTracking() {
      var map = {
        source_page_url: window.location.href,
        source_page_title: document.title,
        utm_source: ppcData.utm_source || '',
        utm_medium: ppcData.utm_medium || '',
        utm_campaign: ppcData.utm_campaign || '',
        utm_term: ppcData.utm_term || '',
        utm_content: ppcData.utm_content || '',
        gclid: ppcData.gclid || '',
        fbclid: ppcData.fbclid || '',
        landing_url: ppcData.landing_url || window.location.href,
        referrer_url: ppcData.referrer_url || ''
      };
      Object.keys(map).forEach(function (name) {
        var el = form.querySelector('input[name="' + name + '"]');
        if (el) el.value = map[name];
      });
    }
    syncHiddenTracking();

    function syncPaypalOptions(courseId) {
      if (!paypalSelect || !Array.isArray(CFG.paypalLinks)) return;
      var matched = CFG.paypalLinks.filter(function (lk) {
        var cid = parseInt(lk.course_id || 0, 10);
        return cid === 0 || cid === courseId;
      });
      if (!matched.length) matched = CFG.paypalLinks;

      matched.sort(function (a, b) {
        var aScore = (parseInt(a.course_id || 0, 10) === courseId ? 2 : 0) + (a.is_primary ? 1 : 0);
        var bScore = (parseInt(b.course_id || 0, 10) === courseId ? 2 : 0) + (b.is_primary ? 1 : 0);
        return bScore - aScore;
      });

      paypalSelect.innerHTML = matched.map(function (lk) {
        var amt = lk.amount ? ' — £' + lk.amount : '';
        return '<option value="' + escapeHtml(lk.id) + '">' + escapeHtml(lk.label) + (lk.label.indexOf('£') === -1 ? escapeHtml(amt) : '') + '</option>';
      }).join('');
    }

    var pills = form.querySelectorAll('.mc-course-pill');
    function selectCourse(courseId, reloadCal) {
      state.courseId = parseInt(courseId || 0, 10) || 0;
      pills.forEach(function (pill) {
        var radio = pill.querySelector('input[type="radio"]');
        var isMatch = radio && parseInt(radio.value, 10) === state.courseId;
        pill.classList.toggle('is-selected', !!isMatch);
        if (radio && isMatch) radio.checked = true;
      });
      syncPaypalOptions(state.courseId);
      if (reloadCal) loadMonth(state.month, '', 0);
    }

    pills.forEach(function (pill) {
      pill.addEventListener('click', function () {
        var radio = pill.querySelector('input[type="radio"]');
        if (radio) selectCourse(radio.value, true);
      });
    });

    function renderSlotsForDate(isoDate, preselectSlotId) {
      if (!slotsBox) return;
      var dayObj = state.monthData && state.monthData.days ? state.monthData.days[isoDate] : null;
      if (!dayObj || !dayObj.bookable || !dayObj.slots || !dayObj.slots.length) {
        state.selectedDate = '';
        state.selectedSlotId = 0;
        state.selectedTimeLabel = '';
        dateInput.value = '';
        slotInput.value = '';
        updateDtTriggerSummary();
        slotsBox.innerHTML = '<div class="mc-slots-placeholder">Select an available blue date above to view its custom clinic time slots.</div>';
        return;
      }

      var openSlots = dayObj.slots.filter(function (s) { return s.status === 'active' && !s.is_full; });
      var html = '<div class="mc-slot-options">';
      openSlots.forEach(function (s, idx) {
        var isChosen = preselectSlotId ? (s.id === preselectSlotId) : (idx === 0);
        if (isChosen) {
          state.selectedSlotId = s.id;
          state.selectedTimeLabel = s.time_label;
          slotInput.value = String(s.id);
        }
        html += '<button type="button" class="mc-slot-btn' + (isChosen ? ' is-selected' : '') + '" data-slot-id="' + s.id + '" data-time-label="' + escapeHtml(s.time_label) + '">'
          + '<span class="mc-slot-btn-time">' + escapeHtml(s.time_label) + '</span>'
          + '<span class="mc-slot-btn-seats">' + s.remaining + ' seat' + (s.remaining === 1 ? '' : 's') + ' left</span>'
          + '</button>';
      });
      html += '</div>';
      slotsBox.innerHTML = html;
      updateDtTriggerSummary();

      slotsBox.querySelectorAll('.mc-slot-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          slotsBox.querySelectorAll('.mc-slot-btn').forEach(function (b) { b.classList.remove('is-selected'); });
          btn.classList.add('is-selected');
          state.selectedSlotId = parseInt(btn.getAttribute('data-slot-id'), 10);
          state.selectedTimeLabel = btn.getAttribute('data-time-label') || '';
          slotInput.value = String(state.selectedSlotId);
          updateDtTriggerSummary();
        });
      });
    }

    function renderCalendar(data, preselectDate, preselectSlotId) {
      state.monthData = data;
      state.month = data.month;
      if (calTitle) calTitle.textContent = data.label;
      if (!calGrid) return;

      var html = '';
      var pad = (data.first_dow || 1) - 1;
      for (var p = 0; p < pad; p++) html += '<div></div>';

      var firstBookable = '';
      Object.keys(data.days).forEach(function (iso) {
        var d = data.days[iso];
        if (d.bookable && !firstBookable) firstBookable = iso;
        var cls = 'mc-bcal-day';
        var titleAttr = '';
        if (d.is_holiday) {
          cls += ' is-holiday';
          titleAttr = ' title="' + escapeHtml(d.holiday_title || 'Clinic Holiday') + '"';
        } else if (d.bookable) {
          cls += ' is-available';
          titleAttr = ' title="' + d.open_seats + ' seats open"';
        }
        html += '<button type="button" class="' + cls + '" data-date="' + iso + '"' + (d.bookable ? '' : ' disabled') + titleAttr + '>' + d.day + '</button>';
      });

      calGrid.innerHTML = html;
      calGrid.querySelectorAll('.mc-bcal-day.is-available').forEach(function (btn) {
        btn.addEventListener('click', function () { pickDate(btn.getAttribute('data-date'), 0); });
      });

      var targetDate = (preselectDate && data.days[preselectDate] && data.days[preselectDate].bookable)
        ? preselectDate
        : ((state.selectedDate && data.days[state.selectedDate] && data.days[state.selectedDate].bookable) ? state.selectedDate : firstBookable);

      if (targetDate) pickDate(targetDate, preselectSlotId || 0);
      else renderSlotsForDate('', 0);
    }

    function pickDate(isoDate, preselectSlotId) {
      state.selectedDate = isoDate;
      dateInput.value = isoDate;
      calGrid.querySelectorAll('.mc-bcal-day').forEach(function (b) {
        b.classList.toggle('is-selected', b.getAttribute('data-date') === isoDate);
      });
      renderSlotsForDate(isoDate, preselectSlotId);
    }

    function loadMonth(ym, preselectDate, preselectSlotId) {
      if (calTitle) calTitle.textContent = 'Loading...';
      fetchMonth(ym, state.courseId, function (data) {
        renderCalendar(data, preselectDate, preselectSlotId);
      });
    }

    if (prevBtn) prevBtn.addEventListener('click', function () { if (state.monthData && state.monthData.prev_month) loadMonth(state.monthData.prev_month, '', 0); });
    if (nextBtn) nextBtn.addEventListener('click', function () { if (state.monthData && state.monthData.next_month) loadMonth(state.monthData.next_month, '', 0); });

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (errorBox) { errorBox.textContent = ''; errorBox.classList.remove('is-visible'); }

      if (!dateInput.value || !slotInput.value) {
        setPickerOpen(true);
        if (errorBox) {
          errorBox.textContent = 'Please select an available clinic date and time slot above.';
          errorBox.classList.add('is-visible');
        }
        return;
      }

      syncHiddenTracking();
      var origText = submitBtn ? submitBtn.textContent : '';
      if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'Reserving Your Clinic Slot...'; }

      var fd = new FormData(form);
      fd.append('action', 'mc_submit_booking');
      fd.append('nonce', CFG.nonce || '');

      fetch(CFG.ajaxUrl, { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res || !res.success) {
            var msg = (res && res.data && res.data.message) ? res.data.message : 'Please check your details and try again.';
            if (errorBox) { errorBox.textContent = msg; errorBox.classList.add('is-visible'); }
            if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = origText; }
            return;
          }

          var d = res.data;
          window.dataLayer = window.dataLayer || [];
          window.dataLayer.push({
            event: 'course_booking',
            booking_ref: d.booking_ref,
            course_name: d.course_title,
            value: d.course_price || 0,
            currency: 'GBP',
            clinic_date: d.booking_date,
            clinic_time: d.booking_time
          });
          window.dataLayer.push({
            event: 'booking_lead_submitted',
            booking_ref: d.booking_ref,
            course_name: d.course_title,
            value: d.course_price || 0,
            currency: 'GBP'
          });
          if (typeof window.gtag === 'function' && CFG.adsConversionId && CFG.adsLabel) {
            window.gtag('event', 'conversion', {
              send_to: CFG.adsConversionId + '/' + CFG.adsLabel,
              value: d.course_price || 0,
              currency: 'GBP',
              transaction_id: d.booking_ref
            });
          }
          if (typeof window.fbq === 'function') {
            window.fbq('track', 'Lead', { content_name: d.course_title, value: d.course_price || 0, currency: 'GBP' });
          }

          if (CFG.redirectMode === 'thank_you' && d.thank_you_url) {
            window.location.href = d.thank_you_url;
            return;
          }

          form.style.display = 'none';
          if (successBox) {
            successBox.querySelector('.mc-res-ref').textContent = d.booking_ref;
            successBox.querySelector('.mc-res-course').textContent = d.course_title;
            successBox.querySelector('.mc-res-datetime').textContent = d.booking_date + ' • ' + d.booking_time;
            var ppBtn = successBox.querySelector('.mc-res-paypal-btn');
            if (ppBtn) {
              ppBtn.href = d.paypal_url || '#';
              ppBtn.style.display = d.paypal_url ? 'inline-flex' : 'none';
            }
            successBox.classList.add('is-visible');
          }
        })
        .catch(function () {
          if (errorBox) {
            errorBox.textContent = 'Network error. Please try again or call ' + (CFG.clinicPhone || '0203 004 9772') + '.';
            errorBox.classList.add('is-visible');
          }
          if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = origText; }
        });
    });

    root._mcPreselect = function (opts) {
      opts = opts || {};
      if (opts.courseId) selectCourse(opts.courseId, false);
      if (opts.date) {
        loadMonth(opts.date.slice(0, 7), opts.date, opts.slotId || 0);
        setPickerOpen(true);
      } else {
        loadMonth(state.month, '', 0);
      }
    };

    if (!state.courseId && pills.length) {
      var firstRadio = pills[0].querySelector('input[type="radio"]');
      if (firstRadio) state.courseId = parseInt(firstRadio.value, 10) || 0;
    }
    selectCourse(state.courseId, false);
    if (CFG.initialCalendar && CFG.initialCalendar.days) {
      renderCalendar(CFG.initialCalendar, '', 0);
      if (state.courseId > 0) {
        fetchMonth(state.month, state.courseId, function (data) {
          renderCalendar(data, state.selectedDate, state.selectedSlotId);
        });
      }
    } else {
      loadMonth(state.month, '', 0);
    }
  }

  document.querySelectorAll('.mc-booking-widget').forEach(initWidget);

  /* =========================================================================
   * 4. GLOBAL BOOKING DRAWER & QUICK-BOOK TRIGGERS
   * ========================================================================= */
  var drawerOverlay = document.getElementById('mc-booking-drawer');
  var drawerWidget = drawerOverlay ? drawerOverlay.querySelector('.mc-booking-widget') : null;

  function openBookingDrawer(opts) {
    if (!drawerOverlay) return;
    drawerOverlay.classList.add('is-open');
    document.body.style.overflow = 'hidden';
    if (drawerWidget && typeof drawerWidget._mcPreselect === 'function') {
      drawerWidget._mcPreselect(opts || {});
    }
  }
  function closeBookingDrawer() {
    if (!drawerOverlay) return;
    drawerOverlay.classList.remove('is-open');
    document.body.style.overflow = '';
  }

  document.querySelectorAll('[data-open-booking]').forEach(function (trigger) {
    trigger.addEventListener('click', function (e) {
      var courseId = parseInt(trigger.getAttribute('data-course-id') || '0', 10);
      var date = trigger.getAttribute('data-date') || '';
      var slotId = parseInt(trigger.getAttribute('data-slot-id') || '0', 10);
      var inlineSection = document.querySelector('#book-now .mc-booking-widget');

      if (trigger.getAttribute('data-prefer-inline') === '1' && inlineSection && typeof inlineSection._mcPreselect === 'function') {
        e.preventDefault();
        inlineSection._mcPreselect({ courseId: courseId, date: date, slotId: slotId });
        inlineSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return;
      }

      e.preventDefault();
      openBookingDrawer({ courseId: courseId, date: date, slotId: slotId });
    });
  });

  if (drawerOverlay) {
    drawerOverlay.addEventListener('click', function (e) {
      if (e.target === drawerOverlay || e.target.closest('.mc-drawer-close')) closeBookingDrawer();
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeBookingDrawer(); });
  }

  /* =========================================================================
   * 5. STUDENT REVIEWS SMOOTH DRAG & SWIPE AUTO-SLIDE CAROUSEL (ZERO JUMP)
   * ========================================================================= */
  document.querySelectorAll('.mc-greviews-slider-wrap').forEach(function (wrap) {
    var viewport = wrap.querySelector('.mc-stories-viewport');
    var track = wrap.querySelector('.mc-stories-carousel-track');
    var cards = Array.prototype.slice.call(wrap.querySelectorAll('.mc-greview-card'));
    var prevBtn = wrap.querySelector('.mc-rev-prev');
    var nextBtn = wrap.querySelector('.mc-rev-next');
    var dotsWrap = wrap.querySelector('.mc-carousel-dots');
    if (!cards.length) return;

    var autoplayMs = parseInt(wrap.getAttribute('data-autoplay') || '5000', 10);
    var page = 0;
    var totalPages = 1;
    var timer = null;
    var isPaused = false;

    function getPerPage() {
      if (window.innerWidth <= 640) return 1;
      if (window.innerWidth <= 960) return 2;
      return 3;
    }

    function renderPagination() {
      if (!dotsWrap) return;
      dotsWrap.innerHTML = '';
      if (totalPages <= 8) {
        for (var i = 0; i < totalPages; i++) {
          (function (p) {
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'mc-carousel-dot' + (p === page ? ' is-active' : '');
            b.setAttribute('aria-label', 'Reviews slide ' + (p + 1));
            b.addEventListener('click', function () {
              page = p;
              update();
              restartAutoplay();
            });
            dotsWrap.appendChild(b);
          })(i);
        }
      } else {
        // Compact 5-dot window + clean numeric pill so mobile controls never overflow.
        var maxDots = 5;
        var half = Math.floor(maxDots / 2);
        var startDot = Math.max(0, Math.min(page - half, totalPages - maxDots));
        for (var d = startDot; d < startDot + maxDots; d++) {
          (function (p) {
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'mc-carousel-dot' + (p === page ? ' is-active' : '');
            b.setAttribute('aria-label', 'Reviews slide ' + (p + 1));
            b.addEventListener('click', function () {
              page = p;
              update();
              restartAutoplay();
            });
            dotsWrap.appendChild(b);
          })(d);
        }
        var counter = document.createElement('span');
        counter.className = 'mc-carousel-counter';
        counter.textContent = (page + 1) + ' / ' + totalPages;
        dotsWrap.appendChild(counter);
      }
    }

    function getBaseOffset() {
      if (!track || !cards.length) return 0;
      var perPage = getPerPage();
      var startIdx = Math.min(page * perPage, Math.max(0, cards.length - perPage));
      return cards[startIdx] ? cards[startIdx].offsetLeft : 0;
    }

    function applyTransform(extraDragX) {
      if (!track) return;
      var offset = getBaseOffset() - (extraDragX || 0);
      track.style.transform = 'translate3d(' + (-offset) + 'px, 0, 0)';
    }

    function update() {
      var perPage = getPerPage();
      totalPages = Math.max(1, Math.ceil(cards.length / perPage));
      if (page >= totalPages) page = 0;
      if (page < 0) page = totalPages - 1;

      if (viewport && track) {
        // Hardware-accelerated horizontal slider (all cards equal height, zero layout jump).
        applyTransform(0);
      } else {
        // Legacy fallback for non-viewport sliders.
        var start = page * perPage;
        var end = start + perPage;
        cards.forEach(function (c, i) {
          c.classList.toggle('is-hidden', i < start || i >= end);
        });
      }
      renderPagination();
    }

    function stopAutoplay() {
      if (timer) { clearInterval(timer); timer = null; }
    }

    function startAutoplay() {
      stopAutoplay();
      if (autoplayMs <= 0 || totalPages <= 1 || isPaused) return;
      timer = setInterval(function () {
        if (!document.hidden && !isPaused) {
          page++;
          update();
        }
      }, autoplayMs);
    }

    function restartAutoplay() {
      stopAutoplay();
      startAutoplay();
    }

    if (prevBtn) prevBtn.addEventListener('click', function () { page--; update(); restartAutoplay(); });
    if (nextBtn) nextBtn.addEventListener('click', function () { page++; update(); restartAutoplay(); });

    wrap.addEventListener('mouseenter', function () { isPaused = true; stopAutoplay(); });
    wrap.addEventListener('mouseleave', function () { isPaused = false; startAutoplay(); });
    wrap.addEventListener('focusin', function () { isPaused = true; stopAutoplay(); });
    wrap.addEventListener('focusout', function () { isPaused = false; startAutoplay(); });

    // Real-time Pointer / Mouse / Touch Drag with live card follow & smooth snap.
    if (viewport && track) {
      var dragging = false;
      var dragStartX = 0;
      var dragStartY = 0;
      var dragDeltaX = 0;
      var axisLocked = null;

      function onDragStart(clientX, clientY) {
        dragging = true;
        axisLocked = null;
        dragStartX = clientX;
        dragStartY = clientY;
        dragDeltaX = 0;
        isPaused = true;
        stopAutoplay();
        viewport.classList.add('is-dragging');
      }

      function onDragMove(clientX, clientY, e) {
        if (!dragging) return;
        var dx = clientX - dragStartX;
        var dy = clientY - dragStartY;
        if (axisLocked === null && (Math.abs(dx) > 6 || Math.abs(dy) > 6)) {
          axisLocked = Math.abs(dx) >= Math.abs(dy) ? 'x' : 'y';
        }
        if (axisLocked === 'y') {
          dragging = false;
          viewport.classList.remove('is-dragging');
          applyTransform(0);
          return;
        }
        if (axisLocked === 'x') {
          if (e && e.cancelable) e.preventDefault();
          dragDeltaX = dx;
          // Rubber-band resistance at first/last edges.
          if ((page === 0 && dragDeltaX > 0) || (page === totalPages - 1 && dragDeltaX < 0)) {
            dragDeltaX = dx * 0.35;
          }
          applyTransform(dragDeltaX);
        }
      }

      function onDragEnd() {
        if (!dragging) return;
        dragging = false;
        viewport.classList.remove('is-dragging');
        var threshold = Math.min(70, (viewport.clientWidth || 320) * 0.16);
        if (Math.abs(dragDeltaX) > threshold) {
          if (dragDeltaX < 0) {
            page = (page + 1) % totalPages;
          } else {
            page = (page - 1 + totalPages) % totalPages;
          }
        }
        dragDeltaX = 0;
        update();
        isPaused = false;
        startAutoplay();
      }

      // Mouse drag (Desktop).
      viewport.addEventListener('mousedown', function (e) {
        if (e.button !== 0) return;
        e.preventDefault();
        onDragStart(e.clientX, e.clientY);
      });
      window.addEventListener('mousemove', function (e) {
        if (!dragging) return;
        onDragMove(e.clientX, e.clientY, e);
      });
      window.addEventListener('mouseup', onDragEnd);

      // Finger touch drag (Mobile / Tablet).
      viewport.addEventListener('touchstart', function (e) {
        if (!e.touches || !e.touches[0]) return;
        onDragStart(e.touches[0].clientX, e.touches[0].clientY);
      }, { passive: true });
      viewport.addEventListener('touchmove', function (e) {
        if (!dragging || !e.touches || !e.touches[0]) return;
        onDragMove(e.touches[0].clientX, e.touches[0].clientY, e);
      }, { passive: false });
      viewport.addEventListener('touchend', onDragEnd, { passive: true });
      viewport.addEventListener('touchcancel', onDragEnd, { passive: true });
    }

    var resizeTimer = null;
    window.addEventListener('resize', function () {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(function () {
        update();
        restartAutoplay();
      }, 100);
    });

    update();
    startAutoplay();
  });

  // Bulletproof Sticky Header Admin-Bar Offset Sync + Scroll Shadow.
  var siteHeader = document.querySelector('.mc-header');
  function syncStickyHeader() {
    if (!siteHeader) return;
    var ab = document.getElementById('wpadminbar');
    var offset = 0;
    if (ab) {
      var abStyle = window.getComputedStyle(ab);
      var abRect = ab.getBoundingClientRect();
      if (abStyle.position === 'fixed' && abRect.bottom > 0) {
        offset = Math.round(abRect.bottom);
      } else if (abRect.bottom > 0) {
        offset = Math.round(abRect.bottom);
      }
    }
    document.documentElement.style.setProperty('--mc-adminbar-offset', offset + 'px');
    siteHeader.classList.toggle('is-scrolled', window.scrollY > 12);
  }
  syncStickyHeader();
  window.addEventListener('scroll', syncStickyHeader, { passive: true });
  window.addEventListener('resize', syncStickyHeader, { passive: true });

  // Mobile Off-Canvas Side Drawer (90% Width + Backdrop + Body Scroll Lock) & FAQ Accordions.
  var mobileToggle = document.getElementById('mc-mobile-toggle');
  var mobileMenu = document.getElementById('mc-mobile-menu');
  var mobileBackdrop = document.getElementById('mc-mobile-backdrop');
  var mobileClose = document.getElementById('mc-mobile-close');
  function setMobileMenu(open) {
    if (!mobileToggle || !mobileMenu) return;
    mobileMenu.classList.toggle('is-open', open);
    mobileToggle.classList.toggle('is-open', open);
    if (mobileBackdrop) mobileBackdrop.classList.toggle('is-open', open);
    document.body.classList.toggle('mc-drawer-open', open);
    mobileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
  }
  if (mobileToggle && mobileMenu) {
    mobileToggle.addEventListener('click', function (e) {
      e.stopPropagation();
      setMobileMenu(!mobileMenu.classList.contains('is-open'));
    });
    if (mobileClose) {
      mobileClose.addEventListener('click', function () { setMobileMenu(false); });
    }
    if (mobileBackdrop) {
      mobileBackdrop.addEventListener('click', function () { setMobileMenu(false); });
    }
    mobileMenu.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () { setMobileMenu(false); });
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && mobileMenu.classList.contains('is-open')) {
        setMobileMenu(false);
      }
    });
    window.addEventListener('resize', function () {
      if (window.innerWidth > 768 && mobileMenu.classList.contains('is-open')) {
        setMobileMenu(false);
      }
    });
  }
  document.querySelectorAll('.mc-faq-q').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var item = btn.closest('.mc-faq-item');
      if (item) {
        var open = item.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      }
    });
  });

  /* =========================================================================
   * 6. LIGHTWEIGHT CLICK-TO-PLAY YOUTUBE EMBEDS (ZERO PAGE-SPEED BLOAT)
   * ========================================================================= */
  function activateYoutube(el) {
    var vid = el.getAttribute('data-yt-id');
    if (!vid || el.querySelector('iframe')) return;
    el.innerHTML = '<iframe src="https://www.youtube-nocookie.com/embed/' + encodeURIComponent(vid) + '?autoplay=1&rel=0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Maxis Healthcare Video"></iframe>';
  }
  document.querySelectorAll('.mc-yt-facade').forEach(function (el) {
    el.addEventListener('click', function () { activateYoutube(el); });
    el.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); activateYoutube(el); }
    });
  });

  /* =========================================================================
   * 7. FULL-SIZE GALLERY LIGHTBOX (CLICK ANY IMAGE TO ZOOM + KEYBOARD NAV)
   * ========================================================================= */
  var lb = document.getElementById('mc-lightbox');
  var lbImg = document.getElementById('mc-lb-img');
  var lbCap = document.getElementById('mc-lb-caption');
  var lbCount = document.getElementById('mc-lb-counter');
  var galleryItems = Array.prototype.slice.call(document.querySelectorAll('.mc-gallery-item[data-lightbox-src]'));

  if (lb && lbImg && galleryItems.length) {
    var lbIdx = 0;

    function showLightbox(i) {
      lbIdx = (i + galleryItems.length) % galleryItems.length;
      var item = galleryItems[lbIdx];
      lbImg.src = item.getAttribute('data-lightbox-src') || '';
      lbImg.alt = item.getAttribute('data-lightbox-caption') || '';
      if (lbCap) lbCap.textContent = item.getAttribute('data-lightbox-caption') || '';
      if (lbCount) lbCount.textContent = (lbIdx + 1) + ' / ' + galleryItems.length;
      lb.hidden = false;
      document.body.style.overflow = 'hidden';
    }
    function closeLightbox() {
      lb.hidden = true;
      lbImg.src = '';
      document.body.style.overflow = '';
    }

    galleryItems.forEach(function (item, idx) {
      item.addEventListener('click', function () { showLightbox(idx); });
    });

    lb.addEventListener('click', function (e) {
      if (e.target === lb || e.target.closest('.mc-lb-close')) closeLightbox();
      else if (e.target.closest('.mc-lb-prev')) showLightbox(lbIdx - 1);
      else if (e.target.closest('.mc-lb-next')) showLightbox(lbIdx + 1);
    });

    document.addEventListener('keydown', function (e) {
      if (lb.hidden) return;
      if (e.key === 'Escape') closeLightbox();
      else if (e.key === 'ArrowLeft') showLightbox(lbIdx - 1);
      else if (e.key === 'ArrowRight') showLightbox(lbIdx + 1);
    });
  }

  /* =========================================================================
   * 8. SIMPLE CONTACT PAGE FORM (AJAX + SOURCE PAGE / PPC TRACKING)
   * ========================================================================= */
  var contactForm = document.getElementById('mc-simple-contact-form');
  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var errEl = document.getElementById('mc-contact-error');
      var okEl = document.getElementById('mc-contact-success');
      var btn = document.getElementById('mc-contact-submit');

      if (errEl) { errEl.textContent = ''; errEl.classList.remove('is-visible'); }
      if (okEl) { okEl.hidden = true; }

      var setVal = function (n, v) {
        var el = contactForm.querySelector('input[name="' + n + '"]');
        if (el) el.value = v || '';
      };
      setVal('source_page_url', window.location.href);
      setVal('source_page_title', document.title);
      setVal('utm_source', ppcData.utm_source);
      setVal('utm_medium', ppcData.utm_medium);
      setVal('utm_campaign', ppcData.utm_campaign);
      setVal('gclid', ppcData.gclid);
      setVal('fbclid', ppcData.fbclid);

      var orig = btn ? btn.textContent : 'Send Message →';
      if (btn) { btn.disabled = true; btn.textContent = 'Sending Message...'; }

      var fd = new FormData(contactForm);
      fd.append('action', 'mc_submit_contact');
      fd.append('nonce', CFG.nonce || '');

      fetch(CFG.ajaxUrl, { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (btn) { btn.disabled = false; btn.textContent = orig; }
          if (!res || !res.success) {
            if (errEl) {
              errEl.textContent = (res && res.data && res.data.message) ? res.data.message : 'Please check all required fields and try again.';
              errEl.classList.add('is-visible');
            }
            return;
          }
          contactForm.reset();
          if (okEl) {
            okEl.textContent = '✓ ' + (res.data.message || 'Thank you! Your message has been sent.');
            okEl.hidden = false;
          }
        })
        .catch(function () {
          if (btn) { btn.disabled = false; btn.textContent = orig; }
          if (errEl) {
            errEl.textContent = 'Network error. Please try again or call ' + (CFG.clinicPhone || '0203 004 9772') + '.';
            errEl.classList.add('is-visible');
          }
        });
    });
  }

  /* =========================================================================
   * 9. INTERACTIVE ELIGIBILITY CHECKER (MEDICAL £187 vs NON-MEDICAL £227)
   * ========================================================================= */
  document.querySelectorAll('.mc-elig-form').forEach(function (ef) {
    var sel = ef.querySelector('.mc-elig-select');
    var card = ef.closest('.mc-elig-card');
    var resBox = card ? card.querySelector('.mc-elig-result') : null;
    if (!sel || !resBox) return;

    ef.addEventListener('submit', function (e) {
      e.preventDefault();
      var val = sel.value;
      if (!val) {
        sel.focus();
        return;
      }
      var medId = parseInt(ef.getAttribute('data-med-id') || '0', 10);
      var nonMedId = parseInt(ef.getAttribute('data-nonmed-id') || '0', 10);

      if (val === 'medical') {
        resBox.innerHTML = '<div><strong>✓ You Qualify for: Medical Background Fast-Track Phlebotomy (£187.00)</strong>'
          + '<span>1-Day Intensive Theory + Dry Lab in London (W7 1LL) + Part Two Supervised Live Bloods.</span></div>'
          + '<button type="button" class="mc-btn mc-btn-primary mc-btn-sm" data-elig-book="' + medId + '">Reserve Your Seat (£187) &rarr;</button>';
      } else {
        resBox.innerHTML = '<div><strong>✓ You Qualify for: Non-Medical Beginners + Advance Phlebotomy (£227.00)</strong>'
          + '<span>Zero medical experience needed — 1-Day Foundation + Dry Lab + Part Two Supervised Live Bloods.</span></div>'
          + '<button type="button" class="mc-btn mc-btn-primary mc-btn-sm" data-elig-book="' + nonMedId + '">Reserve Your Seat (£227) &rarr;</button>';
      }
      resBox.hidden = false;

      var bookBtn = resBox.querySelector('[data-elig-book]');
      if (bookBtn) {
        bookBtn.addEventListener('click', function () {
          var cid = parseInt(bookBtn.getAttribute('data-elig-book') || '0', 10);
          var inlineSec = document.querySelector('#book-now .mc-booking-widget');
          if (inlineSec && typeof inlineSec._mcPreselect === 'function') {
            inlineSec._mcPreselect({ courseId: cid });
            inlineSec.scrollIntoView({ behavior: 'smooth', block: 'center' });
          } else {
            openBookingDrawer({ courseId: cid });
          }
        });
      }
    });
  });

  /* =========================================================================
   * 10. PPC LANDING PAGE: QUICK BROCHURE FORM, SCHEDULE FILTER & MICRO-EVENTS
   * ========================================================================= */
  var ppcForm = document.getElementById('mc-ppc-brochure-form');
  if (ppcForm) {
    ppcForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var errEl = document.getElementById('mc-ppc-error');
      var okEl = document.getElementById('mc-ppc-success');
      var btn = document.getElementById('mc-ppc-submit');
      if (errEl) { errEl.textContent = ''; errEl.classList.remove('is-visible'); }
      if (okEl) okEl.hidden = true;

      var setVal = function (n, v) {
        var el = ppcForm.querySelector('input[name="' + n + '"]');
        if (el) el.value = v || '';
      };
      setVal('source_page_url', window.location.href);
      setVal('source_page_title', document.title);
      setVal('utm_source', ppcData.utm_source);
      setVal('utm_medium', ppcData.utm_medium);
      setVal('utm_campaign', ppcData.utm_campaign);
      setVal('utm_term', ppcData.utm_term);
      setVal('utm_content', ppcData.utm_content);
      setVal('gclid', ppcData.gclid);
      setVal('fbclid', ppcData.fbclid);

      var orig = btn ? btn.textContent : 'Get Course Dates & Brochure →';
      if (btn) { btn.disabled = true; btn.textContent = 'Sending Course Dates...'; }

      var fd = new FormData(ppcForm);
      fd.append('action', 'mc_submit_ppc_brochure');
      fd.append('nonce', CFG.nonce || '');

      fetch(CFG.ajaxUrl, { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (btn) { btn.disabled = false; btn.textContent = orig; }
          if (!res || !res.success) {
            if (errEl) {
              errEl.textContent = (res && res.data && res.data.message) ? res.data.message : 'Please check all required fields.';
              errEl.classList.add('is-visible');
            }
            return;
          }
          ppcForm.reset();
          if (okEl) {
            okEl.textContent = '✓ ' + (res.data.message || 'Course dates & brochure sent!');
            okEl.hidden = false;
          }
          window.dataLayer = window.dataLayer || [];
          window.dataLayer.push({ event: 'generate_lead', form_type: 'ppc_brochure', lead_ref: res.data.ref || '' });
          if (typeof window.fbq === 'function') window.fbq('track', 'Lead', { content_name: 'PPC Brochure Request' });
        })
        .catch(function () {
          if (btn) { btn.disabled = false; btn.textContent = orig; }
          if (errEl) {
            errEl.textContent = 'Network error. Please call ' + (CFG.clinicPhone || '0203 004 9772') + '.';
            errEl.classList.add('is-visible');
          }
        });
    });
  }

  // Filterable Upcoming Dates tables (scoped per section — works on Homepage & PPC page).
  document.querySelectorAll('.mc-ppc-filters').forEach(function (group) {
    var btns = group.querySelectorAll('.mc-ppc-filter');
    var scope = group.closest('section') || document;
    btns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var target = btn.getAttribute('data-filter') || 'all';
        btns.forEach(function (b) { b.classList.toggle('is-active', b === btn); });
        scope.querySelectorAll('.mc-ppc-table tbody tr[data-row-type]').forEach(function (tr) {
          var rowType = tr.getAttribute('data-row-type');
          tr.classList.toggle('is-filtered-out', target !== 'all' && rowType !== target);
        });
      });
    });
  });

  // Micro-conversion tracking: tel_click & whatsapp_click for GTM / GA4.
  document.querySelectorAll('a[href^="tel:"]').forEach(function (a) {
    a.addEventListener('click', function () {
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({ event: 'tel_click', phone_number: a.getAttribute('href') });
    });
  });
  document.querySelectorAll('a[href*="wa.me"]').forEach(function (a) {
    a.addEventListener('click', function () {
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({ event: 'whatsapp_click', link_url: a.getAttribute('href') });
    });
  });
})();
