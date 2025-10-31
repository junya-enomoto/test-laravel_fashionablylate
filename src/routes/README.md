# FashionablyLate

## 環境構築

このアプリケーションの環境構築は、Dockerを使用します。以下の手順に従って、環境を構築してください。

1.  **docker-compose.yml:**
\`\`\`yaml
services:
    nginx:
        image: nginx:1.21.1
        ports:
            - "80:80"
        volumes:
            - ./docker/nginx/default.conf:/etc/nginx/conf.d/default.conf
            - ./src:/var/www/
        depends_on:
            - php

    php:
        build: ./docker/php
        volumes:
            - ./src:/var/www/

    mysql:
        image: mysql:8.0.26
        environment:
            MYSQL_ROOT_PASSWORD: root
            MYSQL_DATABASE: laravel_db
            MYSQL_USER: laravel_user
            MYSQL_PASSWORD: laravel_pass
        command:
            mysqld --default-authentication-plugin=mysql_native_password
        volumes:
            - ./docker/mysql/data:/var/lib/mysql
            - ./docker/mysql/my.cnf:/etc/mysql/conf.d/my.cnf

    phpmyadmin:
        image: phpmyadmin/phpmyadmin
        environment:
            - PMA_ARBITRARY=1
            - PMA_HOST=mysql
            - PMA_USER=laravel_user
            - PMA_PASSWORD=laravel_pass
        depends_on:
            - mysql
        ports:
            - 8080:80
\`\`\`
2.  **Dockerコンテナの起動とイメージのビルド:**
    docker-compose up -d --build
3.  **アプリケーションコンテナへの接続:**
    docker-compose exec app bash
4.  **Composer install:**
    composer install
5.  **アプリケーションキーの生成:**
    php artisan key:generate
6.  **データベースのマイグレーションとシーディング実行:**
    php artisan migrate --seed

## 使用技術 (実行環境)

*   Laravel Framework 8.83.29 (PHPフレームワーク)
*   PHP 8.2.29
*   MySQL 8.0.26
*   Docker version 28.3.2
*   Docker Compose version v2.38.2-desktop.1
*   Laravel Fortify (認証機能)
*   Livewire (UIフレームワーク)

## 追加パッケージのインストール

このプロジェクトでは、以下の追加パッケージを使用しています。

1.  **Laravel Fortify:**
以下のコマンドでインストールしてください
composer require laravel/fortify

2.  **Livewire**
以下のコマンドでインストールしてください。
composer require livewire/livewire

## ER図
![ER図](test-laravel_ER.png)

## URL
開発環境: http://localhost/
phpMyAdmin: http://localhost:8080