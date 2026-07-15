<?php
Painel::initCrmTables();
$pdo = Mysql::conect();
$hoje = date('Y-m-d');
$statusPermitidos = ['pendente','andamento','concluida'];
$prioridadesPermitidas = ['baixa','normal','alta','urgente'];
$etapasTarefas = [
    'pendente'=>['titulo'=>'Pendente','icone'=>'fa-inbox','descricao'=>'Fila para fazer'],
    'andamento'=>['titulo'=>'Em andamento','icone'=>'fa-spinner','descricao'=>'Sendo executada'],
    'concluida'=>['titulo'=>'Concluida','icone'=>'fa-check','descricao'=>'Fechada no dia']
];

$validarData = function($data) use ($hoje){
    if(!is_string($data) || $data == ''){
        return $hoje;
    }

    $dt = DateTime::createFromFormat('Y-m-d',$data);
    return ($dt && $dt->format('Y-m-d') === $data) ? $data : $hoje;
};

$dataSelecionada = $validarData(isset($_GET['data']) ? $_GET['data'] : $hoje);
$dataAnterior = date('Y-m-d',strtotime($dataSelecionada.' -1 day'));
$dataProxima = date('Y-m-d',strtotime($dataSelecionada.' +1 day'));

if(isset($_GET['excluir'])){
    $id = (int)$_GET['excluir'];
    $sql = $pdo->prepare("DELETE FROM `crm_tarefas_dia` WHERE `id` = ?");
    $sql->execute([$id]);
    Painel::redirect(INCLUDE_URL_PAINEL.'tarefas?data='.$dataSelecionada);
}

if(isset($_GET['concluir'])){
    $id = (int)$_GET['concluir'];
    $sql = $pdo->prepare("UPDATE `crm_tarefas_dia` SET `status` = 'concluida' WHERE `id` = ?");
    $sql->execute([$id]);
    Painel::redirect(INCLUDE_URL_PAINEL.'tarefas?data='.$dataSelecionada);
}

if(isset($_GET['andamento'])){
    $id = (int)$_GET['andamento'];
    $sql = $pdo->prepare("UPDATE `crm_tarefas_dia` SET `status` = 'andamento' WHERE `id` = ?");
    $sql->execute([$id]);
    Painel::redirect(INCLUDE_URL_PAINEL.'tarefas?data='.$dataSelecionada);
}

if(isset($_GET['reabrir'])){
    $id = (int)$_GET['reabrir'];
    $sql = $pdo->prepare("UPDATE `crm_tarefas_dia` SET `status` = 'pendente' WHERE `id` = ?");
    $sql->execute([$id]);
    Painel::redirect(INCLUDE_URL_PAINEL.'tarefas?data='.$dataSelecionada);
}

if(isset($_GET['mover']) && isset($_GET['id'])){
    $id = (int)$_GET['id'];
    $direcao = $_GET['mover'] == 'baixo' ? 'baixo' : 'cima';

    $sql = $pdo->prepare("SELECT `id`,`data_tarefa`,`ordem` FROM `crm_tarefas_dia` WHERE `id` = ?");
    $sql->execute([$id]);
    $atual = $sql->fetch();

    if($atual){
        if($direcao == 'cima'){
            $sql = $pdo->prepare("SELECT `id`,`ordem` FROM `crm_tarefas_dia` WHERE `data_tarefa` = ? AND (`ordem` < ? OR (`ordem` = ? AND `id` < ?)) ORDER BY `ordem` DESC, `id` DESC LIMIT 1");
            $sql->execute([$atual['data_tarefa'],$atual['ordem'],$atual['ordem'],$atual['id']]);
        }else{
            $sql = $pdo->prepare("SELECT `id`,`ordem` FROM `crm_tarefas_dia` WHERE `data_tarefa` = ? AND (`ordem` > ? OR (`ordem` = ? AND `id` > ?)) ORDER BY `ordem` ASC, `id` ASC LIMIT 1");
            $sql->execute([$atual['data_tarefa'],$atual['ordem'],$atual['ordem'],$atual['id']]);
        }

        $vizinha = $sql->fetch();
        if($vizinha){
            $sql = $pdo->prepare("UPDATE `crm_tarefas_dia` SET `ordem` = ? WHERE `id` = ?");
            $sql->execute([$vizinha['ordem'],$atual['id']]);
            $sql->execute([$atual['ordem'],$vizinha['id']]);
        }

        $dataSelecionada = $atual['data_tarefa'];
    }

    Painel::redirect(INCLUDE_URL_PAINEL.'tarefas?data='.$dataSelecionada);
}

