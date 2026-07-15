<?php
Painel::initCrmTables();
$pdo = Mysql::conect();

if(isset($_GET['excluir'])){
    $id = (int)$_GET['excluir'];
    $sql = $pdo->prepare("SELECT `contrato_arquivo` FROM `crm_manutencoes` WHERE `id` = ?");
    $sql->execute([$id]);
    $contrato = $sql->fetch();

    $sql = $pdo->prepare("DELETE FROM `crm_manutencao_tarefas` WHERE `manutencao_id` = ?");
    $sql->execute([$id]);

    $sql = $pdo->prepare("DELETE FROM `crm_manutencoes` WHERE `id` = ?");
    $sql->execute([$id]);

    if($contrato && $contrato['contrato_arquivo'] != ''){
        Painel::deleteContrato($contrato['contrato_arquivo']);
    }

    Painel::redirect(INCLUDE_URL_PAINEL.'manutencoes');
}

$pagamentoId = isset($_GET['pagamento']) ? (int)$_GET['pagamento'] : 0;

if(isset($_GET['pagamento_registrado'])){
    Painel::alert('sucesso','Pagamento registrado e proximo vencimento atualizado');
}

if(isset($_GET['mes_pago'])){
    Painel::redirect(INCLUDE_URL_PAINEL.'manutencoes?pagamento='.(int)$_GET['mes_pago']);
}

if(isset($_POST['registrar_pagamento'])){
    $pagamentoId = isset($_POST['manutencao_id']) ? (int)$_POST['manutencao_id'] : 0;
    $dataPagamento = isset($_POST['data_pagamento']) ? trim($_POST['data_pagamento']) : '';
    $dataPagamentoObj = DateTimeImmutable::createFromFormat('!Y-m-d',$dataPagamento);
    $dataValida = $dataPagamentoObj && $dataPagamentoObj->format('Y-m-d') === $dataPagamento;

    $sql = $pdo->prepare("SELECT `id`,`cliente_id`,`titulo`,`proxima_cobranca`,`modelo_cobranca`,`recorrencia` FROM `crm_manutencoes` WHERE `id` = ?");
    $sql->execute([$pagamentoId]);
    $manutencaoPagamentoPost = $sql->fetch();

    if(!$manutencaoPagamentoPost || $manutencaoPagamentoPost['recorrencia'] != 'mensal' || $manutencaoPagamentoPost['modelo_cobranca'] != 'paga'){
        Painel::alert('erro','Manutencao mensal invalida para pagamento');
    }else if(!$dataValida){
        Painel::alert('erro','Informe uma data de pagamento valida');
    }else if($dataPagamento > date('Y-m-d')){
        Painel::alert('erro','A data do pagamento nao pode estar no futuro');
    }else{
        $proxima = $dataPagamentoObj->modify('+1 month')->format('Y-m-d');

        try{
            $pdo->beginTransaction();
            $sql = $pdo->prepare("UPDATE `crm_manutencoes` SET `ultimo_pagamento` = ?, `proxima_cobranca` = ?, `status_cobranca` = 'pendente', `status` = 'aberta' WHERE `id` = ?");
            $sql->execute([$dataPagamento,$proxima,$pagamentoId]);
            $pdo->commit();
        }catch(Throwable $e){
            if($pdo->inTransaction()){
                $pdo->rollBack();
            }
            error_log('CRM pagamento manutencao '.$pagamentoId.': '.$e->getMessage());
            Painel::alert('erro','Nao foi possivel registrar o pagamento');
            return;
        }

        try{
            Painel::sincronizarCobrancaClienteManutencao($pagamentoId,$pdo);
        }catch(Throwable $e){
            // O pagamento permanece valido mesmo se um cadastro antigo de cliente nao puder sincronizar.
            error_log('CRM sincronizacao cliente apos pagamento '.$pagamentoId.': '.$e->getMessage());
        }

        Painel::redirect(INCLUDE_URL_PAINEL.'manutencoes?pagamento_registrado=1');
    }
}

if(isset($_GET['concluir'])){
    $id = (int)$_GET['concluir'];
    $sql = $pdo->prepare("UPDATE `crm_manutencoes` SET `status` = 'concluida' WHERE `id` = ?");
    $sql->execute([$id]);
    Painel::redirect(INCLUDE_URL_PAINEL.'manutencoes');
}

