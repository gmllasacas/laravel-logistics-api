FROM docker.io/library/php:7.4-fpm-alpine

# Install packages and remove default server definition
RUN apk --no-cache add \
  curl \
  nginx \
  supervisor

# Configure nginx
COPY docker/nginx.conf /etc/nginx/nginx.conf

# Configure PHP-FPM
COPY docker/fpm-pool.conf /etc/php/php-fpm.d/www.conf
COPY docker/php.ini       /etc/php/conf.d/custom.ini

# Configure supervisord
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# Setup document root
RUN mkdir -p /var/www/html

# Make sure files/folders needed by the processes are accessable when they run under the nobody user
RUN chown -R nobody.nobody /var/www/html && \
    chown -R nobody.nobody /run && \
    chown -R nobody.nobody /var/lib/nginx && \
    chown -R nobody.nobody /var/log/nginx

# Let supervisord start nginx & php-fpm
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]

RUN apk add --no-cache oniguruma-dev libxml2-dev autoconf gcc; \
    pecl install -o -f redis; \
    docker-php-ext-install \
        bcmath \
        ctype \
        fileinfo \
        json \
        mbstring \
        pdo_mysql \
        tokenizer \
        xml

# Copy composer binary from the composer official docker image
COPY --from=composer:2.2.2 /usr/bin/composer /usr/bin/composer

# Add application
WORKDIR /var/www/html

# Configure SSL for Azure MySQL.
# https://docs.microsoft.com/en-us/azure/mysql/howto-configure-ssl
COPY ./docker/certs/azure.mysql.crt.pem /ssl/

COPY . .

RUN composer update && \
    composer install --optimize-autoloader --no-interaction --no-progress && \
    # Adjust directory permissions
    chown -R nobody:nobody .

# Update the number of workers depending on the environment.
ARG FPM_MAX_CHILDREN=10
ENV FPM_MAX_CHILDREN $FPM_MAX_CHILDREN
RUN echo "setting fpm.max_children = $FPM_MAX_CHILDREN"; \
    sed -i 's@__FPM_MAX_CHILDREN@'"$FPM_MAX_CHILDREN"'@' /etc/php/php-fpm.d/www.conf; \
    echo "fpm pool configuration"; \
    cat /etc/php/php-fpm.d/www.conf

# Switch to use a non-root user from here on
USER nobody

# Expose the port nginx is reachable on
EXPOSE 8080

CMD [ "/var/www/html/docker/init.sh" ]
