# Contraseña olvidada por correo (`local_slxdforgotpassword`)

English: [README.md](README.md)

Plugin local de Moodle que deja la página de **contraseña olvidada** con un único campo, la **dirección de correo**: sin la
búsqueda por nombre de usuario que trae Moodle. No toca el núcleo y no tiene ajustes: instalado, actúa. Desarrollado por
Studio LXD; es genérico (sin textos ni datos de ninguna organización).

## Requisitos

- Moodle 4.5 a 5.3 (`requires = 2024100700`, `supported = [405, 503]`) y PHP 8.1 o superior (el mínimo que exija la versión de Moodle).
- Sin dependencias de otros plugins.
- Versión 0.1.0, madurez ALPHA.

## Instalación

1. Copiar la carpeta en `local/slxdforgotpassword` (en Moodle 5.1 o superior, `public/local/slxdforgotpassword`).
2. Ejecutar la actualización: *Administración del sitio > Notificaciones*, o `php admin/cli/upgrade.php`.

Para dejar de usarlo, desinstalarlo: la página de Moodle vuelve a mostrar sus dos búsquedas.

## Cómo funciona

- **La página del plugin** (`/local/slxdforgotpassword/index.php`, con el layout `login` de Moodle) pide solo el correo y hace
  lo mismo que la de Moodle con él: llama a `core_login_process_password_reset()` (mismo correo con el enlace, mismas
  comprobaciones, incluido *Proteger nombres de usuario*, `protectusernames`) y a los ganchos de los plugins
  (`extend_forgot_password_form`, su validación y `post_forgot_password_requests`), así que los campos que otros plugins
  añaden al formulario, como una verificación anti-spam, siguen ahí. El reCAPTCHA del núcleo, si el sitio lo pide, también.
  El formulario es el de Moodle (`login_forgot_password_form`) sin el campo de nombre de usuario.
- **La página de Moodle** (`login/forgot_password.php`) sigue siendo la del enlace del correo, donde se pone la contraseña
  nueva. Un gancho `\core\hook\after_config` envía a la página del plugin solo la petición del formulario: un `GET` sin
  token (ni en la dirección, el enlace del correo, ni en la sesión, donde Moodle lo guarda al redirigirse a sí misma). Así
  todo enlace a «¿Has olvidado tu contraseña?» (el del acceso, el de un correo, uno escrito a mano) llega a la página del
  plugin, y el enlace del correo sigue funcionando.
- **No usa el ajuste *URL de contraseña olvidada*** (`forgottenpasswordurl`): con él, la página de Moodle envía a esa URL todas
  las peticiones, también la del enlace del correo, y el token se perdería. Si el sitio tiene ese ajuste, el plugin se
  aparta: manda el ajuste.

## Privacidad

El plugin no guarda datos personales (`null_provider`): la solicitud de restablecimiento es la de Moodle.

## Tests

```bash
vendor/bin/phpunit --testsuite local_slxdforgotpassword_testsuite
```

## Licencia

GNU GPL v3 o posterior. © 2026 Studio LXD.
