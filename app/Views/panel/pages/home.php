<?php
Painel::initCrmTables();
$pdo = Mysql::conect();

$hoje = date('Y-m-d');
$proximosSeteDias = date('Y-m-d',strtotime('+7 days'));

$pegarVisitasTotais = 0;
$pegarClientesTotais = 0;

try{
    $pegarVisitasTotais = (int)$pdo->query("SELECT COUNT(*) FROM `visitas`")->fetchColumn();
}catch(Exception $e){}

try{
    $pegarClientesTotais = (int)$pdo->query("SELECT COUNT(*) FROM `clientes`")->fetchColumn();
}catch(Exception $e){}

$totalClientesCrm = (int)$pdo->query("SELECT COUNT(*) FROM `crm_clientes`")->fetchColumn();
$totalProjetos = (int)$pdo->query("SELECT COUNT(*) FROM `crm_projetos`")->fetchColumn();
$projetosAtivos = (int)$pdo->query("SELECT COUNT(*) FROM `crm_projetos` WHERE `status` NOT IN ('entregue','cancelado')")->fetchColumn();
$totalContratos = (int)$pdo->query("SELECT COUNT(*) FROM `crm_clientes` WHERE `contrato_arquivo` IS NOT NULL AND `contrato_arquivo` != ''")->fetchColumn();
$manutencoesAbertas = (int)$pdo->query("SELECT COUNT(*) FROM `crm_manutencoes` WHERE `status` != 'concluida'")->fetchColumn();
$manutencoesMensais = (int)$pdo->query("SELECT COUNT(*) FROM `crm_manutencoes` WHERE `recorrencia` = 'mensal' AND `status` != 'concluida'")->fetchColumn();
$hospedagensAtivas = (int)$pdo->query("SELECT COUNT(*) FROM `crm_hospedagens` WHERE `status` != 'inativo'")->fetchColumn();
$tarefasHojeAbertas = (int)$pdo->query("SELECT COUNT(*) FROM `crm_tarefas_dia` WHERE `data_tarefa` = '$hoje' AND `status` != 'concluida'")->fetchColumn();
$tarefasAtrasadas = (int)$pdo->query("SELECT COUNT(*) FROM `crm_tarefas_dia` WHERE `data_tarefa` < '$hoje' AND `status` != 'concluida'")->fetchColumn();

$sql = $pdo->prepare("SELECT COUNT(*) FROM `crm_clientes` WHERE `modelo_pagamento` = 'mensalidade' AND `vencimento_mensalidade` IS NOT NULL AND `vencimento_mensalidade` < ?");
$sql->execute([$hoje]);
$mensalidadesAtrasadas = (int)$sql->fetchColumn();

$sql = $pdo->prepare("SELECT COUNT(*) FROM `crm_projetos` WHERE `prazo_entrega` IS NOT NULL AND `prazo_entrega` <= ? AND `status` NOT IN ('entregue','cancelado')");
$sql->execute([$proximosSeteDias]);
$prazosSemana = (int)$sql->fetchColumn();

$sql = $pdo->prepare("SELECT COUNT(*) FROM `crm_manutencoes` WHERE `prazo_entrega` IS NOT NULL AND `prazo_entrega` <= ? AND `status` != 'concluida'");
$sql->execute([$proximosSeteDias]);
$manutencoesSemana = (int)$sql->fetchColumn();

$sql = $pdo->prepare("SELECT COUNT(*) FROM `crm_manutencoes` WHERE `recorrencia` = 'mensal' AND `modelo_cobranca` = 'paga' AND `proxima_cobranca` IS NOT NULL AND `proxima_cobranca` <= ? AND `status` != 'concluida'");
$sql->execute([$proximosSeteDias]);
$cobrancasManutencaoSemana = (int)$sql->fetchColumn();

$proximosTrintaDias = date('Y-m-d',strtotime('+30 days'));
$sql = $pdo->prepare("SELECT COUNT(*) FROM `crm_hospedagens` WHERE (`vencimento_dominio` IS NOT NULL AND `vencimento_dominio` <= ?) OR (`vencimento_hospedagem` IS NOT NULL AND `vencimento_hospedagem` <= ?)");
$sql->execute([$proximosTrintaDias,$proximosTrintaDias]);
$vencimentosInfra = (int)$sql->fetchColumn();

if(isset($_GET['limpar_v'])){
    $sql = $pdo->prepare("DELETE FROM `visitas`");
    $sql->execute();
    Painel::redirect(INCLUDE_URL_PAINEL);
}

