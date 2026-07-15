<div class="wraper-dark">
</div>
<div class="box-user">
<div class="center">
<div class="box-content">

    <h2><i class="fas fa-pencil-alt"></i> Editar Usuario</h2>

    <form method="post" enctype="multipart/form-data">

        <?php
            if(isset($_POST['acao'])){
                $nome = $_POST['nome'];
                $senha = $_POST['password'];
                $imagem = $_FILES['imagem'];
                $usuario = new Usuario();
                $imagem_atual = $_POST['img_atual'];

                if($imagem['name'] != ''){
                    // VAI TER UPLOAD
                    if(Painel::imagemValidate($imagem)){
                        Painel::deleteFile($imagem_atual);
                        $imagem = Painel::uploadFiles($imagem);
                        if($usuario->updateUser($nome,$senha,$imagem)){
                            // ATUALIZOU COM IMG
                            Painel::alert('sucesso','Atualizado com sucesso, com IMG');
                        }else{
                            // ERRO AO ATUALIZAR COM IMG
                            Painel::alert('erro','erro ao atualizar, com IMG');
                        }
                    }else{
                        // IMAGEM FORMATO NAO VALIDO
                        Painel::alert('erro','erro com formato, com IMG');
                    }
                }else{
                    // IMAGEM ATUAL SEM UPLOAD
                    $imagem = $imagem_atual;
                     if($usuario->updateUser($nome,$senha,$imagem)){
                        Painel::alert('sucesso','Atualizado com sucesso');
                    }else{
                        Painel::alert('erro','erro ao atualizar');
                    }
            }
        }
        ?>

        <div class="form-single">
            <label>Nome </label>
            <input type="text" name="nome" required value="<?php echo $_SESSION['nome']?>">
        </div>
        <div class="form-single">
            <label>Senha </label>
            <input type="password" name="password" required value="<?php echo $_SESSION['password']?>">
        </div>

        <div class="form-single">
            <input type="submit" name="acao" value="Atualizar">
        </div>
    </form>
</div><!--box-->
</div>
</div><!--box-user-->
