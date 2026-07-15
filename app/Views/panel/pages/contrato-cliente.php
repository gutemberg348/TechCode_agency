<?php
Painel::initCrmTables();
$pdo = Mysql::conect();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = $pdo->prepare("SELECT * FROM `crm_clientes` WHERE `id` = ?");
$sql->execute([$id]);
$cliente = $sql->fetch();

if(!$cliente){
    Painel::redirect(INCLUDE_URL_PAINEL.'clientes-crm');
}

if(isset($_POST['acao'])){
    if(!Painel::contratoValidate($_FILES['contrato_arquivo'])){
        Painel::alert('erro','Contrato invalido. Envie PDF, JPG, PNG ou WEBP com ate 10MB');
    }else{
        $contratoArquivo = Painel::uploadContrato($_FILES['contrato_arquivo']);

        if($contratoArquivo === false || $contratoArquivo == ''){
            Painel::alert('erro','Selecione um arquivo para salvar');
        }else{
            if($cliente['contrato_arquivo'] != ''){
                Painel::deleteContrato($cliente['contrato_arquivo']);
            }

            $sql = $pdo->prepare("UPDATE `crm_clientes` SET `contrato_arquivo` = ? WHERE `id` = ?");
            $sql->execute([$contratoArquivo,$id]);
            Painel::redirect(INCLUDE_URL_PAINEL.'contrato-cliente?id='.$id);
        }
    }
}

$sql = $pdo->prepare("SELECT * FROM `crm_clientes` WHERE `id` = ?");
$sql->execute([$id]);
$cliente = $sql->fetch();
?>

<div class="page-shell">
    <div class="page-head">
        <div>
            <span>Contrato assinado</span>
            <h2><?php echo Painel::esc($cliente['nome']);?></h2>
            <p>Anexe PDF ou imagem do contrato assinado. Maximo de 10MB.</p>
        </div>
        <a class="btn-primary" href="<?php echo INCLUDE_URL_PAINEL?>clientes-crm"><i class="fas fa-arrow-left"></i> Voltar</a>
    </div>

    <div class="box-user">
        <div class="box-content form-card">
            <div class="contract-current">
                <div>
                    <span>Arquivo atual</span>
                    <strong><?php echo $cliente['contrato_arquivo'] != '' ? 'Contrato salvo' : 'Nenhum contrato anexado';?></strong>
                </div>
                <?php if($cliente['contrato_arquivo'] != ''){ ?>
                    <a class="contract-link" href="<?php echo INCLUDE_URL_PAINEL.Painel::esc($cliente['contrato_arquivo']);?>" target="_blank"><i class="fas fa-file-signature"></i> Abrir contrato</a>
                <?php } ?>
            </div>

            <form method="post" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-single full">
                        <label>Enviar contrato assinado</label>
                        <input type="file" name="contrato_arquivo" accept=".pdf,.jpg,.jpeg,.png,.webp" required>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="acao" class="btn-primary"><i class="fas fa-upload"></i> Salvar contrato</button>
                    <a class="btn-secondary" href="<?php echo INCLUDE_URL_PAINEL?>clientes-crm">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
