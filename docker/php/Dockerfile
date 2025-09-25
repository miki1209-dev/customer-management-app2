FROM php:8.2-fpm

# パッケージ更新 & 必要モジュールインストール
RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip \
    libonig-dev \
    libzip-dev \
    libpq-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libxml2-dev \
    && docker-php-ext-install pdo pdo_mysql zip mbstring exif pcntl bcmath gd

# Composerインストール（公式推奨）
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Node.js + npm（Laravel Mix, Vite用）
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
  && apt-get install -y nodejs

# 作業ディレクトリ
WORKDIR /var/www