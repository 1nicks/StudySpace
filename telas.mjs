import { chromium } from 'playwright-core';
const b = await chromium.launch({ channel: 'chrome' });
const base = 'http://127.0.0.1:8000', problems = new Set();
const desk = { width: 1280, height: 800 }, cel = { width: 375, height: 760 };
const check = (n, v) => console.log('CHECK', n + ':', typeof v === 'string' ? v : JSON.stringify(v));
async function run(theme, size, viewport) {
  const c = await b.newContext({ locale: 'pt-BR', colorScheme: theme, viewport, deviceScaleFactor: size === 'cel' ? 2 : 1 }); const p = await c.newPage(); const k = `${size}-${theme}`;
  p.on('pageerror', e => problems.add('pageerror ' + e)); p.on('console', m => m.type() === 'error' && !p.url().includes('nao-existe') && problems.add('console ' + m.text() + ' ' + p.url()));
  p.on('response', r => /webp|favicon/.test(r.url()) && check(`${k} arquivo`, r.status() + ' ' + r.url().split('/').pop()));
  const shot = async n => { await p.waitForTimeout(700); console.log(`IMG ${n}-${k} ${(await p.screenshot({ type: 'jpeg', quality: 80 })).toString('base64')}`); const o = await p.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth); if (o > 0) problems.add(`overflow ${n} ${k} ${o}`);
    check(`${n} ${k} logos visíveis`, await p.locator('.logo:visible').evaluateAll(l => l.map(e => { const r = e.getBoundingClientRect(); return [getComputedStyle(e).backgroundImage.split('/').pop().slice(0, 14), Math.round(r.x), Math.round(r.y), Math.round(r.width), Math.round(r.height)]; }))); };
  await p.goto(base + '/'); await shot('inicio');
  check(`${k} nome do link`, await p.getByRole('link', { name: 'StudySpace', exact: true }).count());
  await p.goto(base + '/entrar'); await shot('entrar');
  if (size === 'desk') { await p.goto(base + '/cadastro'); await shot('cadastro'); await p.goto(base + '/nao-existe'); await shot('erro'); await p.goto(base + '/entrar'); }
  await p.fill('#email', theme === 'light' ? 'bruno@example.com' : 'admin@example.com'); await p.fill('#password', 'segredo123'); await p.click('main button[type=submit]'); await p.waitForURL('**/painel'); await p.mouse.move(600, 500);
  await shot('painel');
  if (size === 'desk') {
    const y = () => p.locator('.sidebar .nav a').first().evaluate(e => { const r = e.querySelector('svg').getBoundingClientRect(); return [r.x, r.y]; });
    const a = await y(); await p.mouse.click(700, 60); await p.waitForTimeout(300); check(`${k} ícone aberto/recolhido no mesmo lugar`, [a, await y()]); await shot('recolhida');
    await p.locator('.sidebar-brand').focus(); await p.keyboard.press('Tab'); await p.keyboard.press('Shift+Tab'); await shot('foco');
    await p.locator('.sidebar-brand').click(); await p.waitForLoadState(); check(`${k} livro leva a`, p.url());
  } else { await p.click('text=Menu'); await p.waitForTimeout(500); await shot('menu'); check(`${k} diálogo`, await p.getByRole('dialog', { name: 'Menu' }).count()); }
  await c.close();
}
await Promise.all([run('light', 'desk', desk), run('dark', 'desk', desk), run('light', 'cel', cel), run('dark', 'cel', cel)]);
await b.close(); console.log('problemas:', JSON.stringify([...problems], null, 1));
