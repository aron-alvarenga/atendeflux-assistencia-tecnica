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
npm install
npm run build        # ou `npm run dev` para recarregar ao editar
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

## Autenticação

A autenticação usa o [Laravel Fortify](https://laravel.com/docs/fortify) só como backend, com telas próprias em `resources/views/auth` (layout `auth` do template). As rotas ficam em `routes/auth.php`:

| Tela | URL | Limite de tentativas |
| --- | --- | --- |
| Login | `/entrar` | 5 por minuto por e-mail + IP |
| Cadastro | `/cadastro` | 10 por hora por IP |
| Esqueci a senha | `/esqueci-a-senha` | 3 por minuto por IP |
| Redefinir senha | `/redefinir-senha/{token}` | 3 por minuto por IP |
| Sair | `POST /sair` | — |

Os limites ficam em `App\Providers\FortifyServiceProvider`. A senha precisa ter 8+ caracteres, com letras e números (em produção, senhas vazadas também são recusadas). A tela "esqueci a senha" responde sempre a mesma coisa, exista ou não a conta, para não revelar quais e-mails estão cadastrados.

Em ambiente local o `MAIL_MAILER=log` grava os e-mails (como o link de redefinição) em `storage/logs/laravel.log`.

## Interface (layouts e componentes)

A interface usa o template **Spark Admin** (Bootstrap 5) integrado ao Blade e compilado pelo Vite. As telas devem usar só os layouts e componentes:

- Layouts: `<x-layouts.app>` (telas internas), `<x-layouts.auth>` (login) e `<x-layouts.public>` (páginas abertas ao cliente).
- Componentes: `<x-button>`, `<x-input>`, `<x-select>`, `<x-card>`, `<x-table>`, `<x-badge>`, `<x-modal>`, `<x-alert>` e `<x-pagination>`.
- Menu lateral: `config/navigation.php`. Um item só aparece quando a rota dele existe.
- Vitrine com todos os componentes: `http://localhost:8000/design-system` (só com `APP_ENV=local`).

A licença do template exige manter o crédito "Made with ♥ by Spark Admin" no rodapé. Detalhes e inventário dos assets em [`docs/template-spark-admin.md`](docs/template-spark-admin.md).

## Qualidade

```sh
composer test        # suíte de testes (PHPUnit)
composer lint        # formata o código com Laravel Pint
composer lint:check  # só verifica a formatação
```