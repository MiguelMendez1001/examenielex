FROM php:8.1-apache

WORKDIR /app

COPY . /app

EXPOSE 8080

CMD ["php", "-S", "0.0.0.0:8080", "examen.php"]

# Rebuild trigger
