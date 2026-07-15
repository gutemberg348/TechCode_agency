<?php
if(isset($_GET['excluir'])){
    $idExcluir = intval($_GET['excluir']);
    Painel::delete('categorias',$idExcluir);
    Painel::redirect(INCLUDE_URL_PAINEL.'listar-categorias');
}
$sql = Mysql::conect()->prepare("SELECT * FROM `categorias`");
$sql->execute();
$categorias = $sql->fetchAll();
?>

<div class="wraper-dark">
</div>
    <div class="box-wraper">
    <div class="box-content users-cadastrados">
        <h2><i class="fas fa-pencil-alt"></i> Categorias cadastradas</h2>
        <div class="wraper-table">
        <table>
            <tr>
                <td>Nome</td>
                <td>#</td>
            </tr>
            <?php
                foreach($categorias as $key => $value){
            ?>
            <tr>
                <td><?php echo $value['nome']?></td>
                <td><a href="<?php echo INCLUDE_URL_PAINEL?>listar-categorias?excluir=<?php echo $value['id']?>" class="btn-listar excluir"><i class="fas fa-times"></i> excluir</a></td>
        
            </tr>
            <?php 
                } 
            ?>
        </table>
        </div><!--wraper-table-->
                
    </div><!--box-content-->
    </div>
