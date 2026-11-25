# syntax=docker/dockerfile:1

FROM php:8.3-apache

# Installa l'estensione PDO MySQL per collegare PHP al database.
RUN docker-php-ext-install pdo_mysql

# Attiva la configurazione PHP predefinita per l'ambiente di produzione.
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# Copy app files from the app directory.
COPY . /var/www/html

# Switch to a non-privileged user (defined in the base image) that the app will run under.
# See https://docs.docker.com/go/dockerfile-user-best-practices/
USER www-data
