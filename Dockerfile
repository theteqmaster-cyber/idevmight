FROM php:8.3-cli-alpine
RUN apk add --no-cache sqlite-libs curl
WORKDIR /app
COPY . /app
EXPOSE 8090
CMD ["php", "-S", "0.0.0.0:8090", "router.php"]