if(isset($_GET['andamento'])){
    $id = (int)$_GET['andamento'];
    $sql = $pdo->prepare("UPDATE `crm_manutencoes` SET `status` = 'andamento' WHERE `id` = ?");
    $sql->execute([$id]);
    Painel::redirect(INCLUDE_URL_PAINEL.'manutencoes');
}

$manutencaoPagamento = null;
if($pagamentoId > 0){
    $sql = $pdo->prepare("SELECT m.*,c.nome AS cliente_nome FROM `crm_manutencoes` m LEFT JOIN `crm_clientes` c ON c.id=m.cliente_id WHERE m.id=? AND m.recorrencia='mensal' AND m.modelo_cobranca='paga'");
    $sql->execute([$pagamentoId]);
    $manutencaoPagamento = $sql->fetch();
}

$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
$params = [];
$where = '';

if($busca != ''){
    $where = "WHERE m.titulo LIKE ? OR m.tipo_servico LIKE ? OR m.modelo_cobranca LIKE ? OR m.descricao LIKE ? OR c.nome LIKE ? OR c.empresa LIKE ? OR p.nome LIKE ?";
    $params = ['%'.$busca.'%','%'.$busca.'%','%'.$busca.'%','%'.$busca.'%','%'.$busca.'%','%'.$busca.'%','%'.$busca.'%'];
}

$sql = $pdo->prepare("SELECT m.*, c.nome AS cliente_nome, c.empresa AS cliente_empresa, p.nome AS projeto_nome, (SELECT COUNT(*) FROM `crm_manutencao_tarefas` t WHERE t.manutencao_id = m.id) AS total_tarefas, (SELECT COUNT(*) FROM `crm_manutencao_tarefas` t WHERE t.manutencao_id = m.id AND t.status = 'concluida') AS tarefas_concluidas FROM `crm_manutencoes` m LEFT JOIN `crm_clientes` c ON c.id = m.cliente_id LEFT JOIN `crm_projetos` p ON p.id = m.projeto_id $where ORDER BY m.status = 'concluida', m.recorrencia = 'avulsa', COALESCE(m.proxima_cobranca,m.prazo_entrega) IS NULL, COALESCE(m.proxima_cobranca,m.prazo_entrega) ASC, m.id DESC");
$sql->execute($params);
$manutencoes = $sql->fetchAll();
?>