if(isset($_POST['adicionar_tarefa'])){
    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);
    $feito = trim($_POST['feito']);
    $dataTarefa = $validarData(isset($_POST['data_tarefa']) ? $_POST['data_tarefa'] : $dataSelecionada);
    $prioridade = in_array($_POST['prioridade'],$prioridadesPermitidas,true) ? $_POST['prioridade'] : 'normal';

    if($titulo == ''){
        Painel::alert('erro','Informe a tarefa');
    }else{
        $sql = $pdo->prepare("SELECT COALESCE(MAX(`ordem`),0) + 1 FROM `crm_tarefas_dia` WHERE `data_tarefa` = ?");
        $sql->execute([$dataTarefa]);
        $ordem = (int)$sql->fetchColumn();

        $sql = $pdo->prepare("INSERT INTO `crm_tarefas_dia` (`data_tarefa`,`titulo`,`descricao`,`feito`,`status`,`prioridade`,`ordem`) VALUES (?,?,?,?,?,?,?)");
        $sql->execute([$dataTarefa,$titulo,$descricao,$feito,'pendente',$prioridade,$ordem]);
        Painel::redirect(INCLUDE_URL_PAINEL.'tarefas?data='.$dataTarefa);
    }
}

if(isset($_POST['salvar_tarefa'])){
    $id = (int)$_POST['id'];
    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);
    $feito = trim($_POST['feito']);
    $dataTarefa = $validarData(isset($_POST['data_tarefa']) ? $_POST['data_tarefa'] : $dataSelecionada);
    $status = in_array($_POST['status'],$statusPermitidos,true) ? $_POST['status'] : 'pendente';
    $prioridade = in_array($_POST['prioridade'],$prioridadesPermitidas,true) ? $_POST['prioridade'] : 'normal';

    if($titulo == ''){
        Painel::alert('erro','Informe a tarefa');
    }else{
        $sql = $pdo->prepare("UPDATE `crm_tarefas_dia` SET `data_tarefa`=?,`titulo`=?,`descricao`=?,`feito`=?,`status`=?,`prioridade`=? WHERE `id`=?");
        $sql->execute([$dataTarefa,$titulo,$descricao,$feito,$status,$prioridade,$id]);
        Painel::redirect(INCLUDE_URL_PAINEL.'tarefas?data='.$dataTarefa);
    }
}

$sql = $pdo->prepare("SELECT COUNT(*) FROM `crm_tarefas_dia` WHERE `status` != 'concluida' AND `data_tarefa` != ?");
$sql->execute([$dataSelecionada]);
$pendentesOutrasDatas = (int)$sql->fetchColumn();

$sql = $pdo->prepare("SELECT COUNT(*) FROM `crm_tarefas_dia` WHERE `status` != 'concluida' AND `data_tarefa` < ?");
$sql->execute([$dataSelecionada]);
$pendenciasAntigas = (int)$sql->fetchColumn();

$sql = $pdo->prepare("SELECT * FROM `crm_tarefas_dia` WHERE `status` != 'concluida' AND `data_tarefa` != ? ORDER BY `data_tarefa` ASC, FIELD(`prioridade`,'urgente','alta','normal','baixa'), `ordem` ASC, `id` ASC LIMIT 5");
$sql->execute([$dataSelecionada]);
$tarefasOutrasDatas = $sql->fetchAll();

$sql = $pdo->prepare("SELECT * FROM `crm_tarefas_dia` WHERE `data_tarefa` = ? ORDER BY FIELD(`status`,'pendente','andamento','concluida'), `ordem` ASC, FIELD(`prioridade`,'urgente','alta','normal','baixa'), `id` ASC");
$sql->execute([$dataSelecionada]);
$tarefas = $sql->fetchAll();

