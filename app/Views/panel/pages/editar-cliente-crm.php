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
    $nome = trim($_POST['nome']);
    $empresa = trim($_POST['empresa']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $plano = trim($_POST['plano']);
    $modeloPagamento = $_POST['modelo_pagamento'];
    $valorMensalidade = $modeloPagamento == 'mensalidade' ? Painel::moneyToDb(isset($_POST['valor_mensalidade']) ? $_POST['valor_mensalidade'] : '') : 0;
    $vencimentoPost = isset($_POST['vencimento_mensalidade']) ? $_POST['vencimento_mensalidade'] : '';
    $vencimentoMensalidade = ($modeloPagamento == 'mensalidade' && $vencimentoPost != '') ? $vencimentoPost : null;
    $status = $_POST['status'];
    $observacoes = trim($_POST['observacoes']);
    $contratoArquivo = $cliente['contrato_arquivo'];
    $arquivoContrato = isset($_FILES['contrato_arquivo']) ? $_FILES['contrato_arquivo'] : ['error'=>UPLOAD_ERR_NO_FILE];

    if($nome == ''){
        Painel::alert('erro','Informe o nome do cliente');
    }else if(!Painel::contratoValidate($arquivoContrato)){
        Painel::alert('erro','Contrato invalido. Envie PDF, JPG, PNG ou WEBP com ate 10MB');
    }else{
        if($arquivoContrato['error'] != UPLOAD_ERR_NO_FILE){
            $novoContrato = Painel::uploadContrato($arquivoContrato);
            if($novoContrato === false){
                Painel::alert('erro','Nao foi possivel salvar o contrato');
            }else{
                if($contratoArquivo != ''){
                    Painel::deleteContrato($contratoArquivo);
                }
                $contratoArquivo = $novoContrato;
            }
        }

        if(!isset($novoContrato) || $novoContrato !== false){
            $sql = $pdo->prepare("UPDATE `crm_clientes` SET `nome`=?,`empresa`=?,`email`=?,`telefone`=?,`plano`=?,`modelo_pagamento`=?,`valor_mensalidade`=?,`vencimento_mensalidade`=?,`contrato_arquivo`=?,`status`=?,`observacoes`=? WHERE `id`=?");
            $sql->execute([$nome,$empresa,$email,$telefone,$plano,$modeloPagamento,$valorMensalidade,$vencimentoMensalidade,$contratoArquivo,$status,$observacoes,$id]);
            if($modeloPagamento == 'mensalidade'){
                Painel::garantirManutencaoMensalCliente($id,$valorMensalidade,$vencimentoMensalidade);
            }

            $mensagemSucesso = $modeloPagamento == 'mensalidade' ? 'Cliente atualizado e manutencao mensal sincronizada.' : 'Cliente atualizado';
            Painel::alert('sucesso',$mensagemSucesso);

            $sql = $pdo->prepare("SELECT * FROM `crm_clientes` WHERE `id` = ?");
            $sql->execute([$id]);
            $cliente = $sql->fetch();
        }
    }
}
?>

<div class="page-shell">
    <div class="page-head">
        <div>
            <span>Editar cliente</span>
            <h2><?php echo Painel::esc($cliente['nome']);?></h2>
            <p>Atualize contato, pagamento, data da manutencao mensal, status e contrato.</p>
        </div>
        <a class="btn-primary" href="<?php echo INCLUDE_URL_PAINEL?>clientes-crm"><i class="fas fa-arrow-left"></i> Voltar</a>
    </div>

    <div class="box-user">
        <div class="box-content form-card">
            <form method="post" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-single">
                        <label>Nome do cliente *</label>
                        <input type="text" name="nome" required value="<?php echo Painel::esc($cliente['nome']);?>">
                    </div>

                    <div class="form-single">
                        <label>Empresa / marca</label>
                        <input type="text" name="empresa" value="<?php echo Painel::esc($cliente['empresa']);?>">
                    </div>

                    <div class="form-single">
                        <label>Email</label>
                        <input type="text" name="email" value="<?php echo Painel::esc($cliente['email']);?>">
                    </div>

                    <div class="form-single">
                        <label>WhatsApp</label>
                        <input type="text" name="telefone" value="<?php echo Painel::esc($cliente['telefone']);?>">
                    </div>

                    <div class="form-single">
                        <label>Plano / contrato</label>
                        <input type="text" name="plano" value="<?php echo Painel::esc($cliente['plano']);?>">
                    </div>

                    <div class="form-single">
                        <label>Modelo de pagamento</label>
                        <select name="modelo_pagamento">
                            <option value="mensalidade" <?php echo $cliente['modelo_pagamento'] == 'mensalidade' ? 'selected' : ''; ?>>Com mensalidade</option>
                            <option value="projeto_unico" <?php echo $cliente['modelo_pagamento'] == 'projeto_unico' ? 'selected' : ''; ?>>Projeto avulso</option>
                            <option value="sem_recorrencia" <?php echo $cliente['modelo_pagamento'] == 'sem_recorrencia' ? 'selected' : ''; ?>>Sem recorrencia</option>
                        </select>
                    </div>

                    <div class="form-single">
                        <label>Valor mensal da manutencao</label>
                        <input type="text" name="valor_mensalidade" value="<?php echo $cliente['valor_mensalidade'] > 0 ? number_format($cliente['valor_mensalidade'],2,',','.') : '';?>">
                    </div>

                    <div class="form-single">
                        <label>Data mensal da manutencao</label>
                        <input type="date" name="vencimento_mensalidade" value="<?php echo Painel::esc($cliente['vencimento_mensalidade']);?>">
                    </div>

                    <div class="form-single">
                        <label>Trocar contrato</label>
                        <input type="file" name="contrato_arquivo" accept=".pdf,.jpg,.jpeg,.png,.webp">
                    </div>

                    <div class="form-single">
                        <label>Status</label>
                        <select name="status">
                            <option value="ativo" <?php echo $cliente['status'] == 'ativo' ? 'selected' : ''; ?>>Ativo</option>
                            <option value="onboarding" <?php echo $cliente['status'] == 'onboarding' ? 'selected' : ''; ?>>Onboarding</option>
                            <option value="pausado" <?php echo $cliente['status'] == 'pausado' ? 'selected' : ''; ?>>Pausado</option>
                            <option value="cancelado" <?php echo $cliente['status'] == 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                        </select>
                    </div>

                    <div class="form-single full">
                        <label>Observacoes</label>
                        <textarea name="observacoes" rows="5"><?php echo Painel::esc($cliente['observacoes']);?></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="acao" class="btn-primary"><i class="fas fa-save"></i> Salvar alteracoes</button>
                    <a class="btn-secondary" href="<?php echo INCLUDE_URL_PAINEL?>contrato-cliente?id=<?php echo (int)$cliente['id'];?>">Contrato</a>
                </div>
            </form>
        </div>
    </div>
</div>
