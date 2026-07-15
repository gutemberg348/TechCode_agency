<?php
if(isset($_GET['limpar'])){
   $sql = Mysql::conect()->prepare("DELETE FROM `clientes`");
   $sql->execute();
   Painel::redirect(INCLUDE_URL_PAINEL.'listar-clientes');
}

if(isset($_GET['excluir'])){
    $id = (int)$_GET['excluir'];
    $sql = Mysql::conect()->prepare("DELETE FROM `clientes` WHERE `id` = ?");
    $sql->execute([$id]);
    Painel::redirect(INCLUDE_URL_PAINEL.'listar-clientes');
}

$pegarClientes = [];
try{
    $sql = Mysql::conect()->prepare("SELECT * FROM `clientes` ORDER BY `id` DESC");
    $sql->execute();
    $pegarClientes = $sql->fetchAll();
}catch(Exception $e){}
?>

<div class="page-shell">
    <div class="page-head">
        <div>
            <span>Captacao</span>
            <h2>Leads do site</h2>
            <p>Contatos enviados pelo formulario publico da Tech-Code.</p>
        </div>
        <a class="btn-primary" href="<?php echo INCLUDE_URL_PAINEL?>cadastrar-cliente"><i class="fas fa-user-plus"></i> Virar cliente</a>
    </div>

    <div class="box-content crm-card users-cadastrados">
        <div class="section-title">
            <div>
                <span><?php echo count($pegarClientes);?> leads</span>
                <h2>Novas oportunidades</h2>
            </div>
            <?php if(count($pegarClientes) > 0){ ?>
                <a class="btn-listar excluir" href="<?php echo INCLUDE_URL_PAINEL?>listar-clientes?limpar">Limpar tudo</a>
            <?php } ?>
        </div>

        <div class="wraper-table">
            <table class="crm-table">
                <tr>
                    <td>Nome</td>
                    <td>Email</td>
                    <td>Telefone</td>
                    <td>Descricao</td>
                    <td>Acoes</td>
                </tr>
                <?php if(count($pegarClientes) == 0){ ?>
                <tr><td colspan="5" class="empty-state">Nenhum lead recebido ainda.</td></tr>
                <?php } ?>
                <?php foreach($pegarClientes as $value){ ?>
                <tr>
                    <td><strong><?php echo Painel::esc($value['nome']);?></strong></td>
                    <td><?php echo Painel::esc($value['email']);?></td>
                    <td><?php echo Painel::esc($value['telefone']);?></td>
                    <td><small><?php echo Painel::esc($value['desc']);?></small></td>
                    <td class="actions-cell">
                        <a class="btn-listar edit" href="<?php echo INCLUDE_URL_PAINEL?>cadastrar-cliente">Cadastrar CRM</a>
                        <a class="btn-listar excluir" href="<?php echo INCLUDE_URL_PAINEL?>listar-clientes?excluir=<?php echo (int)$value['id'];?>">Excluir</a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div><!--wraper-table-->
    </div><!--box-content-->
</div>
