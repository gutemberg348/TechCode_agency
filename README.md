# Tech-Code

Site institucional, portifolio e Command Center da Tech-Code. O projeto conecta a apresentacao comercial da agencia a um painel interno para acompanhar clientes, projetos, manutencoes, cobrancas, hospedagens, dominios e tarefas.

## O que existe aqui

- Home institucional com animacoes leves, SEO e chamadas de conversao.
- Portifolio de projetos e paginas de CEO, contato e curriculo.
- Painel administrativo para clientes, projetos, fluxo de trabalho e tarefas.
- Controle de manutencoes mensais, pagamentos, contratos e proximos vencimentos.
- Inventario de hospedagens, VPS, dominios e alertas de renovacao.
- Banco MySQL/MariaDB completo em `database/schema.sql`.

## Stack

- PHP 8.1+
- MySQL 8+ ou MariaDB 10.5+
- HTML, CSS e JavaScript sem framework obrigatorio
- Apache no ambiente de producao

## Estrutura

```text
app/
  Core/           Router, controller, view e conexao com banco
  Controllers/    Paginas publicas e painel
  Models/         Acesso aos dados principais
  Support/        Regras do Command Center
  Views/          Telas do site e painel
database/
  schema.sql      Estrutura completa para instalacao nova
  migrations/     Ajustes incrementais do CRM
imgs/             Assets oficiais do site e projetos
js/               Interacoes da Home e paginas publicas
painel/           Entrada, API, estilos e scripts do Command Center
style/            Estilos publicos
routes/           Rotas do site e paginas do painel
```

## Rodando localmente

1. Instale ou inicie Apache, PHP e MySQL pelo XAMPP.
2. Coloque o projeto em `C:\xampp\htdocs\meu_site`.
3. Crie o banco e importe o schema:

```bash
mysql -u root -p < database/schema.sql
```

4. Confira as credenciais no `config.php` ou configure as variaveis de ambiente abaixo.
5. Abra `http://localhost/meu_site/`.
6. O Command Center fica em `http://localhost/meu_site/painel/`.

Para uma instalacao nova, o schema cria o usuario inicial `admin` com a senha `admin`. Troque essa senha assim que entrar no painel, principalmente antes de publicar.

## Variaveis de ambiente

O projeto tem valores locais seguros para XAMPP, mas em producao use as variaveis do servidor:

```text
TECHCODE_BASE_URL=https://seudominio.com
TECHCODE_DB_HOST=localhost
TECHCODE_DB_NAME=techcode
TECHCODE_DB_USER=usuario_do_banco
TECHCODE_DB_PASSWORD=senha_forte
```

O arquivo `config.php` le essas variaveis automaticamente. Nao coloque credenciais reais no Git.
Use `.env.example` como referencia para configurar o XAMPP, Docker ou a hospedagem.

## Banco e migrations

`database/schema.sql` e o ponto de partida para uma base nova. Para uma base ja existente, mantenha as migrations em `database/migrations/` no deploy.

Ao abrir o painel, `Painel::initCrmTables()` garante as tabelas e colunas recentes do Command Center. A conexao trabalha com `utf8mb4_unicode_ci`, evitando conflitos de texto entre servidores diferentes.

Antes de fazer alteracoes estruturais em producao:

1. Gere um backup do banco.
2. Publique os arquivos PHP e a migration correspondente.
3. Acesse o painel uma vez para executar a verificacao de estrutura.
4. Valide clientes, manutencoes e pagamentos.

## Publicacao

1. Configure o document root para a pasta do projeto.
2. Informe as variaveis `TECHCODE_*` no painel da hospedagem.
3. Importe `database/schema.sql` apenas em uma base nova.
4. Garanta permissao de escrita em `painel/uploads/` para contratos e arquivos enviados pelo painel.
5. Nunca publique `.env`, backups, logs ou uploads de clientes pelo repositório.

## Qualidade antes do commit

```bash
php -l app/Core/Database.php
php -l app/Support/Painel.php
php -l app/Views/panel/pages/manutencoes.php
git status
git add .
git diff --cached --stat
```

O `.gitignore` ja protege arquivos locais, temporarios, backups, resultados de teste e uploads operacionais. Revise o `git diff --cached` antes do commit para garantir que nenhum dado de cliente entrou por engano.

## Licenca

Projeto proprietario da Tech-Code. Todos os direitos reservados.
