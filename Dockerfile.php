FROM php:8.2-fpm

RUN apt-get update && apt-get install -y \
    libbz2-dev \
    libcurl4-openssl-dev \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libldap2-dev \
    libmagickwand-dev \
    libpng-dev \
    libwebp-dev \
    libxpm-dev \
    libxml2-dev \
    libzip-dev \
    zlib1g-dev \
    libonig-dev \
    libicu-dev \
    cron \
    --no-install-recommends && \
    apt-get clean && rm -rf /var/lib/apt/lists/*

# Настройка GD с поддержкой всех основных форматов
RUN docker-php-ext-configure gd \
    --with-jpeg \
    --with-webp \
    --with-xpm \
    --with-freetype \
    && docker-php-ext-install gd

# Установка PHP-расширений
RUN docker-php-ext-install \
    bz2 \
    curl \
    exif \
    intl \
    mbstring \
    mysqli \
    pdo_mysql \
    xml \
    zip

# PECL-расширения
RUN pecl install imagick apcu && \
    docker-php-ext-enable imagick apcu

# Настройка и установка ldap
RUN docker-php-ext-configure ldap --with-libdir=lib/x86_64-linux-gnu/ && \
    docker-php-ext-install ldap

# Копирование пользовательских настроек PHP
COPY ./php/conf.d/custom.ini /usr/local/etc/php/conf.d/custom.ini