$sql = $pdo->prepare("SELECT * FROM `crm_clientes` WHERE `modelo_pagamento` = 'mensalidade' AND `vencimento_mensalidade` IS NOT NULL AND `vencimento_mensalidade` <= ? ORDER BY `vencimento_mensalidade` ASC LIMIT 6");
$sql->execute([$proximosSeteDias]);
$mensalidades = $sql->fetchAll();

$sql = $pdo->prepare("SELECT p.*, c.nome AS cliente_nome FROM `crm_projetos` p LEFT JOIN `crm_clientes` c ON p.cliente_id = c.id WHERE p.prazo_entrega IS NOT NULL AND p.prazo_entrega <= ? AND p.status NOT IN ('entregue','cancelado') ORDER BY p.prazo_entrega ASC LIMIT 6");
$sql->execute([$proximosSeteDias]);
$projetosPrazo = $sql->fetchAll();

$sql = $pdo->prepare("SELECT m.*, c.nome AS cliente_nome, p.nome AS projeto_nome FROM `crm_manutencoes` m LEFT JOIN `crm_clientes` c ON c.id = m.cliente_id LEFT JOIN `crm_projetos` p ON p.id = m.projeto_id WHERE ((m.recorrencia = 'mensal' AND m.proxima_cobranca IS NOT NULL AND m.proxima_cobranca <= ?) OR (m.recorrencia != 'mensal' AND m.prazo_entrega IS NOT NULL AND m.prazo_entrega <= ?)) AND m.status != 'concluida' ORDER BY COALESCE(m.proxima_cobranca,m.prazo_entrega) ASC LIMIT 6");
$sql->execute([$proximosSeteDias,$proximosSeteDias]);
$manutencoesPrazo = $sql->fetchAll();

$sql = $pdo->prepare("SELECT h.*, c.nome AS cliente_nome, p.nome AS projeto_nome FROM `crm_hospedagens` h LEFT JOIN `crm_clientes` c ON c.id = h.cliente_id LEFT JOIN `crm_projetos` p ON p.id = h.projeto_id WHERE (h.vencimento_dominio IS NOT NULL AND h.vencimento_dominio <= ?) OR (h.vencimento_hospedagem IS NOT NULL AND h.vencimento_hospedagem <= ?) ORDER BY COALESCE(h.vencimento_hospedagem,h.vencimento_dominio) ASC LIMIT 6");
$sql->execute([$proximosTrintaDias,$proximosTrintaDias]);
$hospedagensPrazo = $sql->fetchAll();

