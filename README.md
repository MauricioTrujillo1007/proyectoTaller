# TRUMAR — Sistema para taller mecánico

Sistema web para administrar un taller mecánico, construido con PHP, MySQL, HTML y CSS.

## Funciones

- Registro e inicio de sesión de usuarios, con contraseñas guardadas con `password_hash`.
- Clientes: alta y listado.
- Trabajos: cliente, marca, submarca, placas, color, descripción, fechas de entrada/salida y total.
- Refacciones: stock por tipo de refacción, con `JOIN` entre tablas.
- Historial de compras y ventas de refacciones, actualizando el stock al registrar cada movimiento.

## Seguridad

- Consultas preparadas con `bind_param` en los formularios y en el login/registro.
- Páginas internas protegidas por sesión (`auth.php`) y cierre de sesión real (`logout.php`).
- Salida escapada con `htmlspecialchars`.
- Conexión centralizada en `conexion.php`, configurable con variables de entorno (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`).

## Cómo correrlo

1. Instala un servidor local con PHP y MySQL, por ejemplo XAMPP.
2. Importa `taller_db.sql` en MySQL para crear la base `taller` y sus tablas.
3. Copia el proyecto en la carpeta del servidor web (por ejemplo `htdocs`).
4. Abre `index.html` en el navegador, regístrate y entra con tu correo y contraseña.

Proyecto de Mauricio Trujillo Martinez, estudiante de Ingeniería en Computación en la UAM Iztapalapa.
