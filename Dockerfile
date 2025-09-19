FROM php:8.4-cli-alpine AS php-base

# Install utilities
RUN apk add --no-cache git unzip bash

# Install Composer from official image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Default command shows PHP version
CMD ["php", "-v"]