$totalTarefas = count($tarefas);
$totalConcluidas = 0;
$totalAndamento = 0;
$totalPendentes = 0;
$tarefasPorEtapa = [];

foreach($etapasTarefas as $chave=>$etapa){
    $tarefasPorEtapa[$chave] = [];
}

foreach($tarefas as $tarefa){
    if($tarefa['status'] == 'concluida'){
        $totalConcluidas++;
    }else if($tarefa['status'] == 'andamento'){
        $totalAndamento++;
    }else{
        $totalPendentes++;
    }

    $statusTarefa = isset($etapasTarefas[$tarefa['status']]) ? $tarefa['status'] : 'pendente';
    $tarefasPorEtapa[$statusTarefa][] = $tarefa;
}

$progresso = $totalTarefas > 0 ? round(($totalConcluidas / $totalTarefas) * 100) : 0;
?>

<div class="page-shell tasks-workspace">
    <div class="page-head">
        <div>
            <span>Agenda de execucao</span>
            <h2>Tarefas do dia</h2>
            <p>Escolha uma data, organize a fila e registre o que ja foi feito em cada tarefa.</p>
        </div>
        <div class="page-head-actions">
            <button type="button" class="btn-primary" data-modal-open="task-new-modal"><i class="fas fa-plus"></i> Nova tarefa</button>
            <button type="button" class="btn-secondary task-fullscreen-toggle" data-toggle-fullscreen><i class="fas fa-expand"></i> Tela cheia</button>
            <a class="btn-secondary" href="<?php echo INCLUDE_URL_PAINEL?>tarefas?data=<?php echo $hoje;?>"><i class="fas fa-calendar-day"></i> Hoje</a>
        </div>
    </div>

    <?php if($pendentesOutrasDatas > 0){ ?>
        <div class="daily-alert">
            <div>
                <strong><?php echo $pendentesOutrasDatas;?> pendencia<?php echo $pendentesOutrasDatas == 1 ? '' : 's';?> em outra data</strong>
                <p><?php echo $pendenciasAntigas > 0 ? $pendenciasAntigas.' atrasada'.($pendenciasAntigas == 1 ? '' : 's').' antes desta data.' : 'Tem tarefa aberta fora desta data selecionada.';?></p>
            </div>
            <div class="daily-alert-list">
                <?php foreach($tarefasOutrasDatas as $tarefaAlerta){ ?>
                    <a href="<?php echo INCLUDE_URL_PAINEL?>tarefas?data=<?php echo Painel::esc($tarefaAlerta['data_tarefa']);?>">
                        <span><?php echo Painel::dataBr($tarefaAlerta['data_tarefa']);?></span>
                        <?php echo Painel::esc($tarefaAlerta['titulo']);?>
                    </a>
                <?php } ?>
            </div>
        </div>
    <?php } ?>

    <div class="task-date-bar">
        <a class="btn-secondary" href="<?php echo INCLUDE_URL_PAINEL?>tarefas?data=<?php echo $dataAnterior;?>"><i class="fas fa-chevron-left"></i> Dia anterior</a>
        <form method="get" class="date-picker-form">
            <input type="date" name="data" value="<?php echo Painel::esc($dataSelecionada);?>">
            <button type="submit" class="btn-primary"><i class="fas fa-search"></i> Abrir data</button>
        </form>
        <a class="btn-secondary" href="<?php echo INCLUDE_URL_PAINEL?>tarefas?data=<?php echo $dataProxima;?>">Proximo dia <i class="fas fa-chevron-right"></i></a>
    </div>

    <div class="maintenance-summary daily-summary">
        <div class="mini-card">
            <span>Data selecionada</span>
            <strong><?php echo Painel::dataBr($dataSelecionada);?></strong>
            <small><?php echo $dataSelecionada == $hoje ? 'hoje' : 'agenda do dia';?></small>
        </div>
        <div class="mini-card">
            <span>Progresso</span>
            <strong><?php echo $progresso;?>%</strong>
            <small><?php echo $totalConcluidas;?> de <?php echo $totalTarefas;?> concluidas</small>
        </div>
        <div class="mini-card">
            <span>Fila aberta</span>
            <strong><?php echo $totalPendentes + $totalAndamento;?></strong>
            <small><?php echo $totalPendentes;?> pendentes / <?php echo $totalAndamento;?> em andamento</small>
        </div>
    </div>

    <div class="box-content crm-card daily-board task-flow-card">
        <div class="section-title">
            <div>
                <span><?php echo $totalTarefas;?> tarefa<?php echo $totalTarefas == 1 ? '' : 's';?></span>
                <h2>Fluxo de <?php echo Painel::dataBr($dataSelecionada);?></h2>
            </div>
            <button type="button" class="btn-secondary" data-modal-open="task-new-modal"><i class="fas fa-plus"></i> Cadastrar</button>
        </div>

        <div class="pipeline-toolbar task-flow-toolbar">
            <div class="pipeline-summary">
                <strong><?php echo $totalTarefas;?></strong>
                <span>tarefas no dia</span>
            </div>
            <label class="pipeline-search"><i class="fas fa-search"></i><input type="search" placeholder="Buscar tarefa" data-pipeline-search></label>
            <span class="pipeline-save-state" data-pipeline-state><i class="fas fa-cloud"></i> Tudo salvo</span>
        </div>

        <div class="pipeline-board daily-task-flow" data-pipeline-board data-endpoint="<?php echo INCLUDE_URL_PAINEL?>pipeline-api.php">
            <?php foreach($etapasTarefas as $statusChave=>$etapa){ ?>
            <section class="pipeline-column task-stage-<?php echo $statusChave;?>" data-pipeline-stage="<?php echo $statusChave;?>">
                <div class="pipeline-column-head">
                    <span class="pipeline-stage-icon"><i class="fas <?php echo $etapa['icone'];?>"></i></span>
                    <div>
                        <h3><?php echo $etapa['titulo'];?></h3>
                        <p><?php echo $etapa['descricao'];?></p>
                    </div>
                    <strong data-stage-count><?php echo count($tarefasPorEtapa[$statusChave]);?></strong>
                </div>
                <div class="pipeline-dropzone" data-pipeline-dropzone>
                    <?php foreach($tarefasPorEtapa[$statusChave] as $tarefa){
                        $classeStatus = $tarefa['status'] == 'concluida' ? 'success' : ($tarefa['status'] == 'andamento' ? 'warning' : 'neutral');
                        $classePrioridade = $tarefa['prioridade'] == 'urgente' || $tarefa['prioridade'] == 'alta' ? 'danger' : 'neutral';
                        $modalId = 'task-modal-'.(int)$tarefa['id'];
                        $descricaoCurta = trim((string)$tarefa['descricao']);
                        $feitoCurto = trim((string)$tarefa['feito']);
                    ?>
                    <article class="pipeline-card task-flow-card-item priority-<?php echo Painel::esc($tarefa['prioridade']);?> <?php echo $tarefa['status'] == 'concluida' ? 'done' : ''; ?>"
                        draggable="true" data-pipeline-card data-type="tarefa" data-id="<?php echo (int)$tarefa['id'];?>"
                        data-search="<?php echo Painel::esc(strtolower($tarefa['titulo'].' '.$tarefa['descricao'].' '.$tarefa['feito'].' '.$tarefa['status'].' '.$tarefa['prioridade']));?>">
                        <div class="pipeline-card-top">
                            <span class="pipeline-kind"><i class="fas fa-clipboard-check"></i> tarefa #<?php echo (int)$tarefa['ordem'];?></span>
                            <button type="button" class="pipeline-card-action" data-modal-open="<?php echo $modalId;?>" title="Abrir tarefa"><i class="fas fa-eye"></i></button>
                        </div>
                        <h4><?php echo Painel::esc($tarefa['titulo']);?></h4>
                        <?php if($descricaoCurta != ''){ ?>
                            <p class="task-snippet"><?php echo Painel::esc($descricaoCurta);?></p>
                        <?php } ?>
                        <?php if($feitoCurto != ''){ ?>
                            <div class="task-done-preview">
                                <span>Feito</span>
                                <p><?php echo Painel::esc($feitoCurto);?></p>
                            </div>
                        <?php } ?>
                        <footer>
                            <span class="status-badge <?php echo $classeStatus;?>" data-task-status-badge><?php echo Painel::esc($tarefa['status']);?></span>
                            <span class="status-badge <?php echo $classePrioridade;?>"><?php echo Painel::esc($tarefa['prioridade']);?></span>
                            <select class="pipeline-stage-select" aria-label="Mover tarefa para outra etapa">
                                <?php foreach($etapasTarefas as $etapaValor=>$etapaOpcao){ ?><option value="<?php echo $etapaValor;?>" <?php echo $etapaValor == $statusChave ? 'selected' : '';?>><?php echo $etapaOpcao['titulo'];?></option><?php } ?>
                            </select>
                        </footer>
                        <div class="task-actions task-actions-compact flow-task-actions">
                            <?php if($tarefa['status'] != 'andamento' && $tarefa['status'] != 'concluida'){ ?>
                                <a class="btn-listar pausar" href="<?php echo INCLUDE_URL_PAINEL?>tarefas?data=<?php echo $dataSelecionada;?>&andamento=<?php echo (int)$tarefa['id'];?>">Fazendo</a>
                            <?php } ?>
                            <?php if($tarefa['status'] == 'concluida'){ ?>
                                <a class="btn-listar pausar" href="<?php echo INCLUDE_URL_PAINEL?>tarefas?data=<?php echo $dataSelecionada;?>&reabrir=<?php echo (int)$tarefa['id'];?>">Reabrir</a>
                            <?php }else{ ?>
                                <a class="btn-listar renovar" href="<?php echo INCLUDE_URL_PAINEL?>tarefas?data=<?php echo $dataSelecionada;?>&concluir=<?php echo (int)$tarefa['id'];?>">Concluir</a>
                            <?php } ?>
                            <a class="btn-listar excluir" href="<?php echo INCLUDE_URL_PAINEL?>tarefas?data=<?php echo $dataSelecionada;?>&excluir=<?php echo (int)$tarefa['id'];?>">Excluir</a>
                        </div>
                    </article>

                    <div class="crm-modal" id="<?php echo $modalId;?>" aria-hidden="true">
                        <div class="crm-modal-backdrop" data-modal-close></div>
                        <div class="crm-modal-panel crm-modal-wide" role="dialog" aria-modal="true" aria-labelledby="<?php echo $modalId;?>-title">
                            <div class="crm-modal-head">
                                <div>
                                    <span>Tarefa #<?php echo (int)$tarefa['ordem'];?></span>
                                    <h2 id="<?php echo $modalId;?>-title"><?php echo Painel::esc($tarefa['titulo']);?></h2>
                                </div>
                                <button type="button" class="modal-close" data-modal-close><i class="fas fa-times"></i></button>
                            </div>

                            <form method="post" class="task-modal-form">
                                <input type="hidden" name="id" value="<?php echo (int)$tarefa['id'];?>">
                                <div class="form-grid">
                                    <div class="form-single full">
                                        <label>Tarefa *</label>
                                        <input type="text" name="titulo" required value="<?php echo Painel::esc($tarefa['titulo']);?>">
                                    </div>
                                    <div class="form-single">
                                        <label>Data</label>
                                        <input type="date" name="data_tarefa" value="<?php echo Painel::esc($tarefa['data_tarefa']);?>">
                                    </div>
                                    <div class="form-single">
                                        <label>Status</label>
                                        <select name="status">
                                            <option value="pendente" <?php echo $tarefa['status'] == 'pendente' ? 'selected' : ''; ?>>Pendente</option>
                                            <option value="andamento" <?php echo $tarefa['status'] == 'andamento' ? 'selected' : ''; ?>>Em andamento</option>
                                            <option value="concluida" <?php echo $tarefa['status'] == 'concluida' ? 'selected' : ''; ?>>Concluida</option>
                                        </select>
                                    </div>
                                    <div class="form-single">
                                        <label>Prioridade</label>
                                        <select name="prioridade">
                                            <option value="normal" <?php echo $tarefa['prioridade'] == 'normal' ? 'selected' : ''; ?>>Normal</option>
                                            <option value="alta" <?php echo $tarefa['prioridade'] == 'alta' ? 'selected' : ''; ?>>Alta</option>
                                            <option value="urgente" <?php echo $tarefa['prioridade'] == 'urgente' ? 'selected' : ''; ?>>Urgente</option>
                                            <option value="baixa" <?php echo $tarefa['prioridade'] == 'baixa' ? 'selected' : ''; ?>>Baixa</option>
                                        </select>
                                    </div>
                                    <div class="form-single full">
                                        <label>Detalhes / o que precisa ser feito</label>
                                        <textarea name="descricao" rows="5" placeholder="Explique o que precisa ser feito nessa tarefa."><?php echo Painel::esc($tarefa['descricao']);?></textarea>
                                    </div>
                                    <div class="form-single full">
                                        <label>O que ja fiz</label>
                                        <textarea name="feito" rows="5" placeholder="Ex: fiz layout, falta integrar formulario."><?php echo Painel::esc($tarefa['feito']);?></textarea>
                                    </div>
                                </div>

                                <div class="form-actions modal-actions">
                                    <button type="submit" name="salvar_tarefa" class="btn-primary"><i class="fas fa-save"></i> Salvar</button>
                                    <?php if($tarefa['status'] == 'concluida'){ ?>
                                        <a class="btn-secondary" href="<?php echo INCLUDE_URL_PAINEL?>tarefas?data=<?php echo $dataSelecionada;?>&reabrir=<?php echo (int)$tarefa['id'];?>">Reabrir</a>
                                    <?php }else{ ?>
                                        <a class="btn-secondary" href="<?php echo INCLUDE_URL_PAINEL?>tarefas?data=<?php echo $dataSelecionada;?>&concluir=<?php echo (int)$tarefa['id'];?>">Marcar concluida</a>
                                    <?php } ?>
                                    <button type="button" class="btn-secondary" data-modal-close>Fechar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php } ?>
                    <div class="pipeline-empty"><i class="fas fa-arrow-down"></i><span>Solte aqui</span></div>
                </div>
            </section>
            <?php } ?>
        </div>
    </div>
