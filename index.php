<?php require 'header.php'; ?>
    <div class="container">
        <div class="col-lg-12">
            <h3>Buscador em PHP</h3>
            <form method="POST">
                <input type="text" class="form-control" name="search" placeholder="Faça uma busca por cidade" />
                <br />
                <input type="submit" class="btn btn-primary" name="btnSearch" id="btnSearch" value="Buscar" />
            </form>
        </div>
        <?php if($result): ?>
        <div class="container" id="resultTable">
            <div class="row g-3" style="margin-top:10px;">
                <?php foreach($result as $res): ?>
                    <div class="col-12 col-md-6 col-lg-4" style="margin-top:10px;margin-bottom:10px;">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <p>
                                    <?php echo $res['cidade_nome']; ?> de
                                    <?php echo $res['estado_uf']; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
<?php require 'footer.php'; ?>
