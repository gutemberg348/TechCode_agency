<?php
Painel::initCrmTables();
$pdo = Mysql::conect();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$clientes = $pdo->query("SELECT `id`,`nome`,`empresa` FROM `crm_clientes` ORDER BY `nome` ASC")->fetchAll();

$sql = $pdo->prepare("SELECT * FROM `crm_projetos` WHERE `id` = ?");
$sql->execute([$id]);
$projeto = $sql->fetch();

if(!$projeto){
    Painel::redirect(INCLUDE_URL_PAINEL.'projetos');
}

if(isset($_POST['acao'])){
    $clienteId = $_POST['cliente_id'] != '' ? (int)$_POST['cliente_id'] : null;
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $status = $_POST['status'];
    $dataInicio = $_POST['data_inicio'] != '' ? $_POST['data_inicio'] : null;
    $prazoEntrega = $_POST['prazo_entrega'] != '' ? $_POST['prazo_entrega'] : null;
    $valor = Painel::moneyToDb($_POST['valor']);
    $urlProjeto = trim($_POST['url_projeto']);
    $urlAdmin = trim($_POST['url_admin']);
    $urlRepositorio = trim($_POST['url_repositorio']);
    $urlDesign = trim($_POST['url_design']);
    $hospedagemResumo = trim($_POST['hospedagem_resumo']);

    if($nome == ''){
        Painel::alert('erro','Informe o nome do projeto');
    }else{
        $projetoFinalizado = in_array($status,['entregue','cancelado'],true);
        $sql = $pdo->prepare("UPDATE `crm_projetos` SET `cliente_id`=?,`nome`=?,`descricao`=?,`status`=?,`etapa_pipeline`=CASE WHEN ?=1 THEN 'finalizado' WHEN `etapa_pipeline`='finalizado' THEN 'analise' ELSE `etapa_pipeline` END,`finalizado_em`=CASE WHEN ?=1 THEN COALESCE(`finalizado_em`,NOW()) ELSE NULL END,`data_inicio`=?,`prazo_entrega`=?,`valor`=?,`url_projeto`=?,`url_admin`=?,`url_repositorio`=?,`url_design`=?,`hospedagem_resumo`=? WHERE `id`=?");
        $sql->execute([$clienteId,$nome,$descricao,$status,$projetoFinalizado ? 1 : 0,$projetoFinalizado ? 1 : 0,$dataInicio,$prazoEntrega,$valor,$urlProjeto,$urlAdmin,$urlRepositorio,$urlDesign,$hospedagemResumo,$id]);
        Painel::alert('sucesso','Projeto atualizado');

        $sql = $pdo->prepare("SELECT * FROM `crm_projetos` WHERE `id` = ?");
        $sql->execute([$id]);
        $projeto = $sql->fetch();
    }
}
?>

<div class="page-shell">
    <div class="page-head">
        <div>
            <span>Editar projeto</span>
            <h2><?php echo Painel::esc($projeto['nome']);?></h2>
            <p>Atualize cliente, links, prazo, valor, status e hospedagem resumida.</p>
        </div>
        <a class="btn-primary" href="<?php echo INCLUDE_URL_PAINEL?>projetos"><i class="fas fa-arrow-left"></i> Voltar</a>
    </div>

    <div class="box-user">
        <div class="box-content form-card">
            <form method="post">
                <div class="form-grid">
                    <div class="form-single">
                        <label>Cliente</label>
                        <select name="cliente_id">
                            <option value="">Sem cliente vinculado</option>
                            <?php foreach($clientes as $cliente){ ?>
                                <option value="<?php echo (int)$cliente['id'];?>" <?php echo (int)$projeto['cliente_id'] == (int)$cliente['id'] ? 'selected' : ''; ?>>
                                    <?php echo Painel::esc($cliente['nome']);?> <?php echo $cliente['empresa'] != '' ? '- '.Painel::esc($cliente['empresa']) : '';?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-single">
                        <label>Nome do projeto *</label>
                        <input type="text" name="nome" required value="<?php echo Painel::esc($projeto['nome']);?>">
                    </div>

                    <div class="form-single">
                        <label>Status</label>
                        <select name="status">
                            <option value="planejamento" <?php echo $projeto['status'] == 'planejamento' ? 'selected' : ''; ?>>Planejamento</option>
                            <option value="producao" <?php echo $projeto['status'] == 'producao' ? 'selected' : ''; ?>>Producao</option>
                            <option value="revisao" <?php echo $projeto['status'] == 'revisao' ? 'selected' : ''; ?>>Revisao</option>
                            <option value="entregue" <?php echo $projeto['status'] == 'entregue' ? 'selected' : ''; ?>>Entregue</option>
                            <option value="pausado" <?php echo $projeto['status'] == 'pausado' ? 'selected' : ''; ?>>Pausado</option>
                            <option value="cancelado" <?php echo $projeto['status'] == 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                        </select>
                    </div>

                    <div class="form-single">
                        <label>Valor do projeto</label>
                        <input type="text" name="valor" value="<?php echo $projeto['valor'] > 0 ? number_format($projeto['valor'],2,',','.') : '';?>">
                    </div>

                    <div class="form-single">
                        <label>Inicio</label>
                        <input type="date" name="data_inicio" value="<?php echo Painel::esc($projeto['data_inicio']);?>">
                    </div>

                    <div class="form-single">
                        <label>Prazo de entrega</label>
                        <input type="date" name="prazo_entrega" value="<?php echo Painel::esc($projeto['prazo_entrega']);?>">
                    </div>

                    <div class="form-single">
                        <label>Link do site/projeto</label>
                        <input type="text" name="url_projeto" value="<?php echo Painel::esc($projeto['url_projeto']);?>">
                    </div>

                    <div class="form-single">
                        <label>Link admin/painel</label>
                        <input type="text" name="url_admin" value="<?php echo Painel::esc($projeto['url_admin']);?>">
                    </div>

                    <div class="form-single">
                        <label>Repositorio</label>
                        <input type="text" name="url_repositorio" value="<?php echo Painel::esc($projeto['url_repositorio']);?>">
                    </div>

                    <div class="form-single">
                        <label>Design / briefing</label>
                        <input type="text" name="url_design" value="<?php echo Painel::esc($projeto['url_design']);?>">
                    </div>

                    <div class="form-single full">
                        <label>Hospedagem resumida</label>
                        <input type="text" name="hospedagem_resumo" value="<?php echo Painel::esc($projeto['hospedagem_resumo']);?>">
                    </div>

                    <div class="form-single full">
                        <label>Descricao / escopo</label>
                        <textarea name="descricao" rows="5"><?php echo Painel::esc($projeto['descricao']);?></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="acao" class="btn-primary"><i class="fas fa-save"></i> Salvar alteracoes</button>
                    <a class="btn-secondary" href="<?php echo INCLUDE_URL_PAINEL?>cadastrar-hospedagem?cliente=<?php echo (int)$projeto['cliente_id'];?>&projeto=<?php echo (int)$projeto['id'];?>">Hospedagem</a>
                </div>
            </form>
        </div>
    </div>
</div>
