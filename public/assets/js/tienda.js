import { Carrito, Producto } from './Carrito.js';

const ingles = document.documentElement.lang === 'en';
const textos = ingles
  ? { anadido: (n) => `${n} added to your cart.`, votado: 'Thanks for your rating.', error: 'Could not save your rating.' }
  : { anadido: (n) => `${n} añadido al carrito.`, votado: 'Gracias por tu valoración.', error: 'No se ha podido guardar la valoración.' };

const estado = document.querySelector('#estado');
const csrf = document.querySelector('meta[name=csrf]').content;
const carrito = new Carrito();

async function valorar(tarjeta, estrellas) {
  try {
    const respuesta = await fetch('/api/valorar.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
      body: JSON.stringify({ id: Number(tarjeta.dataset.id), estrellas }),
    });
    if (!respuesta.ok) throw new Error(`HTTP ${respuesta.status}`);

    const { media, votos } = await respuesta.json();
    tarjeta.querySelector('.media').textContent = `${media.toFixed(1)} (${votos})`;
    tarjeta.querySelectorAll('[data-estrellas]').forEach((boton) => {
      boton.classList.toggle('activa', Number(boton.dataset.estrellas) <= Math.round(media));
    });
    estado.textContent = textos.votado;
  } catch (error) {
    console.error(error);
    estado.textContent = textos.error;
  }
}

// Un solo listener para todo el catálogo (delegación de eventos).
document.querySelector('.catalogo').addEventListener('click', ({ target }) => {
  const tarjeta = target.closest('.producto');
  if (!tarjeta) return;

  if (target.matches('[data-anadir]')) {
    const { id, nombre, precio } = tarjeta.dataset;
    carrito.anadir(new Producto({ id: Number(id), nombre, precio: Number(precio) }));
    estado.textContent = textos.anadido(nombre);
  } else if (target.matches('[data-estrellas]')) {
    valorar(tarjeta, Number(target.dataset.estrellas));
  }
});
