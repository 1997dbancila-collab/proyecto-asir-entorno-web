# Webs 2 · Tienda online con WordPress

Tienda de ordenadores y componentes montada sobre un **Ubuntu Server** propio (pila LAMP), con foro para clientes y página de atención al cliente.

## Instalación

```bash
# 1. Sistema actualizado
sudo apt-get update && sudo apt-get upgrade

# 2. Apache, MySQL y PHP con las extensiones que pide WordPress
sudo apt install apache2 ghostscript libapache2-mod-php mysql-server php \
  php-bcmath php-curl php-imagick php-intl php-json php-mbstring php-mysql php-xml php-zip

# 3. Descargar WordPress en /srv/www
sudo mkdir -p /srv/www
sudo chown www-data: /srv/www
curl https://wordpress.org/latest.tar.gz | sudo -u www-data tar zx -C /srv/www

# 4. Publicar el sitio en Apache (fichero /etc/apache2/sites-available/wordpress.conf)
sudo a2ensite wordpress
sudo a2enmod rewrite
sudo a2dissite 000-default
sudo service apache2 reload

# 5. MySQL: instalación segura y base de datos + usuario para WordPress
sudo mysql_secure_installation
# Ejemplo de lo que se hizo:
#   CREATE DATABASE wordpress;
#   CREATE USER wordpress@localhost IDENTIFIED BY 'CONTRASEÑA';
#   GRANT SELECT,INSERT,UPDATE,DELETE,CREATE,DROP,ALTER ON wordpress.* TO wordpress@localhost;

# 6. Conectar WordPress con la base de datos
sudo -u www-data cp /srv/www/wordpress/wp-config-sample.php /srv/www/wordpress/wp-config.php
sudo -u www-data sed -i 's/database_name_here/wordpress/' /srv/www/wordpress/wp-config.php
sudo -u www-data sed -i 's/username_here/wordpress/' /srv/www/wordpress/wp-config.php
sudo -u www-data sed -i 's/password_here/CONTRASEÑA/' /srv/www/wordpress/wp-config.php
# + claves de seguridad generadas en https://api.wordpress.org/secret-key/1.1/salt/
```

## Páginas

Inicio (novedades y productos destacados de la semana) · Tienda con buscador · Mi cuenta · Sobre nosotros · Carrito · Foro.

## Plugins

| Plugin | Para qué |
| --- | --- |
| WooCommerce | Tienda, carrito, pedidos y usuarios |
| WooCommerce Stripe Gateway | Pasarela de pago (instalada, sin cuenta real conectada) |
| YITH WooCommerce Compare | Comparar productos y destacar los más vendidos |
| Ibtana | Maquetación de las páginas |
| Asgaros Forum | Foro para clientes registrados |
| Limit Login Attempts | Protección contra fuerza bruta: bloquea 20 minutos tras 3 intentos fallidos y permite bloquear países |
| WPvivid Backup | Copias de seguridad y snapshots, subidas también a Google Drive |
| Health Check & Troubleshooting | Diagnóstico del WordPress y de los plugins |

## Problema resuelto

Al pasar el servidor a IP estática, WordPress seguía redirigiendo a la IP antigua. Se solucionó actualizando la URL del sitio en la base de datos de WordPress.

![Productos de la tienda](../img/wordpress-productos.jpg)
