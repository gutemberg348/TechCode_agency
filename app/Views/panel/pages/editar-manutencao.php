<?php
Painel::initCrmTables();
$pdo = Mysql::conect();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$clientes = $pdo->query("SELECT `id`,`nome`,`empresa` FROM `crm_clientes` ORDER BY `nome` ASC")->fetchAll();
$projetos = $pdo->query("SELECT p.`id`,p.`nome`,p.`cliente_id`,c.`nome` AS cliente_nome FROM `crm_projetos` p LEFT JOIN `crm_clientes` c ON c.id = p.cliente_id ORDER BY p.`nome` ASC")->fetchAll();

$sql = $pdo->prepare("SELECT * FROM `crm_manutencoes` WHERE `id` = ?");
$sql->execute([$id]);
$manutencao = $sql->fetch();

if(!$manutencao){
    Painel::redirect(INCLUDE_URL_PAINEL.'manutencoes');
}

if(isset($_POST['acao'])){
    $clienteId = $_POST['cliente_id'] != '' ? (int)$_POST['cliente_id'] : null;
    $projetoId = $_POST['projeto_id'] != '' ? (int)$_POST['projeto_id'] : null;
    $titulo = trim($_POST['titulo']);
    $tipoServico = $_POST['tipo_servico'];
    $descricao = trim($_POST['descricao']);
    $modeloCobranca = $_POST['modelo_cobranca'];
    $recorrencia = $_POST['recorrencia'];
    $proximaCobrancaPost = isset($_POST['proxima_cobranca']) ? $_POST['proxima_cobranca'] : '';
    $prazoEntregaPost = isset($_POST['prazo_entrega']) ? $_POST['prazo_entrega'] : '';
    $proximaCobranca = ($recorrencia == 'mensal' && $proximaCobrancaPost != '') ? $proximaCobrancaPost : null;
    $statusCobranca = $modeloCobranca == 'paga' ? $_POST['status_cobranca'] : 'isenta';
    $prioridade = $_POST['prioridade'];
    $status = $_POST['status'];
    $prazoEntrega = ($recorrencia == 'avulsa' && $prazoEntregaPost != '') ? $prazoEntregaPost : null;
    $valor = $modeloCobranca == 'paga' ? Painel::moneyToDb($_POST['valor']) : 0;
    $contratoArquivo = $manutencao['contrato_arquivo'];
    $arquivoContrato = isset($_FILES['contrato_arquivo']) ? $_FILES['contrato_arquivo'] : ['error'=>UPLOAD_ERR_NO_FILE];

    if($titulo == ''){
        Painel::alert('erro','Informe o servico da manutencao');
    }else if(!Painel::contratoValidate($arquivoContrato)){
        Painel::alert('erro','Contrato invalido. Envie PDF, JPG, PNG ou WEBP com ate 10MB');
    }else{
        if($arquivoContrato['error'] != UPLOAD_ERR_NO_FILE){
            $novoContrato = Painel::uploadContrato($arquivoContrato);
            if($novoContrato === false){
                Painel::alert('erro','Nao foi possivel salvar o contrato da manutencao');
            }else{
                if($contratoArquivo != ''){
                    Painel::deleteContrato($contratoArquivo);
                }
                $contratoArquivo = $novoContrato;
            }
        }

        if(!isset($novoContrato) || $novoContrato !== false){
            $sql = $pdo->prepare("UPDATE `crm_manutencoes` SET `cliente_id`=?,`projeto_id`=?,`titulo`=?,`tipo_servico`=?,`descricao`=?,`modelo_cobranca`=?,`recorrencia`=?,`proxima_cobranca`=?,`status_cobranca`=?,`prioridade`=?,`status`=?,`prazo_entrega`=?,`valor`=?,`contrato_arquivo`=? WHERE `id`=?");
            $sql->execute([$clienteId,$projetoId,$titulo,$tipoServico,$descricao,$modeloCobranca,$recorrencia,$proximaCobranca,$statusCobranca,$prioridade,$status,$prazoEntrega,$valor,$contratoArquivo,$id]);
            if($recorrencia == 'mensal'){
                Painel::sincronizarCobrancaClienteManutencao($id);
            }
            Painel::alert('sucesso','Manutencao atualizada');

            $sql = $pdo->prepare("SELECT * FROM `crm_manutencoes` WHERE `id` = ?");
            $sql->execute([$id]);
            $manutencao = $sql->fetch();
        }
    }
}
?>

