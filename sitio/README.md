# E&M Metal Industry — sitio administrable

Laravel 13. El prototipo estático sigue en la carpeta padre.

## Arranque local

```sh
cd sitio
php artisan migrate --seed
php artisan serve
```

Sitio: http://127.0.0.1:8000
Panel: http://127.0.0.1:8000/admin

Usuario local de muestra: `admin@em-ejemplo.pe`
La contraseña está en `ADMIN_PASSWORD` dentro de `.env`.

La base local es SQLite (`database/database.sqlite`).
