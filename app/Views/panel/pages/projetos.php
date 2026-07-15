<?php
Painel::initCrmTables();
$pdo = Mysql::conect();

if(isset($_GET['excluir'])){
    $id = (int)$_GET['excluir'];
    $sql = $pdo->prepare("DELETE FROM `crm_hospedagem_vinculos` WHERE `projeto_id` = ?");
    $sql->execute([$id]);
    $sql = $pdo->prepare("UPDATE `crm_hospedagens` SET `projeto_id` = NULL WHERE `projeto_id` = ?");
    $sql->execute([$id]);
    $sql = $pdo->prepare("DELETE FROM `crm_projetos` WHERE `id` = ?");
    $sql->execute([$id]);
    Painel::redirect(INCLUDE_URL_PAINEL.'projetos');
}

if(isset($_GET['entregar'])){
    $id = (int)$_GET['entregar'];
    $sql = $pdo->prepare("UPDATE `crm_projetos` SET `status` = 'entregue' WHERE `id` = ?");
    $sql->execute([$id]);
    Painel::redirect(INCLUDE_URL_PAINEL.'projetos');
}

if(isset($_GET['pausar'])){
    $id = (int)$_GET['pausar'];
    $sql = $pdo->prepare("UPDATE `crm_projetos` SET `status` = 'pausado' WHERE `id` = ?");
    $sql->execute([$id]);
    Painel::redirect(INCLUDE_URL_PAINEL.'projetos');
}

$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
$params = [];
$where = '';

if($busca != ''){
    $where = "WHERE p.nome LIKE ? OR p.url_projeto LIKE ? OR p.url_repositorio LIKE ? OR p.hospedagem_resumo LIKE ? OR c.nome LIKE ? OR c.empresa LIKE ?";
    $params = ['%'.$busca.'%','%'.$busca.'%','%'.$busca.'%','%'.$busca.'%','%'.$busca.'%','%'.$busca.'%'];
}

$sql = $pdo->prepare("SELECT p.*, c.nome AS cliente_nome, c.empresa AS cliente_empresa FROM `crm_projetos` p LEFT JOIN `crm_clientes` c ON p.cliente_id = c.id $where ORDER BY p.prazo_entrega IS NULL, p.prazo_entrega ASC, p.id DESC");
$sql->execute($params);
$projetos = $sql->fetchAll();
?>

