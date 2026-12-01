FROM php:8.3-apache
COPY . /var/www/html/
RUN printf '%s\n' \
    '<Directory /var/www/html>' \
    '    Options -Indexes' \
    '    AllowOverride None' \
    '</Directory>' \
    '<Directory /var/www/html/dados>' \
    '    Require all denied' \
    '</Directory>' \
    '<Directory /var/www/html/includes>' \
    '    Require all denied' \
    '</Directory>' \
    > /etc/apache2/conf-available/biblioteca.conf \
 && a2enconf biblioteca \
 && printf '%s\n' '#!/bin/sh' 'chmod -R a+rwX /var/www/html/dados' 'exec apache2-foreground' > /usr/local/bin/biblioteca-entrada.sh \
 && chmod +x /usr/local/bin/biblioteca-entrada.sh
CMD ["biblioteca-entrada.sh"]
