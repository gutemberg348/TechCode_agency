<?php
Painel::initCrmTables();
$pdo = Mysql::conect();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = $pdo->prepare("SELECT * FROM `crm_clientes` WHERE `id` = ?");
$sql->execute([$id]);
$cliente = $sql->fetch();
if(!$cliente){
    Painel::redirect(INCLUDE_URL_PAINEL.'clientes-crm');
}

$sql = $pdo->prepare("SELECT * FROM `crm_projetos` WHERE `cliente_id` = ? ORDER BY status IN ('entregue','cancelado'),prazo_entrega IS NULL,prazo_entrega,id DESC");
$sql->execute([$id]);
$projetos = $sql->fetchAll();

$sql = $pdo->prepare("SELECT m.*,(SELECT COUNT(*) FROM `crm_manutencao_tarefas` t WHERE t.manutencao_id=m.id) total_tarefas,(SELECT COUNT(*) FROM `crm_manutencao_tarefas` t WHERE t.manutencao_id=m.id AND t.status='concluida') tarefas_feitas FROM `crm_manutencoes` m WHERE m.cliente_id = ? ORDER BY m.status='concluida',m.recorrencia='avulsa',m.id DESC");
$sql->execute([$id]);
$manutencoes = $sql->fetchAll();

$sql = $pdo->prepare("SELECT DISTINCT h.* FROM `crm_hospedagens` h LEFT JOIN `crm_hospedagem_vinculos` v ON v.hospedagem_id=h.id WHERE h.cliente_id=? OR v.cliente_id=? ORDER BY h.status='inativo',h.id DESC");
$sql->execute([$id,$id]);
$hospedagens = $sql->fetchAll();

$dominios = [];
try{
    $sql = $pdo->prepare("SELECT * FROM `crm_dominios` WHERE `cliente_id` = ? ORDER BY status='inativo',vencimento IS NULL,vencimento");
    $sql->execute([$id]);
    $dominios = $sql->fetchAll();
}catch(Throwable $e){}

$manutencoesAbertas = count(array_filter($manutencoes,function($item){return $item['status'] != 'concluida';}));
$projetosAtivos = count(array_filter($projetos,function($item){return !in_array($item['status'],['entregue','cancelado'],true);}));
$manutencaoMensalCliente = null;
foreach($manutencoes as $itemManutencao){
    if($itemManutencao['recorrencia'] == 'mensal'){
        $manutencaoMensalCliente = $itemManutencao;
        if($itemManutencao['modelo_cobranca'] == 'paga'){
            break;
        }
    }
}
$dataMensalCliente = $manutencaoMensalCliente && $manutencaoMensalCliente['proxima_cobranca'] ? $manutencaoMensalCliente['proxima_cobranca'] : $cliente['vencimento_mensalidade'];
$valorMensalCliente = $manutencaoMensalCliente && $manutencaoMensalCliente['modelo_cobranca'] == 'paga' ? $manutencaoMensalCliente['valor'] : $cliente['valor_mensalidade'];
?>

