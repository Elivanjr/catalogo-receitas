<?php
require_once __DIR__ . '/../includes/auth.php';

if (usuarioAutenticado()) {
    header('Location: index.php');
    exit;
}

$tituloPagina = 'Criar conta';
$bodyClass = 'pagina-login';
$semRodape = true;
include __DIR__ . '/../includes/header.php';
?>
<main class="flex-grow-1">
    <div class="row g-0 min-vh-100">
        <div class="col-lg-6 login-side d-none d-lg-flex align-items-end p-5">
            <p class="login-frase">Comece o seu caderno de receitas hoje.</p>
        </div>

        <div class="col-lg-6 d-flex align-items-center justify-content-center p-4">
            <div class="login-box w-100">
                <img src="../assets/img/logo.svg" alt="Caderno de Receitas" height="44" class="mb-4">
                <h1 class="h3 mb-1">Criar conta</h1>
                <p class="text-muted mb-4">Leva menos de um minuto.</p>

                <?php renderAlerta(); ?>

                <form method="post" action="../actions/cadastra.php" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome</label>
                        <input type="text" class="form-control" id="nome" name="nome" maxlength="100" required autofocus autocomplete="name">
                        <div class="invalid-feedback">Informe o seu nome.</div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" class="form-control" id="email" name="email" maxlength="150" required autocomplete="email">
                        <div class="invalid-feedback">Informe um e-mail válido.</div>
                    </div>

                    <div class="mb-3">
                        <label for="senha" class="form-label">Senha</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="senha" name="senha" minlength="6" required autocomplete="new-password">
                            <button class="btn btn-outline-secondary" type="button" data-toggle-senha="#senha" aria-label="Mostrar ou ocultar senha">
                                <i class="bi bi-eye"></i>
                            </button>
                            <div class="invalid-feedback">A senha precisa ter no mínimo 6 caracteres.</div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="confirmar_senha" class="form-label">Confirmar senha</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="confirmar_senha" name="confirmar_senha"
                                   data-confirma="#senha" required autocomplete="new-password">
                            <button class="btn btn-outline-secondary" type="button" data-toggle-senha="#confirmar_senha" aria-label="Mostrar ou ocultar senha">
                                <i class="bi bi-eye"></i>
                            </button>
                            <div class="invalid-feedback">As senhas precisam ser iguais.</div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">Criar conta</button>
                </form>

                <p class="text-center text-muted mt-4 mb-0">
                    Já tem conta? <a href="login.php">Entrar</a>
                </p>
            </div>
        </div>
    </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>