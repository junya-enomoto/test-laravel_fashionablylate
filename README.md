[README.md](https://github.com/user-attachments/files/23268205/README.md)
# FashionablyLate

## 環境構築

このアプリケーションの環境構築は、Docker を使用します。以下の手順に従って、環境を構築してください。

### 前提条件

- Docker Desktop (または Docker Engine) がインストールされている必要があります。
  - Docker Desktop: [https://www.docker.com/products/docker-desktop/](https://www.docker.com/products/docker-desktop/)
- Docker Compose がインストールされている必要があります。
  - Docker Compose: Docker Desktop に同梱されています。

### 手順

1.  **docker-compose.yml:**

    以下の内容で `docker-compose.yml` ファイルを作成します。

    ```yaml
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
        command: mysqld --default-authentication-plugin=mysql_native_password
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
    ```

2.  **.env ファイルの作成と設定:**

    `.env.example` ファイルをコピーして `.env` ファイルを作成します。

    ```bash
    cp .env.example .env
    ```

    `.env` ファイルを編集し、データベース接続情報などを設定します。

    ```
    APP_NAME=Laravel
    APP_ENV=local
    APP_KEY=
    APP_DEBUG=true
    APP_URL=http://localhost

    DB_CONNECTION=mysql
    DB_HOST=mysql
    DB_PORT=3306
    DB_DATABASE=laravel_db
    DB_USERNAME=laravel_user
    DB_PASSWORD=laravel_pass

    # その他の設定
    ```

3.  **Docker コンテナの起動とイメージのビルド:**

    以下のコマンドを実行して、Docker コンテナを起動し、必要なイメージをビルドします。

    ```bash
    docker-compose up -d --build
    ```

4.  **アプリケーションコンテナへの接続:**

    以下のコマンドを実行して、アプリケーションコンテナに接続します。

    ```bash
    docker-compose exec php bash
    ```

    - `php` は、`docker-compose.yml` で定義されたコンテナ名を指定しています。
    - `bash` は、コンテナ内で実行するコマンドを指定しています。

5.  **Composer install:**

    以下のコマンドを実行して、プロジェクトに必要なライブラリをインストールします。

    ```bash
    composer install
    ```

6.  **アプリケーションキーの生成:**

    以下のコマンドを実行して、アプリケーションキーを生成します。

    ```bash
    php artisan key:generate
    ```

    - アプリケーションキーは、セッションや暗号化などの機能に必要です。

7.  **データベースのマイグレーションとシーディング実行:**

    以下のコマンドを実行して、データベースのマイグレーションを実行し、初期データを投入します。

    ```bash
    php artisan migrate --seed
    ```

    - マイグレーションファイルは、データベースのテーブル構造を定義しています。
    - シーディングファイルは、初期データを定義しています。

### phpMyAdmin

phpMyAdmin は、MySQL データベースを管理するためのツールです。

- URL: `http://localhost:8080`
- ユーザー名: `laravel_user`
- パスワード: `laravel_pass`

## 使用技術 (実行環境)

- Laravel Framework 8.83.29 (PHP フレームワーク)
- PHP 8.2.29
- MySQL 8.0.26
- Docker version 28.3.2
- Docker Compose version v2.38.2-desktop.1
- Laravel Fortify (認証機能)
- Livewire (UI フレームワーク)

## 追加パッケージのインストール

このプロジェクトでは、以下の追加パッケージを使用しています。

1.  **Laravel Fortify:**

    以下のコマンドでインストールしてください

    ```bash
    composer require laravel/fortify
    ```

2.  **Livewire**

    以下のコマンドでインストールしてください。

    ```bash
    composer require livewire/livewire
    ```

## ER 図

[![ER図](https://img.shields.io/badge/クリックでER図を表示-blue?style=for-the-badge&logo=github)](https://github.com/junya-enomoto/test-laravel_fashionablylate/blob/main/docs/images/test-laravel_ER.png)


## URL

開発環境: `http://localhost/`

phpMyAdmin: `http://localhost:8080`
