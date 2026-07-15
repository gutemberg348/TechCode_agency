<?php
Painel::initCrmTables();
$pdo = Mysql::conect();

try{
    $pdo->query("SELECT 1 FROM `crm_dominios` LIMIT 1");
}catch(Throwable $e){
    ?>
    <div class="page-shell domains-page">
        <div class="page-head"><div><span>Infraestrutura</span><h2>Dominios</h2><p>O cadastro esta temporariamente protegido.</p></div></div>
        <section class="alert-center has-alerts">
            <div class="alert-center-icon"><i class="fas fa-database"></i></div>
            <div class="alert-center-copy"><span>Banco de dados</span><h3>A estrutura de dominios precisa ser reparada</h3><p>As outras areas do painel continuam disponiveis. Faca backup do MySQL antes de recuperar o InnoDB.</p></div>
        </section>
    </div>
    <?php
    return;
}

if(isset($_GET['excluir'])){
    $sql = $pdo->prepare("DELETE FROM `crm_dominios` WHERE `id` = ?");
    $sql->execute([(int)$_GET['excluir']]);
    Painel::redirect(INCLUDE_URL_PAINEL.'dominios');
}

if(isset($_GET['renovar'])){
    $id = (int)$_GET['renovar'];
    $sql = $pdo->prepare("SELECT `vencimento` FROM `crm_dominios` WHERE `id` = ?");
    $sql->execute([$id]);
    $dominioAtual = $sql->fetch();
    if($dominioAtual){
        $base = $dominioAtual['vencimento'];
        if($base == '' || $base == null || $base < date('Y-m-d')){
            $base = date('Y-m-d');
        }
        $novoVencimento = date('Y-m-d',strtotime($base.' +1 year'));
        $sql = $pdo->prepare("UPDATE `crm_dominios` SET `vencimento` = ?, `status` = 'ativo' WHERE `id` = ?");
        $sql->execute([$novoVencimento,$id]);
    }
    Painel::redirect(INCLUDE_URL_PAINEL.'dominios');
}

$dominioEdicao = null;
if(isset($_GET['editar'])){
    $sql = $pdo->prepare("SELECT * FROM `crm_dominios` WHERE `id` = ?");
    $sql->execute([(int)$_GET['editar']]);
    $dominioEdicao = $sql->fetch();
}

