# Nayzis Privé Shop

Tienda de joyas y accesorios hecha con **WordPress + WooCommerce** para Perú (PEN, Yape/Plin, envíos en Lima y WhatsApp).

Repositorio público: <https://github.com/60509512-lab/nayzis-prive-shop>

Sitio en vivo: <https://niceprivateshop.42web.io>

## Contenido del repositorio

- `wordpress/` — instalación de WordPress (tema Astra, WooCommerce y el plugin propio `nayza-store`).
- `wordpress/wp-content/uploads/` — todas las fotos de productos, banners y comprobantes Yape.
- `database/wordpress_db.sql` — copia de la base de datos del sitio.

## No incluido por seguridad o por ser duplicado

- `wordpress/wp-config.php` — credenciales locales; se genera al instalar.
- `wordpress/IMAGENES CAMBIO DE CALIDAD DE HD/` — originales HD duplicados y con marca de agua.
- Carpetas de migración, backups, logs y archivos temporales.

## Restaurar en local (Laragon)

1. Copiar la carpeta `wordpress/` a `C:\laragon\www\nayza prive shop\`.
2. Crear una base de datos llamada `wordpress_db` e importar `database/wordpress_db.sql`.
3. Crear `wp-config.php` a partir de `wp-config-sample.php` con los datos de MySQL local.
4. Abrir `http://localhost/nayza%20prive%20shop/wordpress/`.

La base de datos pública está sanitizada: no incluye correo personal, pedidos, sesiones ni claves de API. Al restaurar, actualiza el correo del administrador y la contraseña.

## Datos de la tienda

- Moneda: soles peruanos (PEN).
- Pagos: Yape, Plin y transferencia; coordinación por WhatsApp.
- WhatsApp: +51 983 795 770.
- Titular Yape: Nayza Margot Cari Quispe.
