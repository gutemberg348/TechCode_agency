<?php
Painel::initCrmTables();
$pdo = Mysql::conect();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = $pdo->prepare("SELECT m.*, c.nome AS cliente_nome, p.nome AS projeto_nome FROM `crm_manutencoes` m LEFT JOIN `crm_clientes` c ON c.id = m.cliente_id LEFT JOIN `crm_projetos` p ON p.id = m.projeto_id WHERE m.id = ?");
$sql->execute([$id]);
$manutencao = $sql->fetch();

if(!$manutencao){
    Painel::redirect(INCLUDE_URL_PAINEL.'manutencoes');
}

if(isset($_GET['concluir_tarefa'])){
    $tarefaId = (int)$_GET['concluir_tarefa'];
    $sql = $pdo->prepare("UPDATE `crm_manutencao_tarefas` SET `status` = 'concluida' WHERE `id` = ? AND `manutencao_id` = ?");
    $sql->execute([$tarefaId,$id]);
    Painel::redirect(INCLUDE_URL_PAINEL.'tarefas-manutencao?id='.$id);
}

if(isset($_GET['reabrir_tarefa'])){
    $tarefaId = (int)$_GET['reabrir_tarefa'];
    $sql = $pdo->prepare("UPDATE `crm_manutencao_tarefas` SET `status` = 'pendente' WHERE `id` = ? AND `manutencao_id` = ?");
    $sql->execute([$tarefaId,$id]);
    Painel::redirect(INCLUDE_URL_PAINEL.'tarefas-manutencao?id='.$id);
}

if(isset($_GET['excluir_tarefa'])){
    $tarefaId = (int)$_GET['excluir_tarefa'];
    $sql = $pdo->prepare("DELETE FROM `crm_manutencao_tarefas` WHERE `id` = ? AND `manutencao_id` = ?");
    $sql->execute([$tarefaId,$id]);
    Painel::redirect(INCLUDE_URL_PAINEL.'tarefas-manutencao?id='.$id);
}

if(isset($_POST['acao'])){
    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);
    $prioridade = $_POST['prioridade'];
    $prazoEntrega = $_POST['prazo_entrega'] != '' ? $_POST['prazo_entrega'] : null;

    if($titulo == ''){
        Painel::alert('erro','Informe a tarefa');
    }else{
        $sql = $pdo->prepare("INSERT INTO `crm_manutencao_tarefas` (`manutencao_id`,`titulo`,`descricao`,`prioridade`,`prazo_entrega`) VALUES (?,?,?,?,?)");
        $sql->execute([$id,$titulo,$descricao,$prioridade,$prazoEntrega]);
        Painel::alert('sucesso','Tarefa adicionada');
        $_POST = [];
    }
}

$sql = $pdo->prepare("SELECT * FROM `crm_manutencao_tarefas` WHERE `manutencao_id` = ? ORDER BY `status` = 'concluida', `prazo_entrega` IS NULL, `prazo_entrega` ASC, `id` DESC");
$sql->execute([$id]);
$tarefas = $sql->fetchAll();

$totalTarefas = count($tarefas);
$tarefasConcluidas = 0;
foreach($tarefas as $tarefa){
    if($tarefa['status'] == 'concluida'){
        $tarefasConcluidas++;
    }
}
?>

