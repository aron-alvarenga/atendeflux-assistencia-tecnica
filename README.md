# AtendeFlux — Assistência Técnica

Sistema de gestão para assistências técnicas, em Laravel.

## Requisitos

- PHP 8.3+ (com a extensão `pdo_pgsql`) e Composer
- Docker com Docker Compose
- Node.js 20+ (assets com Vite)

## Como rodar localmente

```sh
composer install
cp .env.example .env
php artisan key:generate
docker compose up -d --wait
php artisan migrate
php artisan serve
```

A aplicação usa locale `pt_BR` e fuso `America/Campo_Grande` (veja `APP_LOCALE` e `APP_TIMEZONE` no `.env`).

## Banco de dados (PostgreSQL no Docker)

O `docker-compose.yml` sobe um PostgreSQL 17 com volume persistente (`atendeflux-pgsql-data`) e healthcheck. Usuário, senha, banco e porta vêm do `.env`:

| Variável           | Padrão            | Uso                                   |
| ------------------ | ----------------- | ------------------------------------- |
| `DB_PORT`          | `5432`            | Porta exposta no host                 |
| `DB_DATABASE`      | `atendeflux`      | Banco da aplicação                    |
| `DB_USERNAME`      | `atendeflux`      | Usuário                               |
| `DB_PASSWORD`      | `secret`          | Senha                                 |
| `DB_TEST_DATABASE` | `atendeflux_test` | Banco dos testes (criado no 1º start) |

```sh
docker compose up -d --wait   # sobe o banco e espera ficar saudável
docker compose ps             # status e healthcheck
docker compose logs -f pgsql  # logs
docker compose stop           # para o container (dados preservados)
docker compose down           # remove o container (dados preservados no volume)
docker compose down -v        # remove container E volume (apaga os dados)
docker compose exec pgsql psql -U atendeflux -d atendeflux   # console SQL
```

Se já houver um PostgreSQL rodando na máquina na porta 5432, troque `DB_PORT` no `.env` (ex.: `5433`) e rode `docker compose up -d` de novo.

O banco de testes só é criado quando o volume é inicializado. Se você mudar `DB_TEST_DATABASE` depois, recrie o volume com `docker compose down -v`. Os testes usam o banco `atendeflux_test` (definido no `phpunit.xml`), então o container precisa estar no ar para rodar `composer test`.

## Qualidade

```sh
composer test        # suíte de testes (PHPUnit)
composer lint        # formata o código com Laravel Pint
composer lint:check  # só verifica a formatação
```