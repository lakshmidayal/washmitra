
FROM dunglas/frankenphp:1-php8.4-bookworm

WORKDIR /app

COPY . /app

ENV PORT=80

COPY Caddyfile /etc/caddy/Caddyfile

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
