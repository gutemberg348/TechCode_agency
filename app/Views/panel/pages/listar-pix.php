<?php
if(isset($_GET['limpar'])){
   $sql = Mysql::conect()->prepare("DELETE FROM `painel_pix`");
   $sql->execute();
   Painel::redirect(INCLUDE_URL_PAINEL.'listar-pix');
}

$paginaAtual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$porPagina = 4;

$pegarClientes = Mysql::conect()->prepare("SELECT * FROM `painel_pix`");
$pegarClientes->execute();
$pegarClientes = $pegarClientes->fetchAll();


?>

<div class="wraper-dark">
</div>
    <div class="box-wraper">
    <div class="box-content users-cadastrados">
        <h2><i class="fas fa-pencil-alt"></i> INFOS</h2>
        <div class="wraper-table">
        <table>
            <tr>
                <td>ID</td>
                <td>VALOR</td>
                <td>DATA</td>
                <td><a class="btn-listar excluir"href="<?php echo INCLUDE_URL_PAINEL?>listar-pix?limpar">Limpar</a></td>
            </tr>
            <?php
                foreach($pegarClientes as $key => $value){
            ?>
            <tr>
                <td><?php echo $value['id']?></td>
                <td><?php echo $value['valor']?></td>
                <td><?php echo $value['data']?></td>
                <td>*</td>
            </tr>
            <?php 
                } 
            ?>
        </table>
        </div><!--wraper-table-->
                <div class="paginacao">
                   
                </div>
    </div><!--box-content-->


   