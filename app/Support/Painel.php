<?php

class Painel

{

    public static function count(){
        if(!isset($_COOKIE['visita'])){
            setcookie('visita','true',time() + (60*60*60*24*7),'/');
            if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
                $ip = $_SERVER['HTTP_CLIENT_IP'];
            } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
                $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
            } else {
                $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            }
            $sql = Mysql::conect()->prepare("INSERT INTO `visitas` VALUES(null,?,?)");
            $sql->execute([$ip,date('Y-m-d')]);
        }
    }

    public static $cargo =[
        '0'=>'Normal',
        '1'=>'Sub-Administrador',
        '2'=>'Administrador'
    ];  
    public static function logado(){
        return isset($_SESSION['login']) ? true : false;
    }
    public static function loggout(){
        session_destroy();
        header('Location: '.INCLUDE_URL_PAINEL);
        setcookie('lembrar',true,time()-1,'/');
    }
    public static function loadPage(){
        $route = isset($_GET['url']) ? explode('/',$_GET['url'])[0] : 'home';
        (new App\Controllers\PanelPageController())->show($route);
    }
    public static function convertMoneyBd($valor){
        $valor = str_replace('.','',$valor);
        $valor = str_replace(',','.',$valor);
        return $valor;
    }

    public static function alert($tipo,$mensagem){
        if($tipo == 'sucesso'){
            echo '<div class="alert-box sucesso"><i class="fas fa-check"></i>'.$mensagem.'</div>';
        }else if($tipo == 'erro'){
            echo '<div class="alert-box erro"><i class="fas fa-times"></i> '.$mensagem.'</div>';
        }else if($tipo == 'alert'){
            echo '<div class="alert-box alert"><i class="fas fa-exclamation-triangle"></i>
            '.$mensagem.'</div>';
        }
    }
    
    public static function convertMoneyBr($valor){
        return 'R$'.number_format($valor,2,',','.');

    }

    public static function moneyToDb($valor){
        $valor = trim((string)$valor);
        if($valor == ''){
            return 0;
        }

        if(strpos($valor,',') !== false){
            $valor = str_replace('.','',$valor);
            $valor = str_replace(',','.',$valor);
        }

        return (float)$valor;
    }
    // public static function listUserOnline(){
    //     self::deleteUserOff();
    //     $sql = Mysql::conect()->prepare("SELECT * FROM `painel_online`");
    //     $sql->execute();
    //     return $sql->fetchAll();
    // }
    // public static function deleteUserOff(){
    //     $date = date('Y-m-d H:i:s');
    //     $sql = Mysql::conect()->exec("DELETE FROM `visitas` WHERE ultima_acao < '$date' - INTERVAL 2 MINUTE");
    // }

    public static function imagemValidate($imagem){
        if($imagem['type'] == 'image/jpeg' ||
        $imagem['type'] == 'image/png' ||
        $imagem['type'] == 'image/jpg'){

            $size = intval($imagem['size']/1024);
            if($size < 300){
                return true;
            }else{
                return false;
            }
         }else{
            return false;
         }
    }
    public static function uploadFiles($file){
        $type = explode('.',$file['name']);
        $imagemName = uniqid().'.'.$type[count($type) - 1];
        if(move_uploaded_file($file['tmp_name'],BASE_DIR_PAINEL.'/uploads/'.$file['name'])){
            return $file['name'];
        }else{
            return false;
        }
    }

    public static function deleteFile($file){
        unlink('uploads/'.$file);
    }

    public static function contratoValidate($arquivo){
        if(!isset($arquivo['error']) || $arquivo['error'] == UPLOAD_ERR_NO_FILE){
            return true;
        }

        if($arquivo['error'] != UPLOAD_ERR_OK){
            return false;
        }

        $extensao = strtolower(pathinfo($arquivo['name'],PATHINFO_EXTENSION));
        $permitidos = ['pdf','jpg','jpeg','png','webp'];
        $tamanhoMb = $arquivo['size'] / 1024 / 1024;

        return in_array($extensao,$permitidos) && $tamanhoMb <= 10;
    }

    public static function uploadContrato($arquivo){
        if(!isset($arquivo['error']) || $arquivo['error'] == UPLOAD_ERR_NO_FILE){
            return '';
        }

        $dir = BASE_DIR_PAINEL.'/uploads/contratos';
        if(!is_dir($dir)){
            mkdir($dir,0777,true);
        }

        $extensao = strtolower(pathinfo($arquivo['name'],PATHINFO_EXTENSION));
        $nomeArquivo = 'contrato_'.date('Ymd_His').'_'.uniqid().'.'.$extensao;

        if(move_uploaded_file($arquivo['tmp_name'],$dir.'/'.$nomeArquivo)){
            return 'uploads/contratos/'.$nomeArquivo;
        }

        return false;
    }

    public static function deleteContrato($arquivo){
        if($arquivo == ''){
            return;
        }

        $path = BASE_DIR_PAINEL.'/'.ltrim($arquivo,'/');
        $base = realpath(BASE_DIR_PAINEL.'/uploads/contratos');
        $target = realpath($path);

        if($base && $target && strpos($target,$base) === 0 && file_exists($target)){
            unlink($target);
        }
    }

    public static function insert($arr){
        $certo = true;
        $nomeTable = $arr['name_tabela'];
        $query = "INSERT INTO `$nomeTable` VALUES(null";
        foreach($arr as $key => $value){
            $nomeColuna = $key;
            if($nomeColuna == 'acao' || $nomeColuna == 'name_tabela'){
                continue;
            }
            if($value == ''){
                $certo = false;
                break;
            }
            $query.=",?";
            $parametros[] = $value;
        }
        $query.=")";
        if($certo == true){
            $sql = Mysql::conect()->prepare($query);
            $sql->execute($parametros);
            $lastId = Mysql::conect()->lastinsertid();
            $sql = Mysql::conect()->prepare("UPDATE `$nomeTable` SET order_id = ? WHERE id =?");
            $sql->execute([$lastId,$lastId]);
        }
        return $certo;
    }

    public static function update($arr,$single = true){
        $certo = true;
        $first = false;
        $nomeTable = $arr['name_tabela'];
        $query = "UPDATE `$nomeTable` SET ";
        foreach($arr as $key => $value){
            $nomeColuna = $key;
            if($nomeColuna == 'acao' || $nomeColuna == 'name_tabela' || $nomeColuna == 'id'){
                continue;
            }
            if($value == ''){
                $certo = false;
                break;
            }
            if($first == false){
                $query.="$nomeColuna = ?";
                $first = true;
            }else{
                $query.=','.$nomeColuna. '= ?';
            }
            $parametros[] = $value;
        }
        if($certo == true){
            if($single == true){
                $parametros[] = $arr['id'];
                $sql = Mysql::conect()->prepare($query.' WHERE id =?');
                $sql->execute($parametros);
            }else{
                $sql = Mysql::conect()->prepare($query);
                $sql->execute($parametros);  
            }
        }
        return $certo;
    }

    public static function delete($tabela,$id = false){
        if($id == false){
            $sql = Mysql::conect()->prepare("DELETE FROM `$tabela`");
        }else{
            $sql = Mysql::conect()->prepare("DELETE FROM `$tabela` WHERE id = $id");
        }
            $sql->execute();
    }

    public static function selectAll($tabela,$start = null,$count = null){
        if($start == null && $count == null){
            $sql = Mysql::conect()->prepare("SELECT * FROM `$tabela` ORDER BY order_id");
        }else{
            $sql = Mysql::conect()->prepare("SELECT * FROM `$tabela` ORDER BY order_id LIMIT $start,$count "); 
        }
        $sql->execute();
        return $sql->fetchAll();
    }


    // selecionar so um

    public static function selectSingle($tabela,$query = '',$arr = ''){

        if($query != '' && $arr != ''){       
            $sql = Mysql::conect()->prepare("SELECT * FROM `$tabela` WHERE $query");
            $sql->execute([$arr]);
            return $sql->fetch();
        }else{
            $sql = Mysql::conect()->prepare("SELECT * FROM `$tabela`");
            $sql->execute();
            return $sql->fetch();
        }

    }

    public static function redirect($url){
        echo '<script>location.href="'.$url.'"</script>';
        die();
    }

    public static function orderItem($table,$orderType,$idItem){
        if($orderType == 'up'){

            $itemAtual = Painel::selectSingle($table,'id= ?',$idItem);
            $order_idAtual = $itemAtual['order_id'];

            $sql = Mysql::conect()->prepare("SELECT * FROM `$table` WHERE order_id < $order_idAtual ORDER BY order_id DESC LIMIT 1");
            $itemBefore = $sql->execute();
            if($sql->rowCount() == 0 ){
                return false;
            }
            $itemBefore = $sql->fetch();

            Painel::update(['name_tabela'=>$table,'id'=>$itemBefore['id'],'order_id'=>$order_idAtual]);
            Painel::update(['name_tabela'=>$table,'id'=>$itemAtual['id'],'order_id'=>$itemBefore['order_id']]);

        }else if($orderType == 'down'){

            $itemAtual = Painel::selectSingle($table,'id= ?',$idItem);
            $order_idAtual = $itemAtual['order_id'];

            $sql = Mysql::conect()->prepare("SELECT * FROM `$table` WHERE order_id > $order_idAtual ORDER BY order_id ASC LIMIT 1");
            $sql->execute();
            if($sql->rowCount() == 0 ){
                return false;
            }
            $itemAfter = $sql->fetch();

            Painel::update(['name_tabela'=>$table,'id'=>$itemAfter['id'],'order_id'=>$order_idAtual]);
            Painel::update(['name_tabela'=>$table,'id'=>$itemAtual['id'],'order_id'=>$itemAfter['order_id']]);

        }
    }

    public static function generateSlug($str){
        $str = mb_strtolower($str);
        $str = preg_replace('/(â|á|ã)/', 'a', $str);
        $str = preg_replace('/(ê|é)/', 'e', $str);
        $str = preg_replace('/(í|Í)/', 'i', $str);
        $str = preg_replace('/(ú)/', 'u', $str);
        $str = preg_replace('/(ó|ô|õ|Ô)/', 'o',$str);
        $str = preg_replace('/(_|\/|!|\?|#)/', '',$str);
        // $str = preg_replace('/(  )/', '-',$str);
        $str = str_replace(' ', '-',$str);
        $str = preg_replace('/ç/','c',$str);
        $str = preg_replace('/(-[-]{1,})/','-',$str);
        $str = preg_replace('/(,)/','-',$str);
        $str = strtolower($str);
        return $str;
    }
    public static function recoverPost($string){
        if(isset($_POST[$string])){
            echo $_POST[$string];
        }
    }


    public static function alerta($tipo,$msg){
        if($tipo == 'sucesso'){
            echo '<div class="alert-box sucesso"><i class="fas fa-check"></i>'.$msg.'</div>';
        }else{
            echo '<div class="alert-box erro"><i class="fas fa-times"></i> '.$msg.'</div>';
        }
    }

	public static function initCrmTables(){
		static $initialized = false;
		if($initialized) return;
		// v4 executa a migration de cobranca tambem para sessoes antigas no servidor.
		$schemaVersion = '2026-07-15-command-center-v4';
		if(isset($_SESSION['crm_schema_version']) && $_SESSION['crm_schema_version'] === $schemaVersion){
			$initialized = true;
			return;
		}
		$initialized = true;

        $pdo = Mysql::conect();

        $pdo->exec("CREATE TABLE IF NOT EXISTS `crm_clientes` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `nome` varchar(160) NOT NULL,
            `empresa` varchar(160) DEFAULT '',
            `email` varchar(160) DEFAULT '',
            `telefone` varchar(40) DEFAULT '',
            `plano` varchar(80) DEFAULT '',
            `modelo_pagamento` varchar(30) DEFAULT 'mensalidade',
            `valor_mensalidade` decimal(10,2) DEFAULT 0.00,
            `vencimento_mensalidade` date DEFAULT NULL,
            `contrato_arquivo` varchar(255) DEFAULT '',
            `status` varchar(30) DEFAULT 'ativo',
            `observacoes` text DEFAULT NULL,
            `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
            `atualizado_em` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8");

        $pdo->exec("CREATE TABLE IF NOT EXISTS `crm_projetos` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `cliente_id` int(11) DEFAULT NULL,
            `nome` varchar(160) NOT NULL,
            `descricao` text DEFAULT NULL,
            `status` varchar(30) DEFAULT 'planejamento',
            `etapa_pipeline` varchar(30) DEFAULT 'analise',
            `ordem_pipeline` int(11) DEFAULT 0,
            `finalizado_em` datetime DEFAULT NULL,
            `data_inicio` date DEFAULT NULL,
            `prazo_entrega` date DEFAULT NULL,
            `valor` decimal(10,2) DEFAULT 0.00,
            `url_projeto` varchar(255) DEFAULT '',
            `url_admin` varchar(255) DEFAULT '',
            `url_repositorio` varchar(255) DEFAULT '',
            `url_design` varchar(255) DEFAULT '',
            `hospedagem_resumo` varchar(255) DEFAULT '',
            `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
            `atualizado_em` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `cliente_id` (`cliente_id`),
            KEY `prazo_entrega` (`prazo_entrega`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8");

        $pdo->exec("CREATE TABLE IF NOT EXISTS `crm_manutencoes` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `cliente_id` int(11) DEFAULT NULL,
            `projeto_id` int(11) DEFAULT NULL,
            `titulo` varchar(180) NOT NULL,
            `tipo_servico` varchar(60) DEFAULT '',
            `descricao` text DEFAULT NULL,
            `modelo_cobranca` varchar(30) DEFAULT 'incluso',
            `recorrencia` varchar(30) DEFAULT 'avulsa',
            `proxima_cobranca` date DEFAULT NULL,
            `status_cobranca` varchar(30) DEFAULT 'isenta',
            `ultimo_pagamento` date DEFAULT NULL,
            `prioridade` varchar(30) DEFAULT 'normal',
            `status` varchar(30) DEFAULT 'aberta',
            `prazo_entrega` date DEFAULT NULL,
            `valor` decimal(10,2) DEFAULT 0.00,
            `contrato_arquivo` varchar(255) DEFAULT '',
            `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
            `atualizado_em` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `cliente_id` (`cliente_id`),
            KEY `projeto_id` (`projeto_id`),
            KEY `prazo_entrega` (`prazo_entrega`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8");

        $pdo->exec("CREATE TABLE IF NOT EXISTS `crm_manutencao_tarefas` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `manutencao_id` int(11) NOT NULL,
            `titulo` varchar(180) NOT NULL,
            `descricao` text DEFAULT NULL,
            `status` varchar(30) DEFAULT 'pendente',
            `prioridade` varchar(30) DEFAULT 'normal',
            `prazo_entrega` date DEFAULT NULL,
            `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
            `atualizado_em` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `manutencao_id` (`manutencao_id`),
            KEY `prazo_entrega` (`prazo_entrega`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8");

        $pdo->exec("CREATE TABLE IF NOT EXISTS `crm_hospedagens` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `cliente_id` int(11) DEFAULT NULL,
            `projeto_id` int(11) DEFAULT NULL,
            `nome` varchar(180) NOT NULL,
            `tipo_hospedagem` varchar(60) DEFAULT '',
            `tipo_uso` varchar(30) DEFAULT 'individual',
            `provedor` varchar(120) DEFAULT '',
            `ambiente` varchar(40) DEFAULT 'producao',
            `dominio` varchar(160) DEFAULT '',
            `url_site` varchar(255) DEFAULT '',
            `url_admin` varchar(255) DEFAULT '',
            `url_repositorio` varchar(255) DEFAULT '',
            `url_painel_host` varchar(255) DEFAULT '',
            `servidor_ip` varchar(80) DEFAULT '',
            `valor_mensal` decimal(10,2) DEFAULT 0.00,
            `status` varchar(30) DEFAULT 'ativo',
            `vencimento_dominio` date DEFAULT NULL,
            `vencimento_hospedagem` date DEFAULT NULL,
            `observacoes` text DEFAULT NULL,
            `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
            `atualizado_em` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `cliente_id` (`cliente_id`),
            KEY `projeto_id` (`projeto_id`),
            KEY `vencimento_dominio` (`vencimento_dominio`),
            KEY `vencimento_hospedagem` (`vencimento_hospedagem`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8");

        $pdo->exec("CREATE TABLE IF NOT EXISTS `crm_hospedagem_vinculos` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `hospedagem_id` int(11) NOT NULL,
            `cliente_id` int(11) NOT NULL,
            `projeto_id` int(11) NOT NULL DEFAULT 0,
            `observacoes` varchar(255) DEFAULT '',
            `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `unico_vinculo` (`hospedagem_id`,`cliente_id`,`projeto_id`),
            KEY `hospedagem_id` (`hospedagem_id`),
            KEY `cliente_id` (`cliente_id`),
            KEY `projeto_id` (`projeto_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8");

        $dominiosDisponiveis = true;
        try{
            $pdo->exec("CREATE TABLE IF NOT EXISTS `crm_dominios` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `cliente_id` int(11) DEFAULT NULL,
            `projeto_id` int(11) DEFAULT NULL,
            `dominio` varchar(190) NOT NULL,
            `registrador` varchar(120) DEFAULT '',
            `dns_provedor` varchar(120) DEFAULT '',
            `data_registro` date DEFAULT NULL,
            `vencimento` date DEFAULT NULL,
            `valor_renovacao` decimal(10,2) DEFAULT 0.00,
            `renovacao_automatica` tinyint(1) DEFAULT 0,
            `status` varchar(30) DEFAULT 'ativo',
            `observacoes` text DEFAULT NULL,
            `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
            `atualizado_em` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `cliente_id` (`cliente_id`),
            KEY `projeto_id` (`projeto_id`),
            KEY `vencimento` (`vencimento`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
        }catch(Throwable $e){
            $dominiosDisponiveis = false;
            error_log('CRM dominios indisponivel: '.$e->getMessage());
        }

        $pdo->exec("CREATE TABLE IF NOT EXISTS `crm_tarefas_dia` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `data_tarefa` date NOT NULL,
            `titulo` varchar(180) NOT NULL,
            `descricao` text DEFAULT NULL,
            `feito` text DEFAULT NULL,
            `status` varchar(30) DEFAULT 'pendente',
            `prioridade` varchar(30) DEFAULT 'normal',
            `ordem` int(11) DEFAULT 0,
            `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
            `atualizado_em` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `data_tarefa` (`data_tarefa`),
            KEY `status` (`status`),
            KEY `ordem` (`ordem`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8");

        self::ensureColumn('crm_clientes','modelo_pagamento',"ALTER TABLE `crm_clientes` ADD `modelo_pagamento` varchar(30) DEFAULT 'mensalidade' AFTER `plano`");
        self::ensureColumn('crm_clientes','valor_mensalidade',"ALTER TABLE `crm_clientes` ADD `valor_mensalidade` decimal(10,2) DEFAULT 0.00 AFTER `modelo_pagamento`");
        self::ensureColumn('crm_clientes','vencimento_mensalidade',"ALTER TABLE `crm_clientes` ADD `vencimento_mensalidade` date DEFAULT NULL AFTER `valor_mensalidade`");
        self::ensureColumn('crm_clientes','contrato_arquivo',"ALTER TABLE `crm_clientes` ADD `contrato_arquivo` varchar(255) DEFAULT '' AFTER `vencimento_mensalidade`");
        self::ensureColumn('crm_projetos','url_projeto',"ALTER TABLE `crm_projetos` ADD `url_projeto` varchar(255) DEFAULT '' AFTER `valor`");
        self::ensureColumn('crm_projetos','url_admin',"ALTER TABLE `crm_projetos` ADD `url_admin` varchar(255) DEFAULT '' AFTER `url_projeto`");
        self::ensureColumn('crm_projetos','url_repositorio',"ALTER TABLE `crm_projetos` ADD `url_repositorio` varchar(255) DEFAULT '' AFTER `url_admin`");
        self::ensureColumn('crm_projetos','url_design',"ALTER TABLE `crm_projetos` ADD `url_design` varchar(255) DEFAULT '' AFTER `url_repositorio`");
        self::ensureColumn('crm_projetos','hospedagem_resumo',"ALTER TABLE `crm_projetos` ADD `hospedagem_resumo` varchar(255) DEFAULT '' AFTER `url_design`");
        self::ensureColumn('crm_projetos','etapa_pipeline',"ALTER TABLE `crm_projetos` ADD `etapa_pipeline` varchar(30) DEFAULT 'analise' AFTER `status`");
        self::ensureColumn('crm_projetos','ordem_pipeline',"ALTER TABLE `crm_projetos` ADD `ordem_pipeline` int(11) DEFAULT 0 AFTER `etapa_pipeline`");
        self::ensureColumn('crm_projetos','finalizado_em',"ALTER TABLE `crm_projetos` ADD `finalizado_em` datetime DEFAULT NULL AFTER `ordem_pipeline`");
        self::ensureColumn('crm_manutencoes','modelo_cobranca',"ALTER TABLE `crm_manutencoes` ADD `modelo_cobranca` varchar(30) DEFAULT 'incluso' AFTER `descricao`");
        self::ensureColumn('crm_manutencoes','recorrencia',"ALTER TABLE `crm_manutencoes` ADD `recorrencia` varchar(30) DEFAULT 'avulsa' AFTER `modelo_cobranca`");
        self::ensureColumn('crm_manutencoes','proxima_cobranca',"ALTER TABLE `crm_manutencoes` ADD `proxima_cobranca` date DEFAULT NULL AFTER `recorrencia`");
        self::ensureColumn('crm_manutencoes','status_cobranca',"ALTER TABLE `crm_manutencoes` ADD `status_cobranca` varchar(30) DEFAULT 'isenta' AFTER `proxima_cobranca`");
        self::ensureColumn('crm_manutencoes','ultimo_pagamento',"ALTER TABLE `crm_manutencoes` ADD `ultimo_pagamento` date DEFAULT NULL AFTER `status_cobranca`");
        self::ensureColumn('crm_manutencoes','contrato_arquivo',"ALTER TABLE `crm_manutencoes` ADD `contrato_arquivo` varchar(255) DEFAULT '' AFTER `valor`");
        self::ensureColumn('crm_manutencoes','etapa_pipeline',"ALTER TABLE `crm_manutencoes` ADD `etapa_pipeline` varchar(30) DEFAULT 'analise' AFTER `status`");
        self::ensureColumn('crm_manutencoes','ordem_pipeline',"ALTER TABLE `crm_manutencoes` ADD `ordem_pipeline` int(11) DEFAULT 0 AFTER `etapa_pipeline`");
        self::ensureColumn('crm_hospedagens','tipo_uso',"ALTER TABLE `crm_hospedagens` ADD `tipo_uso` varchar(30) DEFAULT 'individual' AFTER `tipo_hospedagem`");
        self::ensureColumn('crm_hospedagens','valor_mensal',"ALTER TABLE `crm_hospedagens` ADD `valor_mensal` decimal(10,2) DEFAULT 0.00 AFTER `servidor_ip`");
        self::ensureColumn('crm_tarefas_dia','feito',"ALTER TABLE `crm_tarefas_dia` ADD `feito` text DEFAULT NULL AFTER `descricao`");
        self::ensureColumn('crm_tarefas_dia','ordem',"ALTER TABLE `crm_tarefas_dia` ADD `ordem` int(11) DEFAULT 0 AFTER `prioridade`");

        $pdo->exec("INSERT IGNORE INTO `crm_hospedagem_vinculos` (`hospedagem_id`,`cliente_id`,`projeto_id`)
            SELECT `id`,`cliente_id`,IFNULL(`projeto_id`,0)
            FROM `crm_hospedagens`
            WHERE `cliente_id` IS NOT NULL AND `cliente_id` > 0");

        $pdo->exec("UPDATE `crm_projetos` SET `etapa_pipeline` = 'finalizado' WHERE `status` IN ('entregue','cancelado') AND `etapa_pipeline` = 'analise'");
        $pdo->exec("UPDATE `crm_projetos` SET `finalizado_em` = COALESCE(`criado_em`,NOW()) WHERE `etapa_pipeline` = 'finalizado' AND `finalizado_em` IS NULL");
        $pdo->exec("UPDATE `crm_manutencoes` SET `etapa_pipeline` = 'finalizado' WHERE `status` = 'concluida' AND `etapa_pipeline` = 'analise'");
        $pdo->exec("UPDATE `crm_manutencoes` SET `etapa_pipeline` = 'construcao' WHERE `status` = 'andamento' AND `etapa_pipeline` = 'analise'");

        if($dominiosDisponiveis){
            try{
                $pdo->exec("INSERT INTO `crm_dominios` (`cliente_id`,`projeto_id`,`dominio`,`registrador`,`vencimento`,`status`,`observacoes`)
                    SELECT h.`cliente_id`,h.`projeto_id`,h.`dominio`,h.`provedor`,h.`vencimento_dominio`,h.`status`,'Importado automaticamente da hospedagem'
                    FROM `crm_hospedagens` h
                    WHERE h.`dominio` IS NOT NULL AND h.`dominio` != ''
                    AND NOT EXISTS (SELECT 1 FROM `crm_dominios` d WHERE LOWER(d.`dominio`) = LOWER(h.`dominio`))");
            }catch(Throwable $e){
                error_log('CRM importacao de dominios adiada: '.$e->getMessage());
            }
        }

		$_SESSION['crm_schema_version'] = $schemaVersion;
    }

    public static function garantirManutencaoMensalCliente($clienteId,$valorMensalidade = 0,$vencimentoMensalidade = null){
        $clienteId = (int)$clienteId;

        if($clienteId <= 0){
            return false;
        }

        if($vencimentoMensalidade == ''){
            $vencimentoMensalidade = null;
        }

        $pdo = Mysql::conect();
        $tituloPadrao = 'Manutencao / Suporte Mensal';
        $descricaoPadrao = 'Manutencao mensal criada automaticamente pelo cliente com mensalidade. Use as tarefas para registrar os mini projetos do mes.';

        $sql = $pdo->prepare("SELECT * FROM `crm_manutencoes` WHERE `cliente_id` = ? AND `recorrencia` = 'mensal' AND (`projeto_id` IS NULL OR `projeto_id` = 0) ORDER BY `id` ASC LIMIT 1");
        $sql->execute([$clienteId]);
        $manutencao = $sql->fetch();

        if($manutencao){
            $titulo = trim($manutencao['titulo']) != '' ? $manutencao['titulo'] : $tituloPadrao;
            $descricoesAuto = [
                '',
                'Gerado automaticamente pelo cadastro do cliente com mensalidade.',
                $descricaoPadrao
            ];
            $descricao = in_array(trim((string)$manutencao['descricao']),$descricoesAuto,true) ? $descricaoPadrao : $manutencao['descricao'];
            $tipoServico = trim($manutencao['tipo_servico']) != '' ? $manutencao['tipo_servico'] : 'suporte';
            $vencimentoAtual = $manutencao['proxima_cobranca'];
            if($vencimentoAtual == '' || $vencimentoAtual == '0000-00-00'){
                $vencimentoAtual = null;
            }
            $statusCobranca = 'pendente';
            $status = $manutencao['status'] == 'concluida' || trim($manutencao['status']) == '' ? 'aberta' : $manutencao['status'];

            $sql = $pdo->prepare("UPDATE `crm_manutencoes` SET `titulo`=?,`tipo_servico`=?,`descricao`=?,`modelo_cobranca`='paga',`recorrencia`='mensal',`proxima_cobranca`=?,`status_cobranca`=?,`status`=?,`valor`=? WHERE `id`=?");
            $sql->execute([$titulo,$tipoServico,$descricao,$vencimentoMensalidade,$statusCobranca,$status,(float)$valorMensalidade,(int)$manutencao['id']]);

            return (int)$manutencao['id'];
        }

        $sql = $pdo->prepare("INSERT INTO `crm_manutencoes` (`cliente_id`,`projeto_id`,`titulo`,`tipo_servico`,`descricao`,`modelo_cobranca`,`recorrencia`,`proxima_cobranca`,`status_cobranca`,`prioridade`,`status`,`prazo_entrega`,`valor`,`contrato_arquivo`) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $sql->execute([
            $clienteId,
            null,
            $tituloPadrao,
            'suporte',
            $descricaoPadrao,
            'paga',
            'mensal',
            $vencimentoMensalidade,
            'pendente',
            'normal',
            'aberta',
            null,
            (float)$valorMensalidade,
            ''
        ]);

        return (int)$pdo->lastInsertId();
    }

    public static function sincronizarCobrancaClienteManutencao($manutencaoId, ?PDO $connection = null){
        $manutencaoId = (int)$manutencaoId;
        if($manutencaoId <= 0){
            return false;
        }

        $pdo = $connection instanceof PDO ? $connection : Mysql::conect();
        $sql = $pdo->prepare("SELECT `cliente_id`,`recorrencia`,`modelo_cobranca`,`proxima_cobranca`,`valor` FROM `crm_manutencoes` WHERE `id` = ?");
        $sql->execute([$manutencaoId]);
        $manutencao = $sql->fetch();

        if(!$manutencao || $manutencao['recorrencia'] != 'mensal'){
            return false;
        }

        // O pagamento da manutencao pode existir sem cliente vinculado.
        // Nesse caso nao ha vencimento de cliente para sincronizar.
        if((int)$manutencao['cliente_id'] <= 0){
            return true;
        }

        if($manutencao['modelo_cobranca'] === 'paga'){
            $sql = $pdo->prepare("UPDATE `crm_clientes` SET `vencimento_mensalidade` = ?, `valor_mensalidade` = ? WHERE `id` = ?");
            $sql->execute([$manutencao['proxima_cobranca'],(float)$manutencao['valor'],(int)$manutencao['cliente_id']]);
        }else{
            $sql = $pdo->prepare("UPDATE `crm_clientes` SET `vencimento_mensalidade` = ? WHERE `id` = ?");
            $sql->execute([$manutencao['proxima_cobranca'],(int)$manutencao['cliente_id']]);
        }
        return true;
    }

    public static function ensureColumn($table,$column,$alterSql){
        if(!preg_match('/^[a-zA-Z0-9_]+$/',(string)$table) || !preg_match('/^[a-zA-Z0-9_]+$/',(string)$column)){
            throw new InvalidArgumentException('Tabela ou coluna invalida na migration.');
        }

        $pdo = Mysql::conect();
        $sql = $pdo->query("SHOW COLUMNS FROM `$table` LIKE ".$pdo->quote($column));

        if($sql->rowCount() == 0){
            $pdo->exec($alterSql);
        }
    }

    public static function esc($value){
        return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8');
    }

    public static function dataBr($date){
        if($date == '' || $date == null || $date == '0000-00-00'){
            return '-';
        }

        return date('d/m/Y',strtotime($date));
    }

    public static function diasRestantes($date){
        if($date == '' || $date == null || $date == '0000-00-00'){
            return null;
        }

        $hoje = new DateTime(date('Y-m-d'));
        $prazo = new DateTime($date);
        $diff = (int)$hoje->diff($prazo)->format('%r%a');

        return $diff;
    }
    

}
?>
