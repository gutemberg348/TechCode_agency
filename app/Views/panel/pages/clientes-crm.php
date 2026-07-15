<?php
Painel::initCrmTables();
$pdo = Mysql::conect();
$hoje = date('Y-m-d');

if(isset($_GET['excluir'])){
    $id = (int)$_GET['excluir'];
    $sql = $pdo->prepare("SELECT `contrato_arquivo` FROM `crm_clientes` WHERE `id` = ?");
    $sql->execute([$id]);
    $clienteContrato = $sql->fetch();

    $sql = $pdo->prepare("DELETE FROM `crm_projetos` WHERE `cliente_id` = ?");
    $sql->execute([$id]);
    $sql = $pdo->prepare("DELETE FROM `crm_hospedagem_vinculos` WHERE `cliente_id` = ?");
    $sql->execute([$id]);
    $sql = $pdo->prepare("UPDATE `crm_hospedagens` SET `cliente_id` = NULL, `projeto_id` = NULL WHERE `cliente_id` = ?");
    $sql->execute([$id]);
    $sql = $pdo->prepare("DELETE FROM `crm_clientes` WHERE `id` = ?");
    $sql->execute([$id]);

    if($clienteContrato && $clienteContrato['contrato_arquivo'] != ''){
        Painel::deleteContrato($clienteContrato['contrato_arquivo']);
    }

    Painel::redirect(INCLUDE_URL_PAINEL.'clientes-crm');
}

if(isset($_GET['renovar'])){
    $id = (int)$_GET['renovar'];
    $sql = $pdo->prepare("SELECT `id` FROM `crm_manutencoes` WHERE `cliente_id`=? AND `recorrencia`='mensal' AND `modelo_cobranca`='paga' ORDER BY (`projeto_id` IS NULL OR `projeto_id`=0) DESC,`id` DESC LIMIT 1");
    $sql->execute([$id]);
    $manutencaoPagamento = $sql->fetch();
    if($manutencaoPagamento){
        Painel::redirect(INCLUDE_URL_PAINEL.'manutencoes?pagamento='.(int)$manutencaoPagamento['id']);
    }
    Painel::redirect(INCLUDE_URL_PAINEL.'clientes-crm');
}

$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
$params = [];
$where = '';

if($busca != ''){
    $where = "WHERE c.nome LIKE ? OR c.empresa LIKE ? OR c.email LIKE ? OR c.plano LIKE ?";
    $params = ['%'.$busca.'%','%'.$busca.'%','%'.$busca.'%','%'.$busca.'%'];
}

$contagemDominios = "0";
try{
    $pdo->query("SELECT 1 FROM `crm_dominios` LIMIT 1");
    $contagemDominios = "(SELECT COUNT(*) FROM `crm_dominios` d WHERE d.cliente_id=c.id)";
}catch(Throwable $e){}

