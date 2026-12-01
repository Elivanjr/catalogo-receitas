<?php
if (!function_exists('e')) {
    function e($valor): string
    {
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('formatarTempo')) {
    function formatarTempo(int $minutos): string
    {
        if ($minutos < 60) {
            return $minutos . ' min';
        }
        $h = intdiv($minutos, 60);
        $m = $minutos % 60;
        return $m > 0 ? "$h h $m min" : "$h h";
    }
}

if (!function_exists('renderAlerta')) {
    function renderAlerta(): void
    {
        $sucessos = [
            'cadastrada'   => 'Receita cadastrada com sucesso!',
            'atualizada'   => 'Receita atualizada com sucesso!',
            'excluida'     => 'Receita excluída.',
            'conta_criada' => 'Conta criada com sucesso! Faça login para continuar.',
        ];
        $erros = [
            'credenciais'       => 'E-mail ou senha incorretos.',
            'dados'             => 'Confira os campos: título de até 150 caracteres, categoria, tempo de no mínimo 1 minuto, ingredientes e modo de preparo são obrigatórios.',
            'id'                => 'Receita inválida.',
            'naoencontrada'     => 'Receita não encontrada.',
            'cadastro_dados'    => 'Confira os campos: nome (até 100 caracteres), e-mail válido (até 150 caracteres) e senha com pelo menos 6 caracteres são obrigatórios.',
            'email_existente'   => 'Já existe uma conta cadastrada com este e-mail.',
            'senhas_diferentes' => 'As senhas informadas não conferem.',
        ];

        $s = $_GET['sucesso'] ?? null;
        $er = $_GET['erro'] ?? null;
        $tipo = $mensagem = $icone = null;

        if (is_string($s) && isset($sucessos[$s])) {
            [$tipo, $mensagem, $icone] = ['success', $sucessos[$s], 'bi-check-circle-fill'];
        } elseif (is_string($er) && isset($erros[$er])) {
            [$tipo, $mensagem, $icone] = ['danger', $erros[$er], 'bi-exclamation-triangle-fill'];
        }

        if ($mensagem === null) {
            return;
        }

        echo '<div class="alert alert-' . $tipo . ' alert-dismissible fade show d-flex align-items-center gap-2" role="alert"'
            . ' data-auto-dismiss="' . ($tipo === 'success' ? '1' : '0') . '">'
            . '<i class="bi ' . $icone . '"></i><div>' . e($mensagem) . '</div>'
            . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button></div>';
    }
}

$tituloPagina = $tituloPagina ?? 'Caderno de Receitas';
$bodyClass = $bodyClass ?? '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($tituloPagina) ?> | Caderno de Receitas</title>
    <link rel="icon" type="image/svg+xml" href="../assets/img/favicon.svg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="<?= e($bodyClass) ?>">