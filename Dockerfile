FROM php:8.4-cli-bookworm

RUN apt-get update \
    && apt-get install -y --no-install-recommends nodejs npm libpq-dev libpng-dev libjpeg62-turbo-dev libwebp-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install -j "$(nproc)" pgsql gd \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /app
COPY realtime/package*.json ./realtime/
RUN cd realtime && npm ci --omit=dev
COPY . .
RUN mkdir -p Uploads/Buoi5 && chown -R www-data:www-data Images Uploads

USER www-data
EXPOSE 8000
CMD ["node", "realtime/server.js"]
