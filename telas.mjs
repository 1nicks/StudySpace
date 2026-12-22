import { chromium } from 'playwright-core';
import { execFileSync } from 'node:child_process';
const b = await chromium.launch({ channel: 'chrome' });
const base = 'http://127.0.0.1:8000';
const problems = new Set();
async function session(opts) {
  const c = await b.newContext({ locale: 'pt-BR', ...opts }); const p = await c.newPage();
  p.on('pageerror', e => problems.add('pageerror ' + e)); p.on('console', m => m.type() === 'error' && problems.add('console ' + m.text() + ' ' + p.url()));
  return p;
}
const contrast = () => {
  const cv = document.createElement('canvas'); cv.width = cv.height = 1; const x = cv.getContext('2d', { willReadFrequently: true });
  const rgba = c => { x.clearRect(0, 0, 1, 1); x.fillStyle = c; x.fillRect(0, 0, 1, 1); const d = x.getImageData(0, 0, 1, 1).data; return [d[0], d[1], d[2], d[3] / 255]; };
  const lum = c => { const f = c.slice(0, 3).map(v => { v /= 255; return v <= .04045 ? v / 12.92 : ((v + .055) / 1.055) ** 2.4; }); return .2126 * f[0] + .7152 * f[1] + .0722 * f[2]; };
  const over = (a, b) => [0, 1, 2].map(i => a[i] * a[3] + b[i] * (1 - a[3])).concat(1);
  const out = [];
  for (const e of document.querySelectorAll('body *')) {
    if (![...e.childNodes].some(n => n.nodeType === 3 && n.textContent.trim()) || !e.checkVisibility() || e.closest('.visually-hidden,script,option,[aria-hidden=true]')) continue;
    const s = getComputedStyle(e); const st = []; for (let n = e; n; n = n.parentElement) st.push(rgba(getComputedStyle(n).backgroundColor));
    let bg = [255, 255, 255, 1]; for (const c of st.reverse()) bg = over(c, bg);
    const fg = over(rgba(s.color), bg); const [l1, l2] = [lum(fg), lum(bg)].sort((a, b) => b - a); const r = (l1 + .05) / (l2 + .05);
    const big = parseFloat(s.fontSize) >= 24 || (parseFloat(s.fontSize) >= 18.66 && +s.fontWeight >= 700);
    if (r < (big ? 3 : 4.5)) out.push(`${r.toFixed(2)} "${e.textContent.trim().slice(0, 25)}"`);
  }
  return [...new Set(out)];
};
const shot = async (p, n, full = true) => { await p.waitForTimeout(900); const i = await p.screenshot({ type: 'jpeg', quality: 72, fullPage: full }); console.log(`IMG ${n} ${i.toString('base64')}`); const o = await p.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth); if (o > 0) problems.add(`overflow ${n} ${o}`); const c = await p.evaluate(contrast); if (c.length) problems.add(`contraste ${n}: ${c.join(' | ')}`); };
const login = async (p, e) => { await p.goto(base + '/entrar'); await p.fill('#email', e); await p.fill('#password', 'segredo123'); await p.click('main button[type=submit]'); await p.waitForURL('**/painel'); };
const desk = { width: 1280, height: 800 }, cel = { width: 375, height: 760 };

