import { Carrito } from './Carrito.js';

const carrito = new Carrito();
const cuerpo = document.querySelector('#lineas');
const plantilla = document.querySelector('#plantilla-linea');
const euros = new Intl.NumberFormat('es-ES', { style: 'currency', currency: 'EUR' });

function crearFila({ id, nombre, precio, cantidad }) {
  const fila = plantilla.content.cloneNode(true);
  const campo = (nombreCampo) => fila.querySelector(`[data-campo=${nombreCampo}]`);

  campo('nombre').textContent = nombre;
  campo('precio').textContent = euros.format(precio);
  campo('importe').textContent = euros.format(precio * cantidad);

  const entrada = fila.querySelector('input');
  entrada.value = cantidad;
  entrada.addEventListener('change', () => {
    carrito.cambiarCantidad(id, Number(entrada.value));
    pintar();
  });
  fila.querySelector('button').addEventListener('click', () => {
    carrito.quitar(id);
    pintar();
  });
  return fila;
}

function pintar() {
  const vacio = carrito.lineas.length === 0;
  document.querySelector('#vacio').hidden = !vacio;
  document.querySelector('#contenido').hidden = vacio;
  document.querySelector('#total').textContent = euros.format(carrito.total);
  cuerpo.replaceChildren(...carrito.lineas.map(crearFila));
}

document.querySelector('#vaciar').addEventListener('click', () => {
  carrito.vaciar();
  pintar();
});

pintar();
