<?php $paginaAtual = basename($_SERVER['SCRIPT_NAME'], '.php'); ?>
<nav class="navbar navbar-expand-md app-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="../assets/img/logo.svg" alt="Caderno de Receitas" height="36">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav me-auto mb-2 mb-md-0">
                <li class="nav-item">
                    <a class="nav-link <?= $paginaAtual === 'index' ? 'active' : '' ?>" href="index.php">
                        <i class="bi bi-journal-bookmark"></i> Minhas receitas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $paginaAtual === 'cria' ? 'active' : '' ?>" href="cria.php">
                        <i class="bi bi-plus-circle"></i> Nova receita
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <span class="small text-muted"><i class="bi bi-person-circle"></i> <?= e($_SESSION['usuario_nome'] ?? '') ?></span>
                <a class="btn btn-outline-primary btn-sm" href="../actions/logout.php">
                    <i class="bi bi-box-arrow-right"></i> Sair
                </a>
            </div>
        </div>
    </div>
</nav>