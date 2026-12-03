/** HU-03 · Buscar productos. Implementa buscarProductos(lista, texto).
 * Devuelve un nuevo arreglo con los productos cuyo nombre contiene el texto.
 * No distingue mayúsculas/minúsculas e ignora espacios al inicio y al final del texto.
 * Texto vacío devuelve todos los productos (en un arreglo nuevo).
 * No debe modificar la lista original. 
*/

/**
 * HU-03: Buscar productos por nombre
 * @param {{nombre:string}[]} lista
 * @param {string} texto
 * @returns {{nombre:string}[]}
 */

function buscarProductos(lista, texto) {
// Normalizar el texto (trim + minúsculas)
    const busqueda = String(texto ?? "").trim().toLowerCase();

// Si está vacío, devolver una copia de la lista
    if (busqueda === "") {
    return [...lista];
    }

    // Filtrar por coincidencia en el nombre
return lista.filter((producto) =>
    producto.nombre.toLowerCase().includes(busqueda)
    );
}