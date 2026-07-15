# Tech-Code — Base arquitetural

## 1. Objetivo

Este documento descreve a estrutura oficial do site público e do Command Center da Tech-Code.

A aplicação usa PHP 8.2, MariaDB/MySQL e uma arquitetura MVC própria, sem framework externo. As URLs antigas foram mantidas como adaptadores para não quebrar links, favoritos, formulários ou integrações existentes.

## 2. Estrutura principal

```text
meu_site/
├── app/
│   ├── bootstrap.php
│   ├── Controllers/
│   │   ├── PanelController.php
│   │   ├── PanelPageController.php
│   │   ├── PipelineController.php
│   │   └── SiteController.php
│   ├── Core/
│   │   ├── Controller.php
│   │   ├── Database.php
│   │   ├── Router.php
│   │   └── View.php
│   ├── Models/
│   │   ├── Model.php
│   │   ├── Client.php
│   │   ├── ContactSetting.php
│   │   ├── Domain.php
│   │   ├── Hosting.php
│   │   ├── Lead.php
│   │   ├── Maintenance.php
│   │   └── Project.php
│   ├── Support/
│   │   └── Painel.php
│   └── Views/
│       ├── site/
│       │   ├── home.php
│       │   ├── portfolio.php
│       │   ├── ceo.php
│       │   ├── contact.php
│       │   └── resume.php
│       └── panel/
│           ├── layout.php
│           ├── login.php
│           └── pages/
├── routes/
│   ├── web.php
│   └── panel.php
├── database/
│   └── migrations/
├── docs/
│   └── BASE.md
├── legacy/
│   └── prototypes/
├── painel/
│   ├── index.php
│   ├── pipeline-api.php
│   ├── css/
│   ├── js/
│   └── uploads/
├── curriculo/index.php
├── index.php
├── portifolio.php
├── ceo.php
├── contato.php
├── config.php
├── style/
├── js/
└── imgs/
```

## 3. Fluxo MVC

### Site público

```text
URL pública
  → arquivo adaptador na raiz
  → config.php
  → app/bootstrap.php
  → routes/web.php
  → SiteController
  → Model, quando há dados
  → app/Views/site
```

Exemplo: `contato.php` despacha a rota `contact`; `SiteController` consulta `ContactSetting` e renderiza `site.contact`.

### Painel

```text
painel/index.php
  → PanelController
  → autenticação por sessão
  → panel.login ou panel.layout
  → PanelPageController
  → routes/panel.php
  → app/Views/panel/pages/{rota}.php
```

O arquivo `routes/panel.php` é a lista permitida de telas. Uma rota não cadastrada volta para `home`.

### API do Kanban

```text
painel/pipeline-api.php
  → PipelineController
  → Project::movePipeline()
  → banco de dados
  → resposta JSON
```

Somente projetos entram no Kanban. Projetos finalizados recebem `finalizado_em` e permanecem no quadro durante dois dias. Manutenções ficam no módulo próprio.

## 4. Responsabilidades

### Core

- `Database`: cria e reutiliza uma conexão PDO segura.
- `Router`: registra e despacha rotas nomeadas.
- `Controller`: oferece renderização e redirecionamento.
- `View`: resolve templates dentro de `app/Views` e injeta dados.

### Controllers

- Recebem a requisição.
- Validam entrada e autenticação.
- Chamam Models.
- Escolhem a View ou resposta JSON.
- Não devem conter HTML.

### Models

- Concentram consultas e regras relacionadas aos dados.
- Herdam a conexão de `Model`.
- Não devem imprimir HTML nem redirecionar.

### Views

- Renderizam HTML.
- Recebem dados prontos do Controller.
- Não devem criar novas conexões.

As telas antigas do painel foram movidas para `app/Views/panel/pages` e estão atrás do `PanelPageController`. Algumas ainda mantêm ações locais por compatibilidade. Ao alterar uma dessas telas, a regra nova deve ser extraída para um Model ou Controller, como já foi feito no Kanban.

### Support

`Painel.php` é a camada de compatibilidade com funções históricas: sessão, uploads, formatação, permissões e migrations automáticas. Código novo deve preferir classes de `Core`, `Models` e `Controllers`.

## 5. Rotas públicas preservadas

| URL | Controller | View |
|---|---|---|
| `/index.php` | `SiteController::home` | `site.home` |
| `/portifolio.php` | `SiteController::portfolio` | `site.portfolio` |
| `/ceo.php` | `SiteController::ceo` | `site.ceo` |
| `/contato.php` | `SiteController::contact` | `site.contact` |
| `/curriculo/` | `SiteController::resume` | `site.resume` |
| `/portifoliio/` | adaptador para currículo | `site.resume` |
| `/painel/` | `PanelController::index` | login/layout |

## 6. Módulos do Command Center

