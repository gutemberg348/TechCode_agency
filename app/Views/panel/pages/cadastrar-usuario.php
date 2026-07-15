<?php
?>
<div class="wraper-dark">
</div>
<div class="box-user">
    <div class="box-content">
        <h2><i class="fas fa-pencil-alt"></i> Cadastrar Usuario</h2>

        <form method="post" enctype="multipart/form-data">

        <?php

            if(isset($_POST['acao'])){
                $login = $_POST['login'];
                $nome = $_POST['nome'];
                $senha = $_POST['password'];


                if($login == ''){
                    Painel::alert('erro','Login vazio');
                }else if($nome == ''){
                    Painel::alert('erro','Nome vazio');
                }else if($senha == ''){
                    Painel::alert('erro','Senha vazia');
                }else{
                    // nao esta vaio verifica se sao validos
              
                        // tudo valido pode cadastrar
                        $sql = Mysql::conect()->prepare("INSERT INTO `users` VALUES(null,?,?,?)");
                        $sql->execute([$login,$senha,$nome]);                    
                }
            }

        ?>

            <div class="form-single">
                <label>Login </label>
                <input type="text" name="login">
            </div>
            <div class="form-single">
                <label>Nome </label>
                <input type="text" name="nome">
            </div>
            <div class="form-single">
                <label>Senha </label>
                <input type="password" name="password">
            </div>
          
            <div class="form-single">
                <input type="submit" name="acao" value="Atualizar">
            </div>

        </form>
    </div>
  </div>