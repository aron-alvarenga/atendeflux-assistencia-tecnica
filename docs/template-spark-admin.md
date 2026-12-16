# Template Spark Admin

A interface do AtendeFlux usa como base o **Spark Admin v1.0.0** (Free Edition), template Bootstrap 5 distribuído pela ThemeWagon.

## Licença

| Fonte | O que diz |
| --- | --- |
| `README.md` do template | Código e design © Spark Admin Dev, licenciado sob **MIT**, distribuído pela ThemeWagon. |
| `documentation/index.html`, seção 13 | Edição gratuita com **atribuição obrigatória**: é proibido remover, esconder ou alterar o crédito do rodapé (`Made with ♥ by Spark Admin`). Para white-label sem o crédito, é preciso comprar a licença Pro. |

**Conclusão:** o uso em SaaS (inclusive comercial) é permitido, desde que o crédito do rodapé continue visível e sem alteração.

Onde isso está no código:

- `resources/views/components/layout/template-credit.blade.php` contém o crédito. Ele aparece no rodapé dos layouts `app` e `public`.
- `tests/Feature/LayoutTest.php` e `tests/Feature/DesignSystemTest.php` quebram se os links do crédito sumirem.
- Se um dia o produto precisar de white-label (sem o crédito), compre a licença Pro antes de mexer nesse componente.

As bibliotecas de terceiros também são MIT: Bootstrap 5.3.8, Bootstrap Icons 1.13.1 e Popper. A fonte Plus Jakarta Sans é OFL 1.1.

## Inventário de assets

| Asset do template | Uso | Como entrou no projeto |
| --- | --- | --- |
| `assets/css/main.css` (~3.200 linhas, 24 seções) | Todo o visual: tokens, sidebar, navbar, cards, tabela, formulários, botões, alertas, login, 404 | Copiado para `resources/css/spark/main.css`. Única mudança: removido o `@import` do Google Fonts (seção 1). |
| Fonte Plus Jakarta Sans (Google Fonts via `@import`) | Tipografia | Pacote npm `@fontsource/plus-jakarta-sans`, pesos 300 a 800, servido localmente (sem CDN externo) |
| `assets/libs/bootstrap` 5.3.8 (CSS + bundle JS) | Grid, utilitários, dropdown, modal | Pacotes npm `bootstrap@5.3.8` e `@popperjs/core` |
| `assets/libs/bootstrap-icons` 1.13.1 (CSS + woff/woff2) | Ícones | Pacote npm `bootstrap-icons@1.13.1` |
| `assets/js/dashboard.js` | Menu mobile, recolher menu, tela cheia, gráficos, date picker | Partes de layout portadas para `resources/js/spark/layout.js`. O recolhimento do menu agora fica salvo no navegador. |
| `assets/js/auth.js` | Mostrar/ocultar senha, validação do login | Portado para `resources/js/spark/password-toggle.js`, via `data-password-toggle` |
| `assets/images/avatar.png` | Avatar padrão do usuário | `resources/images/avatar.png` (servido com `Vite::asset`) |
| `assets/images/favicon.ico` | Favicon | `public/favicon.ico` |
| `assets/libs/apexcharts` | Gráficos do dashboard | **Ainda não incluído.** Entra com a issue do Dashboard (#15). |
| `assets/libs/flatpickr` | Seletor de datas | **Ainda não incluído.** O CSS do tema já está no `main.css` (seção 14). |
| `assets/images/user_*.jpg`, `spark-admin-free.png` | Fotos e print de demonstração | Não incluídos (só demonstração) |
| `documentation/` | Documentação do template | Não incluída |

## Estrutura no Laravel

```
resources/css/app.css             entrada do Vite: fonte, Bootstrap, ícones, Spark e components.css
resources/css/spark/main.css      CSS do template (não editar sem necessidade)
resources/css/components.css      estilos que o template não tem (modal, paginação, badges extras, layout público)
resources/js/app.js               entrada do Vite: Bootstrap (window.bootstrap) e interações do layout
resources/js/spark/*.js           interações portadas do template

resources/views/components/layouts/{base,app,auth,public}.blade.php
resources/views/components/layout/{sidebar,navbar,footer,flash-messages,template-credit}.blade.php
resources/views/components/{button,input,select,card,table,badge,modal,alert,pagination}.blade.php
resources/views/vendor/pagination/spark.blade.php   view padrão de $paginator->links()
config/navigation.php             itens do menu lateral
```

Regras herdadas do template:

- Use os tokens de `:root` (`--brand-*`, `--sys-*`, `--radius-*`, `--shadow-*`), sem hex novos.
- Sem `style="..."` inline: crie uma classe em `components.css`.
- As telas usam só os layouts e componentes acima. A vitrine fica em `/design-system` (apenas `APP_ENV=local`).
