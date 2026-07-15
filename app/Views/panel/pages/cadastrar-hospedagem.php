<?php
Painel::initCrmTables();
$pdo = Mysql::conect();

$clientes = $pdo->query("SELECT `id`,`nome`,`empresa` FROM `crm_clientes` ORDER BY `nome` ASC")->fetchAll();
$projetos = $pdo->query("SELECT p.`id`,p.`nome`,p.`cliente_id`,c.`nome` AS cliente_nome FROM `crm_projetos` p LEFT JOIN `crm_clientes` c ON c.id = p.cliente_id ORDER BY p.`nome` ASC")->fetchAll();
$hospedagensExistentes = $pdo->query("SELECT `id`,`nome`,`provedor`,`dominio`,`tipo_uso` FROM `crm_hospedagens` ORDER BY `nome` ASC")->fetchAll();

$clienteSelecionado = isset($_GET['cliente']) ? (int)$_GET['cliente'] : 0;
$projetoSelecionado = isset($_GET['projeto']) ? (int)$_GET['projeto'] : 0;
$hospedagemSelecionada = isset($_GET['hospedagem']) ? (int)$_GET['hospedagem'] : 0;

$projetosPorCliente = [];
$clientePorProjeto = [];
foreach($projetos as $projeto){
    $clienteProjeto = (int)$projeto['cliente_id'];
    $clientePorProjeto[(int)$projeto['id']] = $clienteProjeto;
    if(!isset($projetosPorCliente[$clienteProjeto])){
        $projetosPorCliente[$clienteProjeto] = [];
    }
    $projetosPorCliente[$clienteProjeto][] = $projeto;
}

$montarVinculos = function($clientesPost,$projetosPost) use ($clientePorProjeto){
    $vinculos = [];
    $clientesPost = is_array($clientesPost) ? array_unique(array_map('intval',$clientesPost)) : [];
    $projetosPost = is_array($projetosPost) ? $projetosPost : [];

    foreach($clientesPost as $clienteId){
        if($clienteId <= 0){
            continue;
        }

        $projetoId = 0;
        if(isset($projetosPost[$clienteId]) && $projetosPost[$clienteId] !== ''){
            $projetoId = (int)$projetosPost[$clienteId];
            if(!isset($clientePorProjeto[$projetoId]) || (int)$clientePorProjeto[$projetoId] !== $clienteId){
                $projetoId = 0;
            }
        }

        $vinculos[] = [
            'cliente_id' => $clienteId,
            'projeto_id' => $projetoId
        ];
    }

    return $vinculos;
};

$atualizarResumoProjeto = function($projetoId,$nomeHospedagem,$provedor) use ($pdo){
    $projetoId = (int)$projetoId;
    if($projetoId <= 0){
        return;
    }

    $resumo = trim($nomeHospedagem.($provedor != '' ? ' - '.$provedor : ''));
    $sql = $pdo->prepare("UPDATE `crm_projetos` SET `hospedagem_resumo` = ? WHERE `id` = ?");
    $sql->execute([$resumo,$projetoId]);
};

