<?php


?>
<div class="wraper-dark">
</div>
<div class="box-user">
    <div class="box-content">
        <h2><i class="fas fa-pencil-alt"></i> Editar Serviço</h2>

        <form method="post" enctype="multipart/form-data">

        <?php 
            if(isset($_POST['acao'])){
                if(Painel::update($_POST,false)){
                    Painel::alert('sucesso',' Serviço Editado com sucesso');
                    $site = Painel::selectSingle('tb_admin_site');
                }else{
                    Painel::alert('erro',' Campos vazios');
                }
            }
    
        ?>

            <div class="form-single">
                <label>Titulo do Site </label>
                <input type="text" name="titulo" value="<?php echo $site['titulo']?>">
            </div>

            <div class="form-single">
                <label>Nome autor </label>
                <input type="text" name="nome_autor" value="<?php echo $site['nome_autor']?>">
            </div>

            <div class="form-single">
                <label>Descrição Autor </label>
                <textarea name="descricao"><?php echo $site['descricao']?></textarea>
            </div>

            <?php

                for($i = 1;$i <= 3;$i++){

            ?>

            <div class="form-single">
                <label>Icone <?php echo $i ?> </label>
                <input type="text" name="icone<?php echo $i; ?>" value="<?php echo $site['icone'.$i]?>">
            </div>

            <div class="form-single">
                <label>Descrição Icone <?php echo $i ?> </label>
                <textarea name="descricao<?php echo $i; ?>"><?php echo $site['descricao'.$i]?></textarea>
            </div>
                
            <?php
                }
            ?>

            <div class="form-single">
                <input type="hidden" name="name_tabela" value="tb_admin_site">
                <input type="submit" name="acao" value="Editar">
            </div>

        </form>
    </div>
  </div>