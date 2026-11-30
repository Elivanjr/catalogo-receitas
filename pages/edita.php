<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/receitas.php';

exigirAutenticacao();

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php?erro=id');
    exit;
}

$receita = buscarReceita($conexao, (int) $_SESSION['usuario_id'], $id);
if ($receita === null) {
    header('Location: index.php?erro=naoencontrada');
    exit;
}

$tituloPagina = 'Editar receita';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<main class="container flex-grow-1 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <h1 class="h2 mb-4">Editar receita</h1>

            <?php renderAlerta(); ?>

            <div class="card card-form">
                <div class="card-body p-4">
                    <?php
                    $acao = '../actions/atualiza.php';
                    $textoBotao = 'Salvar alterações';
                    include __DIR__ . '/../includes/form_receita.php';
                    ?>
                </div>
            </div>
        </div>
    </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>