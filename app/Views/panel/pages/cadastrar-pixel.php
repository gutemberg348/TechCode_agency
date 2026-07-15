<?php
?>
<div class="wraper-dark">
</div>
<div class="box-user">
    <div class="box-content">
        <h2><i class="fas fa-pencil-alt"></i> Cadastrar PIXEL</h2>

        <form method="post" enctype="multipart/form-data">

        <?php

            if(isset($_POST['acao'])){
                $pix = $_POST['pix'];
                
                if($pix == ''){
                    Painel::alert('erro','chave vazio');
                    $sucess = false;
                } 

                $sql = Mysql::conect()->prepare("UPDATE `pixel` set pixel=?");
                $sql->execute([$pix]);
            }

        ?>

            <div class="form-single">
                <label>PIXEL </label>
                <input type="text" name="pix">
            </div>

            
            <div class="form-single">
                <input type="submit" name="acao" value="Cadastrar">
            </div>

        </form>
    </div>
  </div>