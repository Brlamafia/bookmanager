# BookManager

Panel administrativo para gestionar el inventario de títulos y la red de tiendas de una librería. Utiliza PHP 8.1 o superior con PDO MySQL y Bootstrap 5.

## Ejecutar localmente

1. En MySQL 8.0.16 o superior, crea una base llamada `dblibreria`, selecciónala e importa `database/schema.sql` seguido de `database/seed.sql`.
2. Habilita `pdo_mysql` en PHP y copia `.env.example` a `.env`. Conserva `APP_ENV=local` y configura `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` y `DB_PASSWORD` para tu instancia.
3. Ejecuta el servidor de PHP desde la raíz del repositorio y abre `http://127.0.0.1:8000/`. El router local aplica las restricciones de acceso del proyecto.

```bash
php -S 127.0.0.1:8000 router.php
```

## Estructura

```text
bookmanager/
├── assets/          Estilos y comportamiento de la interfaz
├── config/          Configuración general y conexión PDO
├── database/        Esquema y datos iniciales
├── docs/            Plan de trabajo y criterios de integración
├── includes/        Layout, navegación y utilidades compartidas
├── models/          Modelos PDO
├── views/
│   ├── tiendas/     Pantallas del CRUD de tiendas
│   └── titulos/     Pantallas del CRUD de títulos
└── index.php        Dashboard principal
```

## Equipo

- **Bryant:** identidad visual, dashboard, componentes, vistas, experiencia responsive y validaciones de formularios.
- **Stanley:** esquema MySQL, conexión PDO, modelos, integración CRUD, pruebas de persistencia y despliegue.

La distribución detallada se encuentra en [docs/DIVISION_TRABAJO.md](docs/DIVISION_TRABAJO.md).

## Configuración de producción

En InfinityFree, crea la base de datos desde el panel e importa ambos archivos SQL en la base seleccionada en phpMyAdmin. Sube `index.php`, `.htaccess` y las carpetas `assets/`, `config/`, `includes/`, `models/` y `views/` a `htdocs` o a un subdirectorio.

El panel requiere HTTPS y queda público por defecto para que la URL entregada pueda ser evaluada sin credenciales. Usa variables de entorno o copia `config/Database.example.php` a `config/local.php`. Configura `APP_ENV=production` y los datos de conexión asignados por el proveedor. Las variables del proceso tienen prioridad sobre `config/local.php` y `.env`. Git excluye `.env` y `config/local.php`.

Si necesitas proteger una instalación privada, activa `BOOKMANAGER_REQUIRE_AUTH=1`, configura `BOOKMANAGER_ADMIN_USER` y genera `BOOKMANAGER_ADMIN_PASSWORD_HASH` con `password_hash($password, PASSWORD_DEFAULT)` usando una contraseña larga y aleatoria. No actives esta opción en el enlace público de entrega salvo que el profesor solicite autenticación.

