<?php
?>
<div class="wraper-dark">
</div>
<div class="box-user">
    <div class="box-content">
        <h2><i class="fas fa-pencil-alt"></i> Cadastrar CHAVE</h2>

        <form method="post" enctype="multipart/form-data">

        <?php
            $sql = Mysql::conect()->prepare("SELECT * FROM `TELEFONE`");
            $sql->execute();
            $chave = $sql->fetch();

            if(isset($_POST['acao'])){
                $pix = $_POST['pix'];
                
                if($pix == ''){
                    Painel::alert('erro','chave vazio');
                    $sucess = false;
                } 

                $sql = Mysql::conect()->prepare("UPDATE `telefone` set telefone=?");
                $sql->execute([$pix]);

                $sql = Mysql::conect()->prepare("SELECT * FROM `telefone`");
                $sql->execute();
                $chave = $sql->fetch();
            }

        ?>

            <div class="form-single">
                <label>Telefone </label>
                <input type="text" value="<?php echo $chave['telefone']?>"name="pix">
            </div>

            
            <div class="form-single">
                <input type="submit" name="acao" value="Cadastrar">
            </div>

        </form>
    </div>
  </div>