/**
 * WP Admin JS: Interactive Monthly Schedule, Custom Per-Date Time Slots,
 * Holiday Toggle, Bulk Month Generator, Lead Status Quick-Update & PayPal Link Rows
 */
(function () {
  'use strict';

  var CFG = window.MCAdminConfig || {};

  function postAdmin(action, data, cb) {
    var fd = new FormData();
    fd.append('action', action);
    fd.append('nonce', CFG.nonce || '');
    Object.keys(data || {}).forEach(function (k) {
      if (Array.isArray(data[k])) {
        data[k].forEach(function (v) { fd.append(k + '[]', v); });
      } else {
        fd.append(k, data[k]);
      }
    });
    fetch(CFG.ajaxUrl, { method: 'POST', body: fd })
      .then(function (r) { return r.json(); })
      .then(cb)
      .catch(function () {});
  }

  function esc(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  /* =========================================================================
   * 1. LEADS TABLE QUICK STATUS DROPDOWN
   * ========================================================================= */
  document.querySelectorAll('.mc-status-select').forEach(function (sel) {
    sel.addEventListener('change', function () {
      var payload = { booking_id: sel.getAttribute('data-booking-id') };
      payload[sel.getAttribute('data-field')] = sel.value;
      sel.disabled = true;
      postAdmin('mc_admin_update_booking_status', payload, function () {
        sel.disabled = false;
      });
    });
  });

  /* =========================================================================
   * 2. PAYPAL LINKS REPEATER TABLE
   * ========================================================================= */
  var ppTbody = document.getElementById('mc-paypal-tbody');
  var addPpBtn = document.getElementById('mc-add-pp-row');
  if (ppTbody && addPpBtn) {
    addPpBtn.addEventListener('click', function () {
      var idx = ppTbody.querySelectorAll('tr').length + Date.now().toString().slice(-3);
      var courseOpts = '<option value="0">All Courses / General</option>' + (CFG.courses || []).map(function (c) {
        return '<option value="' + c.id + '">' + esc(c.short_title) + '</option>';
      }).join('');

      var tr = document.createElement('tr');
      tr.innerHTML = '<td><input type="hidden" name="pp_id[' + idx + ']" value=""><input type="text" class="widefat" name="pp_label[' + idx + ']" placeholder="e.g., Deposit (£50)"></td>'
        + '<td><input type="text" class="widefat" name="pp_amount[' + idx + ']" placeholder="50.00"></td>'
        + '<td><select class="widefat" name="pp_course_id[' + idx + ']">' + courseOpts + '</select></td>'
        + '<td><input type="url" class="widefat" name="pp_url[' + idx + ']" placeholder="https://www.paypal.com/..."></td>'
        + '<td><input type="text" class="widefat" name="pp_note[' + idx + ']" placeholder="Optional note"></td>'
        + '<td style="text-align:center;"><input type="checkbox" name="pp_primary[]" value="' + idx + '"></td>'
        + '<td style="text-align:center;"><input type="checkbox" name="pp_active[]" value="' + idx + '" checked></td>'
        + '<td><button type="button" class="button mc-del-pp-row">&times;</button></td>';
      ppTbody.appendChild(tr);
    });

    ppTbody.addEventListener('click', function (e) {
      if (e.target.classList.contains('mc-del-pp-row')) {
        e.target.closest('tr').remove();
      }
    });
  }

  /* =========================================================================
   * 2B. DASHBOARD IMAGES GALLERY MANAGER (WP MEDIA LIBRARY MULTI-SELECT)
   * ========================================================================= */
  var galGrid = document.getElementById('mc-admin-gallery-grid');
  var galAddBtns = [document.getElementById('mc-gallery-add-btn'), document.getElementById('mc-gallery-add-btn-2')].filter(Boolean);
  if (galGrid && galAddBtns.length) {
    var mediaFrame = null;
    galAddBtns.forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        if (!window.wp || !window.wp.media) return;
        if (!mediaFrame) {
          mediaFrame = window.wp.media({
            title: 'Select Clinic Gallery Photos',
            button: { text: 'Add Selected Photos to Gallery' },
            multiple: true,
            library: { type: 'image' }
          });
          mediaFrame.on('select', function () {
            var emptyNote = document.getElementById('mc-gallery-empty-note');
            if (emptyNote) emptyNote.style.display = 'none';
            var selection = mediaFrame.state().get('selection');
            selection.each(function (attachment) {
              var att = attachment.toJSON();
              var thumb = (att.sizes && (att.sizes.medium || att.sizes.thumbnail)) ? (att.sizes.medium || att.sizes.thumbnail).url : att.url;
              var cap = att.caption || att.title || 'Maxis Healthcare Phlebotomy Training';
              var card = document.createElement('div');
              card.className = 'mc-admin-gal-card';
              card.innerHTML = '<img src="' + esc(thumb) + '" alt="">'
                + '<input type="hidden" name="gal_id[]" value="' + esc(att.id) + '">'
                + '<input type="hidden" name="gal_url[]" value="' + esc(att.url) + '">'
                + '<input type="text" name="gal_caption[]" class="widefat" value="' + esc(cap) + '" placeholder="Photo caption (shown in lightbox)">'
                + '<div class="mc-admin-gal-actions">'
                + '<button type="button" class="button mc-gal-left" title="Move Left">&larr;</button>'
                + '<button type="button" class="button mc-gal-right" title="Move Right">&rarr;</button>'
                + '<button type="button" class="button mc-gal-remove" style="color:#b91c1c;">Remove</button>'
                + '</div>';
              galGrid.appendChild(card);
            });
          });
        }
        mediaFrame.open();
      });
    });

    galGrid.addEventListener('click', function (e) {
      var card = e.target.closest('.mc-admin-gal-card');
      if (!card) return;
      if (e.target.classList.contains('mc-gal-remove')) {
        card.remove();
      } else if (e.target.classList.contains('mc-gal-left') && card.previousElementSibling) {
        galGrid.insertBefore(card, card.previousElementSibling);
      } else if (e.target.classList.contains('mc-gal-right') && card.nextElementSibling) {
        galGrid.insertBefore(card.nextElementSibling, card);
      }
    });
  }

  /* =========================================================================
   * 2C. TOP BAR NOTIFICATIONS REPEATER
   * ========================================================================= */
  var tbTbody = document.getElementById('mc-topbar-tbody');
  var addTbBtn = document.getElementById('mc-add-tb-row');
  if (tbTbody && addTbBtn) {
    addTbBtn.addEventListener('click', function () {
      var idx = tbTbody.querySelectorAll('tr').length + Date.now().toString().slice(-3);
      var tr = document.createElement('tr');
      tr.innerHTML = '<td><input type="text" class="widefat" name="tb_badge[' + idx + ']" placeholder="NEW DATES"></td>'
        + '<td><select class="widefat" name="tb_color[' + idx + ']"><option value="blue">Blue</option><option value="green">Green</option></select></td>'
        + '<td><input type="text" class="widefat" name="tb_prefix[' + idx + ']" placeholder="Announcement text..."></td>'
        + '<td><input type="text" class="widefat" name="tb_hl_text[' + idx + ']" placeholder="Clickable highlight..."></td>'
        + '<td><input type="url" class="widefat" name="tb_hl_url[' + idx + ']" placeholder="https://..."></td>'
        + '<td><input type="text" class="widefat" name="tb_suffix[' + idx + ']" placeholder="Extra text..."></td>'
        + '<td style="text-align:center;"><input type="checkbox" name="tb_countdown[]" value="' + idx + '"></td>'
        + '<td style="text-align:center;"><input type="checkbox" name="tb_active[]" value="' + idx + '" checked></td>'
        + '<td><button type="button" class="button mc-del-tb-row">&times;</button></td>';
      tbTbody.appendChild(tr);
    });
    tbTbody.addEventListener('click', function (e) {
      if (e.target.classList.contains('mc-del-tb-row')) {
        e.target.closest('tr').remove();
      }
    });
  }

  /* =========================================================================
   * 2D. GRADUATE REVIEWS REPEATER
   * ========================================================================= */
  var revTbody = document.getElementById('mc-reviews-tbody');
  var addRevBtn = document.getElementById('mc-add-rev-row');
  if (revTbody && addRevBtn) {
    addRevBtn.addEventListener('click', function () {
      var idx = revTbody.querySelectorAll('tr').length + Date.now().toString().slice(-3);
      var tr = document.createElement('tr');
      tr.innerHTML = '<td><input type="text" class="widefat" name="rev_name[' + idx + ']" placeholder="Graduate Name"></td>'
        + '<td><input type="text" class="widefat" name="rev_role[' + idx + ']" value="Verified Graduate" placeholder="Role / Badge"></td>'
        + '<td><select class="widefat" name="rev_rating[' + idx + ']"><option value="5" selected>5 ★</option><option value="4">4 ★</option><option value="3">3 ★</option><option value="2">2 ★</option><option value="1">1 ★</option></select></td>'
        + '<td><textarea class="widefat" rows="2" name="rev_text[' + idx + ']" placeholder="Write graduate testimonial..."></textarea></td>'
        + '<td style="text-align:center;"><input type="checkbox" name="rev_active[]" value="' + idx + '" checked></td>'
        + '<td><button type="button" class="button mc-del-rev-row">&times;</button></td>';
      revTbody.appendChild(tr);
    });
    revTbody.addEventListener('click', function (e) {
      if (e.target.classList.contains('mc-del-rev-row')) {
        e.target.closest('tr').remove();
      }
    });
  }

  /* =========================================================================
   * 2E. VIDEO TESTIMONIALS REPEATER
   * ========================================================================= */
  var vidTbody = document.getElementById('mc-videos-tbody');
  var addVidBtn = document.getElementById('mc-add-vid-row');
  if (vidTbody && addVidBtn) {
    addVidBtn.addEventListener('click', function () {
      var idx = vidTbody.querySelectorAll('tr').length + Date.now().toString().slice(-3);
      var tr = document.createElement('tr');
      tr.innerHTML = '<td><span class="mc-muted" style="font-size:11px;">Saves preview</span></td>'
        + '<td><input type="text" class="widefat" name="vid_url[' + idx + ']" placeholder="https://www.youtube.com/watch?v=..."></td>'
        + '<td><input type="text" class="widefat" name="vid_title[' + idx + ']" placeholder="Graduate Testimonial Title"></td>'
        + '<td><input type="text" class="widefat" name="vid_subtitle[' + idx + ']" value="Maxis Healthcare · Verified Graduate Video"></td>'
        + '<td style="text-align:center;"><input type="checkbox" name="vid_active[]" value="' + idx + '" checked></td>'
        + '<td><button type="button" class="button mc-del-vid-row">&times;</button></td>';
      vidTbody.appendChild(tr);
    });
    vidTbody.addEventListener('click', function (e) {
      if (e.target.classList.contains('mc-del-vid-row')) {
        e.target.closest('tr').remove();
      }
    });
  }

  /* =========================================================================
   * 3. MONTHLY SCHEDULE, CUSTOM PER-DATE SLOTS & HOLIDAY MANAGER
   * ========================================================================= */
  var app = document.getElementById('mc-schedule-app');
  if (!app) return;

  var calGrid = document.getElementById('mc-admin-cal-grid');
  var calTitle = document.getElementById('mc-cal-month-title');
  var prevBtn = document.getElementById('mc-cal-prev');
  var nextBtn = document.getElementById('mc-cal-next');
  var selDateLabel = document.getElementById('mc-selected-date-label');
  var inspectorBody = document.getElementById('mc-inspector-body');
  var holidayBox = document.getElementById('mc-holiday-box');
  var holidayToggle = document.getElementById('mc-holiday-toggle');
  var holidayTitle = document.getElementById('mc-holiday-title');
  var saveHolidayBtn = document.getElementById('mc-save-holiday-btn');
  var daySlotsList = document.getElementById('mc-day-slots-list');
  var addSlotForm = document.getElementById('mc-add-slot-form');
  var bulkForm = document.getElementById('mc-bulk-schedule-form');
  var bulkRows = document.getElementById('mc-bulk-slots-rows');
  var addBulkRowBtn = document.getElementById('mc-add-bulk-slot-row');
  var bulkFeedback = document.getElementById('mc-bulk-feedback');

  var currentMonthData = window.MCInitialAdminMonth || null;
  var selectedDate = '';

  function courseNameById(cid) {
    cid = parseInt(cid || 0, 10);
    if (!cid) return 'All Courses';
    var found = (CFG.courses || []).find(function (c) { return c.id === cid; });
    return found ? found.short_title : ('Course #' + cid);
  }

  function renderAdminCalendar(data) {
    currentMonthData = data;
    calTitle.textContent = data.label;

    var html = '';
    var pad = (data.first_dow || 1) - 1;
    for (var i = 0; i < pad; i++) {
      html += '<div class="mc-cal-cell is-empty-pad"></div>';
    }

    Object.keys(data.days).forEach(function (iso) {
      var d = data.days[iso];
      var cls = 'mc-cal-cell';
      if (d.is_holiday) cls += ' is-holiday';
      if (iso === selectedDate) cls += ' is-selected';

      html += '<div class="' + cls + '" data-date="' + iso + '">';
      html += '<div class="mc-cal-daynum">' + d.day + (d.is_today ? ' <small style="color:#005EB8;">Today</small>' : '') + '</div>';

      if (d.is_holiday) {
        html += '<div class="mc-cal-pill-holiday">Holiday: ' + esc(d.holiday_title) + '</div>';
      } else if (d.slots && d.slots.length) {
        d.slots.forEach(function (sl) {
          html += '<div class="mc-cal-pill-slot">' + esc(sl.start_time) + '–' + esc(sl.end_time) + ' (' + sl.booked_count + '/' + sl.capacity + ')</div>';
        });
      }
      html += '</div>';
    });

    calGrid.innerHTML = html;

    calGrid.querySelectorAll('.mc-cal-cell[data-date]').forEach(function (cell) {
      cell.addEventListener('click', function () {
        selectDay(cell.getAttribute('data-date'));
      });
    });

    if (selectedDate && data.days[selectedDate]) {
      selectDay(selectedDate);
    }
  }

  function selectDay(iso) {
    selectedDate = iso;
    calGrid.querySelectorAll('.mc-cal-cell').forEach(function (c) {
      c.classList.toggle('is-selected', c.getAttribute('data-date') === iso);
    });

    var d = currentMonthData && currentMonthData.days ? currentMonthData.days[iso] : null;
    if (!d) return;

    var dt = new Date(iso + 'T12:00:00');
    selDateLabel.textContent = dt.toLocaleDateString('en-GB', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
    inspectorBody.style.display = 'block';

    holidayToggle.checked = !!d.is_holiday;
    holidayTitle.value = d.holiday_title || '';
    holidayBox.classList.toggle('is-active', !!d.is_holiday);

    if (!d.slots || !d.slots.length) {
      daySlotsList.innerHTML = '<p class="mc-muted" style="margin:0;">No custom time slots scheduled on this date yet. Add one below.</p>';
    } else {
      daySlotsList.innerHTML = d.slots.map(function (sl) {
        return '<div class="mc-day-slot-item">'
          + '<div><strong>' + esc(sl.time_label) + '</strong><br>'
          + '<small class="mc-muted">' + esc(courseNameById(sl.course_id)) + ' · ' + sl.booked_count + ' / ' + sl.capacity + ' seats booked</small></div>'
          + '<button type="button" class="button mc-delete-slot-btn" data-slot-id="' + sl.id + '">Remove</button>'
          + '</div>';
      }).join('');

      daySlotsList.querySelectorAll('.mc-delete-slot-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          postAdmin('mc_admin_delete_slot', {
            slot_id: btn.getAttribute('data-slot-id'),
            month: currentMonthData.month
          }, function (res) {
            if (res && res.success) renderAdminCalendar(res.data.month);
          });
        });
      });
    }
  }

  function loadAdminMonth(ym) {
    calTitle.textContent = 'Loading...';
    postAdmin('mc_admin_get_month', { month: ym }, function (res) {
      if (res && res.success) renderAdminCalendar(res.data);
    });
  }

  prevBtn.addEventListener('click', function () {
    if (currentMonthData) loadAdminMonth(currentMonthData.prev_month);
  });
  nextBtn.addEventListener('click', function () {
    if (currentMonthData) loadAdminMonth(currentMonthData.next_month);
  });

  saveHolidayBtn.addEventListener('click', function () {
    if (!selectedDate) return;
    postAdmin('mc_admin_toggle_holiday', {
      date: selectedDate,
      is_holiday: holidayToggle.checked ? '1' : '0',
      title: holidayTitle.value || 'Clinic Closed / Holiday'
    }, function (res) {
      if (res && res.success) renderAdminCalendar(res.data.month);
    });
  });

  addSlotForm.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!selectedDate) return;
    postAdmin('mc_admin_add_slot', {
      slot_date: selectedDate,
      start_time: addSlotForm.querySelector('[name="start_time"]').value,
      end_time: addSlotForm.querySelector('[name="end_time"]').value,
      time_label: addSlotForm.querySelector('[name="time_label"]').value,
      capacity: addSlotForm.querySelector('[name="capacity"]').value,
      course_id: addSlotForm.querySelector('[name="course_id"]').value
    }, function (res) {
      if (res && res.success) {
        addSlotForm.querySelector('[name="time_label"]').value = '';
        renderAdminCalendar(res.data.month);
      }
    });
  });

  // Bulk Monthly Schedule Generator.
  if (addBulkRowBtn && bulkRows) {
    addBulkRowBtn.addEventListener('click', function () {
      var clone = bulkRows.querySelector('.mc-bulk-slot-row').cloneNode(true);
      clone.querySelector('.bs-start').value = '13:30';
      clone.querySelector('.bs-end').value = '17:30';
      clone.querySelector('.bs-label').value = '01:30 PM – 05:30 PM (Afternoon Clinic)';
      bulkRows.appendChild(clone);
    });

    bulkRows.addEventListener('click', function (e) {
      if (e.target.classList.contains('mc-remove-bulk-row') && bulkRows.querySelectorAll('.mc-bulk-slot-row').length > 1) {
        e.target.closest('.mc-bulk-slot-row').remove();
      }
    });
  }

  if (bulkForm) {
    bulkForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var weekdays = [];
      bulkForm.querySelectorAll('input[name="weekdays[]"]:checked').forEach(function (cb) {
        weekdays.push(cb.value);
      });
      var slots = [];
      bulkRows.querySelectorAll('.mc-bulk-slot-row').forEach(function (row) {
        slots.push({
          start_time: row.querySelector('.bs-start').value,
          end_time: row.querySelector('.bs-end').value,
          time_label: row.querySelector('.bs-label').value,
          capacity: row.querySelector('.bs-cap').value,
          course_id: row.querySelector('.bs-course').value
        });
      });

      bulkFeedback.textContent = 'Generating monthly slots...';
      postAdmin('mc_admin_bulk_generate', {
        start_date: bulkForm.querySelector('[name="start_date"]').value,
        end_date: bulkForm.querySelector('[name="end_date"]').value,
        weekdays: weekdays,
        slots: JSON.stringify(slots)
      }, function (res) {
        if (res && res.success) {
          bulkFeedback.textContent = 'Done! Created ' + res.data.created + ' time slots (' + res.data.skipped_holidays + ' holiday date(s) skipped).';
          renderAdminCalendar(res.data.month);
        } else {
          bulkFeedback.textContent = (res && res.data && res.data.message) ? res.data.message : 'Error generating slots.';
        }
      });
    });
  }

  var holidayRangeForm = document.getElementById('mc-holiday-range-form');
  var holidayRangeFeedback = document.getElementById('mc-holiday-range-feedback');
  if (holidayRangeForm) {
    holidayRangeForm.addEventListener('submit', function (e) {
      e.preventDefault();
      holidayRangeFeedback.textContent = 'Blocking holiday dates...';
      postAdmin('mc_admin_add_holiday_range', {
        start_date: holidayRangeForm.querySelector('[name="h_start"]').value,
        end_date: holidayRangeForm.querySelector('[name="h_end"]').value,
        title: holidayRangeForm.querySelector('[name="h_title"]').value
      }, function (res) {
        if (res && res.success) {
          holidayRangeFeedback.textContent = 'Blocked ' + res.data.count + ' holiday date(s). Students can no longer select them.';
          renderAdminCalendar(res.data.month);
        } else {
          holidayRangeFeedback.textContent = (res && res.data && res.data.message) ? res.data.message : 'Could not block holiday dates.';
        }
      });
    });
  }

  if (currentMonthData) {
    renderAdminCalendar(currentMonthData);
    var firstDayKey = Object.keys(currentMonthData.days)[0];
    if (firstDayKey) selectDay(firstDayKey);
  }
})();
