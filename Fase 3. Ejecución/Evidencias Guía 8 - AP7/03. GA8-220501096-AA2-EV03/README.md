# Mi primer CRUD con PHP + MySQL (VS Code)

Proyecto mínimo para la clase **GA8-220501096-AA2-EV03**: 4 archivos PHP, una tabla.

## Archivos (en el orden en que se explican)

| # | Archivo | Qué enseña |
| :---: | :---: | :--- |
| 0 | `database.sql` | Crear la base de datos y la tabla |
| 1 | `conexion.php` | Conectar PHP con MySQL (`mysqli`) |
| 2 | `index.php` | **Read**: `SELECT` + `while` + `fetch_assoc()` y el formulario |
| 3 | `guardar.php` | **Create**: `$_POST` + validación + `INSERT` preparado |
| 4 | `eliminar.php` | **Delete**: `$_GET` + `DELETE` preparado |

## Cómo ejecutarlo

1. Abrir **XAMPP** e iniciar **MySQL** (y Apache si usarás la opción A).
2. Entrar a `http://localhost/phpmyadmin` → pestaña **SQL** → pegar `database.sql` → **Continuar**.
3. Abrir esta carpeta en VS Code (**Archivo → Abrir carpeta**). Acepta instalar las extensiones recomendadas.
4. Ejecutar de una de estas formas:
   - **A. Con Apache:** copiar la carpeta a `C:\xampp\htdocs\` y abrir `http://localhost/mi_primer_crud/`
   - **B. Desde VS Code:** `Ctrl + Shift + B` (inicia `php -S localhost:8000`) y abrir `http://localhost:8000`
   - **C. Extensión PHP Server:** clic derecho en `index.php` → **PHP Server: Serve project**

> Si `php` no se reconoce, revisa que la ruta `C:\xampp\php\php.exe` en `.vscode/settings.json` y `.vscode/tasks.json` sea la de tu equipo.

## Reto para los aprendices

Agregar la **U** del CRUD: un archivo `editar.php` que cargue los datos de un aprendiz
(`SELECT ... WHERE id = ?`) en un formulario y los actualice con `UPDATE ... WHERE id = ?`.
