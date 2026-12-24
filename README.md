# juricorp-web

Sitio web de **Juricorp Villanueva** (Villanueva Corporación Jurídica, Encarnación) con panel de administración para editar todo el contenido.

## Páginas

- `/` Inicio: portada, áreas de práctica, nosotros, planes, blog y contacto
- `/nosotros` Nosotros y equipo
- `/servicios-juridicos` Servicio jurídico prepago (Plan Esencial y Plan Cabal)
- `/medicos-y-odontologos` Plan para médicos y odontólogos
- `/{area}` Cada área de práctica (ej. `/derecho-penal`, `/sucesiones`), con las mismas direcciones de la web anterior
- `/blog` Blog (entradas con imagen y video de YouTube)

Las direcciones viejas de WordPress que cambiaron (`/team`, `/suceciones`, `/servicio-juridico-prepago`, …) redirigen a las nuevas.

## Panel de administración

Se entra en `/admin/login` (también desde el enlace «Acceso» al pie del sitio).

| Rol | Puede hacer |
|---|---|
| Desarrollador | Todo: contenido, áreas, blog, mensajes, campos editables y usuarios |
| Administrador | Editar el sitio (contenido, edición directa en la página, áreas, blog), ver mensajes y suscriptores |

El botón **Editar página** abre el sitio en modo edición: se hace clic en un texto o imagen para cambiarlo y se guarda solo.

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
# Configura la base de datos en .env (DB_DATABASE=juricorp_web, DB_USERNAME, DB_PASSWORD) y APP_URL
php artisan migrate --seed
php artisan serve
```

Las imágenes subidas desde el panel se guardan en `public/uploads` (no hace falta `storage:link`).

`--seed` crea los usuarios iniciales y carga los textos, áreas, entradas e imágenes de la web anterior
(`database/seeders/data/juricorp.json`). Volver a ejecutarlo nunca pisa lo editado desde el panel.

- Desarrollador: `dev@juricorp.test`
- Administrador: `admin@juricorp.test`

La contraseña inicial de ambos es `password`. **Cámbiala después del primer ingreso** desde "Mi perfil".

## Tests

```bash
php artisan test
```
