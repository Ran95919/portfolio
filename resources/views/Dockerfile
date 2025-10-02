# Utiliser l'image officielle PHP 8.2
FROM php:8.2-cli

# Installer les dépendances système nécessaires à Laravel
RUN apt-get update && apt-get install -y \
    unzip \
    git \
    curl \
    libpq-dev \
    libzip-dev \
    && docker-php-ext-install pdo pdo_mysql zip

# Installer Composer (gestionnaire PHP)
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Définir le dossier de travail
WORKDIR /app

# Copier tous les fichiers du projet
COPY . .

# Installer les dépendances Laravel
RUN composer install --no-dev --optimize-autoloader
RUN php artisan key:generate

# Lancer Laravel avec artisan
CMD php artisan serve --host=0.0.0.0 --port=$PORT
