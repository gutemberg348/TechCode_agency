<?php

namespace App\Models;

use Throwable;

final class Project extends Model
{
    public function movePipeline(int $id,string $stage,array $positions): void
    {
        try{
            $this->db->beginTransaction();
            $sql = $this->db->prepare("UPDATE `crm_projetos` SET `etapa_pipeline`=?,`finalizado_em`=CASE WHEN ?='finalizado' THEN NOW() ELSE NULL END WHERE `id`=?");
            $sql->execute([$stage,$stage,$id]);

            foreach($positions as $order=>$key){
                if(!is_string($key) || !preg_match('/^projeto:(\d+)$/',$key,$match)){
                    continue;
                }
                $sql = $this->db->prepare("UPDATE `crm_projetos` SET `etapa_pipeline`=?,`ordem_pipeline`=? WHERE `id`=?");
                $sql->execute([$stage,(int)$order,(int)$match[1]]);
            }

            if($stage === 'finalizado'){
                $sql = $this->db->prepare("UPDATE `crm_projetos` SET `status`='entregue' WHERE `id`=?");
            }else{
                $sql = $this->db->prepare("UPDATE `crm_projetos` SET `status`='producao' WHERE `id`=? AND `status`='entregue'");
            }
            $sql->execute([$id]);
            $this->db->commit();
        }catch(Throwable $exception){
            if($this->db->inTransaction()){
                $this->db->rollBack();
            }
            throw $exception;
        }
    }
}

