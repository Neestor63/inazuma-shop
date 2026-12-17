/** Producto a precio normal. */
export class Producto {
  constructor({ id, nombre, precio }) {
    this.id = id;
    this.nombre = nombre;
    this.precio = precio;
  }
}

/** Carrito guardado en localStorage para que sobreviva al cerrar la pestaña. */
export class Carrito {
  static MAXIMO = 99;
  #clave;

  constructor(clave = 'carrito-inazuma') {
    this.#clave = clave;
    this.lineas = this.#leer();
  }

  get total() {
    return this.lineas.reduce((suma, { precio, cantidad }) => suma + precio * cantidad, 0);
  }

  anadir(producto) {
    const linea = this.lineas.find(({ id }) => id === producto.id);
    if (linea) linea.cantidad = Math.min(linea.cantidad + 1, Carrito.MAXIMO);
    else this.lineas.push({ ...producto, cantidad: 1 });
    this.#guardar();
  }

  cambiarCantidad(id, cantidad) {
    const linea = this.lineas.find((l) => l.id === id);
    if (!linea || !Number.isInteger(cantidad) || cantidad < 1) return;
    linea.cantidad = Math.min(cantidad, Carrito.MAXIMO);
    this.#guardar();
  }

  quitar(id) {
    this.lineas = this.lineas.filter((linea) => linea.id !== id);
    this.#guardar();
  }

  vaciar() {
    this.lineas = [];
    this.#guardar();
  }

  #leer() {
    try {
      return JSON.parse(localStorage.getItem(this.#clave)) ?? [];
    } catch {
      return [];
    }
  }

  #guardar() {
    localStorage.setItem(this.#clave, JSON.stringify(this.lineas));
  }
}
