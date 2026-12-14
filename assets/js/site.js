/* İnci Laboratoriyaları: sayt skriptləri (kitabxanasız) */
(function () {
  'use strict';
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  /* Ümumi analitika hadisələri: yalnız hadisənin adı göndərilir, axtarış mətni, telefon və forma məzmunu yox */
  function track(name, params) {
    try {
      if (typeof window.gtag === 'function') window.gtag('event', name, params || {});
      else if (window.dataLayer && window.dataLayer.push) window.dataLayer.push(Object.assign({ event: name }, params || {}));
    } catch (e) {}
  }

  /* Real istifadəçi ölçüləri (LCP, INP, CLS): hər səhifə üçün bir dəfə, yalnız rəqəm və səhifə növü.
     Analitikada 75-ci persentil: LCP <= 2500 ms, INP <= 200 ms, CLS <= 0,1. */
  (function () {
    if (!('PerformanceObserver' in window)) return;
    var lcp = 0, cls = 0, inp = 0, sent = false;
    var seg = location.pathname.replace(/^\/(en|ru)(?=\/|$)/, '').split('/')[1] || 'home';
    var obs = function (type, cb, opts) { try { new PerformanceObserver(function (l) { l.getEntries().forEach(cb); }).observe(Object.assign({ type: type, buffered: true }, opts || {})); } catch (e) {} };
    obs('largest-contentful-paint', function (e) { lcp = e.startTime; });
    obs('layout-shift', function (e) { if (!e.hadRecentInput) cls += e.value; });
    obs('event', function (e) { if (e.interactionId && e.duration > inp) inp = e.duration; }, { durationThreshold: 40 });
    var send = function () {
      if (sent || document.visibilityState !== 'hidden') return;
      sent = true;
      var base = { page_type: seg, non_interaction: true };
      if (lcp) track('web_vitals', Object.assign({ metric_name: 'LCP', metric_value: Math.round(lcp) }, base));
      track('web_vitals', Object.assign({ metric_name: 'CLS', metric_value: Math.round(cls * 1000) / 1000 }, base));
      if (inp) track('web_vitals', Object.assign({ metric_name: 'INP', metric_value: Math.round(inp) }, base));
    };
    document.addEventListener('visibilitychange', send);
    window.addEventListener('pagehide', send);
  })();
  document.addEventListener('click', function (e) {
    var el = e.target.closest && e.target.closest('[data-track]');
    if (el) track(el.getAttribute('data-track'));
    var a = e.target.closest && e.target.closest('a[href*="google.com/maps"]');
    if (a) track('branch_map_open');
  });

  /* Forma sahəsində yazarkən üzən WhatsApp düyməsi gizlənir ki, sahələri örtməsin */
  document.addEventListener('focusin', function (e) { if (e.target.matches && e.target.matches('input, select, textarea')) document.body.classList.add('is-typing'); });
  document.addEventListener('focusout', function () { setTimeout(function () { var a = document.activeElement; if (!a || !a.matches || !a.matches('input, select, textarea')) document.body.classList.remove('is-typing'); }, 50); });

  /* Evdə nümunə seçiləndə ünvan sahəsi görünür */
  $$('[data-home-toggle]').forEach(function (c) {
    var f = c.closest('form'), fld = f && $('[data-home-field]', f);
    if (!fld) return;
    c.addEventListener('change', function () { fld.hidden = !c.checked; });
  });

  /* Ana səhifə xidmət kartları: iki sıradan artığı "Daha çox" ilə açılır */
  var svcGrid = $('#svcGrid'), svcMore = $('[data-svc-more]');
  if (svcGrid && svcMore) {
    var svcCheck = function () {
      if (svcGrid.classList.contains('is-open')) return;
      svcMore.parentNode.hidden = !$$('.svc', svcGrid).some(function (c) { return getComputedStyle(c).display === 'none'; });
    };
    svcCheck();
    window.addEventListener('resize', svcCheck);
    svcMore.addEventListener('click', function () {
      svcGrid.classList.add('is-open');
      svcMore.setAttribute('aria-expanded', 'true');
      svcMore.parentNode.hidden = true;
    });
  }

  /* Sticky header + yuxarı düyməsi */
  var header = $('#header'), toTop = $('#toTop');
  function onScroll() {
    var y = window.scrollY || window.pageYOffset;
    if (header) header.classList.toggle('is-stuck', y > 40);
    if (toTop) toTop.classList.toggle('is-visible', y > 600);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  if (toTop) toTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });

  /* Mobil menyu */
  var burger = $('#burger'), nav = $('#nav');
  if (burger && nav) {
    burger.addEventListener('click', function () {
      var open = !nav.classList.contains('is-open');
      var hd = burger.closest('header');
      if (open && hd) nav.style.setProperty('--nav-top', Math.max(0, Math.round(hd.getBoundingClientRect().bottom)) + 'px');
      nav.classList.toggle('is-open', open);
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
      document.body.classList.toggle('nav-open', open);
      // Klaviatura: menyu açılanda fokus ilk keçidə keçir (düymə DOM-da menyudan sonra gəlir)
      if (open) { var f = nav.querySelector('a, button'); if (f) f.focus(); }
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) { burger.click(); burger.focus(); }
    });
    $$('.nav__toggle', nav).forEach(function (b) {
      b.addEventListener('click', function () {
        var li = b.closest('.nav__item');
        var open = !li.classList.contains('is-open');
        li.classList.toggle('is-open', open);
        b.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
    });
  }

  /* Axtarış paneli */
  var sBtn = $('[data-search-toggle]'), sPanel = $('#searchPanel');
  if (sBtn && sPanel) {
    var sClose = function () { sPanel.hidden = true; sBtn.setAttribute('aria-expanded', 'false'); };
    sBtn.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = sPanel.hidden;
      sPanel.hidden = !open;
      sBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (open) { var i = $('input', sPanel); if (i) setTimeout(function () { i.focus(); }, 30); }
    });
    sPanel.addEventListener('click', function (e) { e.stopPropagation(); });
    document.addEventListener('click', sClose);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') sClose(); });
  }

  /* Dil seçimi */
  $$('[data-dropdown]').forEach(function (d) {
    var btn = $('button', d);
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = !d.classList.contains('is-open');
      d.classList.toggle('is-open', open);
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });
  document.addEventListener('click', function () {
    $$('[data-dropdown].is-open').forEach(function (d) { d.classList.remove('is-open'); $('button', d).setAttribute('aria-expanded', 'false'); });
  });

  /* Hero slayder: dayandırma düyməsi, hover/fokusda pauza, azaldılmış hərəkət seçimində avtomatik keçid yoxdur */
  var slider = $('[data-slider]');
  if (slider) {
    var hero = slider.closest('.hero');
    var slides = $$('.hero__slide', slider), texts = $$('[data-slide-text]'), dots = $$('.hero__dots button'), idx = 0, timer;
    var pauseBtn = $('[data-slide-pause]');
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var stopped = reduce, hold = false;
    var go = function (n) {
      slides[idx].classList.remove('is-active');
      if (dots[idx]) { dots[idx].classList.remove('is-active'); dots[idx].removeAttribute('aria-current'); }
      if (texts[idx]) { texts[idx].classList.remove('is-active'); texts[idx].setAttribute('aria-hidden', 'true'); $$('a', texts[idx]).forEach(function (a) { a.tabIndex = -1; }); }
      idx = (n + slides.length) % slides.length;
      slides[idx].classList.add('is-active');
      if (dots[idx]) { dots[idx].classList.add('is-active'); dots[idx].setAttribute('aria-current', 'true'); }
      if (texts[idx]) { texts[idx].classList.add('is-active'); texts[idx].removeAttribute('aria-hidden'); $$('a', texts[idx]).forEach(function (a) { a.removeAttribute('tabindex'); }); }
    };
    var play = function () { clearInterval(timer); if (slides.length > 1 && !stopped && !hold) timer = setInterval(function () { go(idx + 1); }, 6500); };
    var setPaused = function (p) {
      stopped = p;
      if (pauseBtn) {
        pauseBtn.setAttribute('aria-pressed', p ? 'true' : 'false');
        pauseBtn.setAttribute('aria-label', pauseBtn.getAttribute(p ? 'data-label-play' : 'data-label-pause'));
        pauseBtn.classList.toggle('is-paused', p);
      }
      play();
    };
    if (pauseBtn) pauseBtn.addEventListener('click', function () { setPaused(!stopped); });
    dots.forEach(function (d, i) { d.addEventListener('click', function () { go(i); play(); }); });
    $$('[data-slide]').forEach(function (b) { b.addEventListener('click', function () { go(idx + (b.getAttribute('data-slide') === 'next' ? 1 : -1)); play(); }); });
    if (hero) {
      ['mouseenter', 'focusin'].forEach(function (ev) { hero.addEventListener(ev, function () { hold = true; clearInterval(timer); }); });
      ['mouseleave', 'focusout'].forEach(function (ev) { hero.addEventListener(ev, function () { hold = false; play(); }); });
    }
    setPaused(stopped);
  }

  /* Analiz axtarışı: canlı təkliflər (klaviatura ilə idarə olunur) */
  $$('[data-tsearch]').forEach(function (form) {
    var input = $('input[name="q"]', form), list = $('.tsearch__list', form), api = form.getAttribute('data-tsearch');
    if (!input || !list || !window.fetch) return;
    var t, active = -1, items = [], last = '';
    var close = function () { list.hidden = true; list.innerHTML = ''; input.setAttribute('aria-expanded', 'false'); input.removeAttribute('aria-activedescendant'); active = -1; items = []; };
    var mark = function (i) {
      items.forEach(function (li, k) { li.classList.toggle('is-active', k === i); li.setAttribute('aria-selected', k === i ? 'true' : 'false'); });
      active = i;
      if (items[i]) input.setAttribute('aria-activedescendant', items[i].id);
    };
    var render = function (data) {
      list.innerHTML = '';
      items = [];
      (data.items || []).forEach(function (r, i) {
        var li = document.createElement('li'), a = document.createElement('a');
        li.id = input.id + '-opt-' + i; li.setAttribute('role', 'option'); a.href = r.url; a.textContent = r.name; a.tabIndex = -1;
        li.appendChild(a); list.appendChild(li); items.push(li);
      });
      if (data.more) {
        var li = document.createElement('li'), a = document.createElement('a');
        li.id = input.id + '-opt-more'; li.setAttribute('role', 'option'); li.className = 'tsearch__more'; a.href = data.more; a.tabIndex = -1;
        a.textContent = form.querySelector('button[type="submit"]').textContent + ' \u2192';
        li.appendChild(a); list.appendChild(li); items.push(li);
      }
      list.hidden = !items.length;
      input.setAttribute('aria-expanded', items.length ? 'true' : 'false');
      active = -1;
    };
    input.addEventListener('input', function () {
      clearTimeout(t);
      var v = input.value.trim();
      if (v.length < 2) { close(); return; }
      t = setTimeout(function () {
        if (v === last) return;
        last = v;
        fetch(api + '&q=' + encodeURIComponent(v), { headers: { 'Accept': 'application/json' } })
          .then(function (r) { return r.json(); })
          .then(function (d) { if (input.value.trim() === v) render(d); })
          .catch(close);
      }, 180);
    });
    input.addEventListener('keydown', function (e) {
      if (list.hidden) return;
      if (e.key === 'ArrowDown') { e.preventDefault(); mark(Math.min(items.length - 1, active + 1)); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); mark(Math.max(0, active - 1)); }
      else if (e.key === 'Escape') { close(); }
      else if (e.key === 'Enter' && items[active]) { e.preventDefault(); track('search_to_catalog'); location.href = $('a', items[active]).href; }
    });
    list.addEventListener('mousedown', function (e) { var a = e.target.closest('a'); if (a) { e.preventDefault(); track('search_to_catalog'); location.href = a.href; } });
    form.addEventListener('submit', function () { track('search_to_catalog'); });
    document.addEventListener('click', function (e) { if (!form.contains(e.target)) close(); });
  });

  /* Karusel (rəylər) */
  $$('[data-carousel]').forEach(function (track) {
    var id = track.getAttribute('data-carousel');
    var step = function (dir) {
      var card = track.firstElementChild; if (!card) return;
      var w = card.getBoundingClientRect().width + 24;
      var max = track.scrollWidth - track.clientWidth - 2;
      if (dir > 0 && track.scrollLeft >= max) track.scrollTo({ left: 0, behavior: 'smooth' });
      else if (dir < 0 && track.scrollLeft <= 0) track.scrollTo({ left: max, behavior: 'smooth' });
      else track.scrollBy({ left: dir * w, behavior: 'smooth' });
    };
    $$('[data-carousel-prev="' + id + '"]').forEach(function (b) { b.addEventListener('click', function () { step(-1); }); });
    $$('[data-carousel-next="' + id + '"]').forEach(function (b) { b.addEventListener('click', function () { step(1); }); });
  });

  /* Görünəndə animasiya + sayğaclar */
  var reveal = $$('.reveal');
  if ('IntersectionObserver' in window) {
    // İlk ekranda görünənlər heç gizlənmir: müşahidəçinin ilk cavabında görünənlər işarələnir,
    // animasiya (reveal-on) yalnız bundan sonra aşağıdakı elementlərə tətbiq olunur. Məcburi layout yoxdur.
    var firstRun = true;
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting || (firstRun && en.boundingClientRect.top < en.rootBounds.height)) { en.target.classList.add('is-in'); io.unobserve(en.target); }
      });
      if (firstRun) { firstRun = false; document.documentElement.classList.add('reveal-on'); }
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    reveal.forEach(function (el, i) { el.style.transitionDelay = (i % 4) * 70 + 'ms'; io.observe(el); });

    var counters = $$('[data-count]');
    var co = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        co.unobserve(en.target);
        var raw = en.target.getAttribute('data-count'), m = raw.match(/^()(\d{1,3})([+%]?)$/);
        if (!m) return;
        var end = parseInt(m[2], 10), t0 = null;
        var tick = function (ts) {
          if (!t0) t0 = ts;
          var p = Math.min(1, (ts - t0) / 1600), v = Math.round(end * (1 - Math.pow(1 - p, 3)));
          en.target.textContent = m[1] + v + m[3];
          if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
      });
    }, { threshold: 0.5 });
    counters.forEach(function (c) { co.observe(c); });
  } else {
    reveal.forEach(function (el) { el.classList.add('is-in'); });
  }

  /* YouTube: kliklə yüklə */
  $$('[data-yt]').forEach(function (v) {
    v.addEventListener('click', function () {
      var id = v.getAttribute('data-yt');
      v.innerHTML = '<iframe src="https://www.youtube-nocookie.com/embed/' + encodeURIComponent(id) + '?autoplay=1&rel=0" title="YouTube" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>';
    }, { once: true });
  });

  /* Modal */
  $$('[data-modal-open]').forEach(function (b) {
    b.addEventListener('click', function () {
      var m = document.getElementById('modal-' + b.getAttribute('data-modal-open'));
      if (!m) return;
      if (nav && nav.classList.contains('is-open')) burger.click();
      if (typeof m.showModal === 'function') m.showModal(); else m.setAttribute('open', '');
      var f = $('input[name="name"]', m); if (f) setTimeout(function () { f.focus(); }, 50);
    });
  });
  $$('dialog.modal').forEach(function (m) {
    m.addEventListener('click', function (e) { if (e.target === m) m.close(); });
    $$('[data-modal-close]', m).forEach(function (b) { b.addEventListener('click', function () { m.close(); }); });
  });

  /* Formalar: AJAX ilə göndərmə */
  $$('.js-ajax-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!window.fetch || !window.FormData) return;
      e.preventDefault();
      var msg = $('.form__msg', form), name = form.elements.name, phone = form.elements.phone, email = form.elements.email;
      [name, phone, email].forEach(function (i) { if (i) i.classList.remove('is-invalid'); });
      if (!name.value.trim()) { name.classList.add('is-invalid'); name.focus(); return; }
      if (!phone.value.trim() && !email.value.trim()) { phone.classList.add('is-invalid'); phone.focus(); return; }
      form.classList.add('is-loading');
      fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'X-Requested-With': 'fetch' }, credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          msg.textContent = res.message || '';
          msg.className = 'form__msg ' + (res.ok ? 'is-ok' : 'is-err');
          if (res.ok) { form.reset(); track('form_submitted'); msg.setAttribute('tabindex', '-1'); msg.focus(); }
        })
        .catch(function () { form.submit(); })
        .finally(function () { form.classList.remove('is-loading'); });
    });
  });

  /* Lightbox: klaviatura ilə idarə olunur, Esc ilə bağlanır, fokus açan elementə qayıdır */
  var lb = $('#lightbox');
  if (lb) {
    var lbImg = $('img', lb), lbCap = $('.lightbox__cap', lb), group = [], cur = 0, opener = null;
    var show = function (i) {
      cur = (i + group.length) % group.length;
      lbImg.src = group[cur].src; lbImg.alt = group[cur].alt || '';
      if (lbCap) {
        lbCap.textContent = group[cur].cap || group[cur].alt || '';
        if (group.length > 1) { var c = document.createElement('span'); c.className = 'lightbox__count'; c.textContent = (cur + 1) + ' / ' + group.length; lbCap.appendChild(c); }
      }
      $$('.lightbox__nav', lb).forEach(function (b) { b.hidden = group.length < 2; });
    };
    var close = function () { lb.hidden = true; document.body.style.overflow = ''; if (opener) opener.focus(); };
    $$('[data-lightbox]').forEach(function (el) {
      el.addEventListener('click', function (e) {
        e.preventDefault();
        var g = el.getAttribute('data-lightbox');
        var els = $$('[data-lightbox="' + g + '"]');
        group = els.map(function (x) {
          var img = x.tagName === 'IMG' ? x : $('img', x);
          return { src: x.getAttribute('href') || img.currentSrc || img.src, alt: img ? img.alt : '', cap: x.getAttribute('data-caption') || '' };
        });
        opener = el;
        show(els.indexOf(el));
        lb.hidden = false; document.body.style.overflow = 'hidden';
        $('.lightbox__close', lb).focus();
      });
    });
    $('.lightbox__close', lb).addEventListener('click', close);
    $('.lightbox__prev', lb).addEventListener('click', function () { show(cur - 1); });
    $('.lightbox__next', lb).addEventListener('click', function () { show(cur + 1); });
    lb.addEventListener('click', function (e) { if (e.target === lb) close(); });
    document.addEventListener('keydown', function (e) {
      if (lb.hidden) return;
      if (e.key === 'Escape') close();
      if (e.key === 'ArrowLeft') show(cur - 1);
      if (e.key === 'ArrowRight') show(cur + 1);
      if (e.key === 'Home') { e.preventDefault(); show(0); }
      if (e.key === 'End') { e.preventDefault(); show(group.length - 1); }
      if (e.key === 'Tab') {
        var f = $$('button:not([hidden])', lb), first = f[0], lastB = f[f.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); lastB.focus(); }
        else if (!e.shiftKey && document.activeElement === lastB) { e.preventDefault(); first.focus(); }
      }
    });
  }

  /* Mündəricat: aktiv başlığı işarələ */
  var tocLinks = $$('.toc a');
  if (tocLinks.length && 'IntersectionObserver' in window) {
    var map = {};
    tocLinks.forEach(function (a) { map[a.getAttribute('href').slice(1)] = a; });
    var to = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) {
          tocLinks.forEach(function (a) { a.classList.remove('is-active'); });
          var a = map[en.target.id]; if (a) a.classList.add('is-active');
        }
      });
    }, { rootMargin: '-20% 0px -70% 0px' });
    Object.keys(map).forEach(function (id) { var h = document.getElementById(id); if (h) to.observe(h); });
  }
})();
