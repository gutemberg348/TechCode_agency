<?php

namespace App\Models;

final class Maintenance extends Model
{
    public function find(int $id): ?array
    {
        $sql = $this->db->prepare("SELECT * FROM `crm_manutencoes` WHERE `id`=?");
        $sql->execute([$id]);
        return $sql->fetch() ?: null;
    }
}

