
# Image officielle PHP avec PHP-FPM
FROM php:8.3-fpm

# Installer l'extension PDO MySQL
RUN docker-php-ext-install pdo_mysql

# Définir le dossier de travail
WORKDIR /var/www/html

# Copier le code PHP
COPY . /var/www/html

# Exposer le port PHP-FPM
EXPOSE 9000

CMD ["php-fpm"]

