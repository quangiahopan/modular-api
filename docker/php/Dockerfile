FROM php:8.2-fpm

# Set working directory
WORKDIR /var/www

# Install system dependencies
RUN apt-get update && apt-get install -y \
    gnupg \
    zip \
    unzip \
    git \
    curl \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libwebp-dev \
    libjpeg62-turbo-dev \
    supervisor

# Install PHP extensions
RUN docker-php-ext-configure gd \
    --with-freetype \
    --with-jpeg \
    --with-webp && \
    docker-php-ext-install gd exif pdo_mysql pcntl zip && \
    docker-php-ext-enable exif

# Install Xdebug
RUN pecl install xdebug \
    && docker-php-ext-enable xdebug
COPY xdebug.ini /usr/local/etc/php/conf.d/xdebug.ini

# Install Node.js (Latest LTS)
RUN curl -fsSL https://deb.nodesource.com/setup_22.x | bash - \
    && apt-get install -y nodejs \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Create Supervisor log directory
RUN mkdir -p /var/log/supervisor

# Copy Supervisor config
COPY ./supervisord.conf /etc/supervisor/supervisord.conf

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Add user for application
RUN groupadd -g 1000 www && useradd -u 1000 -ms /bin/bash -g www www

# Copy application code
COPY --chown=www:www . /var/www

# Switch to non-root user
USER www

# Expose port 9000 and start PHP-FPM via Supervisor
EXPOSE 9000
CMD ["supervisord", "-c", "/etc/supervisor/supervisord.conf"]
