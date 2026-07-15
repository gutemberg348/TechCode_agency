<?php

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tech-Code CRM | Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo INCLUDE_URL_PAINEL?>css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.css">
</head>
<body>
<div class="box-wraper-login">
    <div class="login-shell">
        <div class="login-brand">
            <div class="login-logo-lockup">
                <img src="<?php echo INCLUDE_URL; ?>imgs/tech-code-logo-160.jpg" alt="Logo Tech-Code" width="92" height="92" decoding="async">
                <span>TECH-CODE</span>
            </div>
            <h1>CRM da agencia</h1>
            <p>Clientes, projetos, prazos e mensalidades no mesmo painel.</p>
        </div>

        <div class="box-login">
        <?php
        if(isset($_POST['acao'])){
            $user = $_POST['usuario'];
            $password = $_POST['senha'];
            if($user == '' || $password == ''){
                Painel::alert('erro','Preencha todos os campos');
            }else{
            $sql = Mysql::conect()->prepare("SELECT * FROM `users` WHERE `user` = ? AND `senha`= ? ");
            $sql->execute([$user,$password]);

            $info = $sql->fetch();
            if($sql->rowCount() > 0){
                $_SESSION['login'] = true;
                $_SESSION['user'] = $user;
                $_SESSION['senha'] = $password;
                $_SESSION['nome'] = $info['nome'];
                header('Location:' .INCLUDE_URL_PAINEL);
                die();
            }else{
                Painel::alert('erro','Usuario ou senha invalido');
            }
        }
        }
        ?>
            <div class="login-card-head">
                <img class="login-card-logo" src="<?php echo INCLUDE_URL; ?>imgs/tech-code-logo-160.jpg" alt="Logo Tech-Code" width="58" height="58" decoding="async">
                <div>
                    <span>Acesso restrito</span>
                    <h2>Entrar no painel</h2>
                </div>
            </div>

            <form class="login" method="post">
                <label>Usuario</label>
                <div class="input-icon">
                    <i class="fas fa-user"></i>
                    <input type="text" name="usuario" placeholder="seu login">
                </div>

                <label>Senha</label>
                <div class="input-icon">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="senha" placeholder="sua senha">
                </div>

                <div class="login-options">
                    <label><input type="checkbox" name="lembrar"> Ficar logado</label>
                    <span>Tech-Code Ops</span>
                </div>

                <input type="submit" name="acao" value="Acessar CRM">
            </form>
        </div><!--box-login -->
    </div>
    </div><!--box-wraper-login-->
    
</body>
</html>
