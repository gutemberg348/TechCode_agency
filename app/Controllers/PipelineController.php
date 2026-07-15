<?php

namespace App\Controllers;

use App\Models\Project;
use Throwable;

final class PipelineController
{
    private const PROJECT_STAGES = ['analise','design','construcao','testes','finalizado'];
    private const TASK_STAGES = ['pendente','andamento','concluida'];

    public function update(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        if(!\Painel::logado()){
            $this->json(['ok'=>false,'message'=>'Sessao expirada'],401);
        }

        \Painel::initCrmTables();
        $type = $_POST['tipo'] ?? '';
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $stage = $_POST['etapa'] ?? '';
        $positions = isset($_POST['posicoes']) ? json_decode((string)$_POST['posicoes'],true) : [];

        if($id <= 0){
            $this->json(['ok'=>false,'message'=>'Movimento invalido'],422);
        }

        try{
            if($type === 'projeto' && in_array($stage,self::PROJECT_STAGES,true)){
                (new Project())->movePipeline($id,$stage,is_array($positions) ? $positions : []);
                $this->json(['ok'=>true,'etapa'=>$stage]);
            }

            if($type === 'tarefa' && in_array($stage,self::TASK_STAGES,true)){
                $this->moveTask($id,$stage,is_array($positions) ? $positions : []);
                $this->json(['ok'=>true,'etapa'=>$stage]);
            }

            $this->json(['ok'=>false,'message'=>'Movimento invalido'],422);
        }catch(Throwable $exception){
            $this->json(['ok'=>false,'message'=>'Nao foi possivel salvar o quadro'],500);
        }
    }

    private function moveTask(int $id,string $status,array $positions): void
    {
        $db = \Mysql::conect();
        $sql = $db->prepare("SELECT `data_tarefa` FROM `crm_tarefas_dia` WHERE `id` = ?");
        $sql->execute([$id]);
        $date = $sql->fetchColumn();

        if(!$date){
            throw new \RuntimeException('Tarefa nao encontrada');
        }

        try{
            $db->beginTransaction();
            $sql = $db->prepare("UPDATE `crm_tarefas_dia` SET `status`=? WHERE `id`=?");
            $sql->execute([$status,$id]);

            foreach($positions as $order=>$key){
                if(!is_string($key) || !preg_match('/^tarefa:(\d+)$/',$key,$match)){
                    continue;
                }
                $sql = $db->prepare("UPDATE `crm_tarefas_dia` SET `status`=?,`ordem`=? WHERE `id`=? AND `data_tarefa`=?");
                $sql->execute([$status,(int)$order,(int)$match[1],$date]);
            }

            $db->commit();
        }catch(Throwable $exception){
            if($db->inTransaction()){
                $db->rollBack();
            }
            throw $exception;
        }
    }

    private function json(array $payload,int $status = 200): never
    {
        http_response_code($status);
        echo json_encode($payload,JSON_UNESCAPED_UNICODE);
        exit;
    }
}
