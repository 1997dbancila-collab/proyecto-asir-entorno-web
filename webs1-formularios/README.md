# Webs 1 · Formularios PHP + MySQL

Web de gestión de profesores hecha a mano con **PHP, HTML y CSS** sobre MySQL.

- `Formulari1.php` + `prova.php`: inicio de sesión. La contraseña se compara con su hash SHA-256 guardado en la base de datos. Según el usuario: `admin` va al listado de profesores y `conserge` al formulario de creación.
- `Formulari2.php` + `prova2.php`: creación de usuario con correo y teléfono únicos. Genera un código aleatorio de 6 caracteres y lo envía por correo con **PHPMailer**.
- `Formulari3.php` + `prova3.php`: alta de profesor con código de validación, DNI único y validado y datos académicos.
- `dades.php`: listado de los profesores registrados.
- `conex.php`: conexión a la base de datos.

**Configuración**: las credenciales se leen de variables de entorno (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`, `SMTP_USER`, `SMTP_PASS`). PHPMailer se instala con `composer require phpmailer/phpmailer`.

**Mejora pendiente**: las consultas montan el SQL concatenando lo que escribe el usuario; habría que pasarlas a consultas preparadas (`mysqli_prepare`) para evitar inyección SQL.
