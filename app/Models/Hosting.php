<?php

namespace App\Models;

final class Hosting extends Model
{
    public function active(): array
    {
        return $this->db->query("SELECT * FROM `crm_hospedagens` WHERE `status`!='inativo' ORDER BY `id` DESC")->fetchAll();
    }
}

