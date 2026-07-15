<?php
Painel::initCrmTables();
$pdo = Mysql::conect();

$etapas = [
    'analise'=>['titulo'=>'Em analise','icone'=>'fa-search','descricao'=>'Escopo e prioridade'],
    'design'=>['titulo'=>'Design','icone'=>'fa-pen-nib','descricao'=>'Fluxo e interface'],
    'construcao'=>['titulo'=>'Construcao','icone'=>'fa-code','descricao'=>'Implementacao'],
    'testes'=>['titulo'=>'Testes','icone'=>'fa-vial','descricao'=>'Revisao e qualidade'],
    'finalizado'=>['titulo'=>'Finalizado','icone'=>'fa-check','descricao'=>'Entregue']
];

$itensPorEtapa = [];
foreach($etapas as $chave=>$etapa){
    $itensPorEtapa[$chave] = [];
}

$sql = $pdo->query("SELECT p.*,c.nome AS cliente_nome,c.empresa AS cliente_empresa
    FROM `crm_projetos` p
    LEFT JOIN `crm_clientes` c ON c.id = p.cliente_id
    WHERE p.status != 'cancelado'
      AND (p.etapa_pipeline != 'finalizado' OR p.finalizado_em IS NULL OR p.finalizado_em >= DATE_SUB(NOW(),INTERVAL 10 MINUTE))
    ORDER BY p.etapa_pipeline,p.ordem_pipeline,p.prazo_entrega IS NULL,p.prazo_entrega,p.id DESC");
foreach($sql->fetchAll() as $projeto){
    $etapa = isset($etapas[$projeto['etapa_pipeline']]) ? $projeto['etapa_pipeline'] : 'analise';
    $itensPorEtapa[$etapa][] = [
        'tipo'=>'projeto',
        'id'=>(int)$projeto['id'],
        'titulo'=>$projeto['nome'],
        'cliente'=>$projeto['cliente_nome'] ? $projeto['cliente_nome'] : 'Sem cliente',
        'contexto'=>$projeto['cliente_empresa'],
        'prioridade'=>'normal',
        'data'=>$projeto['prazo_entrega'],
        'status'=>$projeto['status'],
        'editar'=>INCLUDE_URL_PAINEL.'editar-projeto?id='.(int)$projeto['id']
    ];
}

$totalItens = 0;
foreach($itensPorEtapa as $itens){
    $totalItens += count($itens);
}
?>

<div class="page-shell pipeline-page">
    <div class="page-head pipeline-head">
        <div>
            <span>Fluxo operacional</span>
            <h2>Projetos em andamento</h2>
            <p>Arraste os projetos entre as etapas. Finalizados permanecem no fluxo por 10 minutos.</p>
        </div>
        <div class="page-head-actions">
            <a class="btn-primary" href="<?php echo INCLUDE_URL_PAINEL?>cadastrar-projeto"><i class="fas fa-plus"></i> Novo projeto</a>
        </div>
    </div>

    <div class="pipeline-toolbar projects-only">
        <div class="pipeline-summary">
            <strong><?php echo $totalItens;?></strong>
            <span>projetos no fluxo</span>
        </div>
        <label class="pipeline-search"><i class="fas fa-search"></i><input type="search" placeholder="Buscar no quadro" data-pipeline-search></label>
        <span class="pipeline-save-state" data-pipeline-state><i class="fas fa-cloud"></i> Tudo salvo</span>
    </div>

    <div class="pipeline-board" data-pipeline-board data-endpoint="<?php echo INCLUDE_URL_PAINEL?>pipeline-api.php">
        <?php foreach($etapas as $chave=>$etapa){ ?>
        <section class="pipeline-column pipeline-<?php echo $chave;?>" data-pipeline-stage="<?php echo $chave;?>">
            <div class="pipeline-column-head">
                <span class="pipeline-stage-icon"><i class="fas <?php echo $etapa['icone'];?>"></i></span>
                <div>
                    <h3><?php echo $etapa['titulo'];?></h3>
                    <p><?php echo $etapa['descricao'];?></p>
                </div>
                <strong data-stage-count><?php echo count($itensPorEtapa[$chave]);?></strong>
            </div>
            <div class="pipeline-dropzone" data-pipeline-dropzone>
                <?php foreach($itensPorEtapa[$chave] as $item){
                    $dias = Painel::diasRestantes($item['data']);
                    $classeData = $dias === null ? 'neutral' : ($dias < 0 ? 'danger' : ($dias <= 3 ? 'warning' : 'success'));
                ?>
                <article class="pipeline-card type-<?php echo $item['tipo'];?> priority-<?php echo Painel::esc($item['prioridade']);?>"
                    draggable="true" data-pipeline-card data-type="<?php echo $item['tipo'];?>" data-id="<?php echo $item['id'];?>"
                    data-search="<?php echo Painel::esc(strtolower($item['titulo'].' '.$item['cliente'].' '.$item['contexto']));?>">
                    <div class="pipeline-card-top">
                        <span class="pipeline-kind"><i class="fas fa-layer-group"></i> projeto</span>
                        <a href="<?php echo $item['editar'];?>" title="Editar"><i class="fas fa-pen"></i></a>
                    </div>
                    <h4><?php echo Painel::esc($item['titulo']);?></h4>
                    <p><?php echo Painel::esc($item['cliente']);?></p>
                    <?php if($item['contexto'] != ''){ ?><small><?php echo Painel::esc($item['contexto']);?></small><?php } ?>
                    <footer>
                        <span class="status-badge neutral"><?php echo Painel::esc($item['status']);?></span>
                        <?php if($item['data']){ ?><span class="status-badge <?php echo $classeData;?>"><i class="far fa-calendar"></i> <?php echo Painel::dataBr($item['data']);?></span><?php } ?>
                        <select class="pipeline-stage-select" aria-label="Mover para outra etapa">
                            <?php foreach($etapas as $etapaValor=>$etapaOpcao){ ?><option value="<?php echo $etapaValor;?>" <?php echo $etapaValor == $chave ? 'selected' : '';?>><?php echo $etapaOpcao['titulo'];?></option><?php } ?>
                        </select>
                    </footer>
                </article>
                <?php } ?>
                <div class="pipeline-empty"><i class="fas fa-arrow-down"></i><span>Solte aqui</span></div>
            </div>
        </section>
        <?php } ?>
    </div>
</div>
