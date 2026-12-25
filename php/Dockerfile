# image ทางการไม่มี pdo_mysql มาให้
ARG PHP_VERSION
FROM php:${PHP_VERSION}-fpm
RUN docker-php-ext-install pdo_mysql
