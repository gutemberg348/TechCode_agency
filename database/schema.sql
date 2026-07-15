-- Tech-Code - schema completo do site e painel
-- Banco padrao usado em config.php: techcode
-- Importacao sugerida no XAMPP/MariaDB:
-- mysql -u root techcode < database/schema.sql

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "-03:00";
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `techcode`
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE `techcode`;

SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` varchar(255) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `nome` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_users_user` (`user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `telefone` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `telefone` varchar(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pixel` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pixel` text DEFAULT NULL,
  `atualizado_em` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `visitas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ip` varchar(322) NOT NULL,
  `data` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_visitas_data` (`data`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `painel_online` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `token` varchar(255) NOT NULL,
  `ultima_acao` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_painel_online_token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `painel_visitas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `token` varchar(322) NOT NULL,
  `data` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_painel_visitas_data` (`data`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `painel_pix` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `valor` varchar(80) NOT NULL DEFAULT '',
  `data` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_painel_pix_data` (`data`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `clientes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL DEFAULT '',
  `email` varchar(255) DEFAULT '',
  `telefone` varchar(255) DEFAULT '',
  `desc` text DEFAULT NULL,
  `nascimento` varchar(40) DEFAULT '',
  `cpf` varchar(40) DEFAULT '',
  `mae` varchar(255) DEFAULT '',
  `pai` varchar(255) DEFAULT '',
  `rg` varchar(60) DEFAULT '',
  `observacao` text DEFAULT NULL,
  `instituicao` varchar(255) DEFAULT '',
  `inep` varchar(80) DEFAULT '',
  `endereco` varchar(255) DEFAULT '',
  `bairro` varchar(160) DEFAULT '',
  `municipio` varchar(160) DEFAULT '',
  `cep` varchar(40) DEFAULT '',
  `estado` varchar(80) DEFAULT '',
  `modalidade` varchar(160) DEFAULT '',
  `curso` varchar(160) DEFAULT '',
  `conclusao` varchar(80) DEFAULT '',
  `publicacao` varchar(80) DEFAULT '',
  `protocolo` varchar(120) DEFAULT '',
  `info` varchar(255) DEFAULT '',
  `code` varchar(255) DEFAULT '',
  `digi_virtual` varchar(255) DEFAULT '',
  `date_virtual` varchar(80) DEFAULT '',
  `code_virtual` varchar(255) DEFAULT '',
  `pagina` varchar(255) DEFAULT '',
  `comando` varchar(80) DEFAULT '',
  `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_clientes_email` (`email`),
  KEY `idx_clientes_telefone` (`telefone`),
  KEY `idx_clientes_criado_em` (`criado_em`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `crm_clientes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(160) NOT NULL,
  `empresa` varchar(160) DEFAULT '',
  `email` varchar(160) DEFAULT '',
  `telefone` varchar(40) DEFAULT '',
  `plano` varchar(80) DEFAULT '',
  `modelo_pagamento` varchar(30) DEFAULT 'mensalidade',
  `valor_mensalidade` decimal(10,2) DEFAULT 0.00,
  `vencimento_mensalidade` date DEFAULT NULL,
  `contrato_arquivo` varchar(255) DEFAULT '',
  `status` varchar(30) DEFAULT 'ativo',
  `observacoes` text DEFAULT NULL,
  `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_crm_clientes_status` (`status`),
  KEY `idx_crm_clientes_vencimento` (`vencimento_mensalidade`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `crm_projetos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) DEFAULT NULL,
  `nome` varchar(160) NOT NULL,
  `descricao` text DEFAULT NULL,
  `status` varchar(30) DEFAULT 'planejamento',
  `etapa_pipeline` varchar(30) DEFAULT 'analise',
  `ordem_pipeline` int(11) DEFAULT 0,
  `finalizado_em` datetime DEFAULT NULL,
  `data_inicio` date DEFAULT NULL,
  `prazo_entrega` date DEFAULT NULL,
  `valor` decimal(10,2) DEFAULT 0.00,
  `url_projeto` varchar(255) DEFAULT '',
  `url_admin` varchar(255) DEFAULT '',
  `url_repositorio` varchar(255) DEFAULT '',
  `url_design` varchar(255) DEFAULT '',
  `hospedagem_resumo` varchar(255) DEFAULT '',
  `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `cliente_id` (`cliente_id`),
  KEY `prazo_entrega` (`prazo_entrega`),
  KEY `idx_crm_projetos_pipeline` (`etapa_pipeline`,`ordem_pipeline`),
  KEY `idx_crm_projetos_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `crm_manutencoes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) DEFAULT NULL,
  `projeto_id` int(11) DEFAULT NULL,
  `titulo` varchar(180) NOT NULL,
  `tipo_servico` varchar(60) DEFAULT '',
  `descricao` text DEFAULT NULL,
  `modelo_cobranca` varchar(30) DEFAULT 'incluso',
  `recorrencia` varchar(30) DEFAULT 'avulsa',
  `proxima_cobranca` date DEFAULT NULL,
  `status_cobranca` varchar(30) DEFAULT 'isenta',
  `ultimo_pagamento` date DEFAULT NULL,
  `prioridade` varchar(30) DEFAULT 'normal',
  `status` varchar(30) DEFAULT 'aberta',
  `etapa_pipeline` varchar(30) DEFAULT 'analise',
  `ordem_pipeline` int(11) DEFAULT 0,
  `prazo_entrega` date DEFAULT NULL,
  `valor` decimal(10,2) DEFAULT 0.00,
  `contrato_arquivo` varchar(255) DEFAULT '',
  `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `cliente_id` (`cliente_id`),
  KEY `projeto_id` (`projeto_id`),
  KEY `prazo_entrega` (`prazo_entrega`),
  KEY `idx_crm_manutencoes_pipeline` (`etapa_pipeline`,`ordem_pipeline`),
  KEY `idx_crm_manutencoes_cobranca` (`recorrencia`,`proxima_cobranca`,`status_cobranca`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `crm_manutencao_tarefas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `manutencao_id` int(11) NOT NULL,
  `titulo` varchar(180) NOT NULL,
  `descricao` text DEFAULT NULL,
  `status` varchar(30) DEFAULT 'pendente',
  `prioridade` varchar(30) DEFAULT 'normal',
  `prazo_entrega` date DEFAULT NULL,
  `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `manutencao_id` (`manutencao_id`),
  KEY `prazo_entrega` (`prazo_entrega`),
  KEY `idx_crm_manutencao_tarefas_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `crm_hospedagens` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) DEFAULT NULL,
  `projeto_id` int(11) DEFAULT NULL,
  `nome` varchar(180) NOT NULL,
  `tipo_hospedagem` varchar(60) DEFAULT '',
  `tipo_uso` varchar(30) DEFAULT 'individual',
  `provedor` varchar(120) DEFAULT '',
  `ambiente` varchar(40) DEFAULT 'producao',
  `dominio` varchar(160) DEFAULT '',
  `url_site` varchar(255) DEFAULT '',
  `url_admin` varchar(255) DEFAULT '',
  `url_repositorio` varchar(255) DEFAULT '',
  `url_painel_host` varchar(255) DEFAULT '',
  `servidor_ip` varchar(80) DEFAULT '',
  `valor_mensal` decimal(10,2) DEFAULT 0.00,
  `status` varchar(30) DEFAULT 'ativo',
  `vencimento_dominio` date DEFAULT NULL,
  `vencimento_hospedagem` date DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `cliente_id` (`cliente_id`),
  KEY `projeto_id` (`projeto_id`),
  KEY `vencimento_dominio` (`vencimento_dominio`),
  KEY `vencimento_hospedagem` (`vencimento_hospedagem`),
  KEY `idx_crm_hospedagens_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `crm_hospedagem_vinculos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `hospedagem_id` int(11) NOT NULL,
  `cliente_id` int(11) NOT NULL,
  `projeto_id` int(11) NOT NULL DEFAULT 0,
  `observacoes` varchar(255) DEFAULT '',
  `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unico_vinculo` (`hospedagem_id`,`cliente_id`,`projeto_id`),
  KEY `hospedagem_id` (`hospedagem_id`),
  KEY `cliente_id` (`cliente_id`),
  KEY `projeto_id` (`projeto_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `crm_dominios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) DEFAULT NULL,
  `projeto_id` int(11) DEFAULT NULL,
  `dominio` varchar(190) NOT NULL,
  `registrador` varchar(120) DEFAULT '',
  `dns_provedor` varchar(120) DEFAULT '',
  `data_registro` date DEFAULT NULL,
  `vencimento` date DEFAULT NULL,
  `valor_renovacao` decimal(10,2) DEFAULT 0.00,
  `renovacao_automatica` tinyint(1) DEFAULT 0,
  `status` varchar(30) DEFAULT 'ativo',
  `observacoes` text DEFAULT NULL,
  `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `cliente_id` (`cliente_id`),
  KEY `projeto_id` (`projeto_id`),
  KEY `vencimento` (`vencimento`),
  KEY `idx_crm_dominios_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `crm_tarefas_dia` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `data_tarefa` date NOT NULL,
  `titulo` varchar(180) NOT NULL,
  `descricao` text DEFAULT NULL,
  `feito` text DEFAULT NULL,
  `status` varchar(30) DEFAULT 'pendente',
  `prioridade` varchar(30) DEFAULT 'normal',
  `ordem` int(11) DEFAULT 0,
  `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `data_tarefa` (`data_tarefa`),
  KEY `status` (`status`),
  KEY `ordem` (`ordem`),
  KEY `idx_crm_tarefas_dia_fluxo` (`data_tarefa`,`status`,`ordem`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `categorias` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(160) NOT NULL,
  `slug` varchar(190) DEFAULT '',
  `order_id` int(11) DEFAULT 0,
  `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_categorias_order` (`order_id`),
  KEY `idx_categorias_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `produto` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `categoria_id` int(11) DEFAULT NULL,
  `nome` varchar(180) NOT NULL,
  `slug` varchar(190) DEFAULT '',
  `descricao` text DEFAULT NULL,
  `preco` decimal(10,2) DEFAULT 0.00,
  `imagem` varchar(255) DEFAULT '',
  `status` varchar(30) DEFAULT 'ativo',
  `order_id` int(11) DEFAULT 0,
  `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_produto_categoria` (`categoria_id`),
  KEY `idx_produto_order` (`order_id`),
  KEY `idx_produto_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tb_admin_site` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(180) NOT NULL DEFAULT '',
  `nome_autor` varchar(180) NOT NULL DEFAULT '',
  `descricao` text DEFAULT NULL,
  `icone1` varchar(80) DEFAULT '',
  `descricao1` text DEFAULT NULL,
  `icone2` varchar(80) DEFAULT '',
  `descricao2` text DEFAULT NULL,
  `icone3` varchar(80) DEFAULT '',
  `descricao3` text DEFAULT NULL,
  `atualizado_em` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `som` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `som` varchar(20) NOT NULL DEFAULT 'nao',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Complementos para bancos antigos que ja tinham a tabela clientes simples.
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `nascimento` varchar(40) DEFAULT '' AFTER `desc`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `cpf` varchar(40) DEFAULT '' AFTER `nascimento`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `mae` varchar(255) DEFAULT '' AFTER `cpf`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `pai` varchar(255) DEFAULT '' AFTER `mae`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `rg` varchar(60) DEFAULT '' AFTER `pai`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `observacao` text DEFAULT NULL AFTER `rg`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `instituicao` varchar(255) DEFAULT '' AFTER `observacao`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `inep` varchar(80) DEFAULT '' AFTER `instituicao`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `endereco` varchar(255) DEFAULT '' AFTER `inep`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `bairro` varchar(160) DEFAULT '' AFTER `endereco`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `municipio` varchar(160) DEFAULT '' AFTER `bairro`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `cep` varchar(40) DEFAULT '' AFTER `municipio`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `estado` varchar(80) DEFAULT '' AFTER `cep`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `modalidade` varchar(160) DEFAULT '' AFTER `estado`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `curso` varchar(160) DEFAULT '' AFTER `modalidade`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `conclusao` varchar(80) DEFAULT '' AFTER `curso`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `publicacao` varchar(80) DEFAULT '' AFTER `conclusao`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `protocolo` varchar(120) DEFAULT '' AFTER `publicacao`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `info` varchar(255) DEFAULT '' AFTER `protocolo`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `code` varchar(255) DEFAULT '' AFTER `info`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `digi_virtual` varchar(255) DEFAULT '' AFTER `code`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `date_virtual` varchar(80) DEFAULT '' AFTER `digi_virtual`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `code_virtual` varchar(255) DEFAULT '' AFTER `date_virtual`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `pagina` varchar(255) DEFAULT '' AFTER `code_virtual`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `comando` varchar(80) DEFAULT '' AFTER `pagina`;
ALTER TABLE `clientes` ADD COLUMN IF NOT EXISTS `criado_em` datetime DEFAULT CURRENT_TIMESTAMP AFTER `comando`;

-- Seeds minimos para o painel abrir em uma instalacao nova.
-- Troque a senha do usuario admin depois do primeiro acesso.
INSERT IGNORE INTO `users` (`id`,`user`,`senha`,`nome`) VALUES
  (1,'admin','admin','Administrador');

INSERT IGNORE INTO `telefone` (`id`,`telefone`) VALUES
  (1,'5583000000000');

INSERT IGNORE INTO `pixel` (`id`,`pixel`) VALUES
  (1,'');

INSERT IGNORE INTO `tb_admin_site`
  (`id`,`titulo`,`nome_autor`,`descricao`,`icone1`,`descricao1`,`icone2`,`descricao2`,`icone3`,`descricao3`)
VALUES
  (1,'Tech-Code','Guto Dev','Site principal da Tech-Code.','fas fa-code','Desenvolvimento web.','fas fa-robot','Automacao e IA.','fas fa-chart-line','Produto e marketing.');

INSERT IGNORE INTO `som` (`id`,`som`) VALUES
  (1,'nao');

SET FOREIGN_KEY_CHECKS = 1;