- Dashboard e alertas.
- Clientes CRM.
- Projetos e Kanban.
- Manutenções, tarefas e pagamentos.
- Hospedagens e VPS.
- Domínios e vencimentos.
- Tarefas diárias.
- Leads do site.
- Usuários e permissões.
- Contratos e uploads.

## 7. Tabelas principais

| Tabela | Finalidade |
|---|---|
| `crm_clientes` | clientes, planos e cobrança resumida |
| `crm_projetos` | projetos, prazos e etapas do Kanban |
| `crm_manutencoes` | manutenções, cobrança e último pagamento |
| `crm_manutencao_tarefas` | tarefas de cada manutenção |
| `crm_hospedagens` | servidores, hosts e vencimentos |
| `crm_hospedagem_vinculos` | vínculos de infraestrutura |
| `crm_dominios` | registrador, DNS, valor e vencimento |
| `crm_tarefas_dia` | agenda operacional |
| `clientes` | leads recebidos no site público |
| `telefone` | telefone público/WhatsApp |

## 8. Regras de negócio importantes

### Projetos

- Projeto novo inicia em `analise`.
- Etapas: `analise`, `design`, `construcao`, `testes`, `finalizado`.
- Ao finalizar, o status vira `entregue` e `finalizado_em` é preenchido.
- Após dois dias, ele sai apenas do Kanban; continua salvo no histórico.

### Manutenções e pagamentos

- Manutenções não aparecem no Kanban.
- A data oficial é `crm_manutencoes.proxima_cobranca`.
- O resumo do cliente espelha a data da manutenção.
- Registrar pagamento exige a data real, sem preencher hoje automaticamente.
- `ultimo_pagamento` guarda a data informada.
- O próximo vencimento é calculado um mês depois e sincronizado no cliente.

### Infraestrutura

- Dashboard alerta hospedagem, VPS e domínio próximos do vencimento.
- Domínio é separado de hospedagem, mas ambos podem apontar para cliente e projeto.

## 9. Configuração

Valores padrão ficam em `config.php`. Em outros ambientes, use:

```text
TECHCODE_BASE_URL
TECHCODE_DB_HOST
TECHCODE_DB_NAME
TECHCODE_DB_USER
TECHCODE_DB_PASSWORD
```

Exemplo local:

```text
TECHCODE_BASE_URL=http://localhost/meu_site/
TECHCODE_DB_HOST=localhost
TECHCODE_DB_NAME=techcode
TECHCODE_DB_USER=root
TECHCODE_DB_PASSWORD=
```

## 10. Migrations e backup

- Migration atual: `database/migrations/2026-07-06_command_center.sql`.
- Backup de recuperação: `backups/techcode-before-domain-migration-20260706.sql`.
- Nunca remova arquivos InnoDB manualmente com o MySQL em execução.
- Faça backup antes de qualquer alteração destrutiva.

`Painel::initCrmTables()` mantém compatibilidade e registra uma versão na sessão para não repetir toda a inspeção de schema em cada carregamento.

## 11. Como criar uma página pública

1. Crie um método em `SiteController`.
2. Crie a View em `app/Views/site`.
3. Registre o nome em `routes/web.php`.
4. Adicione um adaptador público somente se precisar de URL `.php` própria.

## 12. Como criar uma página do painel

1. Crie a View em `app/Views/panel/pages`.
2. Registre o nome em `routes/panel.php`.
3. Coloque consultas em um Model.
4. Coloque validação e fluxo em um Controller.
5. Use `INCLUDE_URL_PAINEL` nos links.
6. Valide autenticação e permissão antes de alterar dados.

## 13. Convenções

- Namespace base: `App\`.
- Classes em PascalCase.
- Métodos e variáveis em camelCase.
- Views e rotas em kebab-case ou nomes já preservados.
- SQL sempre preparado quando houver entrada do usuário.
- Saída HTML escapada com `Painel::esc()` ou `htmlspecialchars()`.
- APIs retornam JSON e códigos HTTP adequados.
- Nenhum segredo deve ser versionado.

## 14. Compatibilidade e legado

- `classes/Mysql.php` adapta código antigo para `App\Core\Database`.
- `app/Support/Painel.php` mantém funções históricas.
- `painel/config.php` aponta para a configuração central.
- Arquivos de experimento foram isolados em `legacy/prototypes` e não fazem parte da aplicação.
- Entradas públicas antigas continuam funcionando, mas a implementação real vive em `app`.

## 15. Checklist de validação

```text
php -l arquivo.php
node --check painel/js/script.js
```

Rotas que devem responder:

```text
/
/portifolio.php
/ceo.php
/contato.php
/curriculo/
/painel/
/painel/index.php?url=pipeline
/painel/index.php?url=clientes-crm
/painel/index.php?url=manutencoes
/painel/index.php?url=dominios
```

