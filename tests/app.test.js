// Pruebas de extremo a extremo: recorren la tienda con un navegador real.
import assert from 'node:assert/strict';
import { mkdirSync } from 'node:fs';
import { after, before, test } from 'node:test';
import { chromium } from 'playwright';

const URL_BASE = process.env.URL_BASE ?? 'http://127.0.0.1:8080';
let navegador;
let pagina;

const ir = (ruta) => pagina.goto(URL_BASE + ruta);
const captura = (nombre) => pagina.screenshot({ path: `capturas/${nombre}.png` });

async function entrar(contrasena) {
  await ir('/login.php');
  await pagina.fill('[name=usuario]', 'jugador');
  await pagina.fill('[name=contrasena]', contrasena);
  await pagina.click('main .boton');
}

before(async () => {
  mkdirSync('capturas', { recursive: true });
  navegador = await chromium.launch();
  pagina = await navegador.newPage({ viewport: { width: 1440, height: 900 } });
});
after(() => navegador.close());

test('sin sesión se redirige al login', async () => {
  await ir('/index.php');
  assert.match(pagina.url(), /login\.php$/);
});

test('el login rechaza y acepta contraseñas', async () => {
  await entrar('no-es-esta');
  assert.match(await pagina.locator('.error').innerText(), /Fuera de juego/);
  await entrar('demo-inazuma');
  assert.match(pagina.url(), /index\.php$/);
  await captura('tienda');
});

test('la valoración se guarda en la base de datos', async () => {
  const tarjeta = pagina.locator('.producto').first();
  await tarjeta.locator('[data-estrellas="4"]').click();
  await pagina.locator('#estado', { hasText: 'Gracias' }).waitFor();
  await pagina.reload();
  assert.equal(await tarjeta.locator('.media').innerText(), '4.0 (1)');
});

test('la API de valoraciones valida los datos y el token', async () => {
  const token = await pagina.getAttribute('meta[name=csrf]', 'content');
  const enviar = (data, headers) => pagina.request.post(`${URL_BASE}/api/valorar.php`, { data, headers });
  assert.equal((await enviar({ id: 1, estrellas: 9 }, { 'X-CSRF-Token': token })).status(), 422);
  assert.equal((await enviar({ id: 1, estrellas: 5 }, {})).status(), 403);
});

test('carrito: añadir, cambiar cantidad y quitar', async () => {
  await pagina.locator('[data-anadir]').nth(0).click();
  await pagina.locator('[data-anadir]').nth(1).click();
  await ir('/carrito.php');
  assert.match(await pagina.locator('#total').innerText(), /^105,99/);
  await pagina.locator('#lineas input').nth(1).fill('2');
  await pagina.locator('#lineas input').nth(1).press('Tab');
  assert.match(await pagina.locator('#total').innerText(), /^121,98/);
  await captura('carrito');
  await pagina.locator('#lineas button').first().click();
  assert.equal(await pagina.locator('#lineas tr').count(), 1);
});

test('lista de deseos: añadir y quitar', async () => {
  await ir('/index.php');
  await pagina.locator('.producto form button').nth(2).click();
  assert.equal(await pagina.locator('.producto').count(), 1);
  await pagina.locator('.producto form button').click();
  assert.equal(await pagina.locator('.producto').count(), 0);
});

test('los lotes aplican el descuento por volumen', async () => {
  await ir('/lotes.php');
  await pagina.fill('[name=cantidad]', '10');
  await pagina.click('main .boton');
  assert.match(await pagina.locator('.total').innerText(), /810,00/);
});

test('las preferencias se recuerdan', async () => {
  await ir('/preferencias.php');
  await pagina.selectOption('[name=idioma]', 'en');
  await pagina.selectOption('[name=tema]', 'oscuro');
  await pagina.click('main .boton');
  assert.equal(await pagina.locator('h1').innerText(), 'Preferences');
  await ir('/index.php');
  assert.match(await pagina.getAttribute('body', 'class'), /tema-oscuro/);
  await captura('tienda-oscura');
});
