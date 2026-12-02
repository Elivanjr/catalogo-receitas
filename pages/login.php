<?php
require_once __DIR__ . '/../includes/auth.php';

if (usuarioAutenticado()) {
    header('Location: index.php');
    exit;
}

$tituloPagina = 'Entrar';
$bodyClass = 'pagina-login';
$semRodape = true;
include __DIR__ . '/../includes/header.php';
?>
<main class="flex-grow-1">
    <div class="row g-0 min-vh-100">
        <div class="col-lg-6 login-side d-none d-lg-flex align-items-end p-5">
            <p class="login-frase">Receitas boas merecem um caderno só delas.</p>
        </div>

        <div class="col-lg-6 d-flex align-items-center justify-content-center p-4">
            <div class="login-box w-100">
                <img src="../assets/img/logo.svg" alt="Caderno de Receitas" height="44" class="mb-4">
                <h1 class="h3 mb-1">Entrar</h1>
                <p class="text-muted mb-4">Acesse o seu caderno de receitas.</p>

                <?php renderAlerta(); ?>

                <form method="post" action="../actions/autentica.php" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" class="form-control" id="email" name="email" required autofocus autocomplete="email">
                        <div class="invalid-feedback">Informe um e-mail válido.</div>
                    </div>
                    <div class="mb-4">
                        <label for="senha" class="form-label">Senha</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="senha" name="senha" required autocomplete="current-password">
                            <button class="btn btn-outline-secondary" type="button" data-toggle-senha="#senha" aria-label="Mostrar ou ocultar senha">
                                <i class="bi bi-eye"></i>
                            </button>
                            <div class="invalid-feedback">Informe a senha.</div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2">Entrar</button>
                </form>
                <p class="text-center text-muted mt-4 mb-0">
                    Ainda não tem conta? <a href="cadastra.php">Criar conta</a>
                </p>
            </div>
        </div>
    </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>