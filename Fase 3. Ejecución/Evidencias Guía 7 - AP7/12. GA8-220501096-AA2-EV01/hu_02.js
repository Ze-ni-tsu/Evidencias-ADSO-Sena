/** HU-02 · Calcular total de la compra. Implementa calcularTotal(items, tasaIva = 19). Cada item es { precio, cantidad }.
 * Devuelve { subtotal, iva, total } redondeados a 2 decimales.
 * iva = subtotal × tasaIva / 100 y total = subtotal + iva.
 * Lista vacía → todo en 0.
 * Si alguna cantidad es negativa, lanza un Error.
 */

/**
 * HU-02: Calcular total de la compra
 * @param {{precio:number, cantidad:number}[]} items
 * @param {number} tasaIva porcentaje, por defecto 19
 */

function calcularTotal(items, tasaIva = 19) {
// Validar cantidades negativas
    if (items.some((item) => item.cantidad < 0)) {
    throw new Error("cantidad: no puede ser negativa");
    }

// Calcular subtotal con reduce (lista vacía → 0 gracias al valor inicial)
    const subtotal = redondear(
    items.reduce((acumulado, item) => acumulado + item.precio * item.cantidad, 0)
    );

    const iva = redondear((subtotal * tasaIva) / 100);
    const total = redondear(subtotal + iva);

    return { subtotal, iva, total };
}

function redondear(n) {
  return Math.round(n * 100) / 100;
}