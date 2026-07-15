<?php
Painel::initCrmTables();
$pdo = Mysql::conect();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = $pdo->prepare("SELECT m.*, c.nome AS cliente_nome, p.nome AS projeto_nome FROM `crm_manutencoes` m LEFT JOIN `crm_clientes` c ON c.id = m.cliente_id LEFT JOIN `crm_projetos` p ON p.id = m.projeto_id WHERE m.`id` = ?");
$sql->execute([$id]);
$manutencao = $sql->fetch();

if(!$manutencao){
    Painel::redirect(INCLUDE_URL_PAINEL.'manutencoes');
}

if(isset($_POST['acao'])){
    if(!Painel::contratoValidate($_FILES['contrato_arquivo'])){
        Painel::alert('erro','Contrato invalido. Envie PDF, JPG, PNG ou WEBP com ate 10MB');
    }else{
        $contratoArquivo = Painel::uploadContrato($_FILES['contrato_arquivo']);

        if($contratoArquivo === false || $contratoArquivo == ''){
            Painel::alert('erro','Selecione um arquivo para salvar');
        }else{
            if($manutencao['contrato_arquivo'] != ''){
                Painel::deleteContrato($manutencao['contrato_arquivo']);
            }

            $sql = $pdo->prepare("UPDATE `crm_manutencoes` SET `contrato_arquivo` = ? WHERE `id` = ?");
            $sql->execute([$contratoArquivo,$id]);
            Painel::redirect(INCLUDE_URL_PAINEL.'contrato-manutencao?id='.$id);
        }
    }
}

$sql = $pdo->prepare("SELECT m.*, c.nome AS cliente_nome, p.nome AS projeto_nome FROM `crm_manutencoes` m LEFT JOIN `crm_clientes` c ON c.id = m.cliente_id LEFT JOIN `crm_projetos` p ON p.id = m.projeto_id WHERE m.`id` = ?");
$sql->execute([$id]);
$manutencao = $sql->fetch();
?>

<div class="page-shell">
    <div class="page-head">
        <div>
            <span>Contrato opcional da manutencao</span>
            <h2><?php echo Painel::esc($manutencao['titulo']);?></h2>
            <p><?php echo Painel::esc($manutencao['cliente_nome'] ? $manutencao['cliente_nome'] : 'Sem cliente');?> <?php echo $manutencao['projeto_nome'] != '' ? '- '.Painel::esc($manutencao['projeto_nome']) : '';?></p>
        </div>
        <a class="btn-primary" href="<?php echo INCLUDE_URL_PAINEL?>manutencoes"><i class="fas fa-arrow-left"></i> Voltar</a>
    </div>

    <div class="box-user">
        <div class="box-content form-card">
            <div class="contract-current">
                <div>
                    <span>Arquivo atual</span>
                    <strong><?php echo $manutencao['contrato_arquivo'] != '' ? 'Contrato salvo' : 'Sem contrato anexado';?></strong>
                </div>
                <?php if($manutencao['contrato_arquivo'] != ''){ ?>
                    <a class="contract-link" href="<?php echo INCLUDE_URL_PAINEL.Painel::esc($manutencao['contrato_arquivo']);?>" target="_blank"><i class="fas fa-file-signature"></i> Abrir contrato</a>
                <?php } ?>
            </div>

            <form method="post" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-single full">
                        <label>Enviar contrato / aceite da manutencao</label>
                        <input type="file" name="contrato_arquivo" accept=".pdf,.jpg,.jpeg,.png,.webp" required>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="acao" class="btn-primary"><i class="fas fa-upload"></i> Salvar contrato</button>
                    <a class="btn-secondary" href="<?php echo INCLUDE_URL_PAINEL?>manutencoes">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
