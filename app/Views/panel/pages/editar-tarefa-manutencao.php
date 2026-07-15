<?php
Painel::initCrmTables();
$pdo = Mysql::conect();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = $pdo->prepare("SELECT t.*, m.titulo AS manutencao_titulo FROM `crm_manutencao_tarefas` t INNER JOIN `crm_manutencoes` m ON m.id = t.manutencao_id WHERE t.id = ?");
$sql->execute([$id]);
$tarefa = $sql->fetch();

if(!$tarefa){
    Painel::redirect(INCLUDE_URL_PAINEL.'manutencoes');
}

if(isset($_POST['acao'])){
    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);
    $status = $_POST['status'];
    $prioridade = $_POST['prioridade'];
    $prazoEntrega = $_POST['prazo_entrega'] != '' ? $_POST['prazo_entrega'] : null;

    if($titulo == ''){
        Painel::alert('erro','Informe a tarefa');
    }else{
        $sql = $pdo->prepare("UPDATE `crm_manutencao_tarefas` SET `titulo`=?,`descricao`=?,`status`=?,`prioridade`=?,`prazo_entrega`=? WHERE `id`=?");
        $sql->execute([$titulo,$descricao,$status,$prioridade,$prazoEntrega,$id]);
        Painel::alert('sucesso','Tarefa atualizada');

        $sql = $pdo->prepare("SELECT t.*, m.titulo AS manutencao_titulo FROM `crm_manutencao_tarefas` t INNER JOIN `crm_manutencoes` m ON m.id = t.manutencao_id WHERE t.id = ?");
        $sql->execute([$id]);
        $tarefa = $sql->fetch();
    }
}
?>

<div class="page-shell">
    <div class="page-head">
        <div>
            <span>Editar tarefa</span>
            <h2><?php echo Painel::esc($tarefa['titulo']);?></h2>
            <p><?php echo Painel::esc($tarefa['manutencao_titulo']);?></p>
        </div>
        <a class="btn-primary" href="<?php echo INCLUDE_URL_PAINEL?>tarefas-manutencao?id=<?php echo (int)$tarefa['manutencao_id'];?>"><i class="fas fa-arrow-left"></i> Voltar</a>
    </div>

    <div class="box-user">
        <div class="box-content form-card">
            <form method="post">
                <div class="form-grid">
                    <div class="form-single full">
                        <label>Tarefa *</label>
                        <input type="text" name="titulo" required value="<?php echo Painel::esc($tarefa['titulo']);?>">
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

                    <div class="form-single">
                        <label>Prazo</label>
                        <input type="date" name="prazo_entrega" value="<?php echo Painel::esc($tarefa['prazo_entrega']);?>">
                    </div>

                    <div class="form-single full">
                        <label>Detalhes</label>
                        <textarea name="descricao" rows="5"><?php echo Painel::esc($tarefa['descricao']);?></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="acao" class="btn-primary"><i class="fas fa-save"></i> Salvar tarefa</button>
                </div>
            </form>
        </div>
    </div>
</div>
