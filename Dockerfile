FROM dunglas/frankenphp:latest-php8.3 AS base

# Instala las dependencias del sistema
RUN apt-get update && apt-get install -y --no-install-recommends     git     unzip     libpng-dev     libfreetype-dev     libjpeg-dev     libxml2-dev     libzip-dev     libpq-dev     libmagickwand-dev     && rm -rf /var/lib/apt/lists/*

# Instala las extensiones de PHP
RUN install-php-extensions     pcntl     pdo_pgsql     redis     mbstring     gd     exif     zip     xml     curl     bcmath     opcache     imagick

# Instala Composer
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

# Establece el directorio de trabajo
WORKDIR /app

# Copia los archivos de la aplicación
COPY . .

# Crea los directorios necesarios y establece permisos ANTES de composer install
RUN mkdir -p bootstrap/cache storage/framework/sessions storage/framework/views storage/framework/cache storage/logs     && chown -R www-data:www-data /app/storage /app/bootstrap/cache     && chmod -R 775 /app/storage /app/bootstrap/cache

# Copia el archivo de entorno de producción y genera la clave
RUN cp .env.prod .env

# Instala las dependencias de Composer
RUN composer install --no-interaction --no-dev --optimize-autoloader

# Copia el script de entrada y lo hace ejecutable
COPY --chmod=0755 entrypoint.sh /usr/local/bin/entrypoint.sh

# Expone el puerto
EXPOSE 80

# Define el punto de entrada
ENTRYPOINT ["entrypoint.sh"]