if(isset($_POST['adicionar_vinculo_existente'])){
    $hospedagemId = (int)$_POST['hospedagem_id'];
    $clienteId = (int)$_POST['cliente_id_existente'];
    $projetoId = isset($_POST['projeto_id_existente']) && $_POST['projeto_id_existente'] != '' ? (int)$_POST['projeto_id_existente'] : 0;

    $sql = $pdo->prepare("SELECT * FROM `crm_hospedagens` WHERE `id` = ?");
    $sql->execute([$hospedagemId]);
    $hospedagemAtual = $sql->fetch();

    $projetoInvalido = false;
    if($projetoId > 0){
        $sql = $pdo->prepare("SELECT `cliente_id` FROM `crm_projetos` WHERE `id` = ?");
        $sql->execute([$projetoId]);
        $clienteDoProjeto = $sql->fetchColumn();
        $projetoInvalido = !$clienteDoProjeto || (int)$clienteDoProjeto !== $clienteId;
    }

    if(!$hospedagemAtual || $clienteId <= 0){
        Painel::alert('erro','Escolha a hospedagem e o cliente para vincular');
    }else if($projetoInvalido){
        Painel::alert('erro','O projeto escolhido nao pertence ao cliente selecionado');
    }else{
        $sql = $pdo->prepare("INSERT IGNORE INTO `crm_hospedagem_vinculos` (`hospedagem_id`,`cliente_id`,`projeto_id`) VALUES (?,?,?)");
        $sql->execute([$hospedagemId,$clienteId,$projetoId]);

        $sql = $pdo->prepare("SELECT COUNT(*) FROM `crm_hospedagem_vinculos` WHERE `hospedagem_id` = ?");
        $sql->execute([$hospedagemId]);
        $totalVinculos = (int)$sql->fetchColumn();
        $tipoUso = $totalVinculos > 1 ? 'compartilhada' : ($hospedagemAtual['tipo_uso'] != '' ? $hospedagemAtual['tipo_uso'] : 'individual');

        if(!$hospedagemAtual['cliente_id']){
            $sql = $pdo->prepare("UPDATE `crm_hospedagens` SET `cliente_id`=?,`projeto_id`=?,`tipo_uso`=? WHERE `id`=?");
            $sql->execute([$clienteId,$projetoId > 0 ? $projetoId : null,$tipoUso,$hospedagemId]);
        }else{
            $sql = $pdo->prepare("UPDATE `crm_hospedagens` SET `tipo_uso`=? WHERE `id`=?");
            $sql->execute([$tipoUso,$hospedagemId]);
        }

        $atualizarResumoProjeto($projetoId,$hospedagemAtual['nome'],$hospedagemAtual['provedor']);
        Painel::alert('sucesso','Cliente/projeto adicionado a hospedagem');
    }
}

