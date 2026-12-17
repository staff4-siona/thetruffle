FROM php:8.4-cli
RUN apt-get update
RUN apt-get install -y git unzip curl
RUN apt-get install -y libzip-dev libsqlite3-dev
RUN docker-php-ext-install zip pdo pdo_sqlite
COPY --from=composer /usr/bin/composer /bin/composer
COPY --from=node:22-slim /usr/local/bin/node /bin/node
COPY --from=node:22-slim /usr/local/lib/node_modules /opt/nm
RUN ln -s /opt/nm/npm/bin/npm-cli.js /bin/npm
RUN ln -s /opt/nm/npm/bin/npx-cli.js /bin/npx
WORKDIR /var/www/html