<div class="page-shell">
    <div class="page-head">
        <div>
            <span>Editar manutencao</span>
            <h2><?php echo Painel::esc($manutencao['titulo']);?></h2>
            <p>Atualize recorrencia, cobranca, status, contrato e escopo.</p>
        </div>
        <a class="btn-primary" href="<?php echo INCLUDE_URL_PAINEL?>manutencoes"><i class="fas fa-arrow-left"></i> Voltar</a>
    </div>

    <div class="box-user">
        <div class="box-content form-card">
            <form method="post" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-single">
                        <label>Cliente</label>
                        <select name="cliente_id">
                            <option value="">Sem cliente vinculado</option>
                            <?php foreach($clientes as $cliente){ ?>
                                <option value="<?php echo (int)$cliente['id'];?>" <?php echo (int)$manutencao['cliente_id'] == (int)$cliente['id'] ? 'selected' : ''; ?>>
                                    <?php echo Painel::esc($cliente['nome']);?> <?php echo $cliente['empresa'] != '' ? '- '.Painel::esc($cliente['empresa']) : '';?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-single">
                        <label>Projeto/site</label>
                        <select name="projeto_id">
                            <option value="">Sem projeto vinculado</option>
                            <?php foreach($projetos as $projeto){ ?>
                                <option value="<?php echo (int)$projeto['id'];?>" <?php echo (int)$manutencao['projeto_id'] == (int)$projeto['id'] ? 'selected' : ''; ?>>
                                    <?php echo Painel::esc($projeto['nome']);?> <?php echo $projeto['cliente_nome'] != '' ? '- '.Painel::esc($projeto['cliente_nome']) : '';?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-single">
                        <label>Manutencao *</label>
                        <input type="text" name="titulo" required value="<?php echo Painel::esc($manutencao['titulo']);?>">
                    </div>

                    <div class="form-single">
                        <label>Tipo</label>
                        <select name="tipo_servico">
                            <option value="mini_projeto" <?php echo $manutencao['tipo_servico'] == 'mini_projeto' ? 'selected' : ''; ?>>Mini projeto</option>
                            <option value="nova_funcionalidade" <?php echo $manutencao['tipo_servico'] == 'nova_funcionalidade' ? 'selected' : ''; ?>>Nova funcionalidade</option>
                            <option value="alteracao" <?php echo $manutencao['tipo_servico'] == 'alteracao' ? 'selected' : ''; ?>>Alteracao pequena</option>
                            <option value="bug" <?php echo $manutencao['tipo_servico'] == 'bug' ? 'selected' : ''; ?>>Bug/correcao</option>
                            <option value="conteudo" <?php echo $manutencao['tipo_servico'] == 'conteudo' ? 'selected' : ''; ?>>Conteudo</option>
                            <option value="seo" <?php echo $manutencao['tipo_servico'] == 'seo' ? 'selected' : ''; ?>>SEO</option>
                            <option value="integracao" <?php echo $manutencao['tipo_servico'] == 'integracao' ? 'selected' : ''; ?>>Integracao</option>
                            <option value="suporte" <?php echo $manutencao['tipo_servico'] == 'suporte' ? 'selected' : ''; ?>>Suporte</option>
                        </select>
                    </div>

                    <div class="form-single">
                        <label>Cobranca</label>
                        <select name="modelo_cobranca">
                            <option value="incluso" <?php echo $manutencao['modelo_cobranca'] == 'incluso' ? 'selected' : ''; ?>>Inclusa no mensal</option>
                            <option value="gratuita" <?php echo $manutencao['modelo_cobranca'] == 'gratuita' ? 'selected' : ''; ?>>Gratuita / cortesia</option>
                            <option value="paga" <?php echo $manutencao['modelo_cobranca'] == 'paga' ? 'selected' : ''; ?>>Cobranca separada</option>
                        </select>
                    </div>

                    <div class="form-single">
                        <label>Tipo de manutencao</label>
                        <select name="recorrencia">
                            <option value="mensal" <?php echo $manutencao['recorrencia'] == 'mensal' ? 'selected' : ''; ?>>Mensal aberta</option>
                            <option value="avulsa" <?php echo $manutencao['recorrencia'] == 'avulsa' ? 'selected' : ''; ?>>Avulsa / mini projeto</option>
                        </select>
                    </div>

                    <div class="form-single">
                        <label>Status cobranca</label>
                        <select name="status_cobranca">
                            <option value="pendente" <?php echo $manutencao['status_cobranca'] == 'pendente' ? 'selected' : ''; ?>>Pendente</option>
                            <option value="isenta" <?php echo $manutencao['status_cobranca'] == 'isenta' ? 'selected' : ''; ?>>Isenta</option>
                        </select>
                        <small>Para marcar como paga, use Registrar pagamento na lista.</small>
                    </div>

                    <div class="form-single">
                        <label>Prioridade</label>
                        <select name="prioridade">
                            <option value="normal" <?php echo $manutencao['prioridade'] == 'normal' ? 'selected' : ''; ?>>Normal</option>
                            <option value="alta" <?php echo $manutencao['prioridade'] == 'alta' ? 'selected' : ''; ?>>Alta</option>
                            <option value="urgente" <?php echo $manutencao['prioridade'] == 'urgente' ? 'selected' : ''; ?>>Urgente</option>
                            <option value="baixa" <?php echo $manutencao['prioridade'] == 'baixa' ? 'selected' : ''; ?>>Baixa</option>
                        </select>
                    </div>

                    <div class="form-single">
                        <label>Status</label>
                        <select name="status">
                            <option value="aberta" <?php echo $manutencao['status'] == 'aberta' ? 'selected' : ''; ?>>Aberta</option>
                            <option value="andamento" <?php echo $manutencao['status'] == 'andamento' ? 'selected' : ''; ?>>Em andamento</option>
                            <option value="aguardando_cliente" <?php echo $manutencao['status'] == 'aguardando_cliente' ? 'selected' : ''; ?>>Aguardando cliente</option>
                            <option value="concluida" <?php echo $manutencao['status'] == 'concluida' ? 'selected' : ''; ?>>Concluida</option>
                        </select>
                    </div>

                    <div class="form-single">
                        <label>Proxima cobranca mensal</label>
                        <input type="date" name="proxima_cobranca" value="<?php echo Painel::esc($manutencao['proxima_cobranca']);?>">
                    </div>

                    <div class="form-single">
                        <label>Prazo avulso</label>
                        <input type="date" name="prazo_entrega" value="<?php echo Painel::esc($manutencao['prazo_entrega']);?>">
                    </div>

                    <div class="form-single">
                        <label>Valor se for paga</label>
                        <input type="text" name="valor" value="<?php echo $manutencao['valor'] > 0 ? number_format($manutencao['valor'],2,',','.') : '';?>">
                    </div>

                    <div class="form-single">
                        <label>Trocar contrato</label>
                        <input type="file" name="contrato_arquivo" accept=".pdf,.jpg,.jpeg,.png,.webp">
                    </div>

                    <div class="form-single full">
                        <label>Escopo / combinado</label>
                        <textarea name="descricao" rows="5"><?php echo Painel::esc($manutencao['descricao']);?></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="acao" class="btn-primary"><i class="fas fa-save"></i> Salvar alteracoes</button>
                    <a class="btn-secondary" href="<?php echo INCLUDE_URL_PAINEL?>tarefas-manutencao?id=<?php echo (int)$manutencao['id'];?>">Tarefas</a>
                    <a class="btn-secondary" href="<?php echo INCLUDE_URL_PAINEL?>contrato-manutencao?id=<?php echo (int)$manutencao['id'];?>">Contrato</a>
                </div>
            </form>
        </div>
    </div>
</div>
