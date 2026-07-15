<?php
Painel::initCrmTables();
$pdo = Mysql::conect();

$clientes = $pdo->query("SELECT `id`,`nome`,`empresa` FROM `crm_clientes` ORDER BY `nome` ASC")->fetchAll();
$projetos = $pdo->query("SELECT p.`id`,p.`nome`,p.`cliente_id`,c.`nome` AS cliente_nome FROM `crm_projetos` p LEFT JOIN `crm_clientes` c ON c.id = p.cliente_id ORDER BY p.`nome` ASC")->fetchAll();

$clienteSelecionado = isset($_GET['cliente']) ? (int)$_GET['cliente'] : 0;
$projetoSelecionado = isset($_GET['projeto']) ? (int)$_GET['projeto'] : 0;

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
    $statusCobranca = $modeloCobranca == 'paga' ? 'pendente' : 'isenta';
    $prioridade = $_POST['prioridade'];
    $status = $_POST['status'];
    $prazoEntrega = ($recorrencia == 'avulsa' && $prazoEntregaPost != '') ? $prazoEntregaPost : null;
    $valor = $modeloCobranca == 'paga' ? Painel::moneyToDb($_POST['valor']) : 0;
    $tarefasIniciais = trim($_POST['tarefas_iniciais']);
    $arquivoContrato = isset($_FILES['contrato_arquivo']) ? $_FILES['contrato_arquivo'] : ['error'=>UPLOAD_ERR_NO_FILE];

    if($titulo == ''){
        Painel::alert('erro','Informe o servico da manutencao');
    }else if(!Painel::contratoValidate($arquivoContrato)){
        Painel::alert('erro','Contrato invalido. Envie PDF, JPG, PNG ou WEBP com ate 10MB');
    }else{
        $contratoArquivo = Painel::uploadContrato($arquivoContrato);

        if($contratoArquivo === false){
            Painel::alert('erro','Nao foi possivel salvar o contrato da manutencao');
        }else{
        $sql = $pdo->prepare("INSERT INTO `crm_manutencoes` (`cliente_id`,`projeto_id`,`titulo`,`tipo_servico`,`descricao`,`modelo_cobranca`,`recorrencia`,`proxima_cobranca`,`status_cobranca`,`prioridade`,`status`,`prazo_entrega`,`valor`,`contrato_arquivo`) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $sql->execute([$clienteId,$projetoId,$titulo,$tipoServico,$descricao,$modeloCobranca,$recorrencia,$proximaCobranca,$statusCobranca,$prioridade,$status,$prazoEntrega,$valor,$contratoArquivo]);
        $manutencaoId = $pdo->lastInsertId();

        if($recorrencia == 'mensal'){
            Painel::sincronizarCobrancaClienteManutencao($manutencaoId);
        }

        if($tarefasIniciais != ''){
            $linhas = preg_split('/\r\n|\r|\n/',$tarefasIniciais);
            $sqlTarefa = $pdo->prepare("INSERT INTO `crm_manutencao_tarefas` (`manutencao_id`,`titulo`,`status`,`prioridade`) VALUES (?,?,?,?)");

            foreach($linhas as $linha){
                $linha = trim($linha);
                if($linha != ''){
                    $sqlTarefa->execute([$manutencaoId,$linha,'pendente','normal']);
                }
            }
        }

        Painel::alert('sucesso','Manutencao cadastrada com prazo');
        $_POST = [];
        }
    }
}
?>

