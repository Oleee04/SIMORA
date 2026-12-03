FROM php:8.2-apache

# Install system dependencies & PHP extensions required by Laravel, GD, and PhpSpreadsheet
RUN apt-get update && apt-get install -y \
    git \
    curl \
    unzip \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libwebp-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    libicu-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        gd \
        zip \
        mbstring \
        exif \
        pcntl \
        bcmath \
        intl \
    && for module in /etc/apache2/mods-enabled/mpm_*.load; do \
        [ -e "$module" ] || continue; \
        module_name="${module##*/}"; \
        module_name="${module_name%.load}"; \
        if [ "$module_name" != "mpm_prefork" ]; then a2dismod "$module_name"; fi; \
    done \
    && a2enmod mpm_prefork rewrite headers \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Configure PHP upload & memory limits for product images and PDFs
RUN printf "upload_max_filesize=20M\npost_max_size=32M\nmemory_limit=256M\nmax_file_uploads=20\n" > /usr/local/etc/php/conf.d/uploads.ini

# Set Apache DocumentRoot to /var/www/html/public
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && sed -ri -e 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Install Composer 2
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy composer files first for better Docker layer caching
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts

# Copy application source
COPY . .

# Keep a seed copy of initial public storage assets (used when a fresh Railway Volume is mounted)
RUN mkdir -p /var/www/html/storage_seed \
    && cp -a /var/www/html/storage/app/public/. /var/www/html/storage_seed/ || true

# Run package discovery and fix permissions
RUN php artisan package:discover --ansi || true \
    && mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache \
    && chmod +x /var/www/html/docker/start.sh

EXPOSE 8080

CMD ["/var/www/html/docker/start.sh"]
