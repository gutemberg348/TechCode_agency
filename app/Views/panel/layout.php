<?php
    if(isset($_GET['loggout'])){
        Painel::loggout();
    }

    Painel::initCrmTables();
    $primeiroNome = isset($_SESSION['nome']) ? explode(' ',$_SESSION['nome'])[0] : 'Admin';
    $rotaAtual = isset($_GET['url']) ? explode('/',$_GET['url'])[0] : 'home';
    $pdoMain = Mysql::conect();
    $limiteAlertas = date('Y-m-d',strtotime('+30 days'));
    try{
        $sqlAlertas = $pdoMain->prepare("SELECT
            (SELECT COUNT(*) FROM `crm_hospedagens` WHERE `status` != 'inativo' AND ((`vencimento_hospedagem` IS NOT NULL AND `vencimento_hospedagem` <= ?) OR (`vencimento_dominio` IS NOT NULL AND `vencimento_dominio` <= ?))) +
            (SELECT COUNT(*) FROM `crm_dominios` WHERE `status` != 'inativo' AND `vencimento` IS NOT NULL AND `vencimento` <= ?)");
        $sqlAlertas->execute([$limiteAlertas,$limiteAlertas,$limiteAlertas]);
        $alertasInfra = (int)$sqlAlertas->fetchColumn();
    }catch(Throwable $e){
        $sqlAlertas = $pdoMain->prepare("SELECT COUNT(*) FROM `crm_hospedagens` WHERE `status` != 'inativo' AND ((`vencimento_hospedagem` IS NOT NULL AND `vencimento_hospedagem` <= ?) OR (`vencimento_dominio` IS NOT NULL AND `vencimento_dominio` <= ?))");
        $sqlAlertas->execute([$limiteAlertas,$limiteAlertas]);
        $alertasInfra = (int)$sqlAlertas->fetchColumn();
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tech-Code CRM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo INCLUDE_URL_PAINEL?>css/style.css?v=20260711-2">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.css">
</head>
<body>
    <div class="box-container">
    <aside id="panel-sidebar" class="menu-aside" aria-label="Menu lateral">
        <div class="sidebar-brand"><img class="panel-brand-logo" src="<?php echo INCLUDE_URL; ?>imgs/tech-code-logo-160.jpg" alt="Logo Tech-Code" width="54" height="54" decoding="async"><div><strong>Tech-Code</strong><span>Command Center</span></div></div>

        <nav class="sidebar-nav" aria-label="Navegacao principal">
            <a class="<?php echo $rotaAtual == 'home' ? 'is-active' : ''; ?>" href="<?php echo INCLUDE_URL_PAINEL?>"><i class="fas fa-th-large"></i><span>Visao geral</span></a>
            <a class="sidebar-flow <?php echo $rotaAtual == 'pipeline' ? 'is-active' : ''; ?>" href="<?php echo INCLUDE_URL_PAINEL?>pipeline"><i class="fas fa-columns"></i><span>Fluxo de trabalho</span><b>Novo</b></a>

            <small>Relacionamento</small>
            <a class="<?php echo in_array($rotaAtual,['clientes-crm','cliente','editar-cliente-crm']) ? 'is-active' : ''; ?>" href="<?php echo INCLUDE_URL_PAINEL?>clientes-crm"><i class="fas fa-users"></i><span>Clientes</span></a>
            <a class="<?php echo in_array($rotaAtual,['projetos','editar-projeto']) ? 'is-active' : ''; ?>" href="<?php echo INCLUDE_URL_PAINEL?>projetos"><i class="fas fa-layer-group"></i><span>Projetos</span></a>
            <a class="<?php echo in_array($rotaAtual,['manutencoes','editar-manutencao','tarefas-manutencao']) ? 'is-active' : ''; ?>" href="<?php echo INCLUDE_URL_PAINEL?>manutencoes"><i class="fas fa-tools"></i><span>Manutencoes</span></a>

            <small>Infraestrutura</small>
            <a class="<?php echo in_array($rotaAtual,['hospedagens','cadastrar-hospedagem']) ? 'is-active' : ''; ?>" href="<?php echo INCLUDE_URL_PAINEL?>hospedagens"><i class="fas fa-server"></i><span>Hospedagens e VPS</span></a>
            <a class="<?php echo $rotaAtual == 'dominios' ? 'is-active' : ''; ?>" href="<?php echo INCLUDE_URL_PAINEL?>dominios"><i class="fas fa-globe"></i><span>Dominios</span><?php if($alertasInfra > 0){ ?><b class="nav-count"><?php echo $alertasInfra;?></b><?php } ?></a>

            <small>Organizacao</small>
            <a class="<?php echo $rotaAtual == 'tarefas' ? 'is-active' : ''; ?>" href="<?php echo INCLUDE_URL_PAINEL?>tarefas"><i class="fas fa-check-square"></i><span>Tarefas do dia</span></a>
            <a class="<?php echo $rotaAtual == 'listar-clientes' ? 'is-active' : ''; ?>" href="<?php echo INCLUDE_URL_PAINEL?>listar-clientes"><i class="fas fa-bolt"></i><span>Leads do site</span></a>
        </nav>

        <div class="sidebar-footer">
            <a href="<?php echo INCLUDE_URL_PAINEL?>cadastrar-chave"><i class="fab fa-whatsapp"></i> Canal comercial</a>
            <a href="<?php echo INCLUDE_URL_PAINEL?>listar-usuarios"><i class="fas fa-cog"></i> Configuracoes</a>
            <div><span class="user-mini-avatar"><?php echo strtoupper(substr($primeiroNome,0,1));?></span><span><strong><?php echo Painel::esc($primeiroNome);?></strong><small>Administrador</small></span><a href="<?php echo INCLUDE_URL_PAINEL?>?loggout" title="Sair"><i class="fas fa-sign-out-alt"></i></a></div>
        </div>
    </aside><!--menu-aside-->

    <button class="sidebar-backdrop" type="button" aria-label="Fechar menu lateral" tabindex="-1"></button>

    <header class="header">
        <div class="center">
            <button class="icon-menu" type="button" aria-label="Recolher menu lateral" aria-controls="panel-sidebar" aria-expanded="true" title="Alternar menu lateral">
                <i class="fas fa-bars"></i>
            </button>

            <div class="header-title-row">
                <img class="header-brand-logo" src="<?php echo INCLUDE_URL; ?>imgs/tech-code-logo-160.jpg" alt="Logo Tech-Code" width="48" height="48" decoding="async">
                <div class="header-copy">
                    <span>Operacao Tech-Code</span>
                    <h1>Command Center</h1>
                </div>
            </div>

            <div class="header-actions">
                <a class="quick-action header-flow-link" href="<?php echo INCLUDE_URL_PAINEL?>pipeline"><i class="fas fa-columns"></i> Fluxo de trabalho</a>
                <a class="header-alert-link <?php echo $alertasInfra > 0 ? 'has-alerts' : ''; ?>" href="<?php echo INCLUDE_URL_PAINEL?>#alertas-infra" aria-label="<?php echo $alertasInfra;?> alertas de infraestrutura"><i class="fas fa-bell"></i><?php if($alertasInfra > 0){ ?><span><?php echo $alertasInfra;?></span><?php } ?></a>
                <div class="img-user">
                    <span><?php echo strtoupper(substr($primeiroNome,0,1));?></span>
                    <div class="nome-user">
                        <p><?php echo Painel::esc($primeiroNome)?></p>
                    </div><!--nome-user-->
                </div>
            </div>

            <div class="click-img">
                <a href="<?php echo INCLUDE_URL_PAINEL?>editar-usuario">Editar usuario</a>
                <div class="loggout">
                    <a href="<?php echo INCLUDE_URL_PAINEL?>?loggout">
                    SAIR <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div><!--loggout-->
            </div><!--click-img-->
        </div>
    </header>

    <section class="content">
        <a class="breadcrumb-dashboard" href="<?php echo INCLUDE_URL_PAINEL?>"><i class="fas fa-home"></i> Dashboard</a>
        <?php
            Painel::loadPage();
        ?>

    </section>
    </div><!--box-container-->

    <script src="<?php echo INCLUDE_URL_PAINEL?>js/script.js?v=20260711-2"></script>
</body>
</html>
