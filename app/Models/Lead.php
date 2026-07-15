<?php

namespace App\Models;

final class Lead extends Model
{
    public function create(array $data): int
    {
        $sql = $this->db->prepare("INSERT INTO `clientes` (`nome`,`email`,`telefone`,`desc`) VALUES (?,?,?,?)");
        $empresa = trim((string)($data['empresa'] ?? ''));
        $solucao = trim((string)($data['solucao'] ?? ''));
        $descricao = trim((string)($data['desc'] ?? ''));
        $contexto = [];
        if($empresa !== ''){
            $contexto[] = 'Empresa: '.$empresa;
        }
        if($solucao !== ''){
            $contexto[] = 'Solucao procurada: '.$solucao;
        }
        if($contexto){
            $descricao = implode("\n",$contexto)."\n\n".$descricao;
        }
        $sql->execute([
            trim((string)($data['nome'] ?? '')),
            trim((string)($data['email'] ?? '')),
            trim((string)($data['telefone'] ?? '')),
            $descricao
        ]);
        return (int)$this->db->lastInsertId();
    }
}