if(isset($_POST['acao'])){
    $vinculos = $montarVinculos(isset($_POST['clientes_vinculados']) ? $_POST['clientes_vinculados'] : [],isset($_POST['projeto_vinculado']) ? $_POST['projeto_vinculado'] : []);
    $clienteId = count($vinculos) > 0 ? $vinculos[0]['cliente_id'] : null;
    $projetoId = count($vinculos) > 0 && $vinculos[0]['projeto_id'] > 0 ? $vinculos[0]['projeto_id'] : null;
    $nome = trim($_POST['nome']);
    $tipoHospedagem = $_POST['tipo_hospedagem'];
    $tipoUso = $_POST['tipo_uso'] == 'compartilhada' || count($vinculos) > 1 ? 'compartilhada' : 'individual';
    $provedor = trim($_POST['provedor']);
    $ambiente = $_POST['ambiente'];
    $dominio = trim($_POST['dominio']);
    $urlSite = trim($_POST['url_site']);
    $urlAdmin = trim($_POST['url_admin']);
    $urlRepositorio = trim($_POST['url_repositorio']);
    $urlPainelHost = trim($_POST['url_painel_host']);
    $servidorIp = trim($_POST['servidor_ip']);
    $valorMensal = Painel::moneyToDb(isset($_POST['valor_mensal']) ? $_POST['valor_mensal'] : '');
    $status = $_POST['status'];
    $vencimentoDominio = $_POST['vencimento_dominio'] != '' ? $_POST['vencimento_dominio'] : null;
    $vencimentoHospedagem = $_POST['vencimento_hospedagem'] != '' ? $_POST['vencimento_hospedagem'] : null;
    $observacoes = trim($_POST['observacoes']);

    if($nome == ''){
        Painel::alert('erro','Informe o nome do site/ambiente');
    }else{
        $sql = $pdo->prepare("INSERT INTO `crm_hospedagens` (`cliente_id`,`projeto_id`,`nome`,`tipo_hospedagem`,`tipo_uso`,`provedor`,`ambiente`,`dominio`,`url_site`,`url_admin`,`url_repositorio`,`url_painel_host`,`servidor_ip`,`valor_mensal`,`status`,`vencimento_dominio`,`vencimento_hospedagem`,`observacoes`) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $sql->execute([$clienteId,$projetoId,$nome,$tipoHospedagem,$tipoUso,$provedor,$ambiente,$dominio,$urlSite,$urlAdmin,$urlRepositorio,$urlPainelHost,$servidorIp,$valorMensal,$status,$vencimentoDominio,$vencimentoHospedagem,$observacoes]);
        $hospedagemId = (int)$pdo->lastInsertId();

        if(count($vinculos) > 0){
            $sql = $pdo->prepare("INSERT IGNORE INTO `crm_hospedagem_vinculos` (`hospedagem_id`,`cliente_id`,`projeto_id`) VALUES (?,?,?)");
            foreach($vinculos as $vinculo){
                $sql->execute([$hospedagemId,$vinculo['cliente_id'],$vinculo['projeto_id']]);
                $atualizarResumoProjeto($vinculo['projeto_id'],$nome,$provedor);
            }
        }

        Painel::alert('sucesso','Hospedagem cadastrada no inventario');
        $_POST = [];
        $clienteSelecionado = 0;
        $projetoSelecionado = 0;
    }
}

$clientesMarcados = [];
$projetosMarcados = [];
if(isset($_POST['clientes_vinculados'])){
    $clientesMarcados = array_map('intval',$_POST['clientes_vinculados']);
    $projetosMarcados = isset($_POST['projeto_vinculado']) && is_array($_POST['projeto_vinculado']) ? $_POST['projeto_vinculado'] : [];
}else if($clienteSelecionado > 0){
    $clientesMarcados[] = $clienteSelecionado;
    if($projetoSelecionado > 0){
        $projetosMarcados[$clienteSelecionado] = $projetoSelecionado;
    }
}
?>

<div class="page-shell">
    <div class="page-head">
        <div>
            <span>Infra e links</span>
            <h2>Nova hospedagem</h2>
            <p>Cadastre VPS, host compartilhado ou ambiente individual com um ou varios clientes/projetos vinculados.</p>
        </div>
        <a class="btn-primary" href="<?php echo INCLUDE_URL_PAINEL?>hospedagens"><i class="fas fa-server"></i> Ver hospedagens</a>
    </div>

    <?php if(count($hospedagensExistentes) > 0){ ?>
    <div class="box-content host-attach-card">
        <div class="section-title">
            <div>
                <span>Hospedagem existente</span>
                <h2>Adicionar cliente/projeto em uma hospedagem</h2>
            </div>
        </div>
        <form method="post" class="host-attach-form">
            <div class="form-grid">
                <div class="form-single">
                    <label>Hospedagem</label>
                    <select name="hospedagem_id">
                        <?php foreach($hospedagensExistentes as $hospedagem){ ?>
                            <option value="<?php echo (int)$hospedagem['id'];?>" <?php echo $hospedagemSelecionada == (int)$hospedagem['id'] ? 'selected' : ''; ?>>
                                <?php echo Painel::esc($hospedagem['nome']);?> <?php echo $hospedagem['provedor'] != '' ? '- '.Painel::esc($hospedagem['provedor']) : '';?> <?php echo $hospedagem['dominio'] != '' ? '('.Painel::esc($hospedagem['dominio']).')' : '';?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-single">
                    <label>Cliente</label>
                    <select name="cliente_id_existente" data-host-client-select>
                        <?php foreach($clientes as $cliente){ ?>
                            <option value="<?php echo (int)$cliente['id'];?>" <?php echo $clienteSelecionado == (int)$cliente['id'] ? 'selected' : ''; ?>>
                                <?php echo Painel::esc($cliente['nome']);?> <?php echo $cliente['empresa'] != '' ? '- '.Painel::esc($cliente['empresa']) : '';?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-single">
                    <label>Projeto/site</label>
                    <select name="projeto_id_existente" data-host-project-select>
                        <option value="" data-client-id="">Sem projeto especifico</option>
                        <?php foreach($projetos as $projeto){ ?>
                            <option value="<?php echo (int)$projeto['id'];?>" data-client-id="<?php echo (int)$projeto['cliente_id'];?>" <?php echo $projetoSelecionado == (int)$projeto['id'] ? 'selected' : ''; ?>>
                                <?php echo Painel::esc($projeto['nome']);?> <?php echo $projeto['cliente_nome'] != '' ? '- '.Painel::esc($projeto['cliente_nome']) : '';?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-single host-attach-action">
                    <label>&nbsp;</label>
                    <button type="submit" name="adicionar_vinculo_existente" class="btn-secondary"><i class="fas fa-link"></i> Vincular</button>
                </div>
            </div>
        </form>
    </div>
    <?php } ?>

    <div class="box-user">
        <div class="box-content form-card host-form-card">
            <div class="notice-inline">
                Use hospedagem compartilhada para VPS/host com varios clientes. Evite salvar senhas no painel.
            </div>

            <form method="post">
                <div class="form-grid">
                    <div class="form-single">
                        <label>Nome do ambiente *</label>
                        <input type="text" name="nome" required placeholder="VPS principal, hospedagem cliente X, staging..." value="<?php Painel::recoverPost('nome');?>">
                    </div>

                    <div class="form-single">
                        <label>Uso da hospedagem</label>
                        <select name="tipo_uso">
                            <option value="individual" <?php echo (!isset($_POST['tipo_uso']) || $_POST['tipo_uso'] == 'individual') ? 'selected' : ''; ?>>Individual / um cliente</option>
                            <option value="compartilhada" <?php echo (isset($_POST['tipo_uso']) && $_POST['tipo_uso'] == 'compartilhada') ? 'selected' : ''; ?>>Compartilhada / varios clientes</option>
                        </select>
                    </div>

                    <div class="form-single">
                        <label>Tipo</label>
                        <select name="tipo_hospedagem">
                            <option value="vps">VPS</option>
                            <option value="host_compartilhado">Host compartilhado</option>
                            <option value="cloud">Cloud</option>
                            <option value="vercel_netlify">Vercel/Netlify</option>
                            <option value="wordpress">WordPress gerenciado</option>
                            <option value="outro">Outro</option>
                        </select>
                    </div>

                    <div class="form-single">
                        <label>Provedor</label>
                        <input type="text" name="provedor" placeholder="Hostinger, DigitalOcean, AWS..." value="<?php Painel::recoverPost('provedor');?>">
                    </div>

                    <div class="form-single">
                        <label>Ambiente</label>
                        <select name="ambiente">
                            <option value="producao">Producao</option>
                            <option value="staging">Staging</option>
                            <option value="dev">Desenvolvimento</option>
                            <option value="backup">Backup</option>
                        </select>
                    </div>

                    <div class="form-single">
                        <label>Valor mensal</label>
                        <input type="text" name="valor_mensal" placeholder="Ex: 89,90" value="<?php Painel::recoverPost('valor_mensal');?>">
                    </div>

                    <div class="form-single full">
                        <label>Clientes e projetos vinculados</label>
                        <?php if(count($clientes) == 0){ ?>
                            <div class="empty-state">Cadastre clientes antes para vincular a hospedagem.</div>
                        <?php }else{ ?>
                            <div class="host-client-list">
                                <?php foreach($clientes as $cliente){
                                    $clienteId = (int)$cliente['id'];
                                    $checked = in_array($clienteId,$clientesMarcados,true);
                                    $projetoMarcado = isset($projetosMarcados[$clienteId]) ? (int)$projetosMarcados[$clienteId] : 0;
                                ?>
                                    <div class="host-client-row">
                                        <label>
                                            <input type="checkbox" name="clientes_vinculados[]" value="<?php echo $clienteId;?>" <?php echo $checked ? 'checked' : '';?>>
                                            <span>
                                                <?php echo Painel::esc($cliente['nome']);?>
                                                <small><?php echo $cliente['empresa'] != '' ? Painel::esc($cliente['empresa']) : 'Sem empresa';?></small>
                                            </span>
                                        </label>
                                        <select name="projeto_vinculado[<?php echo $clienteId;?>]">
                                            <option value="">Sem projeto especifico</option>
                                            <?php if(isset($projetosPorCliente[$clienteId])){ ?>
                                                <?php foreach($projetosPorCliente[$clienteId] as $projeto){ ?>
                                                    <option value="<?php echo (int)$projeto['id'];?>" <?php echo $projetoMarcado == (int)$projeto['id'] ? 'selected' : ''; ?>>
                                                        <?php echo Painel::esc($projeto['nome']);?>
                                                    </option>
                                                <?php } ?>
                                            <?php } ?>
                                        </select>
                                    </div>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </div>

                    <div class="form-single">
                        <label>Dominio</label>
                        <input type="text" name="dominio" placeholder="cliente.com.br" value="<?php Painel::recoverPost('dominio');?>">
                    </div>

                    <div class="form-single">
                        <label>IP / servidor</label>
                        <input type="text" name="servidor_ip" placeholder="IP, regiao ou identificador do servidor" value="<?php Painel::recoverPost('servidor_ip');?>">
                    </div>

                    <div class="form-single">
                        <label>Link do site</label>
                        <input type="text" name="url_site" placeholder="https://cliente.com.br" value="<?php Painel::recoverPost('url_site');?>">
                    </div>

                    <div class="form-single">
                        <label>Link admin</label>
                        <input type="text" name="url_admin" placeholder="wp-admin, dashboard, painel interno..." value="<?php Painel::recoverPost('url_admin');?>">
                    </div>

                    <div class="form-single">
                        <label>Repositorio</label>
                        <input type="text" name="url_repositorio" placeholder="GitHub/GitLab" value="<?php Painel::recoverPost('url_repositorio');?>">
                    </div>

                    <div class="form-single">
                        <label>Painel do host</label>
                        <input type="text" name="url_painel_host" placeholder="cPanel, CloudPanel, painel da VPS..." value="<?php Painel::recoverPost('url_painel_host');?>">
                    </div>

                    <div class="form-single">
                        <label>Vencimento dominio</label>
                        <input type="date" name="vencimento_dominio" value="<?php Painel::recoverPost('vencimento_dominio');?>">
                    </div>

                    <div class="form-single">
                        <label>Vencimento hospedagem</label>
                        <input type="date" name="vencimento_hospedagem" value="<?php Painel::recoverPost('vencimento_hospedagem');?>">
                    </div>

                    <div class="form-single">
                        <label>Status</label>
                        <select name="status">
                            <option value="ativo">Ativo</option>
                            <option value="migracao">Migracao</option>
                            <option value="atencao">Atencao</option>
                            <option value="inativo">Inativo</option>
                        </select>
                    </div>

                    <div class="form-single full">
                        <label>Observacoes</label>
                        <textarea name="observacoes" rows="5" placeholder="DNS, Cloudflare, stacks, backups, detalhes tecnicos sem senha."><?php Painel::recoverPost('observacoes');?></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="acao" class="btn-primary"><i class="fas fa-save"></i> Salvar hospedagem</button>
                    <a class="btn-secondary" href="<?php echo INCLUDE_URL_PAINEL?>hospedagens">Ver inventario</a>
                </div>
            </form>
        </div>
    </div>
</div>
