<?php
?>
<div class="wraper-dark">
</div>
<div class="box-user">
    <div class="box-content">
        <h2><i class="fas fa-pencil-alt"></i> Cadastrar Aluno</h2>

        <form method="post" enctype="multipart/form-data">

        <?php

            if(isset($_POST['acao'])){
                $nome = $_POST['nome'];
                $nascimento = $_POST['nascimento'];
                $cpf = $_POST['cpf'];
                $mae = $_POST['mae'];
                $pai = $_POST['pai'];
                $rg = $_POST['rg'];
                $observacao = $_POST['observacao'];
                $instituicao = $_POST['instituicao'];
                $inep = $_POST['inep'];
                $endereco = $_POST['endereco'];
                $bairro = $_POST['bairro'];
                $municipio = $_POST['municipio'];
                $cep = $_POST['cep'];
                $estado = $_POST['estado'];
                $modalidade = $_POST['modalidade'];
                $curso = $_POST['curso'];
                $conclusao = $_POST['conclusao'];
                $publicacao = $_POST['publicacao'];
                $protocolo = $_POST['protocolo'];


                    $sql = Mysql::conect()->prepare("INSERT INTO `clientes` (`nome`,`nascimento`,`cpf`,`mae`,`pai`,`rg`,`observacao`,`instituicao`,`inep`,`endereco`,`bairro`,`municipio`,`cep`,`estado`,`modalidade`,`curso`,`conclusao`,`publicacao`,`protocolo`) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
                    $sql->execute([$nome,$nascimento,$cpf,$mae,$pai,$rg,$observacao,$instituicao,$inep,$endereco,$bairro,$municipio,$cep,$estado,$modalidade,$curso,$conclusao,$publicacao,$protocolo]);                    
                }
            

        ?>


            <div class="form-single">
                <label>Nome </label>
                <input type="text" name="nome">
            </div>
            <div class="form-single">
                <label>Nascimento </label>
                <input type="text" name="nascimento">
            </div>

            <div class="form-single">
                <label>cpf </label>
                <input type="text" name="cpf">
            </div>

            <div class="form-single">
                <label>cpf </label>
                <input type="text" name="cpf">
            </div>

            <div class="form-single">
                <label>Mae </label>
                <input type="text" name="mae">
            </div>

            <div class="form-single">
                <label>pai </label>
                <input type="text" name="pai">
            </div>

            <div class="form-single">
                <label>rg </label>
                <input type="text" name="rg">
            </div>

            <div class="form-single">
                <label>observação </label>
                <input type="text" name="observacao">
            </div>

            <div class="form-single">
                <label>Instituição </label>
                <input type="text" name="instituicao">
            </div>

            <div class="form-single">
                <label>inep </label>
                <input type="text" name="inep">
            </div>

            
            <div class="form-single">
                <label>endereco </label>
                <input type="text" name="endereco">
            </div>

            
            <div class="form-single">
                <label>Bairro </label>
                <input type="text" name="bairro">
            </div>

            
            <div class="form-single">
                <label>Municipio </label>
                <input type="text" name="municipio">
            </div>

            
            <div class="form-single">
                <label>Cep </label>
                <input type="text" name="cep">
            </div>
                        
            <div class="form-single">
                <label>Estado </label>
                <input type="text" name="estado">
            </div>

            <div class="form-single">
                <label>Modalidade </label>
                <input type="text" name="modalidade">
            </div>

            <div class="form-single">
                <label>Curso </label>
                <input type="text" name="curso">
            </div>

            <div class="form-single">
                <label>Conclusão </label>
                <input type="text" name="conclusao">
            </div>

            
            <div class="form-single">
                <label>Publicação </label>
                <input type="text" name="publicacao">
            </div>

            
            <div class="form-single">
                <label>Protocolo </label>
                <input type="text" name="protocolo">
            </div>

            <div class="form-single">
                <input type="submit" name="acao" value="Atualizar">
            </div>

        </form>
    </div>
  </div>
