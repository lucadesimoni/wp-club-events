/* WP Club Events Simple — Public JS */
(function () {
  'use strict';

  /* ─── Events Hub: search + view switch + filter ───────────────────────── */
  function initHub(hub) {
    // Page builders re-render widgets in place; bind each hub only once.
    if (hub.dataset.ceReady) return;
    hub.dataset.ceReady = '1';

    var searchInput = hub.querySelector('.ce-hub-search-input');
    var switchBtns  = hub.querySelectorAll('.ce-view-switch-btn');
    var views       = hub.querySelectorAll('.ce-hub-view');
    var filterBtns  = hub.querySelectorAll('.ce-hub-filter .ce-filter-btn');
    var emptyMsg    = hub.querySelector('.ce-hub-empty');
    var storeKey    = 'ce_hub_view';
    var state = { q: '', category: '' };

    // Restore saved view.
    try {
      var saved = localStorage.getItem(storeKey);
      if (saved && hub.querySelector('.ce-hub-view[data-view="' + saved + '"]')) {
        setView(saved);
      }
    } catch (e) {}

    function setView(view) {
      var found = false;
      views.forEach(function (v) {
        var on = v.dataset.view === view;
        v.hidden = !on;
        if (on) found = true;
      });
      if (!found) return;
      switchBtns.forEach(function (b) {
        var on = b.dataset.view === view;
        b.classList.toggle('active', on);
        b.setAttribute('aria-selected', on ? 'true' : 'false');
      });
      try { localStorage.setItem(storeKey, view); } catch (e) {}
      applyFilter();
    }

    function matches(el) {
      if (state.q) {
        var hay = (el.getAttribute('data-search') || '').toLowerCase();
        if (hay.indexOf(state.q) === -1) return false;
      }
      if (state.category) {
        var cats = (el.getAttribute('data-category') || '').split(/\s+/);
        if (cats.indexOf(state.category) === -1) return false;
      }
      return true;
    }

    function applyFilter() {
      var items = hub.querySelectorAll('[data-search], [data-category]');
      items.forEach(function (el) {
        // Only filter leaf event items, not containers.
        if (!el.matches('.ce-tile-card, .ce-hub-list-item, .ce-timeline-item, .ce-cal-event')) return;
        el.classList.toggle('ce-filtered-out', !matches(el));
      });
      // Hide now-empty month groups in the timeline view.
      hub.querySelectorAll('.ce-month-group').forEach(function (g) {
        var any = g.querySelector('.ce-timeline-item:not(.ce-filtered-out)');
        g.classList.toggle('ce-filtered-out', !any);
      });
      // Empty message for the active view.
      if (emptyMsg) {
        var active = hub.querySelector('.ce-hub-view:not([hidden])');
        var visible = active ? active.querySelector('.ce-tile-card:not(.ce-filtered-out), .ce-hub-list-item:not(.ce-filtered-out), .ce-timeline-item:not(.ce-filtered-out), .ce-cal-event:not(.ce-filtered-out)') : null;
        var hasSearchable = active && active.querySelector('[data-search]');
        emptyMsg.hidden = !!visible || !hasSearchable;
      }
    }

    if (searchInput) {
      searchInput.addEventListener('input', function () {
        state.q = searchInput.value.trim().toLowerCase();
        applyFilter();
      });
    }
    switchBtns.forEach(function (b) {
      b.addEventListener('click', function () { setView(b.dataset.view); });
    });
    filterBtns.forEach(function (b) {
      b.addEventListener('click', function () {
        filterBtns.forEach(function (x) { x.classList.remove('active'); });
        b.classList.add('active');
        state.category = b.dataset.category || '';
        applyFilter();
      });
    });
  }

  /* ─── Filter bar ──────────────────────────────────────────────────────── */
  // One or two chip rows (category, group). Rows combine: an event shows when
  // it matches the active chip of every row.
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.ce-filter-btn');
    if (!btn) return;
    var bar = btn.closest('.ce-filter-bar');
    if (!bar || bar.classList.contains('ce-hub-filter')) return;
    var wrap = btn.closest('[data-ce-component]');
    if (!wrap) return;

    bar.querySelectorAll('.ce-filter-btn').forEach(function (b) {
      b.classList.remove('active');
      b.setAttribute('aria-pressed', 'false');
    });
    btn.classList.add('active');
    btn.setAttribute('aria-pressed', 'true');
    applyFilters(wrap);
  });

  // Phones: the chips fold behind a "Filter" button. The class is set here so
  // that without the script the chips stay visible.
  document.querySelectorAll('.ce-filter-toggle').forEach(function (toggle) {
    var wrap = toggle.closest('[data-ce-component]');
    if (wrap) wrap.classList.add('ce-filter-collapsible');
  });

  // Wide timeline: the sticky filter column stays below a fixed or sticky
  // site header (Astra, Spectra and most themes pin the header this way).
  var sides = document.querySelectorAll('.ce-timeline-wrap--side');
  if (sides.length) {
    var setStickyTop = function () {
      var bottom = 0;
      document.querySelectorAll('header, #masthead, .site-header, .ast-sticky-active').forEach(function (h) {
        var pos = getComputedStyle(h).position;
        if (pos !== 'fixed' && pos !== 'sticky') return;
        var r = h.getBoundingClientRect();
        if (r.top <= 1 && r.bottom > bottom && r.bottom < window.innerHeight / 2) bottom = r.bottom;
      });
      sides.forEach(function (w) { w.style.setProperty('--ce-sticky-top', Math.round(bottom + 24) + 'px'); });
    };
    setStickyTop();
    window.addEventListener('scroll', setStickyTop, { passive: true });
    window.addEventListener('resize', setStickyTop);
  }

  document.addEventListener('click', function (e) {
    var toggle = e.target.closest('.ce-filter-toggle');
    if (!toggle) return;
    var panel = document.getElementById(toggle.getAttribute('aria-controls'));
    if (!panel) return;
    var open = toggle.getAttribute('aria-expanded') !== 'true';
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    panel.classList.toggle('is-open', open);
  });

  function activeFilters(wrap) {
    var active = {};
    wrap.querySelectorAll('.ce-filter-bar').forEach(function (bar) {
      var on = bar.querySelector('.ce-filter-btn.active');
      if (on && on.dataset.category) active[bar.dataset.filterKey || 'category'] = on.dataset.category;
    });
    return active;
  }

  // Search box of a filterable view (timeline, cards, calendar).
  document.addEventListener('input', function (e) {
    var input = e.target.closest('.ce-filter-search .ce-hub-search-input');
    if (!input) return;
    var wrap = input.closest('[data-ce-component]');
    if (wrap) applyFilters(wrap);
  });

  function matchesFilters(el, active, q) {
    if (q && (el.dataset.search || '').indexOf(q) === -1) return false;
    return Object.keys(active).every(function (key) {
      return (el.dataset[key] || '').split(' ').indexOf(active[key]) !== -1;
    });
  }

  function applyFilters(wrap) {
    var active = activeFilters(wrap);
    var search = wrap.querySelector('.ce-filter-search .ce-hub-search-input');
    var q = search ? search.value.trim().toLowerCase() : '';
    var type = wrap.dataset.ceComponent;
    var selector = type === 'timeline' ? '.ce-timeline-item'
      : type === 'overview' ? '.ce-cal-event, .ce-list-item'
      : '.ce-card-item';
    var any = false;
    wrap.querySelectorAll(selector).forEach(function (el) {
      el.hidden = !matchesFilters(el, active, q);
      if (!el.hidden) any = true;
    });
    wrap.querySelectorAll('.ce-month-group').forEach(function (group) {
      group.hidden = !group.querySelector('.ce-timeline-item:not([hidden])');
    });
    wrap.querySelectorAll('.ce-cal-day').forEach(function (day) {
      day.classList.toggle('ce-cal-has-events', !!day.querySelector('.ce-cal-event:not([hidden])'));
    });
    var empty = wrap.querySelector('.ce-filter-empty');
    if (empty) empty.hidden = any;
    // Folded chips stay noticeable: the Filter button counts the active ones.
    var count = wrap.querySelector('.ce-filter-count');
    if (count) {
      var n = Object.keys(active).length;
      count.textContent = n;
      count.hidden = !n;
    }
  }

  /* ─── Copy to clipboard ───────────────────────────────────────────────── */
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.ce-copy-btn');
    if (!btn) return;
    var input = btn.parentElement.querySelector('input[type="text"]');
    if (!input) return;
    input.select();
    try {
      navigator.clipboard.writeText(input.value).then(function () {
        var orig = btn.textContent;
        btn.textContent = '✓ Copied';
        setTimeout(function () { btn.textContent = orig; }, 2000);
      });
    } catch (err) {
      document.execCommand('copy');
    }
  });

  /* ─── Sharing ─────────────────────────────────────────────────────────── */
  var I18N = (window.CE && window.CE.i18n) || {};

  function copyLink(url, onDone) {
    var done = onDone || function () {};
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(url).then(done).catch(function () { legacyCopy(url); done(); });
    } else {
      legacyCopy(url);
      done();
    }
  }
  function legacyCopy(text) {
    var ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    try { document.execCommand('copy'); } catch (e) {}
    document.body.removeChild(ta);
  }

  // Share popover — built once, reused for every share button.
  var pop = null;
  function buildPopover() {
    if (pop) return pop;
    pop = document.createElement('div');
    pop.className = 'ce-share-pop';
    pop.hidden = true;
    pop.innerHTML =
      '<a class="ce-share-pop-item" data-net="whatsapp" target="_blank" rel="noopener">' +
        '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15l-1.3 4.8 4.9-1.3A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-2.9.8.8-2.8-.2-.3A8 8 0 1 1 12 20zm4.4-6c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.5.1-.2.2-.6.8-.7.9-.1.2-.3.2-.5.1-.2-.1-1-.4-1.9-1.2-.7-.6-1.2-1.4-1.3-1.6-.1-.2 0-.4.1-.5l.4-.4c.1-.2.2-.3.2-.5 0-.2 0-.4-.1-.5l-.7-1.7c-.2-.4-.4-.4-.5-.4h-.5c-.2 0-.4.1-.6.3-.2.2-.8.8-.8 1.9 0 1.1.8 2.2.9 2.4.1.2 1.6 2.5 4 3.4.5.2 1 .4 1.3.5.6.2 1.1.1 1.5.1.5-.1 1.4-.6 1.6-1.1.2-.5.2-1 .1-1.1-.1-.1-.2-.1-.4-.2z"/></svg><span>WhatsApp</span></a>' +
      '<a class="ce-share-pop-item" data-net="facebook" target="_blank" rel="noopener">' +
        '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.5h-1.3c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.4 2.9h-2.3v7A10 10 0 0 0 22 12z"/></svg><span>Facebook</span></a>' +
      '<a class="ce-share-pop-item" data-net="email">' +
        '<svg viewBox="0 0 24 24" width="18" height="18" fill="none"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M4 7l8 6 8-6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg><span>E-Mail</span></a>' +
      '<button type="button" class="ce-share-pop-item" data-net="copy">' +
        '<svg viewBox="0 0 24 24" width="18" height="18" fill="none"><rect x="9" y="9" width="11" height="11" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M5 15V5a2 2 0 0 1 2-2h10" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg><span class="ce-share-copy-label">' + (I18N.copyLink || 'Copy link') + '</span></button>';
    document.body.appendChild(pop);
    return pop;
  }

  function closePopover() { if (pop) pop.hidden = true; }

  function openPopover(btn, url, title) {
    var p = buildPopover();
    p.querySelector('[data-net="whatsapp"]').href = 'https://wa.me/?text=' + encodeURIComponent(title + ' ' + url);
    p.querySelector('[data-net="facebook"]').href = 'https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(url);
    p.querySelector('[data-net="email"]').href    = 'mailto:?subject=' + encodeURIComponent(title) + '&body=' + encodeURIComponent(title + '\n\n' + url);
    p._url = url;

    p.hidden = false;
    var r = btn.getBoundingClientRect();
    var pw = p.offsetWidth, ph = p.offsetHeight;
    var top = r.bottom + window.scrollY + 8;
    var left = r.left + window.scrollX;
    // Keep within viewport horizontally.
    if (left + pw > window.scrollX + document.documentElement.clientWidth - 8) {
      left = r.right + window.scrollX - pw;
    }
    if (left < window.scrollX + 8) left = window.scrollX + 8;
    // Flip above if no room below.
    if (r.bottom + ph + 8 > document.documentElement.clientHeight) {
      top = r.top + window.scrollY - ph - 8;
    }
    p.style.top = top + 'px';
    p.style.left = left + 'px';
  }

  // Share trigger — native where available, popover otherwise.
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.ce-action-share');
    if (!btn) return;
    e.preventDefault();
    e.stopPropagation();

    var url   = btn.dataset.shareUrl   || window.location.href;
    var title = btn.dataset.shareTitle || document.title;

    if (navigator.share) {
      navigator.share({ title: title, url: url }).catch(function () {});
    } else {
      if (pop && !pop.hidden) { closePopover(); return; }
      openPopover(btn, url, title);
    }
  });

  // Popover item clicks (copy handled here; links navigate natively).
  document.addEventListener('click', function (e) {
    var item = e.target.closest('.ce-share-pop-item');
    if (!item) return;
    if (item.dataset.net === 'copy') {
      e.preventDefault();
      var label = item.querySelector('.ce-share-copy-label');
      copyLink(pop._url || window.location.href, function () {
        if (!label) return;
        var orig = label.textContent;
        label.textContent = I18N.linkCopied || 'Link copied!';
        setTimeout(function () { label.textContent = orig; closePopover(); }, 1200);
      });
    } else {
      closePopover();
    }
  });

  // Dismiss popover on outside click / escape / scroll.
  document.addEventListener('click', function (e) {
    if (!pop || pop.hidden) return;
    if (e.target.closest('.ce-share-pop') || e.target.closest('.ce-action-share')) return;
    closePopover();
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closePopover(); });
  window.addEventListener('scroll', closePopover, true);

  /* ─── Forms: subscribe, submit event, delete my event ─────────────────
   * Delegated from document, so forms rendered later (page builders,
   * popups) work too. Strings and the AJAX URL come from wp_localize_script.
   */
  function post(data) {
    return fetch((window.CE && CE.ajaxUrl) || '/wp-admin/admin-ajax.php', { method: 'POST', body: data })
      .then(function (r) { return r.json(); });
  }
  function showMsg(msg, ok, text) {
    if (!msg) return;
    msg.hidden = false;
    msg.className = 'ce-form-msg ' + (ok ? 'ce-form-msg--success' : 'ce-form-msg--error');
    msg.textContent = text;
  }

  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (form.matches('.ce-subscribe-form')) {
      e.preventDefault();
      var btn = form.querySelector('button[type="submit"]');
      var msg = form.querySelector('.ce-form-msg');
      btn.disabled = true;
      btn.textContent = I18N.subscribing || 'Subscribing…';
      var data = new FormData(form);
      var cats = Array.from(form.querySelectorAll('[name="categories[]"]:checked')).map(function (c) { return c.value; });
      data.set('categories', cats.join(','));
      var types = Array.from(form.querySelectorAll('[name="types[]"]:checked')).map(function (c) { return c.value; });
      data.set('types', types.join(','));
      data.set('action', 'ce_subscribe');
      data.set('nonce', form.querySelector('[name="ce_subscribe_nonce_field"]').value);
      post(data).then(function (res) {
        showMsg(msg, res.success, res.data);
        if (res.success) {
          form.reset();
          btn.textContent = I18N.subscribed || 'Subscribed!';
        } else {
          btn.disabled = false;
          btn.textContent = I18N.subscribe || 'Subscribe';
        }
      }).catch(function () {
        btn.disabled = false;
        btn.textContent = I18N.subscribe || 'Subscribe';
      });
    } else if (form.matches('.ce-submit-form')) {
      e.preventDefault();
      var sbtn = form.querySelector('button[type="submit"]');
      var smsg = form.querySelector('.ce-form-msg');
      sbtn.disabled = true;
      sbtn.textContent = I18N.submitting || 'Submitting…';
      var sdata = new FormData(form);
      sdata.append('action', 'ce_submit_event');
      post(sdata).then(function (res) {
        showMsg(smsg, res.success, res.data);
        if (res.success) {
          form.reset();
          var color = form.querySelector('#ce-submit-color');
          if (color) color.value = '#3b82f6';
        }
      }).catch(function () {
        showMsg(smsg, false, I18N.error || 'Something went wrong. Please try again.');
      }).then(function () {
        sbtn.disabled = false;
        sbtn.textContent = I18N.submitEvent || 'Submit Event';
      });
    }
  });

  // All-day toggle on the submit form switches the date inputs.
  document.addEventListener('change', function (e) {
    if (e.target.id !== 'ce-submit-allday') return;
    var form = e.target.closest('form');
    ['ce-submit-start', 'ce-submit-end'].forEach(function (id) {
      var input = form && form.querySelector('#' + id);
      if (input) input.type = e.target.checked ? 'date' : 'datetime-local';
    });
  });

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.ce-delete-my-event');
    if (!btn) return;
    if (!window.confirm(I18N.confirmDelete || 'Delete this event?')) return;
    var wrap = btn.closest('.ce-my-events');
    var row = btn.closest('tr');
    var data = new FormData();
    data.append('action', 'ce_delete_my_event');
    data.append('id', btn.dataset.id);
    data.append('nonce', wrap ? wrap.dataset.nonce : '');
    post(data).then(function (res) {
      if (res.success && row) {
        row.style.transition = 'opacity .3s';
        row.style.opacity = '0';
        setTimeout(function () { row.remove(); }, 300);
      }
    });
  });

  /* ─── Event archive: timeline / cards / calendar switcher ────────────── */
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.ce-view-btn[data-view]');
    if (!btn) return;
    e.preventDefault();
    var bar = btn.parentElement;
    bar.querySelectorAll('.ce-view-btn').forEach(function (b) { b.classList.toggle('active', b === btn); });
    ['timeline', 'cards', 'overview'].forEach(function (k) {
      var view = document.getElementById('ce-view-' + k);
      if (view) view.hidden = (k !== btn.dataset.view);
    });
  });

  /* ─── Animate timeline items on scroll ───────────────────────────────── */
  var io = null;
  // No reveal animation inside page-builder editors: items rendered after
  // load would otherwise stay invisible until scrolled.
  var inEditor = document.body.classList.contains('elementor-editor-active')
    || document.body.classList.contains('block-editor-page');

  if ('IntersectionObserver' in window && !inEditor) {
    var style = document.createElement('style');
    style.textContent = '.ce-timeline-item:not(.is-visible){opacity:0;transform:translateY(16px)}.ce-timeline-item{transition:opacity .4s ease,transform .4s ease}';
    document.head.appendChild(style);

    io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });
  }

  function initTimeline(root) {
    root.querySelectorAll('.ce-timeline-item:not(.is-visible)').forEach(function (item) {
      if (io) {
        io.observe(item);
      } else {
        item.classList.add('is-visible');
      }
    });
  }

  /* ─── Init (document, and anything a page builder renders later) ─────── */
  // Each component is set up on its own: an error in one never stops the
  // others, or any other script on the page.
  function safely(fn, arg) {
    try {
      fn(arg);
    } catch (err) {
      if (window.console && console.error) console.error('WP Club Events Simple:', err);
    }
  }

  function init(root) {
    root = root || document;
    if (root.matches && root.matches('.ce-hub')) safely(initHub, root);
    root.querySelectorAll('.ce-hub').forEach(function (hub) { safely(initHub, hub); });
    safely(initTimeline, root);
  }

  init(document);
  window.ClubEvents = { init: init };

  // Elementor renders widgets again whenever a setting changes in the
  // editor, and can lazy-render them on the front end (popups, tabs).
  function hookElementor() {
    window.elementorFrontend.hooks.addAction('frontend/element_ready/global', function ($scope) {
      if ($scope && $scope[0]) init($scope[0]);
    });
  }
  if (window.elementorFrontend && window.elementorFrontend.hooks) {
    hookElementor();
  } else if (window.jQuery) {
    window.jQuery(window).on('elementor/frontend/init', hookElementor);
  }

})();
