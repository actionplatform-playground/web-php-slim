FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

FROM php:8.3-cli-alpine
WORKDIR /app
COPY --from=vendor /usr/bin/composer /usr/bin/composer
COPY --from=vendor /app/vendor ./vendor
COPY composer.json composer.lock ./
COPY public ./public
COPY src ./src
RUN composer dump-autoload --optimize --no-dev --no-interaction \
    && rm /usr/bin/composer \
    && adduser -D -u 10001 app \
    && mkdir -p var \
    && chown app:app var
USER app
ENV PORT=8000
EXPOSE 8000
CMD ["sh", "-c", "exec php -S 0.0.0.0:${PORT} -t public"]