if(isset($_POST['salvar_dominio'])){
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $clienteId = $_POST['cliente_id'] != '' ? (int)$_POST['cliente_id'] : null;
    $projetoId = $_POST['projeto_id'] != '' ? (int)$_POST['projeto_id'] : null;
    $dominio = strtolower(trim($_POST['dominio']));
    $dominio = preg_replace('#^https?://#','',$dominio);
    $dominio = trim($dominio,'/');
    $registrador = trim($_POST['registrador']);
    $dnsProvedor = trim($_POST['dns_provedor']);
    $dataRegistro = $_POST['data_registro'] != '' ? $_POST['data_registro'] : null;
    $vencimento = $_POST['vencimento'] != '' ? $_POST['vencimento'] : null;
    $valor = Painel::moneyToDb($_POST['valor_renovacao']);
    $renovacaoAutomatica = isset($_POST['renovacao_automatica']) ? 1 : 0;
    $status = $_POST['status'];
    $observacoes = trim($_POST['observacoes']);

    if($dominio == ''){
        Painel::alert('erro','Informe o dominio');
    }else{
        if($id > 0){
            $sql = $pdo->prepare("UPDATE `crm_dominios` SET `cliente_id`=?,`projeto_id`=?,`dominio`=?,`registrador`=?,`dns_provedor`=?,`data_registro`=?,`vencimento`=?,`valor_renovacao`=?,`renovacao_automatica`=?,`status`=?,`observacoes`=? WHERE `id`=?");
            $sql->execute([$clienteId,$projetoId,$dominio,$registrador,$dnsProvedor,$dataRegistro,$vencimento,$valor,$renovacaoAutomatica,$status,$observacoes,$id]);
        }else{
            $sql = $pdo->prepare("INSERT INTO `crm_dominios` (`cliente_id`,`projeto_id`,`dominio`,`registrador`,`dns_provedor`,`data_registro`,`vencimento`,`valor_renovacao`,`renovacao_automatica`,`status`,`observacoes`) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
            $sql->execute([$clienteId,$projetoId,$dominio,$registrador,$dnsProvedor,$dataRegistro,$vencimento,$valor,$renovacaoAutomatica,$status,$observacoes]);
        }
        Painel::redirect(INCLUDE_URL_PAINEL.'dominios');
    }
}

$clientes = $pdo->query("SELECT `id`,`nome`,`empresa` FROM `crm_clientes` ORDER BY `nome`")->fetchAll();
$projetos = $pdo->query("SELECT `id`,`nome`,`cliente_id` FROM `crm_projetos` ORDER BY `nome`")->fetchAll();

$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
$params = [];
$where = '';
if($busca != ''){
    $where = "WHERE d.dominio LIKE ? OR d.registrador LIKE ? OR d.dns_provedor LIKE ? OR c.nome LIKE ? OR p.nome LIKE ?";
    $params = array_fill(0,5,'%'.$busca.'%');
}

$sql = $pdo->prepare("SELECT d.*,c.nome AS cliente_nome,c.empresa AS cliente_empresa,p.nome AS projeto_nome
    FROM `crm_dominios` d
    LEFT JOIN `crm_clientes` c ON c.id = d.cliente_id
    LEFT JOIN `crm_projetos` p ON p.id = d.projeto_id
    $where
    ORDER BY d.status = 'inativo',d.vencimento IS NULL,d.vencimento,d.dominio");
$sql->execute($params);
$dominios = $sql->fetchAll();

$hoje = date('Y-m-d');
$limite = date('Y-m-d',strtotime('+30 days'));
$sql = $pdo->prepare("SELECT COUNT(*) FROM `crm_dominios` WHERE `status` != 'inativo' AND `vencimento` IS NOT NULL AND `vencimento` <= ?");
$sql->execute([$limite]);
$totalVencendo = (int)$sql->fetchColumn();
?>

<div class="page-shell domains-page">
    <div class="page-head">
        <div>
            <span>Infraestrutura</span>
            <h2>Dominios</h2>
            <p>Controle registrador, DNS, valor de renovacao e vencimentos sem misturar com o servidor.</p>
        </div>
        <button class="btn-primary" type="button" data-modal-open="domainModal"><i class="fas fa-plus"></i> Novo dominio</button>
    </div>

    <div class="infra-summary-grid">
        <article><span>Dominios cadastrados</span><strong><?php echo count($dominios);?></strong><i class="fas fa-globe"></i></article>
        <article class="<?php echo $totalVencendo > 0 ? 'has-warning' : '';?>"><span>Vencem em 30 dias</span><strong><?php echo $totalVencendo;?></strong><i class="fas fa-bell"></i></article>
        <article><span>Custo anual listado</span><strong><?php echo Painel::convertMoneyBr(array_sum(array_column($dominios,'valor_renovacao')));?></strong><i class="fas fa-wallet"></i></article>
    </div>

    <div class="toolbar-line">
        <form method="get" class="search-form">
            <input type="text" name="busca" placeholder="Buscar dominio, cliente ou registrador" value="<?php echo Painel::esc($busca);?>">
            <button type="submit" aria-label="Buscar"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <div class="domain-grid">
        <?php if(count($dominios) == 0){ ?><div class="empty-panel"><i class="fas fa-globe"></i><h3>Nenhum dominio cadastrado</h3><p>Adicione o primeiro para acompanhar vencimentos e custos.</p></div><?php } ?>
        <?php foreach($dominios as $dominio){
            $dias = Painel::diasRestantes($dominio['vencimento']);
            $classe = $dias === null ? 'neutral' : ($dias < 0 ? 'danger' : ($dias <= 30 ? 'warning' : 'success'));
            $texto = $dias === null ? 'sem vencimento' : ($dias < 0 ? abs($dias).' dias atrasado' : ($dias == 0 ? 'vence hoje' : $dias.' dias restantes'));
        ?>
        <article class="domain-card <?php echo $classe;?>">
            <div class="domain-card-head">
                <span class="domain-icon"><i class="fas fa-globe-americas"></i></span>
                <div><h3><?php echo Painel::esc($dominio['dominio']);?></h3><p><?php echo Painel::esc($dominio['registrador'] ? $dominio['registrador'] : 'Registrador nao informado');?></p></div>
                <details class="action-menu">
                    <summary aria-label="Acoes"><i class="fas fa-ellipsis-h"></i></summary>
                    <div>
                        <a href="<?php echo INCLUDE_URL_PAINEL?>dominios?editar=<?php echo (int)$dominio['id'];?>"><i class="fas fa-pen"></i> Editar</a>
                        <a href="<?php echo INCLUDE_URL_PAINEL?>dominios?renovar=<?php echo (int)$dominio['id'];?>"><i class="fas fa-sync"></i> Renovar 1 ano</a>
                        <a class="danger-link" onclick="return confirm('Excluir este dominio?')" href="<?php echo INCLUDE_URL_PAINEL?>dominios?excluir=<?php echo (int)$dominio['id'];?>"><i class="fas fa-trash"></i> Excluir</a>
                    </div>
                </details>
            </div>
            <div class="domain-owner"><i class="fas fa-user"></i> <?php echo Painel::esc($dominio['cliente_nome'] ? $dominio['cliente_nome'] : 'Sem cliente');?><?php echo $dominio['projeto_nome'] ? ' · '.Painel::esc($dominio['projeto_nome']) : '';?></div>
            <div class="domain-meta">
                <span><small>Vencimento</small><strong><?php echo Painel::dataBr($dominio['vencimento']);?></strong></span>
                <span><small>Renovacao</small><strong><?php echo Painel::convertMoneyBr($dominio['valor_renovacao']);?></strong></span>
                <span><small>DNS</small><strong><?php echo Painel::esc($dominio['dns_provedor'] ? $dominio['dns_provedor'] : '-');?></strong></span>
            </div>
            <footer><span class="status-badge <?php echo $classe;?>"><?php echo $texto;?></span><?php if($dominio['renovacao_automatica']){ ?><span class="auto-renew"><i class="fas fa-sync"></i> automatica</span><?php } ?></footer>
        </article>
        <?php } ?>
    </div>
</div>

<div class="crm-modal <?php echo $dominioEdicao ? 'is-open' : ''; ?>" id="domainModal" aria-hidden="<?php echo $dominioEdicao ? 'false' : 'true'; ?>">
    <div class="crm-modal-backdrop" data-modal-close></div>
    <div class="crm-modal-panel crm-modal-wide">
        <div class="crm-modal-head">
            <div><span>Infraestrutura</span><h2><?php echo $dominioEdicao ? 'Editar dominio' : 'Novo dominio';?></h2></div>
            <button class="modal-close" type="button" data-modal-close><i class="fas fa-times"></i></button>
        </div>
        <form method="post">
            <input type="hidden" name="id" value="<?php echo $dominioEdicao ? (int)$dominioEdicao['id'] : 0;?>">
            <div class="form-grid">
                <div class="form-single"><label>Dominio *</label><input type="text" name="dominio" required placeholder="exemplo.com.br" value="<?php echo Painel::esc($dominioEdicao ? $dominioEdicao['dominio'] : '');?>"></div>
                <div class="form-single"><label>Registrador</label><input type="text" name="registrador" placeholder="Registro.br, Hostinger..." value="<?php echo Painel::esc($dominioEdicao ? $dominioEdicao['registrador'] : '');?>"></div>
                <div class="form-single"><label>Cliente</label><select name="cliente_id"><option value="">Sem cliente</option><?php foreach($clientes as $cliente){ ?><option value="<?php echo (int)$cliente['id'];?>" <?php echo $dominioEdicao && (int)$dominioEdicao['cliente_id'] === (int)$cliente['id'] ? 'selected' : '';?>><?php echo Painel::esc($cliente['nome'].' '.$cliente['empresa']);?></option><?php } ?></select></div>
                <div class="form-single"><label>Projeto</label><select name="projeto_id"><option value="">Sem projeto</option><?php foreach($projetos as $projeto){ ?><option value="<?php echo (int)$projeto['id'];?>" <?php echo $dominioEdicao && (int)$dominioEdicao['projeto_id'] === (int)$projeto['id'] ? 'selected' : '';?>><?php echo Painel::esc($projeto['nome']);?></option><?php } ?></select></div>
                <div class="form-single"><label>Data de registro</label><input type="date" name="data_registro" value="<?php echo Painel::esc($dominioEdicao ? $dominioEdicao['data_registro'] : '');?>"></div>
                <div class="form-single"><label>Vencimento</label><input type="date" name="vencimento" value="<?php echo Painel::esc($dominioEdicao ? $dominioEdicao['vencimento'] : '');?>"></div>
                <div class="form-single"><label>Valor da renovacao</label><input type="text" name="valor_renovacao" placeholder="79,90" value="<?php echo $dominioEdicao && $dominioEdicao['valor_renovacao'] > 0 ? number_format($dominioEdicao['valor_renovacao'],2,',','.') : '';?>"></div>
                <div class="form-single"><label>Provedor DNS</label><input type="text" name="dns_provedor" placeholder="Cloudflare..." value="<?php echo Painel::esc($dominioEdicao ? $dominioEdicao['dns_provedor'] : '');?>"></div>
                <div class="form-single"><label>Status</label><select name="status"><option value="ativo" <?php echo !$dominioEdicao || $dominioEdicao['status'] == 'ativo' ? 'selected' : '';?>>Ativo</option><option value="pendente" <?php echo $dominioEdicao && $dominioEdicao['status'] == 'pendente' ? 'selected' : '';?>>Pendente</option><option value="inativo" <?php echo $dominioEdicao && $dominioEdicao['status'] == 'inativo' ? 'selected' : '';?>>Inativo</option></select></div>
                <div class="form-single checkbox-field"><label><input type="checkbox" name="renovacao_automatica" value="1" <?php echo $dominioEdicao && $dominioEdicao['renovacao_automatica'] ? 'checked' : '';?>> Renovacao automatica</label></div>
                <div class="form-single full"><label>Observacoes</label><textarea name="observacoes" rows="3"><?php echo Painel::esc($dominioEdicao ? $dominioEdicao['observacoes'] : '');?></textarea></div>
            </div>
            <div class="form-actions modal-actions"><button type="button" class="btn-secondary" data-modal-close>Cancelar</button><button class="btn-primary" type="submit" name="salvar_dominio"><i class="fas fa-save"></i> Salvar dominio</button></div>
        </form>
    </div>
</div>