<div class="page-shell">
    <div class="page-head">
        <div>
            <span>Producoes e prazos</span>
            <h2>Projetos</h2>
            <p>Veja quantos dias faltam, quais projetos atrasaram e o que ja foi entregue.</p>
        </div>
        <a class="btn-primary" href="<?php echo INCLUDE_URL_PAINEL?>cadastrar-projeto"><i class="fas fa-plus-circle"></i> Novo projeto</a>
    </div>

    <div class="toolbar-line">
        <form method="get" class="search-form">
            <input type="text" name="busca" placeholder="Buscar projeto ou cliente" value="<?php echo Painel::esc($busca);?>">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <div class="box-content crm-card">
        <div class="section-title">
            <div>
                <span><?php echo count($projetos);?> registros</span>
                <h2>Tabela de projetos</h2>
            </div>
        </div>

        <div class="wraper-table">
            <table class="crm-table">
                <tr>
                    <td>Projeto</td>
                    <td>Cliente</td>
                    <td>Status</td>
                    <td>Inicio</td>
                    <td>Prazo</td>
                    <td>Dias</td>
                    <td>Valor</td>
                    <td>Links</td>
                    <td>Hospedagem</td>
                    <td>Acoes</td>
                </tr>
                <?php if(count($projetos) == 0){ ?>
                <tr><td colspan="10" class="empty-state">Nenhum projeto cadastrado ainda.</td></tr>
                <?php } ?>
                <?php foreach($projetos as $projeto){
                    $dias = Painel::diasRestantes($projeto['prazo_entrega']);
                    $classeDias = 'neutral';
                    $textoDias = '-';

                    if($dias !== null){
                        $classeDias = $dias < 0 ? 'danger' : ($dias <= 5 ? 'warning' : 'success');
                        $textoDias = $dias < 0 ? abs($dias).' dias atras' : ($dias == 0 ? 'vence hoje' : $dias.' dias');
                    }

                    if($projeto['status'] == 'entregue'){
                        $classeDias = 'success';
                        $textoDias = 'entregue';
                    }
                ?>
                <tr>
                    <td>
                        <strong><?php echo Painel::esc($projeto['nome']);?></strong>
                        <small><?php echo Painel::esc($projeto['descricao']);?></small>
                    </td>
                    <td>
                        <?php echo Painel::esc($projeto['cliente_nome'] ? $projeto['cliente_nome'] : 'Sem cliente');?>
                        <small><?php echo Painel::esc($projeto['cliente_empresa']);?></small>
                    </td>
                    <td><span class="status-badge neutral"><?php echo Painel::esc($projeto['status']);?></span></td>
                    <td><?php echo Painel::dataBr($projeto['data_inicio']);?></td>
                    <td><?php echo Painel::dataBr($projeto['prazo_entrega']);?></td>
                    <td><span class="status-badge <?php echo $classeDias;?>"><?php echo $textoDias;?></span></td>
                    <td><?php echo Painel::convertMoneyBr($projeto['valor']);?></td>
                    <td>
                        <div class="link-stack">
                            <?php if($projeto['url_projeto'] != ''){ ?><a href="<?php echo Painel::esc($projeto['url_projeto']);?>" target="_blank">Site</a><?php } ?>
                            <?php if($projeto['url_admin'] != ''){ ?><a href="<?php echo Painel::esc($projeto['url_admin']);?>" target="_blank">Admin</a><?php } ?>
                            <?php if($projeto['url_repositorio'] != ''){ ?><a href="<?php echo Painel::esc($projeto['url_repositorio']);?>" target="_blank">Repo</a><?php } ?>
                            <?php if($projeto['url_design'] != ''){ ?><a href="<?php echo Painel::esc($projeto['url_design']);?>" target="_blank">Design</a><?php } ?>
                            <?php if($projeto['url_projeto'] == '' && $projeto['url_admin'] == '' && $projeto['url_repositorio'] == '' && $projeto['url_design'] == ''){ ?><span class="status-badge neutral">sem links</span><?php } ?>
                        </div>
                    </td>
                    <td>
                        <?php echo $projeto['hospedagem_resumo'] != '' ? Painel::esc($projeto['hospedagem_resumo']) : '-';?>
                    </td>
                    <td class="actions-cell">
                        <a class="btn-listar edit" href="<?php echo INCLUDE_URL_PAINEL?>editar-projeto?id=<?php echo (int)$projeto['id'];?>">Editar</a>
                        <a class="btn-listar edit" href="<?php echo INCLUDE_URL_PAINEL?>projetos?entregar=<?php echo (int)$projeto['id'];?>">Entregar</a>
                        <a class="btn-listar pausar" href="<?php echo INCLUDE_URL_PAINEL?>projetos?pausar=<?php echo (int)$projeto['id'];?>">Pausar</a>
                        <a class="btn-listar contrato" href="<?php echo INCLUDE_URL_PAINEL?>cadastrar-manutencao?cliente=<?php echo (int)$projeto['cliente_id'];?>&projeto=<?php echo (int)$projeto['id'];?>">Manutencao</a>
                        <a class="btn-listar host" href="<?php echo INCLUDE_URL_PAINEL?>cadastrar-hospedagem?cliente=<?php echo (int)$projeto['cliente_id'];?>&projeto=<?php echo (int)$projeto['id'];?>">Host</a>
                        <a class="btn-listar excluir" href="<?php echo INCLUDE_URL_PAINEL?>projetos?excluir=<?php echo (int)$projeto['id'];?>">Excluir</a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>
