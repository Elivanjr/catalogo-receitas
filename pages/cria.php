<?php
require_once __DIR__ . '/../includes/auth.php';

exigirAutenticacao();

$tituloPagina = 'Nova receita';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<main class="container flex-grow-1 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <h1 class="h2 mb-4">Nova receita</h1>

            <?php renderAlerta(); ?>

            <div class="card card-form">
                <div class="card-body p-4">
                    <?php
                    $acao = '../actions/salva.php';
                    $receita = null;
                    $textoBotao = 'Salvar receita';
                    include __DIR__ . '/../includes/form_receita.php';
                    ?>
                </div>
            </div>
        </div>
    </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>