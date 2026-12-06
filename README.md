# Nayzis Privé Shop

Tienda de joyas y accesorios hecha con **WordPress + WooCommerce** para Perú (PEN, Yape/Plin, envíos en Lima y WhatsApp).

Repositorio privado: <https://github.com/60509512-lab/nayzis-prive-shop>

## Contenido del repositorio

- `wordpress/` — instalación de WordPress (tema Astra, WooCommerce y el plugin propio `nayza-store`).
- `database/wordpress_db.sql` — copia de la base de datos del sitio.

## No incluido (por tamaño)

- `wordpress/wp-content/uploads/` — imágenes de productos y banner (se respaldan aparte).
- `wordpress/wp-config.php` — credenciales locales; se genera al instalar.
- Carpetas de migración, backups y archivos temporales.

## Restaurar en local (Laragon)

1. Copiar la carpeta `wordpress/` a `C:\laragon\www\nayza prive shop\`.
2. Crear una base de datos llamada `wordpress_db` e importar `database/wordpress_db.sql`.
3. Crear `wp-config.php` a partir de `wp-config-sample.php` con los datos de MySQL local.
4. Copiar las imágenes de `wp-content/uploads/` desde el respaldo de medios.
5. Abrir `http://localhost/nayza%20prive%20shop/wordpress/`.

## Datos de la tienda

- Moneda: soles peruanos (PEN).
- Pagos: Yape, Plin y transferencia; coordinación por WhatsApp.
- WhatsApp: +51 983 795 770.
- Titular Yape: Nayza Margot Cari Quispe.
