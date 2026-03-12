FROM php:8.5-fpm-alpine

ARG user
ARG uid

# Install system dependencies
RUN apk add --no-cache \
    git \
    curl \
    libpng-dev \
    oniguruma-dev \
    libxml2-dev \
    postgresql-dev \
    zip \
    nodejs \
    npm \
    unzip \
    freetype-dev \
    libjpeg-turbo-dev \
    libpng-dev \
    autoconf \
    make \
    g++ \
    linux-headers

# Install PHP extensions
RUN docker-php-ext-configure gd --with-freetype=/usr/include --with-jpeg=/usr/include && \
    docker-php-ext-install \
    pdo_mysql \
    pdo_pgsql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    sockets

# Get latest Composer
COPY --from=docker.io/composer:latest /usr/bin/composer /usr/bin/composer

#Install MongoDB
Run pecl install mongodb \
  && docker-php-ext-enable mongodb

# Install Redis extension
RUN pecl install redis && \
    docker-php-ext-enable redis

# Set working directory
WORKDIR /var/www/html


