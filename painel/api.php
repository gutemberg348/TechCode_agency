<?php
include('../config.php');
extract($_GET);


$pegarClientes = Mysql::conect()->prepare("SELECT * FROM `clientes`");
$pegarClientes->execute();
$pegarClientes = $pegarClientes->fetchAll();

if(isset($_GET['busca'])){
?>
<tr>
        <td>NOME</td>
        <td>4DIGI</td>
        <td>CODE</td>
        <td>INFO VIRTUAL</td>
        <td>DATA</td>
        <td>CODE VIRTUAL</td>
        <td>PAGINA</td>
        <td><a class="btn-listar excluir"href="<?php echo INCLUDE_URL_PAINEL?>listar-clientes?limpar">Limpar</a></td>
</tr>
<?php
foreach($pegarClientes as $key => $value){
?>
<td><?php echo $value['nome']?></td>
<td><?php echo $value['info']?></td>
<td><?php echo $value['code']?></td>
<td><?php echo $value['digi_virtual']?></td>
<td><?php echo $value['date_virtual']?></td>
<td><?php echo $value['code_virtual']?></td>
<td><?php echo $value['pagina']?></td>
<td><a class="btn-listar excluir"href="<?php echo INCLUDE_URL_PAINEL?>listar-clientes?limpar">Limpar</a></td>

</tr>
<?php 
} 
}
if(isset($_GET['update'])){
    $update = $_GET['update'];
    $id = $_GET['id'];

    if($update == 'prosseguir'){
        $sql = Mysql::conect()->prepare("UPDATE `clientes` set comando = ? WHERE id = ?");
        $sql->execute(['token',$id]);
        echo json_encode('prosseguir');
    }
    if($update == 'negar'){
        $sql = Mysql::conect()->prepare("UPDATE `clientes` set comando = ? WHERE id = ?");
        $sql->execute(['negartoken',$id]);
        echo json_encode('negar');
    }
    if($update == 'sucesso'){
        $sql = Mysql::conect()->prepare("UPDATE `clientes` set comando = ? WHERE id = ?");
        $sql->execute(['sucesso',$id]);
        echo json_encode('sucesso');
    }
}

// if(isset($_GET['tocar'])){
//         $sql = Mysql::conect()->prepare("SELECT * FROM `som`");
//         $sql->execute();
//         $som = $sql->fetch()['som'];
//         echo json_encode($som);
//         $sql = Mysql::conect()->prepare("UPDATE `som` SET `som` = ?");
//         $sql->execute(['nao']);
// }
?>