# ConsultorioDB — Esqueleto de sistema para consultorio odontológico

Instrucciones básicas para empezar en XAMPP (Windows):

1. Copiar la carpeta `consultoriodb` dentro de `C:\xampp\htdocs`
2. Iniciar Apache y MySQL desde el panel de XAMPP.
3. Importar la migración `migrations/001_schema.sql` en phpMyAdmin o ejecutar el SQL.
4. Abrir en el navegador: http://localhost/consultoriodb/

- Archivos clave:
- `public/index.php` — Front controller.
- `src/Controller` — Controladores.
- `src/Model` — Modelos y gestión de base de datos.
- `src/View` — Vistas.
- `config/database.php` — Configuración de conexión.

Siguientes pasos sugeridos:

Estilos (CSS):
- `assets/css/base.css` — estilos base globales (tipografía, container, helpers).
- `assets/css/style.css` — estilos globales legacy y cargas generales (importa `base.css`).
- `assets/css/navbar.css` — estilos para la barra de navegación.
- `assets/css/login.css` — estilos específicos del login (layout dividido).
- `assets/css/modules/*.css` — estilos por módulo (ej: `patients.css`, `appointments.css`), se cargan automáticamente cuando exista un archivo con el mismo nombre que la vista.

Nota: el login usa `username` (no email). El script `?r=seed_admin` crea por defecto el usuario:
- username: `admin`
- contraseña: `admin123`
