<?php
/*
 * Formulário compartilhado entre cria.php e edita.php.
 * Espera: $acao (URL da action), $receita (array ou null), $textoBotao (string)
 */
$r = $receita ?? [];
$categoriaAtual = $r['categoria'] ?? '';
?>
<form method="post" action="<?= e($acao) ?>" class="needs-validation" novalidate>
    <?php if (!empty($r['id'])): ?>
        <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
    <?php endif; ?>

    <div class="row g-3">
        <div class="col-md-6">
            <label for="titulo" class="form-label">Título</label>
            <input type="text" class="form-control" id="titulo" name="titulo" maxlength="150" required
                   placeholder="Ex.: Bolo de cenoura" value="<?= e($r['titulo'] ?? '') ?>">
            <div class="invalid-feedback">Informe o título da receita.</div>
        </div>

        <div class="col-sm-6 col-md-3">
            <label for="categoria" class="form-label">Categoria</label>
            <select class="form-select" id="categoria" name="categoria" required>
                <option value="" disabled <?= $categoriaAtual === '' ? 'selected' : '' ?>>Escolha…</option>
                <?php foreach (['Doce', 'Salgado', 'Bebida'] as $cat): ?>
                    <option value="<?= $cat ?>" <?= $categoriaAtual === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                <?php endforeach; ?>
            </select>
            <div class="invalid-feedback">Escolha uma categoria.</div>
        </div>

        <div class="col-sm-6 col-md-3">
            <label for="tempo_preparo" class="form-label">Tempo de preparo</label>
            <div class="input-group">
                <input type="number" class="form-control" id="tempo_preparo" name="tempo_preparo" min="1" step="1" required
                       value="<?= e($r['tempo_preparo'] ?? '') ?>">
                <span class="input-group-text">min</span>
                <div class="invalid-feedback">Informe pelo menos 1 minuto.</div>
            </div>
        </div>

        <div class="col-12">
            <label for="ingredientes" class="form-label">Ingredientes</label>
            <textarea class="form-control" id="ingredientes" name="ingredientes" rows="7" required
                      placeholder="Um ingrediente por linha&#10;3 cenouras médias&#10;4 ovos&#10;2 xícaras de farinha"><?= e($r['ingredientes'] ?? '') ?></textarea>
            <div class="invalid-feedback">Liste os ingredientes.</div>
        </div>

        <div class="col-12">
            <label for="modo_preparo" class="form-label">Modo de preparo</label>
            <textarea class="form-control" id="modo_preparo" name="modo_preparo" rows="9" required
                      placeholder="Descreva o passo a passo"><?= e($r['modo_preparo'] ?? '') ?></textarea>
            <div class="invalid-feedback">Descreva o modo de preparo.</div>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mt-4">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check2"></i> <?= e($textoBotao) ?></button>
        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>