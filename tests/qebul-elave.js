// Yekun qəbul sınağının əlavə hissəsi (tehvil-yoxlama.js ilə birlikdə işlədilir):
// axtarış növləri, evdə nümunə, tərəfdaşlıq və korporativ formaları, xidmətdən kateqoriyaya keçid,
// sınıq keçidlər və konsol xətaları. 3 dildə real brauzerdə.
// İşlətmək: BASE=http://127.0.0.1:8475 CLEAN_CMD="..." node tests/qebul-elave.js /yol/chromium
// Hər dildə 3 müraciət göndərilir (ad "Təhvil Yoxlama", +994500000000). CLEAN_CMD verilsə hər göndərişdən sonra
// işlədilir (sınaq mesajlarını silmək üçün: forma 10 dəqiqədə 5 müraciət limitinə düşməsin). Real pasiyent məlumatı yoxdur.
// Nəticə tests/qebul-elave.json faylına yazılır.
const { chromium } = require('playwright-core');
const { execSync } = require('child_process');
const B = process.env.BASE || 'http://127.0.0.1:8475';
const R = [];
function ok(g, l, c, pass, note) { const r = [g, l, c, pass === null ? 'TƏSDİQ GÖZLƏYİR' : pass ? 'KEÇDİ' : 'XƏTA', note || '']; R.push(r); console.log(r.join(' | ')); }
const clean = () => { if (process.env.CLEAN_CMD) execSync(process.env.CLEAN_CMD, { stdio: 'ignore' }); };

const L = {
  az: { tests: '/analizler', name: ['Ferritin', /FERR/i], syn: ['Tirotropin', /TSH/i], dia: ['umumi qan', /QAN SAYILMASI/i], dia2: ['qlukoza', /QLÜKOZA/i], ru: null, success: 'Təşəkkür' },
  en: { tests: '/en/tests', name: ['ferritin', /FERR/i], syn: ['Tirotropin', /TSH/i], dia: ['umumi qan', /QAN SAYILMASI/i], dia2: ['glukoza', /QLÜKOZA/i], ru: null, success: 'Thank you' },
  ru: { tests: '/ru/analizy', name: ['ферритин', /FERR/i], syn: ['тиротропин', /TSH/i], dia: ['глюкоза', /QLÜKOZA/i], dia2: ['витамин D', /VİTAMİN D/i], ru: true, success: 'Спасибо' },
};

