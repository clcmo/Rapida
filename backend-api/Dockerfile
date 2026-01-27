FROM php:8.2-fpm-alpine

# Argumentos de build
ARG UID=1000
ARG GID=1000

# Instalar dependências do sistema
RUN apk add --no-cache \
    git \
    curl \
    libpng-dev \
    libzip-dev \
    zip \
    unzip \
    postgresql-dev \
    icu-dev \
    oniguruma-dev \
    libxml2-dev \
    freetype-dev \
    libjpeg-turbo-dev \
    linux-headers \
    $PHPIZE_DEPS

# Instalar extensões PHP
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_pgsql \
        pgsql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        intl \
        opcache \
        soap \
        sockets

# Instalar Redis extension
RUN pecl install redis \
    && docker-php-ext-enable redis

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Configurar usuário
RUN addgroup -g ${GID} --system laravel \
    && adduser -G laravel --system -D -s /bin/sh -u ${UID} laravel

# Definir diretório de trabalho
WORKDIR /var/www/api

# Copiar arquivos de configuração
COPY --chown=laravel:laravel . /var/www/api

# Ajustar permissões
RUN chown -R laravel:laravel /var/www/api \
    && chmod -R 755 /var/www/api/storage \
    && chmod -R 755 /var/www/api/bootstrap/cache

# Instalar dependências do Composer
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Trocar para o usuário laravel
USER laravel

# Expor porta
EXPOSE 9000

# Comando padrão
CMD ["php-fpm"]