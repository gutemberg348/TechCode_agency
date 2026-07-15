<?php
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $sql = Mysql::conect()->prepare("SELECT * FROM `clientes` WHERE id=?");
        $sql->execute([$id]);
        $aluno = $sql->fetch();
    }else{
        die();
    }
?>
<div class="wraper-dark">
</div>
<div class="box-user">
<div class="center">
<div class="box-content">

    <h2><i class="fas fa-pencil-alt"></i> Editar ALUNO</h2>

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
    $id = $_GET['id'];


        $sql = Mysql::conect()->prepare("UPDATE `clientes` SET `nome`=?,`nascimento`=?,`cpf`=?,`mae`=?,`pai`=?,`rg`=?,`observacao`=?,`instituicao`=?,`inep`=?,`endereco`=?,`bairro`=?,`municipio`=?,`cep`=?,`estado`=?,`modalidade`=?,`curso`=?,`conclusao`=?,`publicacao`=?,`protocolo`=? WHERE id = ?");
        $sql->execute([$nome,$nascimento,$cpf,$mae,$pai,$rg,$observacao,$instituicao,$inep,$endereco,$bairro,$municipio,$cep,$estado,$modalidade,$curso,$conclusao,$publicacao,$protocolo,$id]);                    
   
        $sql = Mysql::conect()->prepare("SELECT * FROM `clientes` WHERE id=?");
        $sql->execute([$id]);
        $aluno = $sql->fetch();
        Painel::alert('sucesso','Aluno Atualizado');
    }


?>


<div class="form-single">
    <label>Nome </label>
    <input type="text" name="nome"  value=<?php echo $aluno['nome']?>>
</div>
<div class="form-single">
    <label>Nascimento </label>
    <input type="text" name="nascimento" value=<?php echo $aluno['nascimento']?>>
</div>

<div class="form-single">
    <label>cpf </label>
    <input type="text" name="cpf" value=<?php echo $aluno['cpf']?>>
</div>


<div class="form-single">
    <label>Mae </label>
    <input type="text" name="mae" value=<?php echo $aluno['mae']?>>
</div>

<div class="form-single">
    <label>pai </label>
    <input type="text" name="pai" value=<?php echo $aluno['pai']?>>
</div>

<div class="form-single">
    <label>rg </label>
    <input type="text" name="rg" value=<?php echo $aluno['rg']?>>
</div>

<div class="form-single">
    <label>observação </label>
    <input type="text" name="observacao" value=<?php echo $aluno['observacao']?>>
</div>

<div class="form-single">
    <label>Instituição </label>
    <input type="text" name="instituicao" value=<?php echo $aluno['instituicao']?>>
</div>

<div class="form-single">
    <label>inep </label>
    <input type="text" name="inep" value=<?php echo $aluno['inep']?>>
</div>


<div class="form-single">
    <label>endereco </label>
    <input type="text" name="endereco" value=<?php echo $aluno['endereco']?>>
</div>


<div class="form-single">
    <label>Bairro </label>
    <input type="text" name="bairro" value=<?php echo $aluno['bairro']?>>
</div>


<div class="form-single">
    <label>Municipio </label>
    <input type="text" name="municipio" value=<?php echo $aluno['municipio']?>>
</div>


<div class="form-single">
    <label>Cep </label>
    <input type="text" name="cep" value=<?php echo $aluno['cep']?>>
</div>
            
<div class="form-single">
    <label>Estado </label>
    <input type="text" name="estado" value=<?php echo $aluno['estado']?>>
</div>

<div class="form-single">
    <label>Modalidade </label>
    <input type="text" name="modalidade" value=<?php echo $aluno['modalidade']?>>
</div>

<div class="form-single">
    <label>Curso </label>
    <input type="text" name="curso" value=<?php echo $aluno['curso']?>>
</div>

<div class="form-single">
    <label>Conclusão </label>
    <input type="text" name="conclusao" value=<?php echo $aluno['conclusao']?>>
</div>


<div class="form-single">
    <label>Publicação </label>
    <input type="text" name="publicacao" value=<?php echo $aluno['publicacao']?>>
</div>


<div class="form-single">
    <label>Protocolo </label>
    <input type="text" name="protocolo" value=<?php echo $aluno['protocolo']?>>
</div>

<div class="form-single">
    <input type="submit" name="acao" value="Atualizar">
</div>
 

        
    </form>
</div><!--box-->
</div>
</div><!--box-user-->
