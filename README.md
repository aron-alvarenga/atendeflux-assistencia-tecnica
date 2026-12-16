# AtendeFlux — Assistência Técnica

Sistema de gestão para assistências técnicas, em Laravel.

## Requisitos

- PHP 8.3+ e Composer
- Node.js 20+ (assets com Vite)

## Como rodar localmente

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

A aplicação usa locale `pt_BR` e fuso `America/Campo_Grande` (veja `APP_LOCALE` e `APP_TIMEZONE` no `.env`).

## Qualidade

```sh
composer test        # suíte de testes (PHPUnit)
composer lint        # formata o código com Laravel Pint
composer lint:check  # só verifica a formatação
```