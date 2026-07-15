<?php

namespace App\Models;

final class ContactSetting extends Model
{
    public function phone(): string
    {
        $row = $this->db->query("SELECT `telefone` FROM `telefone` LIMIT 1")->fetch();
        return isset($row['telefone']) ? (string)$row['telefone'] : '';
    }
}

