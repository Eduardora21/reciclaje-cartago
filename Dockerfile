# Utilizamos PHP con Apache para ejecutar el sitio.
FROM php:8.2-apache

# Instalamos el controlador que permitirá conectar PHP con MySQL.
RUN docker-php-ext-install pdo_mysql