# Use fpm (FastCGI Process Manager) mode of latest PHP on a tiny Linux (Alpine)
FROM php:8.5-fpm-alpine

# Set the working directory inside the container
WORKDIR /var/www/html

# Install extensions Camagru needs
RUN apk add --no-cache postgresql-dev msmtp ca-certificates bash \
	libpng-dev libjpeg-turbo-dev freetype-dev \
	&& docker-php-ext-configure gd --with-jpeg --with-freetype \
	&& docker-php-ext-install pdo_pgsql gd && update-ca-certificates \
	&& { echo 'sendmail_path = "/usr/bin/msmtp -t"'; } >> /usr/local/etc/php/conf.d/sendmail.ini \
	&& { \
		echo 'upload_max_filesize = 20M'; \
		echo 'post_max_size = 20M'; \
		echo 'max_file_uploads = 20'; \
	} > /usr/local/etc/php/conf.d/uploads.ini

# copy entrypoint that will create /etc/msmtprc from env vars (next step)
COPY docker/php/msmtp-entrypoint.sh /usr/local/bin/docker-entrypoint-msmtp.sh
RUN chmod +x /usr/local/bin/docker-entrypoint-msmtp.sh

ENTRYPOINT ["/usr/local/bin/docker-entrypoint-msmtp.sh"]
CMD ["php-fpm"]

# Copy local 'app' folder into the container
COPY ./app .

# PHP-FPM runs on port 9000 by default
EXPOSE 9000