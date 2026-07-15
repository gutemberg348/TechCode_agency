<?php
Painel::initCrmTables();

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
    $arquivoContrato = isset($_FILES['contrato_arquivo']) ? $_FILES['contrato_arquivo'] : ['error'=>UPLOAD_ERR_NO_FILE];
    $criarProjeto = isset($_POST['criar_projeto_junto']) || trim(isset($_POST['projeto_nome']) ? $_POST['projeto_nome'] : '') != '';
    $projetoNome = trim(isset($_POST['projeto_nome']) ? $_POST['projeto_nome'] : '');
    $projetoDescricao = trim(isset($_POST['projeto_descricao']) ? $_POST['projeto_descricao'] : '');
    $projetoStatus = isset($_POST['projeto_status']) ? $_POST['projeto_status'] : 'planejamento';
    $projetoEtapa = isset($_POST['projeto_etapa']) ? $_POST['projeto_etapa'] : 'analise';
    $projetoValor = Painel::moneyToDb(isset($_POST['projeto_valor']) ? $_POST['projeto_valor'] : '');
    $projetoInicio = isset($_POST['projeto_data_inicio']) && $_POST['projeto_data_inicio'] != '' ? $_POST['projeto_data_inicio'] : null;
    $projetoPrazo = isset($_POST['projeto_prazo_entrega']) && $_POST['projeto_prazo_entrega'] != '' ? $_POST['projeto_prazo_entrega'] : null;
    $projetoUrl = trim(isset($_POST['projeto_url']) ? $_POST['projeto_url'] : '');
    $projetoAdmin = trim(isset($_POST['projeto_url_admin']) ? $_POST['projeto_url_admin'] : '');
    $projetoRepositorio = trim(isset($_POST['projeto_url_repositorio']) ? $_POST['projeto_url_repositorio'] : '');
    $projetoDesign = trim(isset($_POST['projeto_url_design']) ? $_POST['projeto_url_design'] : '');
    $projetoHospedagem = trim(isset($_POST['projeto_hospedagem_resumo']) ? $_POST['projeto_hospedagem_resumo'] : '');
    $statusProjetoPermitidos = ['planejamento','producao','revisao','entregue','pausado','cancelado'];
    $etapasProjetoPermitidas = ['analise','design','construcao','testes'];

    if($nome == ''){
        Painel::alert('erro','Informe o nome do cliente');
    }else if($criarProjeto && $projetoNome == ''){
        Painel::alert('erro','Informe o nome do projeto ou desmarque o projeto inicial');
    }else if(!Painel::contratoValidate($arquivoContrato)){
        Painel::alert('erro','Contrato invalido. Envie PDF, JPG, PNG ou WEBP com ate 10MB');
    }else{
        $contratoArquivo = Painel::uploadContrato($arquivoContrato);

        if($contratoArquivo === false){
            Painel::alert('erro','Nao foi possivel salvar o contrato');
        }else{
            $pdo = Mysql::conect();
            try{
                $pdo->beginTransaction();
                $sql = $pdo->prepare("INSERT INTO `crm_clientes` (`nome`,`empresa`,`email`,`telefone`,`plano`,`modelo_pagamento`,`valor_mensalidade`,`vencimento_mensalidade`,`contrato_arquivo`,`status`,`observacoes`) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
                $sql->execute([$nome,$empresa,$email,$telefone,$plano,$modeloPagamento,$valorMensalidade,$vencimentoMensalidade,$contratoArquivo,$status,$observacoes]);

                $clienteId = (int)$pdo->lastInsertId();
                if($modeloPagamento == 'mensalidade'){
                    Painel::garantirManutencaoMensalCliente($clienteId,$valorMensalidade,$vencimentoMensalidade);
                }

                $projetoCriado = false;
                if($criarProjeto){
                    $projetoStatus = in_array($projetoStatus,$statusProjetoPermitidos,true) ? $projetoStatus : 'planejamento';
                    $projetoFinalizado = in_array($projetoStatus,['entregue','cancelado'],true);
                    $projetoEtapa = $projetoFinalizado ? 'finalizado' : (in_array($projetoEtapa,$etapasProjetoPermitidas,true) ? $projetoEtapa : 'analise');
                    $sql = $pdo->prepare("SELECT COALESCE(MAX(`ordem_pipeline`),0) + 1 FROM `crm_projetos` WHERE `etapa_pipeline` = ?");
                    $sql->execute([$projetoEtapa]);
                    $ordemProjeto = (int)$sql->fetchColumn();

                    $sql = $pdo->prepare("INSERT INTO `crm_projetos` (`cliente_id`,`nome`,`descricao`,`status`,`etapa_pipeline`,`ordem_pipeline`,`finalizado_em`,`data_inicio`,`prazo_entrega`,`valor`,`url_projeto`,`url_admin`,`url_repositorio`,`url_design`,`hospedagem_resumo`) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
                    $sql->execute([$clienteId,$projetoNome,$projetoDescricao,$projetoStatus,$projetoEtapa,$ordemProjeto,$projetoFinalizado ? date('Y-m-d H:i:s') : null,$projetoInicio,$projetoPrazo,$projetoValor,$projetoUrl,$projetoAdmin,$projetoRepositorio,$projetoDesign,$projetoHospedagem]);
                    $projetoCriado = true;
                }

                $pdo->commit();
                $mensagemSucesso = $modeloPagamento == 'mensalidade' ? 'Cliente cadastrado e manutencao mensal criada.' : 'Cliente cadastrado com sucesso!';
                if($projetoCriado){
                    $mensagemSucesso .= ' Projeto inicial enviado para o fluxo.';
                }
                Painel::alert('sucesso',$mensagemSucesso);
                $_POST = [];
            }catch(Throwable $e){
                if($pdo->inTransaction()){
                    $pdo->rollBack();
                }
                Painel::alert('erro','Nao foi possivel cadastrar cliente e projeto');
            }
        }
    }
}
?>

<div class="page-shell">
    <div class="page-head">
        <div>
            <span>CRM Tech-Code</span>
            <h2>Cadastrar cliente</h2>
            <p>Guarde contato, contrato assinado e a data fixa da manutencao mensal quando existir.</p>
        </div>
        <a class="btn-primary" href="<?php echo INCLUDE_URL_PAINEL?>clientes-crm"><i class="fas fa-table"></i> Ver clientes</a>
    </div>

    <div class="box-user">
        <div class="box-content form-card">
            <form method="post" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-single">
                        <label>Nome do cliente *</label>
                        <input type="text" name="nome" required value="<?php Painel::recoverPost('nome');?>">
                    </div>

                    <div class="form-single">
                        <label>Empresa / marca</label>
                        <input type="text" name="empresa" value="<?php Painel::recoverPost('empresa');?>">
                    </div>

                    <div class="form-single">
                        <label>Email</label>
                        <input type="text" name="email" value="<?php Painel::recoverPost('email');?>">
                    </div>

                    <div class="form-single">
                        <label>WhatsApp</label>
                        <input type="text" name="telefone" value="<?php Painel::recoverPost('telefone');?>">
                    </div>

                    <div class="form-single">
                        <label>Plano / contrato</label>
                        <input type="text" name="plano" placeholder="Landing, CRM, suporte..." value="<?php Painel::recoverPost('plano');?>">
                    </div>

                    <div class="form-single">
                        <label>Modelo de pagamento</label>
                        <select name="modelo_pagamento">
                            <option value="mensalidade" <?php echo (!isset($_POST['modelo_pagamento']) || $_POST['modelo_pagamento'] == 'mensalidade') ? 'selected' : ''; ?>>Com mensalidade</option>
                            <option value="projeto_unico" <?php echo (isset($_POST['modelo_pagamento']) && $_POST['modelo_pagamento'] == 'projeto_unico') ? 'selected' : ''; ?>>Projeto avulso</option>
                            <option value="sem_recorrencia" <?php echo (isset($_POST['modelo_pagamento']) && $_POST['modelo_pagamento'] == 'sem_recorrencia') ? 'selected' : ''; ?>>Sem recorrencia</option>
                        </select>
                    </div>

                    <div class="form-single">
                        <label>Valor mensal da manutencao</label>
                        <input type="text" name="valor_mensalidade" placeholder="Deixe vazio se nao tiver" value="<?php Painel::recoverPost('valor_mensalidade');?>">
                    </div>

                    <div class="form-single">
                        <label>Data mensal da manutencao</label>
                        <input type="date" name="vencimento_mensalidade" value="<?php Painel::recoverPost('vencimento_mensalidade');?>">
                    </div>

                    <div class="form-single">
                        <label>Contrato assinado</label>
                        <input type="file" name="contrato_arquivo" accept=".pdf,.jpg,.jpeg,.png,.webp">
                    </div>

                    <div class="form-single">
                        <label>Status</label>
                        <select name="status">
                            <option value="ativo">Ativo</option>
                            <option value="onboarding">Onboarding</option>
                            <option value="pausado">Pausado</option>
                            <option value="cancelado">Cancelado</option>
                        </select>
                    </div>

                    <div class="form-single full">
                        <label>Observacoes</label>
                        <textarea name="observacoes" rows="5" placeholder="Contexto, contrato, combinados e proximos passos."><?php Painel::recoverPost('observacoes');?></textarea>
                    </div>

                    <div class="form-single full inline-project-card">
                        <label class="checkbox-row">
                            <input type="checkbox" name="criar_projeto_junto" value="1" <?php echo isset($_POST['criar_projeto_junto']) ? 'checked' : ''; ?>>
                            Cadastrar projeto inicial junto com este cliente
                        </label>
                        <p>Preencha o nome do projeto para ele nascer vinculado ao cliente e entrar direto no fluxo.</p>
                    </div>

                    <div class="form-single full project-quick-fields">
                        <div class="project-quick-head">
                            <span><i class="fas fa-layer-group"></i> Projeto no fluxo</span>
                            <strong>Opcional, mas ja deixa a producao andando.</strong>
                        </div>

                        <div class="form-grid project-fields-grid">
                            <div class="form-single">
                                <label>Nome do projeto inicial</label>
                                <input type="text" name="projeto_nome" placeholder="Site, CRM, landing, automacao..." value="<?php Painel::recoverPost('projeto_nome');?>">
                            </div>

                            <div class="form-single">
                                <label>Etapa no fluxo</label>
                                <select name="projeto_etapa">
                                    <option value="analise" <?php echo (!isset($_POST['projeto_etapa']) || $_POST['projeto_etapa'] == 'analise') ? 'selected' : ''; ?>>Em analise</option>
                                    <option value="design" <?php echo (isset($_POST['projeto_etapa']) && $_POST['projeto_etapa'] == 'design') ? 'selected' : ''; ?>>Design</option>
                                    <option value="construcao" <?php echo (isset($_POST['projeto_etapa']) && $_POST['projeto_etapa'] == 'construcao') ? 'selected' : ''; ?>>Construcao</option>
                                    <option value="testes" <?php echo (isset($_POST['projeto_etapa']) && $_POST['projeto_etapa'] == 'testes') ? 'selected' : ''; ?>>Testes</option>
                                </select>
                            </div>

                            <div class="form-single">
                                <label>Status do projeto</label>
                                <select name="projeto_status">
                                    <option value="planejamento" <?php echo (!isset($_POST['projeto_status']) || $_POST['projeto_status'] == 'planejamento') ? 'selected' : ''; ?>>Planejamento</option>
                                    <option value="producao" <?php echo (isset($_POST['projeto_status']) && $_POST['projeto_status'] == 'producao') ? 'selected' : ''; ?>>Producao</option>
                                    <option value="revisao" <?php echo (isset($_POST['projeto_status']) && $_POST['projeto_status'] == 'revisao') ? 'selected' : ''; ?>>Revisao</option>
                                    <option value="entregue" <?php echo (isset($_POST['projeto_status']) && $_POST['projeto_status'] == 'entregue') ? 'selected' : ''; ?>>Entregue</option>
                                    <option value="pausado" <?php echo (isset($_POST['projeto_status']) && $_POST['projeto_status'] == 'pausado') ? 'selected' : ''; ?>>Pausado</option>
                                </select>
                            </div>

                            <div class="form-single">
                                <label>Valor do projeto</label>
                                <input type="text" name="projeto_valor" placeholder="Ex: 2500,00" value="<?php Painel::recoverPost('projeto_valor');?>">
                            </div>

                            <div class="form-single">
                                <label>Inicio do projeto</label>
                                <input type="date" name="projeto_data_inicio" value="<?php Painel::recoverPost('projeto_data_inicio');?>">
                            </div>

                            <div class="form-single">
                                <label>Prazo de entrega</label>
                                <input type="date" name="projeto_prazo_entrega" value="<?php Painel::recoverPost('projeto_prazo_entrega');?>">
                            </div>

                            <div class="form-single">
                                <label>Link do projeto</label>
                                <input type="text" name="projeto_url" placeholder="https://site.com" value="<?php Painel::recoverPost('projeto_url');?>">
                            </div>

                            <div class="form-single">
                                <label>Link admin/painel</label>
                                <input type="text" name="projeto_url_admin" placeholder="https://site.com/admin" value="<?php Painel::recoverPost('projeto_url_admin');?>">
                            </div>

                            <div class="form-single">
                                <label>Repositorio</label>
                                <input type="text" name="projeto_url_repositorio" placeholder="GitHub, GitLab..." value="<?php Painel::recoverPost('projeto_url_repositorio');?>">
                            </div>

                            <div class="form-single">
                                <label>Design / briefing</label>
                                <input type="text" name="projeto_url_design" placeholder="Figma, Drive, documento..." value="<?php Painel::recoverPost('projeto_url_design');?>">
                            </div>

                            <div class="form-single full">
                                <label>Hospedagem resumida</label>
                                <input type="text" name="projeto_hospedagem_resumo" placeholder="Ex: VPS Hostinger, cPanel, Cloudflare, Vercel..." value="<?php Painel::recoverPost('projeto_hospedagem_resumo');?>">
                            </div>

                            <div class="form-single full">
                                <label>Descricao / escopo do projeto</label>
                                <textarea name="projeto_descricao" rows="4" placeholder="Escopo, entregaveis e observacoes desse projeto."><?php Painel::recoverPost('projeto_descricao');?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="acao" class="btn-primary"><i class="fas fa-save"></i> Salvar cliente</button>
                    <a class="btn-secondary" href="<?php echo INCLUDE_URL_PAINEL?>cadastrar-projeto">Criar projeto</a>
                </div>
            </form>
        </div>
    </div>
</div>