const tk = c => execFileSync('php', ['artisan', 'tinker', '--execute', c], { stdio: 'inherit' });
tk(`$c = App\\Models\\Course::create(['name' => 'Sistemas de Informação']); $c->subjects()->create(['name' => 'Algoritmos', 'term' => 1, 'workload_hours' => 80]);
foreach (['Bruno Lima' => 'bruno', 'Maria Eduarda Cavalcanti de Albuquerque Vasconcelos' => 'maria'] as $n => $e) app(App\\Services\\UserService::class)->create(['name' => $n, 'email' => $e.'@example.com', 'password' => 'segredo123', 'role' => 'student', 'course_id' => $c->id]);`);
const A = await session({ colorScheme: 'light', viewport: desk });
const big = Buffer.from(await A.evaluate(async () => {
  const c = document.createElement('canvas'); c.width = 4000; c.height = 3000; const x = c.getContext('2d');
  const g = x.createLinearGradient(0, 0, 0, 3000); g.addColorStop(0, '#7fb2e5'); g.addColorStop(1, '#e8c39a'); x.fillStyle = g; x.fillRect(0, 0, 4000, 3000);
  x.fillStyle = '#2f4858'; x.beginPath(); x.ellipse(2000, 2900, 1050, 950, 0, 0, 7); x.fill();
  x.fillStyle = '#c98d6b'; x.beginPath(); x.ellipse(2000, 1350, 560, 700, 0, 0, 7); x.fill(); x.fillStyle = '#3b2418'; x.beginPath(); x.ellipse(2000, 900, 620, 420, 0, 0, 7); x.fill();
  const d = x.getImageData(0, 0, 4000, 3000); for (let i = 0; i < d.data.length; i += 4) { const n = Math.random() * 30 - 15; d.data[i] += n; d.data[i + 1] += n; d.data[i + 2] += n; } x.putImageData(d, 0, 0);
  const u = c.toDataURL('image/jpeg', 0.92); return u.slice(u.indexOf(',') + 1);
}), 'base64');
const photo = { name: 'IMG_2041.jpeg', mimeType: 'image/jpeg', buffer: big }; console.log('CHECK foto original em bytes:', big.length);
const pick = async (p, f) => { await p.setInputFiles('#photo', f); await p.waitForTimeout(1500); };
const chosen = p => p.evaluate(() => { const f = document.querySelector('#photo').files[0]; return f ? `${f.name} ${f.type} ${f.size}` : 'nenhum'; });
const imgs = p => p.evaluate(() => [...document.querySelectorAll('.avatar')].map(a => a.querySelector('img') ? 'foto ' + a.querySelector('img').naturalWidth : a.textContent.trim()).join(', '));
const width = p => p.evaluate(() => Math.round(document.querySelector('.sidebar').getBoundingClientRect().width));
const S = async (theme, vp, e) => { const p = await session({ colorScheme: theme, viewport: vp }); await login(p, e); return p; };
const L = await S('light', desk, 'bruno@example.com'); await shot(L, '01-painel-iniciais');
await L.click('.sidebar-user'); await L.waitForURL('**/conta'); await shot(L, '02-conta-sem-foto');
await pick(L, { name: 'nota.txt', mimeType: 'text/plain', buffer: Buffer.from('oi') }); console.log('CHECK txt:', await L.innerText('#photo-erro'), '|', await chosen(L)); await shot(L, '03-erro');
await pick(L, { name: 'x.jpg', mimeType: 'image/jpeg', buffer: Buffer.from('nao e imagem') }); console.log('CHECK jpg falso:', await L.innerText('#photo-erro'), '|', await chosen(L), '| salvar desabilitado:', await L.isDisabled('.form-actions button'));
await pick(L, photo); console.log('CHECK reduzida:', await chosen(L), '| erro:', JSON.stringify(await L.innerText('#photo-erro'))); await L.fill('#name', 'Bruno Lima Santos'); await shot(L, '04-previa');
await L.click('.form-actions button'); await L.waitForSelector('.notice'); console.log('CHECK salvo:', await L.innerText('.notice'), '|', await imgs(L), '|', await L.innerText('.sidebar-user-name')); await shot(L, '05-conta-com-foto');
await L.click('main h1'); await L.waitForTimeout(400); console.log('CHECK recolhida:', await width(L), await L.getAttribute('.sidebar-user', 'title')); await shot(L, '06-recolhida');
console.log('CHECK eixo do quadro e dos icones:', await L.evaluate(() => [...document.querySelectorAll('.sidebar .avatar, .sidebar-item .icon')].map(e => { const r = e.getBoundingClientRect(); return r.left + r.width / 2; }).join()));
await L.goto(base + '/painel'); await L.click('.sidebar-user'); await L.waitForURL('**/conta'); console.log('CHECK clique no nome recolhida abre a conta e mantem:', await width(L)); await L.mouse.click(30, 400); await L.waitForTimeout(400); console.log('CHECK clique vazio abre:', await width(L));
console.log('CHECK colunas do texto:', await L.evaluate(() => [...document.querySelectorAll('.sidebar .sidebar-label')].map(e => Math.round(e.getBoundingClientRect().left)).join()));
await L.focus('.nav a'); await L.keyboard.press('Tab'); console.log('CHECK foco:', await L.evaluate(() => document.activeElement.className)); await shot(L, '07-foco');
await L.keyboard.press('Enter'); await L.waitForURL('**/conta');
const D = await S('dark', desk, 'bruno@example.com'); await D.goto(base + '/conta'); await shot(D, '08-conta-escuro'); await pick(D, { name: 'n.txt', mimeType: 'text/plain', buffer: Buffer.from('oi') }); await shot(D, '09-erro-escuro');
const m = await S('light', cel, 'bruno@example.com'); await m.goto(base + '/conta'); await shot(m, '10-conta-cel'); await m.click('.topbar button'); await shot(m, '11-menu-cel', false);
const n = await S('dark', cel, 'maria@example.com'); await n.goto(base + '/conta'); await shot(n, '12-conta-cel-escuro'); await n.click('.topbar button'); await shot(n, '13-menu-cel-escuro', false); await n.click('.sidebar-user'); await n.waitForURL('**/conta');
const M = await S('dark', desk, 'maria@example.com'); await shot(M, '14-nome-longo'); await M.click('main h1'); await shot(M, '15-recolhida-iniciais-escuro');
const ad = await S('light', desk, 'admin@example.com'); await ad.goto(base + '/conta'); await shot(ad, '16-admin');
const nojs = await b.newContext({ javaScriptEnabled: false, viewport: desk, locale: 'pt-BR' }); const j = await nojs.newPage(); await login(j, 'admin@example.com'); await j.goto(base + '/conta');
await j.setInputFiles('#photo', { ...photo, buffer: Buffer.concat([big, Buffer.alloc(Math.max(0, 3e6 - big.length))]).subarray(0, 3e6) }); await j.click('.form-actions button'); console.log('CHECK sem JS 3 MB:', await j.locator('#photo-erro').textContent());
await j.goto(base + '/conta'); await j.setInputFiles('#photo', { ...photo, buffer: Buffer.alloc(9e6, 1) }); await j.click('.form-actions button').catch(e => console.log(e.message)); console.log('CHECK sem JS 9 MB:', await j.locator('h1').first().textContent()); await shot(j, '17-413').catch(e => console.log(e.message));
L.on('dialog', d => { console.log('CHECK confirma:', d.message()); d.accept(); }); await L.click('text=Remover foto'); await L.waitForSelector('.notice'); console.log('CHECK removida:', await L.innerText('.notice'), '|', await imgs(L)); await shot(L, '18-removida');
await b.close();
console.log('problemas:', JSON.stringify([...problems], null, 1));
