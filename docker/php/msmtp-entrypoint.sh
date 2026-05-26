#!/bin/sh
set -e

# Build /etc/msmtprc from env vars
cat > /etc/msmtprc <<EOF
defaults
auth on
tls on
tls_trust_file /etc/ssl/certs/ca-certificates.crt
logfile /var/log/msmtp.log

account provider
host ${SMTP_HOST}
port ${SMTP_PORT}
user ${SMTP_USER}
password ${SMTP_PASS}
from ${SMTP_FROM}

account default : provider
EOF

# /etc/msmtprc is a system-wide config and must be readable by php-fpm user.
chmod 644 /etc/msmtprc
touch /var/log/msmtp.log || true # for debugging
chown www-data:www-data /var/log/msmtp.log 2>/dev/null || true

# Create upload directories with proper permissions
mkdir -p /var/www/html/public/uploads
chown -R www-data:www-data /var/www/html/public
chmod 755 /var/www/html/public
chmod 775 /var/www/html/public/uploads

# Execute the container command (php-fpm)
exec "$@"