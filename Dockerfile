FROM php:8.2-fpm

# Gerekli sistem paketlerini kur
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip

# PHP eklentilerini kur (Veritabanı bağlantısı vb. için)
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Composer'ın en güncel halini kopyala
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Çalışma dizinini ayarla
WORKDIR /var/www

# İzinleri ayarla (Windows'ta yazma sorunları olmaması için)
RUN chown -R www-data:www-data /var/www