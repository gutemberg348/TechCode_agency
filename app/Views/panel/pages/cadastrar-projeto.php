<?php
Painel::initCrmTables();
$pdo = Mysql::conect();

$clientes = $pdo->query("SELECT `id`,`nome`,`empresa` FROM `crm_clientes` ORDER BY `nome` ASC")->fetchAll();
$clienteSelecionado = isset($_GET['cliente']) ? (int)$_GET['cliente'] : 0;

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
        $sql = $pdo->prepare("INSERT INTO `crm_projetos` (`cliente_id`,`nome`,`descricao`,`status`,`etapa_pipeline`,`finalizado_em`,`data_inicio`,`prazo_entrega`,`valor`,`url_projeto`,`url_admin`,`url_repositorio`,`url_design`,`hospedagem_resumo`) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $sql->execute([$clienteId,$nome,$descricao,$status,$projetoFinalizado ? 'finalizado' : 'analise',$projetoFinalizado ? date('Y-m-d H:i:s') : null,$dataInicio,$prazoEntrega,$valor,$urlProjeto,$urlAdmin,$urlRepositorio,$urlDesign,$hospedagemResumo]);
        Painel::alert('sucesso','Projeto cadastrado com prazo no CRM');
        $_POST = [];
    }
}
?>

<div class="page-shell">
    <div class="page-head">
        <div>
            <span>Esteira de entregas</span>
            <h2>Cadastrar projeto</h2>
            <p>Registre prazo, links do projeto, repositorio e onde ele esta hospedado.</p>
        </div>
        <a class="btn-primary" href="<?php echo INCLUDE_URL_PAINEL?>projetos"><i class="fas fa-list"></i> Ver projetos</a>
    </div>

    <div class="box-user">
        <div class="box-content form-card">
            <?php if(count($clientes) == 0){ ?>
                <div class="notice-inline">
                    Cadastre um cliente antes para vincular projetos com mais controle.
                    <a href="<?php echo INCLUDE_URL_PAINEL?>cadastrar-cliente">Cadastrar cliente</a>
                </div>
            <?php } ?>

            <form method="post">
                <div class="form-grid">
                    <div class="form-single">
                        <label>Cliente</label>
                        <select name="cliente_id">
                            <option value="">Sem cliente vinculado</option>
                            <?php foreach($clientes as $cliente){ ?>
                            <option value="<?php echo (int)$cliente['id'];?>" <?php echo $clienteSelecionado == (int)$cliente['id'] ? 'selected' : ''; ?>>
                                <?php echo Painel::esc($cliente['nome']);?> <?php echo $cliente['empresa'] != '' ? '- '.Painel::esc($cliente['empresa']) : '';?>
                            </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-single">
                        <label>Nome do projeto *</label>
                        <input type="text" name="nome" required placeholder="Site, CRM, automacao..." value="<?php Painel::recoverPost('nome');?>">
                    </div>

                    <div class="form-single">
                        <label>Status</label>
                        <select name="status">
                            <option value="planejamento">Planejamento</option>
                            <option value="producao">Producao</option>
                            <option value="revisao">Revisao</option>
                            <option value="entregue">Entregue</option>
                            <option value="pausado">Pausado</option>
                            <option value="cancelado">Cancelado</option>
                        </select>
                    </div>

                    <div class="form-single">
                        <label>Valor do projeto</label>
                        <input type="text" name="valor" placeholder="Ex: 2500,00" value="<?php Painel::recoverPost('valor');?>">
                    </div>

                    <div class="form-single">
                        <label>Inicio</label>
                        <input type="date" name="data_inicio" value="<?php Painel::recoverPost('data_inicio');?>">
                    </div>

                    <div class="form-single">
                        <label>Prazo de entrega</label>
                        <input type="date" name="prazo_entrega" value="<?php Painel::recoverPost('prazo_entrega');?>">
                    </div>

                    <div class="form-single">
                        <label>Link do site/projeto</label>
                        <input type="text" name="url_projeto" placeholder="https://site.com" value="<?php Painel::recoverPost('url_projeto');?>">
                    </div>

                    <div class="form-single">
                        <label>Link admin/painel</label>
                        <input type="text" name="url_admin" placeholder="https://site.com/admin" value="<?php Painel::recoverPost('url_admin');?>">
                    </div>

                    <div class="form-single">
                        <label>Repositorio</label>
                        <input type="text" name="url_repositorio" placeholder="GitHub, GitLab..." value="<?php Painel::recoverPost('url_repositorio');?>">
                    </div>

                    <div class="form-single">
                        <label>Design / briefing</label>
                        <input type="text" name="url_design" placeholder="Figma, Drive, documento..." value="<?php Painel::recoverPost('url_design');?>">
                    </div>

                    <div class="form-single full">
                        <label>Hospedagem resumida</label>
                        <input type="text" name="hospedagem_resumo" placeholder="Ex: VPS Hostinger, cPanel, Cloudflare, Vercel..." value="<?php Painel::recoverPost('hospedagem_resumo');?>">
                    </div>

                    <div class="form-single full">
                        <label>Descricao / escopo</label>
                        <textarea name="descricao" rows="5" placeholder="Escopo, etapas, entregaveis e observacoes do cliente."><?php Painel::recoverPost('descricao');?></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="acao" class="btn-primary"><i class="fas fa-save"></i> Salvar projeto</button>
                    <a class="btn-secondary" href="<?php echo INCLUDE_URL_PAINEL?>clientes-crm">Ver clientes</a>
                </div>
            </form>
        </div>
    </div>
</div>