<div class="page-shell">
    <div class="page-head">
        <div>
            <span>Manutencao e suporte</span>
            <h2>Manutencoes</h2>
            <p>Controle manutencoes mensais abertas, tarefas do mes e mini projetos avulsos.</p>
        </div>
        <div class="page-head-actions">
            <a class="btn-primary" href="<?php echo INCLUDE_URL_PAINEL?>cadastrar-manutencao"><i class="fas fa-plus"></i> Nova manutencao</a>
        </div>
    </div>

    <div class="toolbar-line">
        <form method="get" class="search-form">
            <input type="text" name="busca" placeholder="Buscar servico, cliente ou projeto" value="<?php echo Painel::esc($busca);?>">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <div class="box-content crm-card">
        <div class="section-title">
            <div>
                <span><?php echo count($manutencoes);?> registros</span>
                <h2>Tabela de manutencoes</h2>
            </div>
        </div>

        <div class="wraper-table">
            <table class="crm-table">
                <tr>
                    <td>Servico</td>
                    <td>Cliente/projeto</td>
                    <td>Modelo</td>
                    <td>Cobranca</td>
                    <td>Tarefas</td>
                    <td>Prioridade</td>
                    <td>Status</td>
                    <td>Data</td>
                    <td>Dias</td>
                    <td>Valor</td>
                    <td>Contrato</td>
                    <td>Acoes</td>
                </tr>
                <?php if(count($manutencoes) == 0){ ?>
                <tr><td colspan="12" class="empty-state">Nenhuma manutencao cadastrada ainda.</td></tr>
                <?php } ?>
                <?php foreach($manutencoes as $manutencao){
                    $dataControle = $manutencao['recorrencia'] == 'mensal' ? $manutencao['proxima_cobranca'] : $manutencao['prazo_entrega'];
                    $dias = Painel::diasRestantes($dataControle);
                    $classeDias = 'neutral';
                    $textoDias = '-';

                    if($dias !== null){
                        $classeDias = $dias < 0 ? 'danger' : ($dias <= 2 ? 'warning' : 'success');
                        $textoDias = $dias < 0 ? abs($dias).' dias atras' : ($dias == 0 ? 'hoje' : $dias.' dias');
                    }

                    if($manutencao['status'] == 'concluida'){
                        $classeDias = 'success';
                        $textoDias = $manutencao['recorrencia'] == 'mensal' ? $textoDias : 'concluida';
                    }
                ?>
                <tr>
                    <td>
                        <strong><?php echo Painel::esc($manutencao['titulo']);?></strong>
                        <small><?php echo Painel::esc($manutencao['descricao']);?></small>
                    </td>
                    <td>
                        <?php if($manutencao['cliente_id']){ ?><a class="table-primary-link" href="<?php echo INCLUDE_URL_PAINEL?>cliente?id=<?php echo (int)$manutencao['cliente_id'];?>"><?php echo Painel::esc($manutencao['cliente_nome']);?></a><?php }else{ ?>Sem cliente<?php } ?>
                        <small><?php echo Painel::esc($manutencao['projeto_nome'] ? $manutencao['projeto_nome'] : $manutencao['cliente_empresa']);?></small>
                    </td>
                    <td>
                        <span class="status-badge <?php echo $manutencao['recorrencia'] == 'mensal' ? 'success' : 'neutral';?>"><?php echo $manutencao['recorrencia'] == 'mensal' ? 'mensal' : 'avulsa';?></span>
                        <small><?php echo Painel::esc($manutencao['tipo_servico']);?></small>
                    </td>
                    <td>
                        <span class="status-badge <?php echo $manutencao['modelo_cobranca'] == 'paga' ? 'warning' : 'neutral';?>"><?php echo $manutencao['modelo_cobranca'] == 'paga' ? 'cobrada' : Painel::esc($manutencao['modelo_cobranca'] != '' ? $manutencao['modelo_cobranca'] : 'incluso');?></span>
                        <?php if($manutencao['recorrencia'] == 'mensal' && $manutencao['modelo_cobranca'] == 'paga'){ ?>
                            <small>Proxima: <?php echo Painel::esc($manutencao['status_cobranca']);?></small>
                            <?php if($manutencao['ultimo_pagamento']){ ?><small>Ultimo pgto: <?php echo Painel::dataBr($manutencao['ultimo_pagamento']);?></small><?php } ?>
                        <?php } ?>
                    </td>
                    <td>
                        <strong><?php echo (int)$manutencao['tarefas_concluidas'];?>/<?php echo (int)$manutencao['total_tarefas'];?></strong>
                        <small><?php echo (int)$manutencao['total_tarefas'] == 0 ? 'sem tarefas' : 'tarefas';?></small>
                    </td>
                    <td><span class="status-badge <?php echo $manutencao['prioridade'] == 'urgente' || $manutencao['prioridade'] == 'alta' ? 'warning' : 'neutral';?>"><?php echo Painel::esc($manutencao['prioridade']);?></span></td>
                    <td><span class="status-badge neutral"><?php echo Painel::esc($manutencao['status']);?></span></td>
                    <td>
                        <?php echo Painel::dataBr($dataControle);?>
                        <small><?php echo $manutencao['recorrencia'] == 'mensal' ? 'data mensal' : 'prazo';?></small>
                    </td>
                    <td><span class="status-badge <?php echo $classeDias;?>"><?php echo $textoDias;?></span></td>
                    <td>
                        <?php if($manutencao['modelo_cobranca'] == 'paga'){ ?>
                            <?php echo Painel::convertMoneyBr($manutencao['valor']);?>
                        <?php }else{ ?>
                            <span class="status-badge neutral">sem extra</span>
                        <?php } ?>
                    </td>
                    <td>
                        <?php if($manutencao['contrato_arquivo'] != ''){ ?>
                            <a class="contract-link" href="<?php echo INCLUDE_URL_PAINEL.Painel::esc($manutencao['contrato_arquivo']);?>" target="_blank"><i class="fas fa-file-signature"></i> Abrir</a>
                        <?php }else{ ?>
                            <span class="status-badge neutral">opcional</span>
                        <?php } ?>
                    </td>
                    <td class="actions-cell">
                        <a class="btn-listar contrato" href="<?php echo INCLUDE_URL_PAINEL?>tarefas-manutencao?id=<?php echo (int)$manutencao['id'];?>"><i class="fas fa-check-square"></i> Tarefas</a>
                        <a class="btn-listar icon-only edit" title="Editar" href="<?php echo INCLUDE_URL_PAINEL?>editar-manutencao?id=<?php echo (int)$manutencao['id'];?>"><i class="fas fa-pen"></i></a>
                        <details class="action-menu table-action-menu">
                            <summary aria-label="Mais acoes"><i class="fas fa-ellipsis-h"></i></summary>
                            <div>
                                <a href="<?php echo INCLUDE_URL_PAINEL?>manutencoes?andamento=<?php echo (int)$manutencao['id'];?>"><i class="fas fa-play"></i> Em andamento</a>
                                <?php if($manutencao['recorrencia'] == 'mensal' && $manutencao['modelo_cobranca'] == 'paga'){ ?><button type="button" data-modal-open="maintenancePaymentModal" data-maintenance-payment data-id="<?php echo (int)$manutencao['id'];?>" data-title="<?php echo Painel::esc($manutencao['titulo']);?>" data-client="<?php echo Painel::esc($manutencao['cliente_nome']);?>" data-due="<?php echo Painel::esc($manutencao['proxima_cobranca']);?>"><i class="fas fa-calendar-check"></i> Registrar pagamento</button><?php }else{ ?><a href="<?php echo INCLUDE_URL_PAINEL?>manutencoes?concluir=<?php echo (int)$manutencao['id'];?>"><i class="fas fa-check"></i> Concluir</a><?php } ?>
                                <a href="<?php echo INCLUDE_URL_PAINEL?>contrato-manutencao?id=<?php echo (int)$manutencao['id'];?>"><i class="fas fa-file-signature"></i> Contrato</a>
                                <a class="danger-link" onclick="return confirm('Excluir esta manutencao?')" href="<?php echo INCLUDE_URL_PAINEL?>manutencoes?excluir=<?php echo (int)$manutencao['id'];?>"><i class="fas fa-trash"></i> Excluir</a>
                            </div>
                        </details>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>

<div class="crm-modal <?php echo $manutencaoPagamento ? 'is-open' : ''; ?>" id="maintenancePaymentModal" aria-hidden="<?php echo $manutencaoPagamento ? 'false' : 'true'; ?>">
    <div class="crm-modal-backdrop" data-modal-close></div>
    <div class="crm-modal-panel payment-modal-panel">
        <div class="crm-modal-head">
            <div><span>Cobranca mensal</span><h2>Registrar pagamento</h2></div>
            <button class="modal-close" type="button" data-modal-close><i class="fas fa-times"></i></button>
        </div>
        <form method="post">
            <input type="hidden" name="manutencao_id" data-payment-id value="<?php echo $manutencaoPagamento ? (int)$manutencaoPagamento['id'] : 0;?>">
            <div class="payment-context">
                <i class="fas fa-tools"></i>
                <div><strong data-payment-title><?php echo Painel::esc($manutencaoPagamento ? $manutencaoPagamento['titulo'] : 'Manutencao');?></strong><small data-payment-client><?php echo Painel::esc($manutencaoPagamento ? $manutencaoPagamento['cliente_nome'] : '');?></small></div>
            </div>
            <div class="payment-due-line"><span>Vencimento atual</span><strong data-payment-due><?php echo $manutencaoPagamento ? Painel::dataBr($manutencaoPagamento['proxima_cobranca']) : '-';?></strong></div>
            <div class="form-single">
                <label>Data em que o pagamento foi recebido *</label>
                <input type="date" name="data_pagamento" required max="<?php echo date('Y-m-d');?>" value="<?php echo isset($_POST['data_pagamento']) ? Painel::esc($_POST['data_pagamento']) : '';?>">
                <small>Nao preenchemos automaticamente: informe a data real do pagamento.</small>
            </div>
            <div class="payment-next"><span>Proximo vencimento</span><strong data-payment-next>Informe a data do pagamento</strong></div>
            <div class="form-actions modal-actions"><button type="button" class="btn-secondary" data-modal-close>Cancelar</button><button class="btn-primary" type="submit" name="registrar_pagamento"><i class="fas fa-check"></i> Confirmar pagamento</button></div>
        </form>
    </div>
</div>