<div class="page-shell">
    <div class="page-head">
        <div>
            <span>Tarefas da manutencao</span>
            <h2><?php echo Painel::esc($manutencao['titulo']);?></h2>
            <p><?php echo Painel::esc($manutencao['cliente_nome'] ? $manutencao['cliente_nome'] : 'Sem cliente');?> <?php echo $manutencao['projeto_nome'] != '' ? '- '.Painel::esc($manutencao['projeto_nome']) : '';?></p>
        </div>
        <a class="btn-primary" href="<?php echo INCLUDE_URL_PAINEL?>manutencoes"><i class="fas fa-arrow-left"></i> Voltar</a>
    </div>

    <div class="maintenance-summary">
        <div class="mini-card">
            <span>Modelo</span>
            <strong><?php echo $manutencao['recorrencia'] == 'mensal' ? 'Mensal' : 'Avulsa';?></strong>
            <small><?php echo Painel::esc($manutencao['modelo_cobranca']);?></small>
        </div>
        <div class="mini-card">
            <span>Progresso</span>
            <strong><?php echo $tarefasConcluidas;?>/<?php echo $totalTarefas;?></strong>
            <small>tarefas concluidas</small>
        </div>
        <div class="mini-card">
            <span><?php echo $manutencao['recorrencia'] == 'mensal' ? 'Data mensal' : 'Prazo';?></span>
            <strong><?php echo Painel::dataBr($manutencao['recorrencia'] == 'mensal' ? $manutencao['proxima_cobranca'] : $manutencao['prazo_entrega']);?></strong>
            <small><?php echo $manutencao['recorrencia'] == 'mensal' ? 'ciclo da manutencao' : 'entrega avulsa';?></small>
        </div>
    </div>

    <div class="panel-grid">
        <div class="box-content form-card">
            <div class="section-title">
                <div>
                    <span>Adicionar</span>
                    <h2>Nova tarefa</h2>
                </div>
            </div>

            <form method="post">
                <div class="form-grid">
                    <div class="form-single full">
                        <label>Tarefa *</label>
                        <input type="text" name="titulo" required placeholder="Ex: adicionar secao de depoimentos" value="<?php Painel::recoverPost('titulo');?>">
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
                    <div class="form-single">
                        <label>Prazo da tarefa</label>
                        <input type="date" name="prazo_entrega" value="<?php Painel::recoverPost('prazo_entrega');?>">
                    </div>
                    <div class="form-single full">
                        <label>Detalhes</label>
                        <textarea name="descricao" rows="4" placeholder="Detalhe o que precisa ser feito nessa tarefa."><?php Painel::recoverPost('descricao');?></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="acao" class="btn-primary"><i class="fas fa-plus"></i> Adicionar tarefa</button>
                </div>
            </form>
        </div>

        <div class="box-content crm-card">
            <div class="section-title">
                <div>
                    <span><?php echo $totalTarefas;?> tarefas</span>
                    <h2>Fila da manutencao</h2>
                </div>
            </div>

            <div class="task-list">
                <?php if($totalTarefas == 0){ ?>
                    <div class="empty-state">Nenhuma tarefa nessa manutencao ainda.</div>
                <?php } ?>

                <?php foreach($tarefas as $tarefa){
                    $dias = Painel::diasRestantes($tarefa['prazo_entrega']);
                    $classeDias = 'neutral';
                    $textoDias = '-';

                    if($dias !== null){
                        $classeDias = $dias < 0 ? 'danger' : ($dias <= 2 ? 'warning' : 'success');
                        $textoDias = $dias < 0 ? abs($dias).' dias atras' : ($dias == 0 ? 'hoje' : $dias.' dias');
                    }
                ?>
                    <div class="task-item <?php echo $tarefa['status'] == 'concluida' ? 'done' : ''; ?>">
                        <div>
                            <strong><?php echo Painel::esc($tarefa['titulo']);?></strong>
                            <p><?php echo Painel::esc($tarefa['descricao']);?></p>
                            <div class="task-meta">
                                <span class="status-badge neutral"><?php echo Painel::esc($tarefa['prioridade']);?></span>
                                <span class="status-badge <?php echo $classeDias;?>"><?php echo $textoDias;?></span>
                                <span class="status-badge neutral"><?php echo Painel::esc($tarefa['status']);?></span>
                            </div>
                        </div>
                        <div class="task-actions">
                            <a class="btn-listar edit" href="<?php echo INCLUDE_URL_PAINEL?>editar-tarefa-manutencao?id=<?php echo (int)$tarefa['id'];?>">Editar</a>
                            <?php if($tarefa['status'] == 'concluida'){ ?>
                                <a class="btn-listar pausar" href="<?php echo INCLUDE_URL_PAINEL?>tarefas-manutencao?id=<?php echo $id;?>&reabrir_tarefa=<?php echo (int)$tarefa['id'];?>">Reabrir</a>
                            <?php }else{ ?>
                                <a class="btn-listar renovar" href="<?php echo INCLUDE_URL_PAINEL?>tarefas-manutencao?id=<?php echo $id;?>&concluir_tarefa=<?php echo (int)$tarefa['id'];?>">Concluir</a>
                            <?php } ?>
                            <a class="btn-listar excluir" href="<?php echo INCLUDE_URL_PAINEL?>tarefas-manutencao?id=<?php echo $id;?>&excluir_tarefa=<?php echo (int)$tarefa['id'];?>">Excluir</a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
