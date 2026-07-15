<div class="wraper-dark">
</div>

<div class="box-wraper">
        <div class="box-content users-cadastrados">
            <h2><i class="fas fa-globe-europe"></i> Usuarios Cadastrados</h2>
            <div class="table">
                <div class="row">
                    <div class="col">
                        <span>Usuario</span>
                    </div>
                    <div class="col">
                        <span>Cargo</span>
                    </div>
                </div><!--row-->

                <div class="row scroll">
                <?php
                $usuariosPainel = Mysql::conect()->prepare("SELECT * FROM `users`");
                $usuariosPainel->execute();
                $usuariosPainel = $usuariosPainel->fetchAll();
                foreach($usuariosPainel as $key => $value){?>
                    <div class="col">
                        <span class="User-painel"><?php echo $value['user']; ?></span>
                    </div>
                    <div class="col">
                        <span class="cargo">Admin</span>
                    </div>                    
                    <?php }?>
                    <div class="clear"></div>
                </div><!--row-->
            </div><!--table-->
        </div><!--box-content-->
    </div><!--box-wraper-->
    