$dominiosPrazo = [];
try{
    $sql = $pdo->prepare("SELECT d.*,c.nome AS cliente_nome,p.nome AS projeto_nome
        FROM `crm_dominios` d
        LEFT JOIN `crm_clientes` c ON c.id=d.cliente_id
        LEFT JOIN `crm_projetos` p ON p.id=d.projeto_id
        WHERE d.status != 'inativo' AND d.vencimento IS NOT NULL AND d.vencimento <= ?
        ORDER BY d.vencimento LIMIT 8");
    $sql->execute([$proximosTrintaDias]);
    $dominiosPrazo = $sql->fetchAll();
}catch(Throwable $e){}
$totalAlertasInfra = count($hospedagensPrazo) + count($dominiosPrazo);
?>

<div class="crm-hero">
    <div>
        <span>Tech-Code Command Center</span>
        <h2>Controle sua agencia no modo profissional.</h2>
        <p>Clientes, contratos, projetos e manutencoes mensais com visao rapida para decidir o que precisa de acao hoje.</p>
    </div>
    <div class="crm-hero-logo" aria-hidden="true">
        <img src="<?php echo INCLUDE_URL; ?>imgs/tech-code-logo.jpeg" alt="">
    </div>
    <div class="hero-actions">
        <a href="<?php echo INCLUDE_URL_PAINEL?>pipeline"><i class="fas fa-columns"></i> Abrir fluxo</a>
        <a href="<?php echo INCLUDE_URL_PAINEL?>cadastrar-cliente"><i class="fas fa-user-plus"></i> Novo cliente</a>
        <a href="<?php echo INCLUDE_URL_PAINEL?>cadastrar-projeto"><i class="fas fa-layer-group"></i> Novo projeto</a>
    </div>
</div>

<section class="alert-center <?php echo $totalAlertasInfra > 0 ? 'has-alerts' : 'is-clear';?>" id="alertas-infra">
    <div class="alert-center-icon"><i class="fas <?php echo $totalAlertasInfra > 0 ? 'fa-bell' : 'fa-check';?>"></i></div>
    <div class="alert-center-copy">
        <span>Monitoramento de infraestrutura</span>
        <h3><?php echo $totalAlertasInfra > 0 ? $totalAlertasInfra.' vencimento(s) pedem atencao' : 'Infraestrutura em dia';?></h3>
        <p><?php echo $totalAlertasInfra > 0 ? 'Hosts, VPS e dominios que vencem nos proximos 30 dias aparecem aqui sempre que voce entra.' : 'Nenhum host, VPS ou dominio vence nos proximos 30 dias.';?></p>
    </div>
    <div class="alert-center-items">
        <?php foreach(array_slice($hospedagensPrazo,0,3) as $host){
            $dataHost = $host['vencimento_hospedagem'] && (!$host['vencimento_dominio'] || $host['vencimento_hospedagem'] <= $host['vencimento_dominio']) ? $host['vencimento_hospedagem'] : $host['vencimento_dominio'];
        ?><a href="<?php echo INCLUDE_URL_PAINEL?>hospedagens"><i class="fas fa-server"></i><span><strong><?php echo Painel::esc($host['nome']);?></strong><small><?php echo Painel::dataBr($dataHost);?></small></span></a><?php } ?>
        <?php foreach(array_slice($dominiosPrazo,0,3) as $dominio){ ?><a href="<?php echo INCLUDE_URL_PAINEL?>dominios?editar=<?php echo (int)$dominio['id'];?>"><i class="fas fa-globe"></i><span><strong><?php echo Painel::esc($dominio['dominio']);?></strong><small><?php echo Painel::dataBr($dominio['vencimento']);?></small></span></a><?php } ?>
        <?php if($totalAlertasInfra == 0){ ?><a href="<?php echo INCLUDE_URL_PAINEL?>dominios"><i class="fas fa-plus"></i><span><strong>Cadastrar dominio</strong><small>Ativar monitoramento</small></span></a><?php } ?>
    </div>
</section>

<div class="dashboard-wrap">
    <div class="kpi-grid">
        <div class="metrica-single">
            <span><i class="fas fa-users"></i></span>
            <h2>Clientes CRM</h2>
            <p><?php echo $totalClientesCrm?></p>
        </div>

        <div class="metrica-single">
            <span><i class="fas fa-code-branch"></i></span>
            <h2>Projetos ativos</h2>
            <p><?php echo $projetosAtivos?></p>
        </div>

        <div class="metrica-single">
            <span><i class="fas fa-tools"></i></span>
            <h2>Manutencoes abertas</h2>
            <p><?php echo $manutencoesAbertas?></p>
        </div>

        <div class="metrica-single">
            <span><i class="fas fa-bell"></i></span>
            <h2>Alertas de infra</h2>
            <p><?php echo $totalAlertasInfra?></p>
        </div>
    </div>

    <div class="panel-grid">
        <div class="box-content crm-card">
            <div class="section-title">
                <div>
                    <span>Manutencao mensal</span>
                    <h2>Datas de manutencao</h2>
                </div>
                <a href="<?php echo INCLUDE_URL_PAINEL?>clientes-crm">Ver clientes</a>
            </div>
            <div class="wraper-table">
                <table class="crm-table">
                    <tr>
                        <td>Cliente</td>
                        <td>Plano</td>
                        <td>Data mensal</td>
                        <td>Dias</td>
                    </tr>
                    <?php if(count($mensalidades) == 0){ ?>
                    <tr><td colspan="4" class="empty-state">Nenhuma manutencao mensal critica nos proximos 7 dias.</td></tr>
                    <?php } ?>
                    <?php foreach($mensalidades as $cliente){
                        $dias = Painel::diasRestantes($cliente['vencimento_mensalidade']);
                        $classe = $dias < 0 ? 'danger' : ($dias <= 3 ? 'warning' : 'success');
                        $textoDias = $dias < 0 ? abs($dias).' dias atras' : ($dias == 0 ? 'hoje' : $dias.' dias');
                    ?>
                    <tr>
                        <td><?php echo Painel::esc($cliente['nome']);?></td>
                        <td><?php echo Painel::esc($cliente['plano']);?></td>
                        <td><?php echo Painel::dataBr($cliente['vencimento_mensalidade']);?></td>
                        <td><span class="status-badge <?php echo $classe;?>"><?php echo $textoDias;?></span></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
        </div>

        <div class="box-content crm-card">
            <div class="section-title">
                <div>
                    <span>Entrega</span>
                    <h2>Projetos com prazo perto</h2>
                </div>
                <a href="<?php echo INCLUDE_URL_PAINEL?>projetos">Ver projetos</a>
            </div>
            <div class="wraper-table">
                <table class="crm-table">
                    <tr>
                        <td>Projeto</td>
                        <td>Cliente</td>
                        <td>Status</td>
                        <td>Prazo</td>
                    </tr>
                    <?php if(count($projetosPrazo) == 0){ ?>
                    <tr><td colspan="4" class="empty-state">Nenhum projeto apertado para os proximos 7 dias.</td></tr>
                    <?php } ?>
                    <?php foreach($projetosPrazo as $projeto){
                        $dias = Painel::diasRestantes($projeto['prazo_entrega']);
                        $classe = $dias < 0 ? 'danger' : ($dias <= 3 ? 'warning' : 'success');
                    ?>
                    <tr>
                        <td><?php echo Painel::esc($projeto['nome']);?></td>
                        <td><?php echo Painel::esc($projeto['cliente_nome'] ? $projeto['cliente_nome'] : 'Sem cliente');?></td>
                        <td><span class="status-badge neutral"><?php echo Painel::esc($projeto['status']);?></span></td>
                        <td><span class="status-badge <?php echo $classe;?>"><?php echo Painel::dataBr($projeto['prazo_entrega']);?></span></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
        </div>
    </div>

    <div class="panel-grid">
        <div class="box-content crm-card">
            <div class="section-title">
                <div>
                    <span>Manutencao</span>
                    <h2>Mensais e tarefas com data</h2>
                </div>
                <a href="<?php echo INCLUDE_URL_PAINEL?>manutencoes">Ver manutencoes</a>
            </div>
            <div class="wraper-table">
                <table class="crm-table">
                    <tr>
                        <td>Servico</td>
                        <td>Cliente</td>
                        <td>Status</td>
                        <td>Data</td>
                    </tr>
                    <?php if(count($manutencoesPrazo) == 0){ ?>
                    <tr><td colspan="4" class="empty-state">Nenhuma manutencao apertada nos proximos 7 dias.</td></tr>
                    <?php } ?>
                    <?php foreach($manutencoesPrazo as $manutencao){
                        $dataControle = $manutencao['recorrencia'] == 'mensal' ? $manutencao['proxima_cobranca'] : $manutencao['prazo_entrega'];
                        $dias = Painel::diasRestantes($dataControle);
                        $classe = $dias < 0 ? 'danger' : ($dias <= 2 ? 'warning' : 'success');
                    ?>
                    <tr>
                        <td><?php echo Painel::esc($manutencao['titulo']);?></td>
                        <td><?php echo Painel::esc($manutencao['cliente_nome'] ? $manutencao['cliente_nome'] : 'Sem cliente');?></td>
                        <td><span class="status-badge neutral"><?php echo Painel::esc($manutencao['status']);?></span></td>
                        <td><span class="status-badge <?php echo $classe;?>"><?php echo Painel::dataBr($dataControle);?></span></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
        </div>

        <div class="box-content crm-card">
            <div class="section-title">
                <div>
                    <span>Infra</span>
                    <h2>Dominios e hosts vencendo</h2>
                </div>
                <a href="<?php echo INCLUDE_URL_PAINEL?>hospedagens">Ver hospedagens</a>
            </div>
            <div class="wraper-table">
                <table class="crm-table">
                    <tr>
                        <td>Ambiente</td>
                        <td>Cliente</td>
                        <td>Dominio</td>
                        <td>Host</td>
                    </tr>
                    <?php if(count($hospedagensPrazo) == 0){ ?>
                    <tr><td colspan="4" class="empty-state">Nenhum vencimento tecnico nos proximos 30 dias.</td></tr>
                    <?php } ?>
                    <?php foreach($hospedagensPrazo as $hospedagem){ ?>
                    <tr>
                        <td><?php echo Painel::esc($hospedagem['nome']);?></td>
                        <td><?php echo Painel::esc($hospedagem['cliente_nome'] ? $hospedagem['cliente_nome'] : 'Sem cliente');?></td>
                        <td><?php echo Painel::dataBr($hospedagem['vencimento_dominio']);?></td>
                        <td><?php echo Painel::dataBr($hospedagem['vencimento_hospedagem']);?></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
        </div>
    </div>

</div>
