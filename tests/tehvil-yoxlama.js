// Təhvil yoxlaması: 3 dildə əsas istifadəçi yolları real brauzerdə kliklə yoxlanılır.
// İşlətmək: npm i playwright-core && BASE=http://127.0.0.1:8475 node tests/tehvil-yoxlama.js /yol/chromium
// Diqqət: hər dildə bir randevu müraciəti göndərilir ("Təhvil Yoxlama", +994500000000); sonra admin paneldən silin.
// Nəticə tests/tehvil-yoxlama.json faylına yazılır.
const { chromium } = require('playwright-core');
const B = process.env.BASE || 'http://127.0.0.1:8475';
const R = []; // [qrup, dil, yoxlama, nəticə, qeyd]
const ok = (g, l, c, pass, note = '') => { const r = [g, l, c, pass ? 'KEÇDİ' : 'XƏTA', note]; R.push(r); console.log(r.join(' | ')); };
const L = {
  az: { home: '/', q: 'ferritin', prep: 'Hazırlıq', branch: 'Qəbul edən filial', branches: 'Filiallar', appt: 'Randevu al', results: 'Onlayn nəticə', doctors: '/hekimler-ve-laboratoriyalar-ucun', news: '/xeberler', gallery: '/qalereya', success: 'Təşəkkür edirik' },
  en: { home: '/en/', q: 'ferritin', prep: 'Preparation', branch: 'Collection points', branches: 'Branches', appt: 'Book a visit', results: 'Online results', doctors: null, news: '/en/news', gallery: '/en/gallery', success: 'Thank you' },
  ru: { home: '/ru/', q: 'ферритин', prep: 'Подготовка', branch: 'Пункты приёма', branches: 'Филиалы', appt: 'Записаться', results: 'Результаты онлайн', doctors: null, news: '/ru/novosti', gallery: '/ru/galereya', success: 'Спасибо' },
};
(async () => {
  const br = await chromium.launch(process.argv[2] ? { executablePath: process.argv[2] } : {});
  const leaks = [];
  for (const [lg, t] of Object.entries(L)) {
    const ctx = await br.newContext({ viewport: { width: 1280, height: 900 } });
    const p = await ctx.newPage(); p.setDefaultTimeout(12000); p.setDefaultNavigationTimeout(15000);
    console.log('--- dil', lg);
    const errs = []; p.on('pageerror', e => errs.push(e.message));
    const dl = async (needles) => { const d = await p.evaluate(() => JSON.stringify(window.dataLayer || [])); needles.forEach(n => { if (d.toLowerCase().includes(n.toLowerCase())) leaks.push(lg + ': ' + n); }); return d; };
    // 1. Analizi tapmaq: ana səhifə axtarışı -> təklif -> kart
    try {
      await p.goto(B + t.home);
      const box = p.locator('[data-tsearch] input[name=q]').first();
      await box.scrollIntoViewIfNeeded(); await box.click(); await box.pressSequentially(t.q, { delay: 60 });
      await p.locator('.tsearch__list li a').first().waitFor({ timeout: 8000 });
      const first = await p.locator('.tsearch__list li a').first().textContent();
      await dl([t.q]);
      await Promise.all([p.waitForNavigation(), p.locator('.tsearch__list li a').first().dispatchEvent('mousedown')]);
      const h1 = await p.locator('h1').first().textContent();
      ok('Analizi tapmaq', lg, `Ana səhifə axtarışı "${t.q}" → təklif → kart`, /FERR/i.test(h1), `təklif: ${first.trim()}; kart: ${h1.trim()}; ${p.url().replace(B, '')}`);
      const dts = await p.$$eval('.tcard__dl dt', x => x.map(y => y.textContent.trim()));
      const prep = await p.evaluate((lbl) => { const dt = [...document.querySelectorAll('.tcard__dl dt')].find(x => x.textContent.trim() === lbl); return dt ? dt.nextElementSibling.textContent.trim() : ''; }, t.prep);
      const brn = await p.evaluate((lbl) => { const dt = [...document.querySelectorAll('.tcard__dl dt')].find(x => x.textContent.trim() === lbl); return dt ? [dt.nextElementSibling.textContent.trim(), !!dt.nextElementSibling.querySelector('a')] : ['', false]; }, t.branch);
      ok('Analizi tapmaq', lg, 'Kartda hazırlıq görünür', prep.length > 5, prep.slice(0, 70));
      ok('Analizi tapmaq', lg, 'Kartda qəbul edən filial görünür (filiallara keçidlə)', brn[0].length > 5 && brn[1], brn[0].slice(0, 70));
      const dCard = await p.evaluate(() => JSON.stringify(window.dataLayer || []));
      ok('Analitika', lg, 'Kart səhifəsində page_location sorğu parametrsiz', !/\?q=|%3Fq%3D/.test(dCard), (dCard.match(/"page_location":"[^"]*"/) || [''])[0].replace(B, ''));
      // analiz kartından müraciət
      const applyHref = await p.locator('a[data-track="test_apply"]').getAttribute('href');
      ok('Analizi tapmaq', lg, 'Kartdan müraciət keçidi analiz adı ilə', /test=/.test(applyHref), decodeURIComponent(applyHref).slice(0, 70));
    } catch (e) { ok('Analizi tapmaq', lg, 'Ana səhifə axtarışı → kart', false, e.message.split('\n')[0]); }
    try { await p.goto(B + t.home.replace(/\/$/, '') + (lg === 'az' ? '/analizler' : lg === 'en' ? '/tests' : '/analizy') + '?q=' + encodeURIComponent(t.q)); const dq = await p.evaluate(() => JSON.stringify(window.dataLayer || [])); ok('Analitika', lg, 'Axtarış nəticə səhifəsi (?q=) analitikaya sorğusuz ünvan göndərir', !dq.toLowerCase().includes(t.q.toLowerCase()), (dq.match(/"page_location":"[^"]*"/) || [''])[0].replace(B, '')); } catch (e) { ok('Analitika', lg, 'Axtarış səhifəsi', false, e.message.split('\n')[0]); }
    // 2. Filial: menyudan -> ünvan və saat
    try {
      await p.goto(B + t.home);
      await Promise.all([p.waitForNavigation(), p.locator('header nav a', { hasText: t.branches }).first().click()]);
      const txt = await p.locator('main').innerText();
      const addr = /Rəcəbli|Rajabli|Раджабли|Рəcəbli/i.test(txt);
      const hours = /08:00/.test(txt);
      ok('Filial', lg, 'Menyudan Filiallar səhifəsi açılır', /filial|branches|filialy/.test(p.url()), p.url().replace(B, ''));
      ok('Filial', lg, 'Mərkəzi filialın ünvanı görünür', addr, (txt.match(/.{0,25}(Rəcəbli|Rajabli|Раджабли).{0,10}/i) || [''])[0].replace(/\s+/g, ' '));
      ok('Filial', lg, 'İş saatı görünür', hours, (txt.match(/.{0,30}08:00.{0,25}/) || [''])[0].replace(/\s+/g, ' '));
      const streetless = await p.$$eval('.br', x => x.filter(b => !/\d/.test(((b.querySelector('.br__list li') || {}).textContent || ''))).length);
      { const r = ['Filial', lg, 'Hər filialda tam ünvan (küçə, bina)', streetless ? 'TƏSDİQ GÖZLƏYİR' : 'KEÇDİ', streetless ? `${streetless} filialda küçə və bina yoxdur (rəhbərlik təsdiqləməlidir)` : '']; R.push(r); console.log(r.join(' | ')); }
    } catch (e) { ok('Filial', lg, 'Filial səhifəsi', false, e.message.split('\n')[0]); }
    // 3. Randevu: başlıqdakı düymə -> forma -> təsdiq mesajı
    try {
      await p.goto(B + t.home);
      await Promise.all([p.waitForNavigation(), p.locator('header a.btn--primary:visible', { hasText: t.appt }).first().click()]);
      const f = p.locator('form.js-ajax-form').first();
      await f.locator('input[name=name]').fill('Təhvil Yoxlama');
      await f.locator('input[name=phone]').fill('+994500000000');
      await p.waitForTimeout(3500);
      await f.locator('button[type=submit]').click();
      await p.locator('.form__msg').first().waitFor({ state: 'visible', timeout: 10000 });
      await p.waitForFunction(() => (document.querySelector('.form__msg') || {}).textContent.trim().length > 3, null, { timeout: 10000 });
      const m = (await p.locator('.form__msg').first().textContent()).trim();
      const focused = await p.evaluate(() => document.activeElement.classList.contains('form__msg'));
      ok('Randevu', lg, 'Başlıqdakı düymə → forma → göndər → təsdiq mesajı', m.startsWith(t.success), m.slice(0, 80));
      ok('Randevu', lg, 'Təsdiq mesajı fokus alır (ekran oxuyucu)', focused);
      const d = await dl(['Təhvil Yoxlama', '500000000', '994500000000']);
      ok('Analitika', lg, 'Forma hadisəsində ad və telefon ötürülmür', !/Təhvil|500000000/.test(d), (d.match(/"event":"form_submitted"|form_submitted/) ? 'form_submitted göndərildi' : 'hadisə yoxdur'));
    } catch (e) { ok('Randevu', lg, 'Randevu forması', false, e.message.split('\n')[0]); }
    // 4. Portallar
    try {
      await p.goto(B + t.home);
      const pat = await p.locator('a[data-track="results_portal"]').first().getAttribute('href');
      ok('Portallar', lg, 'Pasiyent: "' + t.results + '" pasiyent portalına aparır', /neticeler\.origo\.az/.test(pat), pat);
      const html = await p.content();
      ok('Portallar', lg, 'Ana səhifədə təşkilat portalı pasiyent keçidi kimi göstərilmir', !/his\.origo\.az/.test(html));
      if (t.doctors) {
        await p.goto(B + t.doctors);
      } else {
        await p.goto(B + L.az.doctors); await Promise.all([p.waitForNavigation(), p.locator(`.langs a[hreflang="${lg}"]`).click()]);
      }
      const org = await p.locator('a[data-track="org_portal"]').first().getAttribute('href');
      const orgH = await p.locator('a[data-track="org_portal"]').first().evaluate(a => a.closest('.note-box').querySelector('h3').textContent);
      ok('Portallar', lg, 'Həkim/təşkilat səhifəsində təşkilat portalı ayrıca başlıqla', /his\.origo\.az/.test(org), `${orgH.trim()}: ${org}`);
    } catch (e) { ok('Portallar', lg, 'Portal keçidləri', false, e.message.split('\n')[0]); }
    // 5. Xəbər və qalereya filtrləri
    for (const [g, path, item] of [['Xəbər filtri', t.news, 'main h3 a'], ['Qalereya filtri', t.gallery, '.masonry .gitem']]) {
      try {
        await p.goto(B + path);
        const chips = await p.locator('.chips .chip').count();
        let all = true, notes = [];
        for (let i = 1; i < chips; i++) {
          await Promise.all([p.waitForNavigation(), p.locator('.chips .chip').nth(i).click()]);
          const act = await p.locator('.chips .chip.is-active').innerText();
          const cnt = parseInt((act.match(/(\d+)\s*$/) || [])[1]);
          const n = await p.locator(item).count();
          const h1 = (await p.locator('h1').innerText()).trim();
          const url1 = p.url();
          await p.goto(url1); const n2 = await p.locator(item).count(); const act2 = await p.locator('.chips .chip.is-active').innerText();
          const good = cnt === n && n === n2 && act === act2 && act.startsWith(h1);
          all = all && good; notes.push(`${h1} ${n}`);
        }
        await p.goBack(); const backAct = await p.locator('.chips .chip.is-active').innerText();
        ok(g, lg, 'Düymə: aktiv düymə = başlıq, say = siyahı, URL-dən açılış eyni, geri qayıdış', all && backAct.length > 0, notes.join('; '));
      } catch (e) { ok(g, lg, 'Filtr', false, e.message.split('\n')[0]); }
    }
    if (errs.length) ok('JS', lg, 'Səhifələrdə JS xətası', false, errs.slice(0, 2).join(' | ')); else ok('JS', lg, 'Səhifələrdə JS xətası yoxdur', true);
    await ctx.close();
  }
  // 6. Dil keçidləri: hər səhifədə EN/RU/AZ düyməsi eyni məzmuna aparır
  const ctx = await br.newContext(); const p = await ctx.newPage(); p.setDefaultTimeout(12000); p.setDefaultNavigationTimeout(15000); console.log('--- dil keçidləri');
  const pagesAz = ['/', '/xidmetler/tibbi-biokimya', '/analizler', '/filiallar', '/randevu', '/xeberler/kateqoriya/melumatlar', '/qalereya/tedbirler', '/suallar', '/evde-numune', '/baxisimiz-ve-missiyamiz', '/komandamiz', '/elaqe'];
  await p.goto(B + '/analizler?q=ferritin'); const card = await p.locator('.tlist__item a, main a[href*="/analizler/"]').first().getAttribute('href').catch(() => null); if (card) pagesAz.splice(3, 0, card);
  const post = '/xeberler/inci-laboratoriyalari-beynelxalq-konfransda'; pagesAz.push(post);
  for (const u of pagesAz) {
    const chain = [];
    let good = true;
    await p.goto(B + u);
    for (const to of ['en', 'ru', 'az']) {
      const href = await p.locator(`.langs a[hreflang="${to}"]`).getAttribute('href');
      const alt = await p.locator(`link[rel=alternate][hreflang="${to}"]`).getAttribute('href').catch(() => null);
      const resp = await Promise.all([p.waitForNavigation(), p.locator(`.langs a[hreflang="${to}"]`).click()]);
      const lang = await p.getAttribute('html', 'lang');
      const st = resp[0] ? resp[0].status() : 0;
      const home = /^\/(en|ru)?\/?$/.test(new URL(p.url()).pathname);
      const fine = st === 200 && lang === to && (u === '/' || !home) && (!alt || alt.endsWith(href));
      good = good && fine; chain.push(`${to}:${new URL(p.url()).pathname}${fine ? '' : ' (' + st + ', lang=' + lang + ')'}`);
    }
    ok('Dil keçidi', 'AZ→EN→RU→AZ', u, good && chain[2].startsWith('az:' + decodeURI(u.split('?')[0])), chain.join(' → '));
  }
  // 7. Köhnə URL-lər
  const legacy = [['/index.html', '/'], ['/haqqimizda.html', '/haqqimizda'], ['/xidmetler.html', '/xidmetler'], ['/ferdi.html', '/pasiyentler-ucun'], ['/ferdi-xidmetler', '/pasiyentler-ucun'],
    ['/korporativ.html', '/sirketler-ucun'], ['/check-up.html', '/xidmetler'], ['/filiallar.html', '/filiallar'], ['/xeberler.html', '/xeberler'], ['/elaqe.html', '/elaqe'], ['/e-randevu', '/randevu'],
    ['/biz-kimik', '/haqqimizda'], ['/test-beledcisi', '/analizler'], ['/testler', '/analizler'], ['/xeberler?kateqoriya=xeberler', '/xeberler/kateqoriya/xeberler'], ['/xeberler?cat=melumatlar', '/xeberler/kateqoriya/melumatlar'],
    ['/xeberler?category=2', '/xeberler/kateqoriya/melumatlar'], ['/qalereya?album=events', '/qalereya/tedbirler'], ['/xidmetler/i-mmunologiya', '/xidmetler/immunologiya'], ['/en/individual-services', '/en/'], ['/ru/individualnye-uslugi', '/ru/'], ['/category/xeberler', '/xeberler']];
  for (const [from, to] of legacy) {
    const r = await p.request.get(B + from, { maxRedirects: 0 }).catch(e => null);
    const st = r ? r.status() : 0; const loc = r ? (r.headers()['location'] || '') : '';
    const fin = await p.request.get(B + from); const path = new URL(fin.url()).pathname + new URL(fin.url()).search;
    const good = st === 301 && fin.status() === 200 && path.startsWith(to);
    { const r = ['Köhnə URL', 'AZ/EN/RU', from, good ? 'KEÇDİ' : (st === 301 && fin.status() === 200 ? 'YOXLA' : 'XƏTA'), `${st} → ${path} (${fin.status()})`]; R.push(r); console.log(r.join(' | ')); }
  }
  R.push(['Analitika', 'AZ/EN/RU', 'Axtarış mətni dataLayer-ə düşmür', leaks.length ? 'XƏTA' : 'KEÇDİ', leaks.join(', ')]);
  await br.close();
  require('fs').writeFileSync(__dirname + '/tehvil-yoxlama.json', JSON.stringify(R, null, 1));
  const c = R.reduce((a, r) => (a[r[3]] = (a[r[3]] || 0) + 1, a), {});
  console.log('\nCƏM:', JSON.stringify(c));
})();
