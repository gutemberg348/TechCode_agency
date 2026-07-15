<?php
Painel::initCrmTables();
$pdo = Mysql::conect();

if(isset($_GET['excluir'])){
    $id = (int)$_GET['excluir'];
    $sql = $pdo->prepare("DELETE FROM `crm_hospedagem_vinculos` WHERE `hospedagem_id` = ?");
    $sql->execute([$id]);
    $sql = $pdo->prepare("DELETE FROM `crm_hospedagens` WHERE `id` = ?");
    $sql->execute([$id]);
    Painel::redirect(INCLUDE_URL_PAINEL.'hospedagens');
}

$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
$params = [];
$where = '';

if($busca != ''){
    $where = "WHERE h.nome LIKE ? OR h.tipo_hospedagem LIKE ? OR h.tipo_uso LIKE ? OR h.provedor LIKE ? OR h.dominio LIKE ? OR EXISTS (
        SELECT 1
        FROM `crm_hospedagem_vinculos` v
        LEFT JOIN `crm_clientes` vc ON vc.id = v.cliente_id
        LEFT JOIN `crm_projetos` vp ON vp.id = v.projeto_id
        WHERE v.hospedagem_id = h.id
        AND (vc.nome LIKE ? OR vc.empresa LIKE ? OR vp.nome LIKE ?)
    )";
    $params = ['%'.$busca.'%','%'.$busca.'%','%'.$busca.'%','%'.$busca.'%','%'.$busca.'%','%'.$busca.'%','%'.$busca.'%','%'.$busca.'%'];
}

