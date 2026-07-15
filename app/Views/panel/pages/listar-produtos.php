<?php
if(isset($_GET['excluir'])){
    $idExcluir = intval($_GET['excluir']);
    Painel::delete('produto',$idExcluir);
    Painel::redirect(INCLUDE_URL_PAINEL.'listar-produtos');
}
$sql = Mysql::conect()->prepare("SELECT * FROM `produto`");
$sql->execute();
$produtos = $sql->fetchAll();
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
                <td>Img</td>
                <td>Preço</td>
                <td>#</td>
            </tr>
            <?php
                foreach($produtos as $value){
            ?>
            <tr>
                <td><?php echo $value['nome']?></td>
                <td><?php echo $value['preco']?></td>
                <td><a href="<?php echo INCLUDE_URL_PAINEL?>listar-produtos?excluir=<?php echo $value['id']?>" class="btn-listar excluir"><i class="fas fa-times"></i> excluir</a></td>
        
            </tr>
            <?php 
                } 
            ?>
        </table>
        </div><!--wraper-table-->
                
    </div><!--box-content-->
    </div>
