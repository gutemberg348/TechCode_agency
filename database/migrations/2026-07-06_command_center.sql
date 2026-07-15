-- Tech-Code Command Center
-- Garante a tabela de dominios e as colunas do fluxo Kanban.
-- Execute somente apos realizar backup do banco techcode.

USE `techcode`;

SET @OLD_FOREIGN_KEY_CHECKS = @@FOREIGN_KEY_CHECKS;
SET FOREIGN_KEY_CHECKS = 0;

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
    KEY `vencimento` (`vencimento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `crm_projetos`
    ADD COLUMN IF NOT EXISTS `etapa_pipeline` varchar(30) DEFAULT 'analise' AFTER `status`,
    ADD COLUMN IF NOT EXISTS `ordem_pipeline` int(11) DEFAULT 0 AFTER `etapa_pipeline`,
    ADD COLUMN IF NOT EXISTS `finalizado_em` datetime DEFAULT NULL AFTER `ordem_pipeline`;

ALTER TABLE `crm_manutencoes`
    ADD COLUMN IF NOT EXISTS `etapa_pipeline` varchar(30) DEFAULT 'analise' AFTER `status`,
    ADD COLUMN IF NOT EXISTS `ordem_pipeline` int(11) DEFAULT 0 AFTER `etapa_pipeline`,
    ADD COLUMN IF NOT EXISTS `ultimo_pagamento` date DEFAULT NULL AFTER `status_cobranca`;

UPDATE `crm_projetos`
SET `etapa_pipeline` = 'finalizado'
WHERE `status` IN ('entregue','cancelado') AND `etapa_pipeline` = 'analise';

UPDATE `crm_projetos`
SET `finalizado_em` = COALESCE(`criado_em`,NOW())
WHERE `etapa_pipeline` = 'finalizado' AND `finalizado_em` IS NULL;

UPDATE `crm_manutencoes`
SET `etapa_pipeline` = 'finalizado'
WHERE `status` = 'concluida' AND `etapa_pipeline` = 'analise';

UPDATE `crm_manutencoes`
SET `etapa_pipeline` = 'construcao'
WHERE `status` = 'andamento' AND `etapa_pipeline` = 'analise';

INSERT INTO `crm_dominios`
    (`cliente_id`,`projeto_id`,`dominio`,`registrador`,`vencimento`,`status`,`observacoes`)
SELECT
    h.`cliente_id`,h.`projeto_id`,LOWER(TRIM(h.`dominio`)),h.`provedor`,h.`vencimento_dominio`,h.`status`,
    'Importado automaticamente da hospedagem'
FROM `crm_hospedagens` h
WHERE h.`dominio` IS NOT NULL
  AND TRIM(h.`dominio`) <> ''
  AND NOT EXISTS (
      SELECT 1 FROM `crm_dominios` d
      WHERE LOWER(d.`dominio`) = LOWER(TRIM(h.`dominio`))
  );

SET FOREIGN_KEY_CHECKS = @OLD_FOREIGN_KEY_CHECKS;