<div class="page-shell">
    <div class="page-head">
        <div>
            <span>Suporte e mudancas pequenas</span>
            <h2>Nova manutencao</h2>
            <p>Use como manutencao mensal aberta ou mudanca avulsa com tarefas internas.</p>
        </div>
        <a class="btn-primary" href="<?php echo INCLUDE_URL_PAINEL?>manutencoes"><i class="fas fa-tools"></i> Ver manutencoes</a>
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
                                <option value="<?php echo (int)$cliente['id'];?>" <?php echo $clienteSelecionado == (int)$cliente['id'] ? 'selected' : ''; ?>>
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
                                <option value="<?php echo (int)$projeto['id'];?>" <?php echo $projetoSelecionado == (int)$projeto['id'] ? 'selected' : ''; ?>>
                                    <?php echo Painel::esc($projeto['nome']);?> <?php echo $projeto['cliente_nome'] != '' ? '- '.Painel::esc($projeto['cliente_nome']) : '';?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-single">
                        <label>Mini projeto / mudanca *</label>
                        <input type="text" name="titulo" required placeholder="Nova secao, funcoes extras, ajuste no checkout..." value="<?php Painel::recoverPost('titulo');?>">
                    </div>

                    <div class="form-single">
                        <label>Tipo</label>
                        <select name="tipo_servico">
                            <option value="mini_projeto">Mini projeto</option>
                            <option value="nova_funcionalidade">Nova funcionalidade</option>
                            <option value="alteracao">Alteracao pequena</option>
                            <option value="bug">Bug/correcao</option>
                            <option value="conteudo">Conteudo</option>
                            <option value="seo">SEO</option>
                            <option value="integracao">Integracao</option>
                            <option value="suporte">Suporte</option>
                        </select>
                    </div>

                    <div class="form-single">
                        <label>Cobranca</label>
                        <select name="modelo_cobranca">
                            <option value="incluso" <?php echo (!isset($_POST['modelo_cobranca']) || $_POST['modelo_cobranca'] == 'incluso') ? 'selected' : ''; ?>>Inclusa no mensal</option>
                            <option value="gratuita" <?php echo (isset($_POST['modelo_cobranca']) && $_POST['modelo_cobranca'] == 'gratuita') ? 'selected' : ''; ?>>Gratuita / cortesia</option>
                            <option value="paga" <?php echo (isset($_POST['modelo_cobranca']) && $_POST['modelo_cobranca'] == 'paga') ? 'selected' : ''; ?>>Cobranca separada</option>
                        </select>
                    </div>

                    <div class="form-single">
                        <label>Tipo de manutencao</label>
                        <select name="recorrencia">
                            <option value="mensal" <?php echo (!isset($_POST['recorrencia']) || $_POST['recorrencia'] == 'mensal') ? 'selected' : ''; ?>>Mensal aberta</option>
                            <option value="avulsa" <?php echo (isset($_POST['recorrencia']) && $_POST['recorrencia'] == 'avulsa') ? 'selected' : ''; ?>>Avulsa / mini projeto</option>
                        </select>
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
                        <label>Status</label>
                        <select name="status">
                            <option value="aberta">Aberta</option>
                            <option value="andamento">Em andamento</option>
                            <option value="aguardando_cliente">Aguardando cliente</option>
                            <option value="concluida">Concluida</option>
                        </select>
                    </div>

                    <div class="form-single">
                        <label>Proxima cobranca mensal</label>
                        <input type="date" name="proxima_cobranca" value="<?php Painel::recoverPost('proxima_cobranca');?>">
                    </div>

                    <div class="form-single">
                        <label>Prazo avulso</label>
                        <input type="date" name="prazo_entrega" value="<?php Painel::recoverPost('prazo_entrega');?>">
                    </div>

                    <div class="form-single">
                        <label>Valor se for paga</label>
                        <input type="text" name="valor" placeholder="Ex: 350,00" value="<?php Painel::recoverPost('valor');?>">
                    </div>

                    <div class="form-single">
                        <label>Contrato / termo opcional</label>
                        <input type="file" name="contrato_arquivo" accept=".pdf,.jpg,.jpeg,.png,.webp">
                    </div>

                    <div class="form-single full">
                        <label>Escopo do mini projeto / o que vou fazer</label>
                        <textarea name="descricao" rows="5" placeholder="Resumo do contrato mensal, limites, combinado com cliente e o que entra nessa manutencao."><?php Painel::recoverPost('descricao');?></textarea>
                    </div>

                    <div class="form-single full">
                        <label>Tarefas iniciais</label>
                        <textarea name="tarefas_iniciais" rows="5" placeholder="Uma tarefa por linha. Ex:&#10;Trocar banner da home&#10;Adicionar botão no WhatsApp&#10;Ajustar texto do checkout"><?php Painel::recoverPost('tarefas_iniciais');?></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="acao" class="btn-primary"><i class="fas fa-save"></i> Salvar manutencao</button>
                    <a class="btn-secondary" href="<?php echo INCLUDE_URL_PAINEL?>projetos">Ver projetos</a>
                </div>
            </form>
        </div>
    </div>
</div>
