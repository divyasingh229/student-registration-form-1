FROM dunglas/frankenphp:1-php8.4-alpine

WORKDIR /app

COPY Caddyfile /etc/caddy/Caddyfile

RUN mkdir -p /app/public

COPY index.php process.php style.css script.js /app/public/

ENV PORT=80

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]