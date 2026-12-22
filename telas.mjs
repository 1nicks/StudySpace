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
const L = await session({ colorScheme: 'light', viewport: desk }), D = await session({ colorScheme: 'dark', viewport: desk });
const m = await session({ colorScheme: 'light', viewport: cel }), n = await session({ colorScheme: 'dark', viewport: cel });
const student = 'bruno@example.com', url = u => base + u;
execFileSync('php', ['artisan', 'tinker', '--execute', `
$si = App\\Models\\Course::where('name', 'like', 'Sistemas%')->first(); $c = App\\Models\\Course::create(['name' => 'Direito']); $c->subjects()->create(['name' => 'Direito Penal', 'term' => 1]);
app(App\\Services\\UserService::class)->create(['name' => 'Bruno Lima', 'email' => 'bruno@example.com', 'password' => 'segredo123', 'role' => 'student', 'course_id' => $si->id]);
`], { stdio: 'inherit' });
await Promise.all([login(L, 'admin@example.com'), login(D, 'admin@example.com'), login(n, 'admin@example.com')]);
await L.goto(url('/admin/disciplinas?curso=1')); await shot(L, 'a1-disciplinas');
const first = L.locator('tbody tr').first(); const sid = (await first.locator('a:has-text("Materiais")').getAttribute('href')).match(/disciplinas\/(\d+)/)[1];
await first.locator('a:has-text("Materiais")').click(); await L.waitForSelector('.empty'); await shot(L, 'a2-vazio');
const form = url(`/admin/disciplinas/${sid}/materiais/cadastrar`), save = 'main form button[type=submit]';
const add = async (type, title, desc, extra) => { await L.goto(form); await L.selectOption('#type', type); await L.fill('#title', title); await L.fill('#description', desc); await extra(); await L.click(save); await L.waitForSelector('.notice'); };
await L.goto(form); console.log('CHECK campos do tipo visíveis (1, link):', await L.locator('[data-material-field]:visible').count(), await L.locator('#url').isVisible());
await add('link', 'Videoaula: variáveis e tipos', 'Assista antes da primeira lista de exercícios.', () => L.fill('#url', 'https://www.youtube.com/watch?v=exemplo'));
await add('file', 'Lista de exercícios 1', 'Resolva antes da primeira prova.', () => L.setInputFiles('#file', { name: 'Lista de exercícios 1.pdf', mimeType: 'application/pdf', buffer: Buffer.concat([Buffer.from('%PDF-1.4\n%%EOF\n'), Buffer.alloc(400000)]) }));
await add('text', 'Como estudar esta disciplina', '', () => L.fill('#content', 'Leia o enunciado inteiro antes de escrever o código.\n\nExemplo em C:\n\nint main() {\n    printf("Olá");\n    return 0;\n}'));
await add('text', 'Resumo do primeiro bimestre', 'Os pontos que mais caem na prova.', () => L.fill('#content', 'Um algoritmo é uma sequência finita de passos bem definidos. '.repeat(20)));
await add('link', 'Documentação antiga', '', () => L.fill('#url', 'http://example.com/docs'));
const titles = () => L.locator('tbody td:first-child').allInnerTexts();
await L.locator('tbody tr').nth(2).locator('button[title=Subir]').click(); await L.waitForSelector('text=Ordem dos materiais atualizada'); console.log('CHECK ordem após subir o 3º:', (await titles()).join(' | '));
console.log('CHECK pontas desabilitadas:', await L.locator('tbody tr').first().locator('button[title=Subir]').isDisabled(), await L.locator('tbody tr').last().locator('button[title=Descer]').isDisabled());
L.once('dialog', d => { console.log('CHECK confirmação:', d.message()); d.accept(); }); await L.locator('tbody tr').last().locator('button:has-text("Inativar")').click(); await L.waitForSelector('text=Material inativado');
await L.goto(L.url()); await shot(L, 'b1-lista-claro'); await D.goto(L.url()); await shot(D, 'b2-lista-escuro'); await n.goto(L.url()); await shot(n, 'c1-lista-cel');
await D.goto(form); await D.selectOption('#type', 'file'); await shot(D, 'b3-form-arquivo');
await D.setInputFiles('#file', { name: 'grande.pdf', mimeType: 'application/pdf', buffer: Buffer.alloc(21 * 1024 * 1024) }); console.log('CHECK aviso de arquivo grande:', await D.locator('#file').evaluate(e => e.validationMessage));
await n.goto(form); await n.selectOption('#type', 'text'); await shot(n, 'c2-form-texto-cel');
await L.goto(form); await L.fill('#title', 'X'); await L.fill('#url', 'exemplo'); await L.evaluate(() => { document.querySelector('main form').noValidate = true; }); await L.click(save); await L.waitForSelector('.invalid-feedback'); await shot(L, 'b4-form-erro');
await L.goto(url('/admin/materiais/2/editar')); await shot(L, 'b5-editar-arquivo');
const S = await session({ colorScheme: 'light', viewport: desk }), SD = await session({ colorScheme: 'dark', viewport: desk }), sd = await session({ colorScheme: 'dark', viewport: cel });
await Promise.all([login(S, student), login(SD, student), login(m, student), login(sd, student)]);
const blockOf = p => p.locator(`.grade-block:has(a[href$="/disciplinas/${sid}"])`);
for (const p of [S, SD]) { const done = blockOf(p).locator('[data-mark=completed]'); if (p === S && await done.count()) { await done.click(); await p.waitForTimeout(900); } else await p.reload(); }
await shot(S, 'd1-painel-claro'); await shot(SD, 'd2-painel-escuro'); await m.reload(); await shot(m, 'e1-painel-cel', false);
await blockOf(S).locator('.grade-link').focus(); await S.keyboard.press('Shift+Tab'); await S.keyboard.press('Tab'); await shot(S, 'd3-foco', false);
const box = await blockOf(S).boundingBox(); await S.mouse.click(box.x + 6, box.y + box.height * .55); await S.waitForURL('**/disciplinas/*'); console.log('CHECK clique no bloco abre a disciplina:', S.url());
await shot(S, 'd4-disciplina-claro'); for (const [p, k] of [[SD, 'd5-disciplina-escuro'], [m, 'e2-disciplina-cel'], [sd, 'e3-disciplina-cel-escuro']]) { await p.goto(S.url()); await shot(p, k); }
const [dl] = await Promise.all([S.waitForEvent('download'), S.click('a:has-text("Baixar")')]); console.log('CHECK download:', dl.suggestedFilename());
await S.waitForTimeout(300); console.log('CHECK link em nova aba:', await S.locator('a:has-text("Abrir link")').first().getAttribute('target'));
await S.goto(url('/disciplinas/' + (Number(sid) + 1))); await shot(S, 'd6-disciplina-vazia');
console.log('CHECK disciplina de outro curso:', await S.evaluate(async () => (await fetch('/disciplinas/53')).status));
await b.close();
console.log('problemas:', JSON.stringify([...problems], null, 1));
