/* İnci Laboratoriyaları - sayt skriptləri (kitabxanasız) */
(function () {
  'use strict';
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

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

  /* Hero slayder */
  var slider = $('[data-slider]');
  if (slider) {
    var slides = $$('.hero__slide', slider), texts = $$('[data-slide-text]'), dots = $$('.hero__dots button'), idx = 0, timer;
    var go = function (n) {
      slides[idx].classList.remove('is-active'); if (dots[idx]) dots[idx].classList.remove('is-active'); if (texts[idx]) texts[idx].classList.remove('is-active');
      idx = (n + slides.length) % slides.length;
      slides[idx].classList.add('is-active'); if (dots[idx]) dots[idx].classList.add('is-active'); if (texts[idx]) texts[idx].classList.add('is-active');
    };
    var play = function () { clearInterval(timer); if (slides.length > 1) timer = setInterval(function () { go(idx + 1); }, 6500); };
    dots.forEach(function (d, i) { d.addEventListener('click', function () { go(i); play(); }); });
    $$('[data-slide]').forEach(function (b) { b.addEventListener('click', function () { go(idx + (b.getAttribute('data-slide') === 'next' ? 1 : -1)); play(); }); });
    play();
  }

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
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
      });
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
          if (res.ok) form.reset();
        })
        .catch(function () { form.submit(); })
        .finally(function () { form.classList.remove('is-loading'); });
    });
  });

  /* Lightbox */
  var lb = $('#lightbox');
  if (lb) {
    var lbImg = $('img', lb), group = [], cur = 0;
    var show = function (i) { cur = (i + group.length) % group.length; lbImg.src = group[cur].src; lbImg.alt = group[cur].alt || ''; };
    var close = function () { lb.hidden = true; document.body.style.overflow = ''; };
    $$('[data-lightbox]').forEach(function (el) {
      el.addEventListener('click', function (e) {
        e.preventDefault();
        var g = el.getAttribute('data-lightbox');
        group = $$('[data-lightbox="' + g + '"]').map(function (x) {
          var img = x.tagName === 'IMG' ? x : $('img', x);
          return { src: x.getAttribute('href') || img.currentSrc || img.src, alt: img ? img.alt : '' };
        });
        show($$('[data-lightbox="' + g + '"]').indexOf(el));
        lb.hidden = false; document.body.style.overflow = 'hidden';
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
