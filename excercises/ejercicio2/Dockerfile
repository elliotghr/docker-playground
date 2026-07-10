FROM php:8.3-fpm-alpine

# Instalar herramientas básicas del sistema de forma segura
RUN apk add --no-cache bash git unzip

# Descargar e instalar el script oficial para instalar extensiones de PHP
COPY --from=mlocati/php-extension-installer /usr/bin/install-php-extensions /usr/local/bin/

# Instalar todas las extensiones requeridas por CodeIgniter 4 automáticamente
RUN install-php-extensions intl gd mbstring mysqli pdo_mysql

# Copiar Composer desde la imagen oficial
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Configurar el directorio de trabajo
WORKDIR /var/www/html

# Copiar los archivos de dependencias primero para aprovechar la caché de Docker
COPY composer.json composer.lock* ./

# Instalar dependencias de Composer sin interacción de scripts iniciales
RUN composer install --no-interaction --optimize-autoloader --no-scripts

# Copiar el resto del código del proyecto
COPY . .

# Copiar y dar permisos al entrypoint
COPY entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

EXPOSE 80

ENTRYPOINT ["/entrypoint.sh"]

# Comando para iniciar el servidor interno de CodeIgniter
CMD ["php", "spark", "serve", "--host", "0.0.0.0", "--port", "80"]
