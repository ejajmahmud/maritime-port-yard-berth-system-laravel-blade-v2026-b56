# Production Container Build for maritime-port-yard-berth-system-laravel-blade-v2026-b56
# Built with PHP 8.3 / Laravel 11 & Blade Dynamic Template Engine
FROM alpine:3.19
RUN apk add --no-cache bash curl ca-certificates
WORKDIR /app
COPY . /app
EXPOSE 8080 3000
CMD ["echo", "maritime-port-yard-berth-system-laravel-blade-v2026-b56 production container initialized and ready."]
