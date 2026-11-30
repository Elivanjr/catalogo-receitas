<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/receitas.php';

exigirAutenticacao();

$receitas = listarReceitas($conexao, (int) $_SESSION['usuario_id']);
$classes = ['Doce' => 'doce', 'Salgado' => 'salgado', 'Bebida' => 'bebida'];
$icones  = ['Doce' => 'bi-cake2', 'Salgado' => 'bi-egg-fried', 'Bebida' => 'bi-cup-straw'];

$tituloPagina = 'Minhas receitas';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<main class="container flex-grow-1 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-0">Minhas receitas</h1>
            <p class="text-muted mb-0">
                <?= count($receitas) ?> <?= count($receitas) === 1 ? 'receita guardada' : 'receitas guardadas' ?>
            </p>
        </div>
        <a href="cria.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nova receita</a>
    </div>

    <?php renderAlerta(); ?>

    <?php if (empty($receitas)): ?>
        <div class="estado-vazio text-center py-5">
            <img src="../assets/img/vazio.svg" alt="" width="220" class="mb-3">
            <h2 class="h4">Seu caderno ainda está vazio</h2>
            <p class="text-muted">Cadastre a primeira receita para começar.</p>
            <a href="cria.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Cadastrar receita</a>
        </div>
    <?php else: ?>
        <div class="btn-group mb-4 filtros" role="group" aria-label="Filtrar por categoria">
            <button type="button" class="btn btn-outline-primary active" data-filtro="todas">Todas</button>
            <button type="button" class="btn btn-outline-primary" data-filtro="Doce">Doces</button>
            <button type="button" class="btn btn-outline-primary" data-filtro="Salgado">Salgados</button>
            <button type="button" class="btn btn-outline-primary" data-filtro="Bebida">Bebidas</button>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4" id="gradeReceitas">
            <?php foreach ($receitas as $r):
                $cat = $r['categoria'];
                $cls = $classes[$cat] ?? 'doce';
                $ico = $icones[$cat] ?? 'bi-egg-fried';
            ?>
                <div class="col receita-col" data-categoria="<?= e($cat) ?>">
                    <article class="card h-100 receita-card">
                        <div class="card-header cat-<?= $cls ?> fw-semibold">
                            <i class="bi <?= $ico ?>"></i> <?= e($cat) ?>
                        </div>
                        <img src="../assets/img/<?= $cls ?>.svg" class="card-img-top" alt="" loading="lazy">
                        <div class="card-body d-flex flex-column">
                            <h2 class="card-title h5"><?= e($r['titulo']) ?></h2>
                            <div class="mt-auto d-flex gap-2 pt-3">
                                <button type="button" class="btn btn-primary flex-grow-1"
                                        data-bs-toggle="modal" data-bs-target="#modalLeitura"
                                        data-titulo="<?= e($r['titulo']) ?>"
                                        data-categoria="<?= e($cat) ?>"
                                        data-tempo="<?= e(formatarTempo((int) $r['tempo_preparo'])) ?>"
                                        data-ingredientes="<?= e($r['ingredientes']) ?>"
                                        data-modo="<?= e($r['modo_preparo']) ?>">
                                    <i class="bi bi-book"></i> Ler receita
                                </button>
                                <a class="btn btn-outline-secondary" href="edita.php?id=<?= (int) $r['id'] ?>"
                                   aria-label="Editar <?= e($r['titulo']) ?>" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-outline-danger"
                                        data-bs-toggle="modal" data-bs-target="#modalExcluir"
                                        data-id="<?= (int) $r['id'] ?>" data-titulo="<?= e($r['titulo']) ?>"
                                        aria-label="Excluir <?= e($r['titulo']) ?>" title="Excluir">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-footer text-muted">
                            <i class="bi bi-clock"></i> <?= e(formatarTempo((int) $r['tempo_preparo'])) ?>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<div class="modal fade" id="modalLeitura" tabindex="-1" aria-labelledby="leituraTitulo" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h2 class="modal-title h4" id="leituraTitulo"></h2>
                    <div class="text-muted small mt-1">
                        <span id="leituraCategoria"></span> &middot; <i class="bi bi-clock"></i> <span id="leituraTempo"></span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <h3 class="h6 secao-receita">Ingredientes</h3>
                <ul id="leituraIngredientes" class="lista-ingredientes"></ul>
                <h3 class="h6 secao-receita mt-4">Modo de preparo</h3>
                <div id="leituraModo" class="texto-receita"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalExcluir" tabindex="-1" aria-labelledby="excluirTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="post" action="../actions/remove.php">
            <div class="modal-header">
                <h2 class="modal-title h5" id="excluirTitulo">Excluir receita?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">A receita <strong id="excluirNome"></strong> será excluída e não poderá ser recuperada.</p>
                <input type="hidden" name="id" id="excluirId">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Excluir</button>
            </div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>