(async () => {
  const br = await chromium.launch(process.argv[2] ? { executablePath: process.argv[2] } : {});
  for (const [lg, t] of Object.entries(L)) {
    console.log('--- dil', lg);
    const ctx = await br.newContext({ viewport: { width: 1280, height: 900 } });
    const p = await ctx.newPage(); p.setDefaultTimeout(12000);
    const errs = [];
    p.on('pageerror', e => errs.push(e.message));
    p.on('console', m => { if (m.type() === 'error') errs.push(m.text()); });
    const go = async (path) => { await p.goto(B + path); };
    const sw = async (az) => { await go(az); if (lg !== 'az') await Promise.all([p.waitForNavigation(), p.locator(`.langs a[hreflang="${lg}"]`).first().click()]); };

    // 1. Axtarış növləri
    for (const [kind, [q, re]] of [['ad', t.name], ['sinonim', t.syn], ['diakritikasız / RU yazılış', t.dia], ['diakritikasız / RU yazılış', t.dia2]]) {
      await go(t.tests + '?q=' + encodeURIComponent(q));
      const first = (await p.locator('.tlist__item a, .tlist a').first().textContent().catch(() => '')).trim();
      ok('Axtarış', lg, `${kind}: "${q}"`, re.test(first), first.slice(0, 60));
    }
    ok('Axtarış', lg, 'Test kodu ilə axtarış', null, 'Kənar kataloqda test kodu sahəsi yoxdur; kod əlavə edilsə avtomatik axtarılır');

    // 2. Formalar: evdə nümunə, həkimlər (tərəfdaşlıq), şirkətlər
    for (const [g, az] of [['Evdə nümunə', '/evde-numune'], ['Tərəfdaşlıq və konsultasiya', '/hekimler-ve-laboratoriyalar-ucun'], ['Korporativ müraciət', '/sirketler-ucun']]) {
      try {
        await sw(az);
        const f = p.locator('form.js-ajax-form').last();
        // boş göndəriş: xəta mesajı
        await p.waitForTimeout(3200);
        await f.locator('button[type=submit]').click();
        await p.waitForTimeout(900);
        const errMsg = (await f.locator('.form__msg, .alert').first().textContent().catch(() => '')).trim();
        const invalid = await f.locator('[aria-invalid="true"], :invalid').count();
        ok(g, lg, 'Boş forma göndərilmir, xəta göstərilir', errMsg.length > 3 || invalid > 0, errMsg.slice(0, 60) || invalid + ' sahə qeyd olunub');
        const fileInput = await f.locator('input[type=file]').count();
        const warn = (await f.locator('.form__warn, .form__note').last().textContent().catch(() => '')).trim();
        ok(g, lg, 'Fayl (tibbi sənəd) sahəsi yoxdur, xəbərdarlıq var', fileInput === 0 && warn.length > 10, warn.slice(0, 60));
        await f.locator('input[name=name]').fill('Təhvil Yoxlama');
        await f.locator('input[name=phone]').fill('+994500000000');
        if (await f.locator('input[name=appt_address]').count()) await f.locator('input[name=appt_address]').fill('Sınaq ünvanı');
        const topics = await f.locator('select[name=subject] option').count();
        if (topics) await f.locator('select[name=subject]').selectOption({ index: 1 });
        await f.locator('button[type=submit]').click();
        await p.waitForFunction(() => { const m = [...document.querySelectorAll('.form__msg')].pop(); return m && /\S{3}/.test(m.textContent) && m.className.includes('ok') || (m && m.textContent.trim().length > 3 && !m.textContent.includes('*')); }, null, { timeout: 10000 });
        const m = (await f.locator('.form__msg').textContent()).trim();
        ok(g, lg, 'Göndərilir və təsdiq mesajı görünür' + (topics ? ` (müraciət növü seçimi: ${topics} variant)` : ''), m.startsWith(t.success), m.slice(0, 70));
        const d = await p.evaluate(() => JSON.stringify(window.dataLayer || []));
        ok(g, lg, 'Analitikaya ad, telefon, ünvan ötürülmür', !/Təhvil|500000000|Sınaq ünvanı/.test(d));
        clean();
      } catch (e) { ok(g, lg, 'Forma', false, e.message.split('\n')[0]); clean(); }
    }

    // 3. Xidmətdən uyğun analiz kateqoriyasına keçid
    try {
      await sw('/xidmetler/tibbi-biokimya');
      const a = p.locator('a[href*="xidmet="], a[href*="service="], a[href*="usluga="]').first();
      await Promise.all([p.waitForNavigation(), a.click()]);
      const n = await p.locator('.tlist__item').count();
      ok('Xidmət → kataloq', lg, 'Biokimya səhifəsindən sahənin analiz siyahısı açılır', n > 3, p.url().replace(B, '') + ': ' + n + ' analiz');
      await Promise.all([p.waitForNavigation(), p.locator('.tlist__item a').first().click()]);
      ok('Xidmət → kataloq', lg, 'Siyahıdan analiz kartı açılır', (await p.locator('.tcard').count()) > 0, (await p.locator('h1').textContent()).trim());
    } catch (e) { ok('Xidmət → kataloq', lg, 'Keçid', false, e.message.split('\n')[0]); }

    // 4. Genetika: ana səhifə → xidmət → kataloq
    try {
      await sw('/');
      const g = p.locator('main a[href*="genetika"]:visible, main a[href*="genetics"]:visible').first();
      const has = await g.count();
      if (has) {
        await Promise.all([p.waitForNavigation(), g.click()]);
        const cat = await p.locator('a[href*="xidmet="], a[href*="service="]').count();
        ok('Genetika', lg, 'Ana səhifədən genetika səhifəsinə, oradan kataloqa keçid', cat > 0, p.url().replace(B, ''));
      } else ok('Genetika', lg, 'Ana səhifədə genetika keçidi', false, 'tapılmadı');
    } catch (e) { ok('Genetika', lg, 'Keçid', false, e.message.split('\n')[0]); }

    ok('Konsol', lg, 'JS və konsol xətası yoxdur', !errs.length, errs.slice(0, 2).join(' | '));
    await ctx.close();
  }

  // 5. Sınıq keçidlər: sitemap-dakı bütün səhifələr (analiz kartlarından 40-ı) və onlardakı daxili keçid və şəkillər
  {
    const ctx = await br.newContext(); const rq = ctx.request;
    const sm = await (await rq.get(B + '/sitemap.xml')).text();
    let locs = [...sm.matchAll(/<loc>([^<]+)<\/loc>/g)].map(m => m[1].replace(/^https?:\/\/[^/]+/, ''));
    const tests = locs.filter(u => /\/(analizler|tests|analizy)\//.test(u));
    locs = locs.filter(u => !/\/(analizler|tests|analizy)\//.test(u)).concat(tests.filter((_, i) => i % Math.ceil(tests.length / 40) === 0));
    const status = {}; const bad = []; const from = {};
    const check = async (u) => { if (status[u] !== undefined) return status[u]; const r = await rq.get(B + u, { maxRedirects: 5 }).catch(() => null); status[u] = r ? r.status() : 0; return status[u]; };
    for (const u of locs) {
      const s = await check(u);
      if (s !== 200) { bad.push(`${u} → ${s}`); continue; }
      const html = await (await rq.get(B + u)).text();
      for (const m of html.matchAll(/(?:href|src)="(\/[^"#?]*)(?:\?[^"#]*)?(?:#[^"]*)?"/g)) {
        const link = m[1];
        if (/^\/(admin|sitemap)/.test(link) || link === '/') continue;
        if (!(link in from)) from[link] = u;
      }
    }
    // Analiz kartlarına keçidlər çoxdur (hər dildə 1059): hamısı eyni şablondur, hər 25-ci yoxlanılır
    let ti = 0;
    const links = Object.entries(from).filter(([l]) => !/^\/((en|ru)\/)?(analizler|tests|analizy)\/./.test(l) || (ti++ % 25 === 0));
    for (const [link, src] of links) { const s = await check(link); if (s >= 400 || s === 0) bad.push(`${link} → ${s} (${src})`); }
    ok('Sınıq keçidlər', '3 dil', `${locs.length} səhifə, onlardakı ${Object.keys(from).length} daxili ünvandan ${links.length}-i (analiz kartlarından hər 25-ci) yoxlanıldı`, !bad.length, bad.slice(0, 6).join('; '));
    await ctx.close();
  }

  require('fs').writeFileSync(__dirname + '/qebul-elave.json', JSON.stringify(R, null, 1));
  const c = R.reduce((a, r) => (a[r[3]] = (a[r[3]] || 0) + 1, a), {});
  console.log('CƏM:', JSON.stringify(c));
  await br.close();
})();