</div>

<div class="crm-modal" id="task-new-modal" aria-hidden="true">
    <div class="crm-modal-backdrop" data-modal-close></div>
    <div class="crm-modal-panel crm-modal-wide" role="dialog" aria-modal="true" aria-labelledby="task-new-title">
        <div class="crm-modal-head">
            <div>
                <span>Novo item</span>
                <h2 id="task-new-title">Cadastrar tarefa</h2>
            </div>
            <button type="button" class="modal-close" data-modal-close><i class="fas fa-times"></i></button>
        </div>

        <form method="post">
            <div class="form-grid">
                <div class="form-single full">
                    <label>Tarefa *</label>
                    <input type="text" name="titulo" required placeholder="Ex: finalizar proposta do cliente X" value="<?php Painel::recoverPost('titulo');?>">
                </div>
                <div class="form-single">
                    <label>Data da tarefa</label>
                    <input type="date" name="data_tarefa" value="<?php echo Painel::esc($dataSelecionada);?>">
                </div>
                <div class="form-single">
                    <label>Prioridade</label>
                    <select name="prioridade">
                        <option value="normal">Normal</option>
                        <option value="alta">Alta</option>
                        <option value="urgente">Urgente</option>
                        <option value="baixa">Baixa</option>
                    </select>
                </div>
                <div class="form-single full">
                    <label>Detalhes</label>
                    <textarea name="descricao" rows="5" placeholder="O que precisa ser feito?"><?php Painel::recoverPost('descricao');?></textarea>
                </div>
                <div class="form-single full">
                    <label>O que ja fiz</label>
                    <textarea name="feito" rows="4" placeholder="Opcional: anote algum progresso inicial."><?php Painel::recoverPost('feito');?></textarea>
                </div>
            </div>

            <div class="form-actions modal-actions">
                <button type="submit" name="adicionar_tarefa" class="btn-primary"><i class="fas fa-plus"></i> Adicionar na lista</button>
                <button type="button" class="btn-secondary" data-modal-close>Cancelar</button>
            </div>
        </form>
    </div>
</div>