<div class="page-shell client-hub">
    <div class="page-head">
        <div>
            <span>Ficha do cliente</span>
            <h2><?php echo Painel::esc($cliente['nome']);?></h2>
            <p><?php echo Painel::esc($cliente['empresa'] ? $cliente['empresa'] : 'Cliente sem empresa informada');?></p>
        </div>
        <div class="page-head-actions">
            <a class="btn-secondary" href="<?php echo INCLUDE_URL_PAINEL?>clientes-crm"><i class="fas fa-arrow-left"></i> Clientes</a>
            <a class="btn-primary" href="<?php echo INCLUDE_URL_PAINEL?>editar-cliente-crm?id=<?php echo $id;?>"><i class="fas fa-pen"></i> Editar ficha</a>
        </div>
    </div>

    <section class="client-overview-card">
        <div class="client-identity">
            <span class="client-avatar-large"><?php echo strtoupper(substr($cliente['nome'],0,1));?></span>
            <div><h3><?php echo Painel::esc($cliente['nome']);?></h3><p><?php echo Painel::esc($cliente['telefone']);?> · <?php echo Painel::esc($cliente['email']);?></p><span class="status-badge success"><?php echo Painel::esc($cliente['status']);?></span></div>
        </div>
        <div class="client-overview-metrics">
            <span><small>Projetos ativos</small><strong><?php echo $projetosAtivos;?></strong></span>
            <span><small>Manutencoes abertas</small><strong><?php echo $manutencoesAbertas;?></strong></span>
            <span><small>Hospedagens</small><strong><?php echo count($hospedagens);?></strong></span>
            <span><small>Dominios</small><strong><?php echo count($dominios);?></strong></span>
        </div>
        <div class="client-billing">
            <span><?php echo $cliente['modelo_pagamento'] == 'mensalidade' ? 'Manutencao mensal' : 'Projeto avulso';?></span>
            <strong><?php echo $cliente['modelo_pagamento'] == 'mensalidade' ? Painel::convertMoneyBr($valorMensalCliente) : 'Sem recorrencia';?></strong>
            <small><?php echo $cliente['modelo_pagamento'] == 'mensalidade' ? 'Proxima data: '.Painel::dataBr($dataMensalCliente) : 'Cobranca por projeto';?></small>
        </div>
    </section>

    <div class="hub-actions">
        <a href="<?php echo INCLUDE_URL_PAINEL?>cadastrar-projeto?cliente=<?php echo $id;?>"><i class="fas fa-plus"></i><span><strong>Novo projeto</strong><small>Vinculado ao cliente</small></span></a>
        <a href="<?php echo INCLUDE_URL_PAINEL?>cadastrar-manutencao?cliente=<?php echo $id;?>"><i class="fas fa-tools"></i><span><strong>Nova manutencao</strong><small>Mensal ou avulsa</small></span></a>
        <a href="<?php echo INCLUDE_URL_PAINEL?>cadastrar-hospedagem?cliente=<?php echo $id;?>"><i class="fas fa-server"></i><span><strong>Hospedagem</strong><small>VPS ou host</small></span></a>
        <a href="<?php echo INCLUDE_URL_PAINEL?>dominios"><i class="fas fa-globe"></i><span><strong>Dominio</strong><small>Datas e renovacao</small></span></a>
    </div>

    <div class="client-hub-grid">
        <section class="hub-panel">
            <div class="hub-panel-head"><div><span>Entrega</span><h3>Projetos</h3></div><strong><?php echo count($projetos);?></strong></div>
            <div class="hub-list">
                <?php if(!$projetos){ ?><div class="hub-empty">Nenhum projeto vinculado.</div><?php } ?>
                <?php foreach($projetos as $projeto){ ?><a href="<?php echo INCLUDE_URL_PAINEL?>editar-projeto?id=<?php echo (int)$projeto['id'];?>"><span class="hub-list-icon"><i class="fas fa-layer-group"></i></span><span><strong><?php echo Painel::esc($projeto['nome']);?></strong><small><?php echo Painel::esc($projeto['etapa_pipeline']);?> · prazo <?php echo Painel::dataBr($projeto['prazo_entrega']);?></small></span><i class="fas fa-chevron-right"></i></a><?php } ?>
            </div>
        </section>

        <section class="hub-panel">
            <div class="hub-panel-head"><div><span>Suporte</span><h3>Manutencoes</h3></div><strong><?php echo count($manutencoes);?></strong></div>
            <div class="hub-list">
                <?php if(!$manutencoes){ ?><div class="hub-empty">Nenhuma manutencao vinculada.</div><?php } ?>
                <?php foreach($manutencoes as $manutencao){ ?><a href="<?php echo INCLUDE_URL_PAINEL?>tarefas-manutencao?id=<?php echo (int)$manutencao['id'];?>"><span class="hub-list-icon maintenance"><i class="fas fa-tools"></i></span><span><strong><?php echo Painel::esc($manutencao['titulo']);?></strong><small><?php echo Painel::esc($manutencao['recorrencia']);?> · <?php echo (int)$manutencao['tarefas_feitas'];?>/<?php echo (int)$manutencao['total_tarefas'];?> tarefas</small></span><i class="fas fa-chevron-right"></i></a><?php } ?>
            </div>
        </section>

        <section class="hub-panel">
            <div class="hub-panel-head"><div><span>Infraestrutura</span><h3>Hospedagens</h3></div><strong><?php echo count($hospedagens);?></strong></div>
            <div class="hub-list">
                <?php if(!$hospedagens){ ?><div class="hub-empty">Nenhuma hospedagem vinculada.</div><?php } ?>
                <?php foreach($hospedagens as $host){ ?><a href="<?php echo INCLUDE_URL_PAINEL?>hospedagens"><span class="hub-list-icon host"><i class="fas fa-server"></i></span><span><strong><?php echo Painel::esc($host['nome']);?></strong><small><?php echo Painel::esc($host['provedor']);?> · vence <?php echo Painel::dataBr($host['vencimento_hospedagem']);?></small></span><i class="fas fa-chevron-right"></i></a><?php } ?>
            </div>
        </section>

        <section class="hub-panel">
            <div class="hub-panel-head"><div><span>Renovacao</span><h3>Dominios</h3></div><strong><?php echo count($dominios);?></strong></div>
            <div class="hub-list">
                <?php if(!$dominios){ ?><div class="hub-empty">Nenhum dominio vinculado.</div><?php } ?>
                <?php foreach($dominios as $dominio){ ?><a href="<?php echo INCLUDE_URL_PAINEL?>dominios?editar=<?php echo (int)$dominio['id'];?>"><span class="hub-list-icon domain"><i class="fas fa-globe"></i></span><span><strong><?php echo Painel::esc($dominio['dominio']);?></strong><small><?php echo Painel::esc($dominio['registrador']);?> · vence <?php echo Painel::dataBr($dominio['vencimento']);?></small></span><i class="fas fa-chevron-right"></i></a><?php } ?>
            </div>
        </section>
    </div>
</div>
