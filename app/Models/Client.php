<?php

namespace App\Models;

final class Client extends Model
{
    public function find(int $id): ?array
    {
        $sql = $this->db->prepare("SELECT * FROM `crm_clientes` WHERE `id`=?");
        $sql->execute([$id]);
        return $sql->fetch() ?: null;
    }
}

