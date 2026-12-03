/** HU-01 · Registrar producto. Implementa validarProducto(producto) que devuelve { valido, errores }.
 * nombre: texto obligatorio, mínimo 3 caracteres (ignorando espacios al inicio y al final).
 * precio: número mayor que 0.
 * stock: número entero mayor o igual a 0.
 * Cada mensaje de error debe contener el nombre del campo (nombre, precio o stock).
 */

/**
 * HU-01: Registrar producto
 * @param {{nombre:string, precio:number, stock:number}} producto
 * @returns {{valido:boolean, errores:string[]}}
 */

function validarProducto(producto) {
    const errores = [];

// Validar nombre (mínimo 3 caracteres sin contar espacios extremos)
    if (typeof producto?.nombre !== "string" || producto.nombre.trim().length < 3) {
    errores.push("nombre: es obligatorio y debe tener mínimo 3 caracteres");
    }

// Validar precio (> 0)
    if (
    typeof producto?.precio !== "number" ||
    !Number.isFinite(producto.precio) ||
    producto.precio <= 0
    ) {
    errores.push("precio: debe ser un número mayor que 0");
    }

// Validar stock (entero >= 0)
    if (!Number.isInteger(producto?.stock) || producto.stock < 0) {
    errores.push("stock: debe ser un número entero mayor o igual a 0");
    }

    return { valido: errores.length === 0, errores };
}