FROM php:8.2-apache

# Enable required PHP extensions (PDO SQLite + SQLite3).
# The dev headers (libsqlite3-dev) must be installed BEFORE
# docker-php-ext-install compiles pdo_sqlite against them.
RUN apt-get update \
    && apt-get install -y --no-install-recommends sqlite3 libsqlite3-dev \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install pdo pdo_sqlite

# Point Apache's document root at /public (where index.php, uploads/, etc. live)
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/sites-available/*.conf \
    && sed -ri -e "s!/var/www/!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# NOTE (intentional for this lab): we deliberately do NOT add any Apache
# directive that disables PHP execution inside the uploads directory.
# A hardened deployment would add a <Directory> block with
# "php_admin_flag engine off" for public/uploads — see README.md Flaw 3
# "Recommended secure solution" for that fix, which is documented but
# NOT applied to this vulnerable baseline.
RUN a2enmod rewrite

WORKDIR /var/www/html

COPY . /var/www/html

# Writable by the web server: SQLite DB directory + avatar upload directory
RUN mkdir -p /var/www/html/database /var/www/html/public/uploads/avatars \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 775 /var/www/html/database /var/www/html/public/uploads

EXPOSE 80