$sql = $pdo->prepare("SELECT h.*,
    c.nome AS cliente_nome,
    c.empresa AS cliente_empresa,
    p.nome AS projeto_nome,
    (SELECT COUNT(DISTINCT v.cliente_id) FROM `crm_hospedagem_vinculos` v WHERE v.hospedagem_id = h.id) AS total_clientes,
    (SELECT GROUP_CONCAT(
        CONCAT(
            IFNULL(vc.nome,'Cliente removido'),
            IF(IFNULL(vc.empresa,'') != '',CONCAT(' - ',vc.empresa),''),
            IF(IFNULL(vp.nome,'') != '',CONCAT(' / ',vp.nome),'')
        )
        ORDER BY vc.nome ASC SEPARATOR '||'
    )
    FROM `crm_hospedagem_vinculos` v
    LEFT JOIN `crm_clientes` vc ON vc.id = v.cliente_id
    LEFT JOIN `crm_projetos` vp ON vp.id = v.projeto_id
    WHERE v.hospedagem_id = h.id) AS vinculos_resumo
    FROM `crm_hospedagens` h
    LEFT JOIN `crm_clientes` c ON c.id = h.cliente_id
    LEFT JOIN `crm_projetos` p ON p.id = h.projeto_id
    $where
    ORDER BY h.status = 'inativo', h.vencimento_hospedagem IS NULL, h.vencimento_hospedagem ASC, h.id DESC");
$sql->execute($params);
$hospedagens = $sql->fetchAll();
?>

<div class="page-shell">
    <div class="page-head">
        <div>
            <span>Inventario tecnico</span>
            <h2>Hospedagens e links</h2>
            <p>Veja VPS, hosts compartilhados, ambientes individuais, clientes vinculados e vencimentos.</p>
        </div>
        <a class="btn-primary" href="<?php echo INCLUDE_URL_PAINEL?>cadastrar-hospedagem"><i class="fas fa-plus"></i> Nova hospedagem</a>
    </div>

    <div class="toolbar-line">
        <form method="get" class="search-form">
            <input type="text" name="busca" placeholder="Buscar dominio, provedor, cliente ou projeto" value="<?php echo Painel::esc($busca);?>">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <div class="box-content crm-card">
        <div class="section-title">
            <div>
                <span><?php echo count($hospedagens);?> registros</span>
                <h2>Tabela de hospedagens</h2>
            </div>
        </div>

        <div class="wraper-table">
            <table class="crm-table">
                <tr>
                    <td>Ambiente</td>
                    <td>Clientes/projetos</td>
                    <td>Hospedagem</td>
                    <td>Dominio</td>
                    <td>Links</td>
                    <td>Vencimentos</td>
                    <td>Status</td>
                    <td>Acoes</td>
                </tr>
                <?php if(count($hospedagens) == 0){ ?>
                <tr><td colspan="8" class="empty-state">Nenhuma hospedagem cadastrada ainda.</td></tr>
                <?php } ?>
                <?php foreach($hospedagens as $hospedagem){
                    $diasHost = Painel::diasRestantes($hospedagem['vencimento_hospedagem']);
                    $classeHost = 'neutral';
                    $textoHost = '-';
                    $totalClientes = (int)$hospedagem['total_clientes'];
                    $tipoUso = $hospedagem['tipo_uso'] != '' ? $hospedagem['tipo_uso'] : ($totalClientes > 1 ? 'compartilhada' : 'individual');

                    if($diasHost !== null){
                        $classeHost = $diasHost < 0 ? 'danger' : ($diasHost <= 10 ? 'warning' : 'success');
                        $textoHost = $diasHost < 0 ? abs($diasHost).' dias atras' : ($diasHost == 0 ? 'vence hoje' : $diasHost.' dias');
                    }

                    $vinculos = $hospedagem['vinculos_resumo'] != '' ? explode('||',$hospedagem['vinculos_resumo']) : [];
                ?>
                <tr>
                    <td>
                        <strong><?php echo Painel::esc($hospedagem['nome']);?></strong>
                        <small><?php echo Painel::esc($hospedagem['ambiente']);?></small>
                    </td>
                    <td>
                        <?php if(count($vinculos) > 0){ ?>
                            <div class="host-client-chips">
                                <?php foreach($vinculos as $vinculo){ ?>
                                    <span><?php echo Painel::esc($vinculo);?></span>
                                <?php } ?>
                            </div>
                        <?php }else{ ?>
                            <?php echo Painel::esc($hospedagem['cliente_nome'] ? $hospedagem['cliente_nome'] : 'Sem cliente');?>
                            <small><?php echo Painel::esc($hospedagem['projeto_nome'] ? $hospedagem['projeto_nome'] : $hospedagem['cliente_empresa']);?></small>
                        <?php } ?>
                    </td>
                    <td>
                        <span class="status-badge neutral"><?php echo Painel::esc($hospedagem['tipo_hospedagem']);?></span>
                        <span class="status-badge <?php echo $tipoUso == 'compartilhada' ? 'warning' : 'success';?>"><?php echo Painel::esc($tipoUso);?> <?php echo $totalClientes > 0 ? '('.$totalClientes.')' : '';?></span>
                        <small><?php echo Painel::esc($hospedagem['provedor']);?> <?php echo $hospedagem['servidor_ip'] != '' ? '- '.Painel::esc($hospedagem['servidor_ip']) : '';?></small>
                        <?php if((float)$hospedagem['valor_mensal'] > 0){ ?>
                            <small>Mensal: <?php echo Painel::convertMoneyBr($hospedagem['valor_mensal']);?></small>
                        <?php } ?>
                    </td>
                    <td>
                        <?php echo Painel::esc($hospedagem['dominio']);?>
                        <small><?php echo Painel::esc($hospedagem['observacoes']);?></small>
                    </td>
                    <td>
                        <div class="link-stack">
                            <?php if($hospedagem['url_site'] != ''){ ?><a href="<?php echo Painel::esc($hospedagem['url_site']);?>" target="_blank">Site</a><?php } ?>
                            <?php if($hospedagem['url_admin'] != ''){ ?><a href="<?php echo Painel::esc($hospedagem['url_admin']);?>" target="_blank">Admin</a><?php } ?>
                            <?php if($hospedagem['url_repositorio'] != ''){ ?><a href="<?php echo Painel::esc($hospedagem['url_repositorio']);?>" target="_blank">Repo</a><?php } ?>
                            <?php if($hospedagem['url_painel_host'] != ''){ ?><a href="<?php echo Painel::esc($hospedagem['url_painel_host']);?>" target="_blank">Host</a><?php } ?>
                            <?php if($hospedagem['url_site'] == '' && $hospedagem['url_admin'] == '' && $hospedagem['url_repositorio'] == '' && $hospedagem['url_painel_host'] == ''){ ?><span class="status-badge neutral">sem links</span><?php } ?>
                        </div>
                    </td>
                    <td>
                        <small>Dominio: <?php echo Painel::dataBr($hospedagem['vencimento_dominio']);?></small>
                        <small>Host: <?php echo Painel::dataBr($hospedagem['vencimento_hospedagem']);?></small>
                        <span class="status-badge <?php echo $classeHost;?>"><?php echo $textoHost;?></span>
                    </td>
                    <td><span class="status-badge neutral"><?php echo Painel::esc($hospedagem['status']);?></span></td>
                    <td class="actions-cell">
                        <a class="btn-listar edit" href="<?php echo INCLUDE_URL_PAINEL?>cadastrar-hospedagem?hospedagem=<?php echo (int)$hospedagem['id'];?>">Adicionar cliente</a>
                        <?php if($hospedagem['cliente_id']){ ?>
                            <a class="btn-listar contrato" href="<?php echo INCLUDE_URL_PAINEL?>cadastrar-manutencao?cliente=<?php echo (int)$hospedagem['cliente_id'];?>&projeto=<?php echo (int)$hospedagem['projeto_id'];?>">Manutencao</a>
                        <?php } ?>
                        <a class="btn-listar excluir" href="<?php echo INCLUDE_URL_PAINEL?>hospedagens?excluir=<?php echo (int)$hospedagem['id'];?>">Excluir</a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>
