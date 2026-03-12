FROM php:8.5-cli

ARG user
ARG uid

# Instalar dependências do sistema (Debian)
RUN apt update && apt install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libpq-dev \
    zip \
    nodejs \
    npm \
    unzip \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    autoconf \
    make \
    g++ \
    bash \
    && rm -rf /var/lib/apt/lists/*

# Instalar extensões PHP
RUN docker-php-ext-configure gd --with-freetype --with-jpeg && \
    docker-php-ext-install \
    pdo_mysql \
    pdo_pgsql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    sockets

# Composer
COPY --from=docker.io/composer:latest /usr/bin/composer /usr/bin/composer

# MongoDB
RUN pecl install mongodb \
    && docker-php-ext-enable mongodb

# Redis
RUN pecl install redis \
    && docker-php-ext-enable redis

# Instalar OpenCode (executando corretamente)
RUN curl -fsSL https://opencode.ai/install | bash

# Definir bash como shell padrão
SHELL ["/bin/bash", "-c"]

WORKDIR /var/www/html

CMD ["bash"]

