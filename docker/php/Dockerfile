# Use fpm (FastCGI Process Manager) mode of latest PHP on a tiny Linux (Alpine)
FROM php:8.5-fpm-alpine

# Set the working directory inside the container
WORKDIR /var/www/html

# Install extensions Camagru needs
RUN apk add --no-cache postgresql-dev \
	&& docker-php-ext-install pdo_pgsql

RUN apk add --no-cache msmtp ca-certificates bash \
    && update-ca-certificates

# Tell PHP to use msmtp for mail()
RUN { echo 'sendmail_path = "/usr/bin/msmtp -t"'; } >> /usr/local/etc/php/conf.d/sendmail.ini

# copy entrypoint that will create /etc/msmtprc from env vars (next step)
COPY docker/php/msmtp-entrypoint.sh /usr/local/bin/docker-entrypoint-msmtp.sh
RUN chmod +x /usr/local/bin/docker-entrypoint-msmtp.sh

ENTRYPOINT ["/usr/local/bin/docker-entrypoint-msmtp.sh"]
CMD ["php-fpm"]

# Copy local 'app' folder into the container
COPY ./app .

# PHP-FPM runs on port 9000 by default
EXPOSE 9000