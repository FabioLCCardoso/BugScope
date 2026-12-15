# O Laravel 13 roda em PHP 8.4. A imagem CLI inclui o servidor de desenvolvimento.
FROM php:8.4-cli-bookworm

# O libpq-dev permite compilar o driver de PostgreSQL.
# O Composer usa git e unzip para baixar e extrair pacotes.
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libpq-dev \
    && docker-php-ext-install pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

# Copia apenas o executável do Composer da imagem oficial.
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# Interrompe o build se faltar o driver da aplicação ou o dos testes iniciais.
RUN php -r 'exit(extension_loaded("pdo_pgsql") && extension_loaded("pdo_sqlite") ? 0 : 1);'

WORKDIR /var/www/html