$sql = $pdo->prepare("SELECT c.*,
    (SELECT COUNT(*) FROM `crm_projetos` p WHERE p.cliente_id = c.id) AS total_projetos,
    (SELECT COUNT(*) FROM `crm_manutencoes` ma WHERE ma.cliente_id = c.id AND ma.status != 'concluida') AS manutencoes_abertas,
    mm.id AS manutencao_mensal_id,mm.proxima_cobranca AS data_manutencao,mm.modelo_cobranca AS modelo_cobranca_manutencao,mm.status_cobranca AS status_cobranca_manutencao,mm.ultimo_pagamento,
    (SELECT COUNT(DISTINCT h.id) FROM `crm_hospedagens` h LEFT JOIN `crm_hospedagem_vinculos` v ON v.hospedagem_id=h.id WHERE h.cliente_id=c.id OR v.cliente_id=c.id) AS total_hosts,
    $contagemDominios AS total_dominios
    FROM `crm_clientes` c
    LEFT JOIN `crm_manutencoes` mm ON mm.id=(SELECT mx.id FROM `crm_manutencoes` mx WHERE mx.cliente_id=c.id AND mx.recorrencia='mensal' ORDER BY (mx.modelo_cobranca='paga') DESC,(mx.projeto_id IS NULL OR mx.projeto_id=0) DESC,mx.id DESC LIMIT 1)
    $where ORDER BY c.status != 'ativo',COALESCE(mm.proxima_cobranca,c.vencimento_mensalidade) IS NULL,COALESCE(mm.proxima_cobranca,c.vencimento_mensalidade) ASC,c.id DESC");
$sql->execute($params);
$clientes = $sql->fetchAll();
?>

<div class="page-shell">
    <div class="page-head">
        <div>
            <span>Base da agencia</span>
            <h2>Clientes CRM</h2>
            <p>Acompanhe manutencao mensal, contrato assinado, status e volume de projetos por cliente.</p>
        </div>
        <a class="btn-primary" href="<?php echo INCLUDE_URL_PAINEL?>cadastrar-cliente"><i class="fas fa-user-plus"></i> Novo cliente</a>
    </div>

    <div class="toolbar-line">
        <form method="get" class="search-form">
            <input type="text" name="busca" placeholder="Buscar cliente, marca ou email" value="<?php echo Painel::esc($busca);?>">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <div class="client-grid">
        <?php if(count($clientes) == 0){ ?><div class="empty-panel"><i class="fas fa-users"></i><h3>Nenhum cliente cadastrado</h3><p>Cadastre o primeiro cliente para iniciar a operacao.</p></div><?php } ?>
        <?php foreach($clientes as $cliente){
            $dataManutencao = $cliente['data_manutencao'] ? $cliente['data_manutencao'] : $cliente['vencimento_mensalidade'];
            $dias = Painel::diasRestantes($dataManutencao);
            $classeVencimento = 'neutral';
            $textoVencimento = 'Sem recorrencia';
            $modeloPagamento = $cliente['modelo_pagamento'] != '' ? $cliente['modelo_pagamento'] : 'mensalidade';
            if($modeloPagamento == 'mensalidade' && $dias !== null){
                $classeVencimento = $dias < 0 ? 'danger' : ($dias <= 5 ? 'warning' : 'success');
                $textoVencimento = $dias < 0 ? abs($dias).' dias atras' : ($dias == 0 ? 'vence hoje' : $dias.' dias');
            }
        ?>
        <article class="client-card">
            <div class="client-card-head">
                <span class="client-avatar"><?php echo strtoupper(substr($cliente['nome'],0,1));?></span>
                <div><h3><?php echo Painel::esc($cliente['nome']);?></h3><p><?php echo Painel::esc($cliente['empresa'] ? $cliente['empresa'] : $cliente['email']);?></p></div>
                <details class="action-menu">
                    <summary aria-label="Mais acoes"><i class="fas fa-ellipsis-h"></i></summary>
                    <div>
                        <a href="<?php echo INCLUDE_URL_PAINEL?>editar-cliente-crm?id=<?php echo (int)$cliente['id'];?>"><i class="fas fa-pen"></i> Editar</a>
                        <a href="<?php echo INCLUDE_URL_PAINEL?>contrato-cliente?id=<?php echo (int)$cliente['id'];?>"><i class="fas fa-file-signature"></i> Contrato</a>
                        <?php if((int)$cliente['manutencao_mensal_id'] > 0 && $cliente['modelo_cobranca_manutencao'] == 'paga'){ ?><a href="<?php echo INCLUDE_URL_PAINEL?>manutencoes?pagamento=<?php echo (int)$cliente['manutencao_mensal_id'];?>"><i class="fas fa-money-check-alt"></i> Registrar pagamento</a><?php } ?>
                        <a class="danger-link" onclick="return confirm('Excluir este cliente e os projetos vinculados?')" href="<?php echo INCLUDE_URL_PAINEL?>clientes-crm?excluir=<?php echo (int)$cliente['id'];?>"><i class="fas fa-trash"></i> Excluir</a>
                    </div>
                </details>
            </div>
            <div class="client-contact"><span><i class="fas fa-phone"></i> <?php echo Painel::esc($cliente['telefone'] ? $cliente['telefone'] : 'Sem telefone');?></span><span class="status-badge neutral"><?php echo Painel::esc($cliente['status']);?></span></div>
            <div class="client-card-metrics">
                <span><strong><?php echo (int)$cliente['total_projetos'];?></strong><small>Projetos</small></span>
                <span><strong><?php echo (int)$cliente['manutencoes_abertas'];?></strong><small>Manutencoes</small></span>
                <span><strong><?php echo (int)$cliente['total_hosts'] + (int)$cliente['total_dominios'];?></strong><small>Infra</small></span>
            </div>
            <div class="client-plan-row">
                <div><small><?php echo Painel::esc($cliente['plano'] ? $cliente['plano'] : 'Sem plano');?></small><strong><?php echo $modeloPagamento == 'mensalidade' ? Painel::convertMoneyBr($cliente['valor_mensalidade']) : 'Projeto avulso';?></strong><?php if($modeloPagamento == 'mensalidade' && $dataManutencao){ ?><small class="maintenance-date">Manutencao: <?php echo Painel::dataBr($dataManutencao);?></small><?php } ?></div>
                <span class="status-badge <?php echo $classeVencimento;?>"><?php echo $textoVencimento;?></span>
            </div>
            <footer>
                <a class="client-open" href="<?php echo INCLUDE_URL_PAINEL?>cliente?id=<?php echo (int)$cliente['id'];?>">Abrir cliente <i class="fas fa-arrow-right"></i></a>
                <?php if($modeloPagamento == 'mensalidade' && (int)$cliente['manutencao_mensal_id'] > 0){ ?><a class="client-task-link" href="<?php echo INCLUDE_URL_PAINEL?>tarefas-manutencao?id=<?php echo (int)$cliente['manutencao_mensal_id'];?>"><i class="fas fa-check-square"></i> Tarefas</a><?php } ?>
            </footer>
        </article>
        <?php } ?>
    </div>
</div>
