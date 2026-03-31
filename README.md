# Proyecto Final PWEB - Libreria Online

Portal web en espanol para consultar libros y autores, con formulario de contacto almacenado en MySQL usando PDO.

## Tecnologias
- HTML5
- CSS3
- JavaScript
- PHP 8+
- MySQL
- Bootstrap 5

## 1. Importar base de datos
1. Crear una base de datos llamada `dblibreria`.
2. Importar el archivo `Base Datos Libreria.sql`.
3. Importar o ejecutar `sql/contacto.sql` para crear la tabla `contacto`.

## 2. Configurar conexion PDO
Editar `config/database.php` con los datos de tu servidor local o remoto:
- host
- nombre de base de datos
- usuario
- contrasena

## 3. Ejecutar en local
Si usas XAMPP/WAMP:
1. Copiar el proyecto a `htdocs` o carpeta equivalente.
2. Iniciar Apache y MySQL.
3. Abrir en navegador:
   - `http://localhost/PROYECTO FINAL PWEB/index.php`

## 4. Paginas implementadas
- `index.php`: portada del portal.
- `libros.php`: listado de libros (GET para filtro de busqueda).
- `autores.php`: listado de autores (GET para filtro de busqueda).
- `contacto.php`: formulario con POST y guardado en tabla `contacto`.

## 5. Requerimientos cubiertos
- Uso de GET y POST.
- Uso de `foreach` para renderizar listados.
- Uso de PDO y `PDO::query`/`PDO::prepare`.
- Uso de `count()` y `sizeof()`.
- CSS y JavaScript aplicados.
- Interfaz completamente en espanol.

## 6. Publicar en hosting gratuito
Opciones gratuitas diferentes a Replit:
- InfinityFree
- 000webhost
- AwardSpace

Pasos generales:
1. Crear cuenta en el hosting.
2. Crear base de datos MySQL desde el panel.
3. Importar `Base Datos Libreria.sql` y `sql/contacto.sql`.
4. Subir archivos del proyecto por File Manager o FTP.
5. Actualizar `config/database.php` con credenciales remotas.
6. Probar sitio en dominio/subdominio asignado.

## 7. Conceptos investigados
- Dominio: nombre publico para acceder al sitio.
- Hosting: servicio donde se alojan archivos y base de datos.
- Hosting y dominio gratuitos: servicios con recursos limitados pero utiles para proyectos academicos.
