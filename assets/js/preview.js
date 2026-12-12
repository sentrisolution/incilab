/* Yalnız statik ön baxış üçün: analiz axtarışını brauzerdə işlədir (serverdəki catalog_search-in surəti). */
(function () {
  var L = (document.documentElement.lang || 'az').slice(0, 2);
  var T = {
    az: ['Axtarış nəticələri', 'Bu sorğu ilə analiz tapılmadı. Başqa yazılışı yoxlayın və ya qaynar xəttə zəng edin.'],
    en: ['Search results', 'No test matched your search. Try another spelling or call our hotline.'],
    ru: ['Результаты поиска', 'Анализ не найден. Попробуйте другое написание или позвоните на горячую линию.']
  }[L] || [];
  var MAP = { 'ə': 'e', 'ı': 'i', 'ö': 'o', 'ü': 'u', 'ş': 's', 'ç': 'c', 'ğ': 'g', 'q': 'g', 'а': 'a', 'б': 'b', 'в': 'v', 'г': 'g', 'д': 'd', 'е': 'e', 'ё': 'e', 'ж': 'j', 'з': 'z', 'и': 'i', 'й': 'y', 'к': 'k', 'л': 'l', 'м': 'm', 'н': 'n', 'о': 'o', 'п': 'p', 'р': 'r', 'с': 's', 'т': 't', 'у': 'u', 'ф': 'f', 'х': 'x', 'ц': 's', 'ч': 'c', 'ш': 's', 'щ': 's', 'ъ': '', 'ы': 'i', 'ь': '', 'э': 'e', 'ю': 'yu', 'я': 'ya', 'α': 'alfa', 'β': 'beta', 'γ': 'gamma', 'δ': 'delta', 'κ': 'kappa', 'λ': 'lambda', 'μ': 'm', 'â': 'a', 'é': 'e', 'è': 'e', 'ä': 'a' };
  function norm(s) {
    s = String(s).replace(/­/g, '').replace(/ /g, ' ').replace(/[İI]/g, 'i').toLowerCase().replace(/̇/g, '');
    var o = '';
    for (var i = 0; i < s.length; i++) o += MAP.hasOwnProperty(s[i]) ? MAP[s[i]] : s[i];
    return o.replace(/[^a-z0-9]+/g, ' ').trim();
  }
  function compact(s) { return norm(s).replace(/ /g, ''); }

  var dataP = null;
  function data() { return dataP || (dataP = fetch('/assets/preview-tests.json').then(function (r) { return r.json(); })); }

  function search(D, q, limit) {
    var qn = norm(q), qc = qn.replace(/ /g, '');
    if (qc.length < 2) return [];
    var terms = [qc];
    (D.syn[qc] || []).forEach(function (t) { terms.push(compact(t)); });
    qn.split(' ').forEach(function (w) { (D.syn[w] || []).forEach(function (t) { terms.push(compact(qn.split(w).join(t))); }); });
    terms = terms.filter(function (t, i) { return t && terms.indexOf(t) === i; });
    var qw = qn.split(' ').map(compact).filter(function (w) { return w.length >= 2; });
    var res = [];
    D.items.forEach(function (it) {
      var best = 0;
      terms.forEach(function (t, i) {
        var pen = i === 0 ? 0 : 2, sc = 0, short = t.length <= 3;
        if (it.kn === t || it.ka.indexOf(t) >= 0) sc = 100;
        else if (it.kn.indexOf(t) === 0) sc = 85;
        else if (it.ks.indexOf(t) >= 0) sc = 80;
        else if (short ? (' ' + it.w).indexOf(' ' + t) >= 0 : it.kn.indexOf(t) >= 0) sc = 70;
        else if (!short && it.ks.join('|').indexOf(t) >= 0) sc = 55;
        else if (t.length >= 4 && it.kt.indexOf(t) >= 0) sc = 15;
        if (sc) best = Math.max(best, sc - pen);
      });
      if (best < 60 && qw.length > 1) {
        var hay = it.kn + '|' + it.ks.join('|');
        if (qw.every(function (w) { return hay.indexOf(w) >= 0; })) best = 60;
      }
      if (best) res.push({ it: it, sc: best });
    });
    res.sort(function (a, b) { return b.sc - a.sc || a.it.n.length - b.it.n.length; });
    return res.slice(0, limit || 50).map(function (r) { return r.it; });
  }

  // Avtotamamlama: site.js-in ?format=json sorğusunu yerində cavablandırır
  var origFetch = window.fetch;
  if (origFetch) {
    window.fetch = function (url) {
      var u = String(url);
      if (u.indexOf('format=json') < 0) return origFetch.apply(this, arguments);
      var q = new URL(u, location.href).searchParams.get('q') || '';
      return data().then(function (D) {
        var r = search(D, q, 50), seg = D.seg[L] || D.seg.az;
        var out = { q: q, items: r.slice(0, 8).map(function (it) { return { name: it.n, url: seg + '/' + it.s }; }), more: r.length > 8 ? seg + '?q=' + encodeURIComponent(q) : null };
        return new Response(JSON.stringify(out), { headers: { 'Content-Type': 'application/json' } });
      });
    };
  }

  // Saytın əsas axtarış səhifəsi (/axtaris, /en/search, /ru/poisk): analiz nəticələri
  var TT = { az: ['Analiz', 'Heç nə tapılmadı.'], en: ['Test', 'Nothing found.'], ru: ['Анализ', 'Ничего не найдено.'] }[L] || ['Analiz', 'Heç nə tapılmadı.'];
  document.addEventListener('DOMContentLoaded', function () {
    var q = (new URLSearchParams(location.search).get('q') || '').trim().slice(0, 100);
    var form = document.querySelector('main form.search-form');
    if (!q || !form) return;
    var input = form.querySelector('input[name="q"]');
    if (input) input.value = q;
    data().then(function (D) {
      var r = search(D, q, 50), seg = D.seg[L] || D.seg.az;
      var frag = document.createDocumentFragment();
      var h = document.createElement('h2');
      h.className = 'search-count'; h.setAttribute('aria-live', 'polite'); h.textContent = T[0] + ': ' + r.length;
      frag.appendChild(h);
      if (!r.length) { var e = document.createElement('div'); e.className = 'empty'; var p = document.createElement('p'); p.textContent = TT[1]; e.appendChild(p); frag.appendChild(e); }
      var ul = document.createElement('ul'); ul.className = 'results';
      r.forEach(function (it) {
        var li = document.createElement('li'), a = document.createElement('a'), sm = document.createElement('small'), b = document.createElement('b');
        a.href = seg + '/' + it.s; sm.textContent = TT[0].toLocaleUpperCase(L === 'az' ? 'tr' : L); b.textContent = it.n;
        a.appendChild(sm); a.appendChild(b);
        if (it.u) { var sp = document.createElement('span'); sp.textContent = it.u.length >= 150 ? it.u + '…' : it.u; a.appendChild(sp); }
        li.appendChild(a); ul.appendChild(li);
      });
      frag.appendChild(ul);
      form.parentNode.insertBefore(frag, form.nextSibling);
    });
  });

  // Analizlər səhifəsi: ?q= nəticələrini göstər
  document.addEventListener('DOMContentLoaded', function () {
    var q = new URLSearchParams(location.search).get('q');
    var form = document.querySelector('main .container--narrow > .tsearch');
    if (!q || !form) return;
    var input = form.querySelector('input[name="q"]');
    if (input) input.value = q;
    var cat = form.parentNode.querySelector('.tcat');
    if (cat) cat.hidden = true;
    data().then(function (D) {
      var r = search(D, q, 50), seg = D.seg[L] || D.seg.az;
      var anchor = form.parentNode.querySelector('.note-line') || form.parentNode.querySelector('.tsearch__hint') || form;
      var h = document.createElement('h2');
      h.className = 'search-count'; h.setAttribute('aria-live', 'polite'); h.textContent = T[0] + ': ' + r.length;
      var frag = document.createDocumentFragment(); frag.appendChild(h);
      if (!r.length) { var e = document.createElement('div'); e.className = 'empty'; var p = document.createElement('p'); p.textContent = T[1]; e.appendChild(p); frag.appendChild(e); }
      var ul = document.createElement('ul'); ul.className = 'tlist';
      r.forEach(function (it) {
        var li = document.createElement('li'), a = document.createElement('a'), b = document.createElement('b');
        li.className = 'tlist__item'; a.href = seg + '/' + it.s; b.textContent = it.n; a.appendChild(b);
        if (it.y.length) { var sm = document.createElement('small'); sm.className = 'tlist__syn'; sm.textContent = it.y.slice(0, 4).join(', '); a.appendChild(sm); }
        if (it.u) { var sp = document.createElement('span'); sp.textContent = it.u.length >= 150 ? it.u + '…' : it.u; a.appendChild(sp); }
        if (it.m) { var mt = document.createElement('span'); mt.className = 'tlist__meta'; var em = document.createElement('em'); em.textContent = it.m; mt.appendChild(em); a.appendChild(mt); }
        li.appendChild(a); ul.appendChild(li);
      });
      frag.appendChild(ul);
      anchor.parentNode.insertBefore(frag, anchor.nextSibling);
    });
  });
})();
