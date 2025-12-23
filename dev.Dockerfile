FROM php:8.4-fpm-alpine


# Install packages and dependencies for PHP extensions
RUN apk add --update \
    $PHPIZE_DEPS \
    libpng-dev freetype-dev libjpeg-turbo-dev libxml2-dev libzip-dev libpq-dev \
    zip \
    openssl \
    vim \
    php-cli \
    php-mbstring \
    unzip \
    php-gd \
    php-zip \
    php-xml \
    php-common \
    php-curl \
    php-bcmath \
    # php82-pecl-imagick --repository=https://dl-cdn.alpinelinux.org/alpine/edge/community \
    # && apk --update add imagemagick imagemagick-dev \

    imagemagick imagemagick-dev \
    && apk add --update php-imagick \
    && apk add --update postgresql-client

# Install and config PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
        gd \
        bcmath\
        exif \
        opcache \
        mysqli \
        pdo \
        pdo_mysql \
        pdo_pgsql \
        zip \
    && pecl install imagick \
    && docker-php-ext-enable opcache imagick zip \
    && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
    && chown -R www-data:www-data /usr/local/bin/composer
    # It's important can to run composer as non-root user

# Instalar la extensión pcntl
#RUN apk add --no-cache php82-pcntl pcntl
# Instalar la extensión pcntl y php-redis
RUN docker-php-ext-install pcntl \
    && pecl install redis \
    && docker-php-ext-enable redis

COPY ./.docker/php-fpm/php.ini /usr/local/etc/php/

# Setting vim configuration for root user
COPY ./.docker/.vimrc /root/

WORKDIR /var/www/html

CMD ["php-fpm", "-y", "/usr/local/etc/php-fpm.conf", "-R"]
