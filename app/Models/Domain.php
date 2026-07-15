<?php

namespace App\Models;

final class Domain extends Model
{
    public function expiringUntil(string $date): array
    {
        $sql = $this->db->prepare("SELECT * FROM `crm_dominios` WHERE `status`!='inativo' AND `vencimento` IS NOT NULL AND `vencimento`<=? ORDER BY `vencimento`");
        $sql->execute([$date]);
        return $sql->fetchAll();
    }
}

