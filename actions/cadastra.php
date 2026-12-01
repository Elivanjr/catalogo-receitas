<?php

require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

$nome = trim($_POST['nome'] ?? '');
$email = mb_strtolower(trim($_POST['email'] ?? ''), 'UTF-8');
$senha = $_POST['senha'] ?? '';
$temConfirmacao = array_key_exists('confirmar_senha', $_POST);
$confirmarSenha = $_POST['confirmar_senha'] ?? '';

if (!preg_match('/^.{1,100}$/us', $nome)
    || filter_var($email, FILTER_VALIDATE_EMAIL) === false
    || !preg_match('/^.{1,150}$/us', $email)
    || !preg_match('/^.{6,}$/us', $senha)) {
    header('Location: ../pages/cadastro.php?erro=cadastro_dados');
    exit;
}

if ($temConfirmacao && $senha !== $confirmarSenha) {
    header('Location: ../pages/cadastro.php?erro=senhas_diferentes');
    exit;
}

$consulta = $conexao->prepare('SELECT id FROM usuarios WHERE email = :email LIMIT 1');
$consulta->execute(['email' => $email]);
if ($consulta->fetch()) {
    header('Location: ../pages/cadastro.php?erro=email_existente');
    exit;
}

$hashSenha = password_hash($senha, PASSWORD_DEFAULT);

try {
    $insercao = $conexao->prepare(
        'INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)'
    );
    $insercao->execute([
        'nome' => $nome,
        'email' => $email,
        'senha' => $hashSenha,
    ]);
} catch (PDOException $e) {
    if ((string) $e->getCode() === '23000') {
        header('Location: ../pages/cadastro.php?erro=email_existente');
        exit;
    }
    throw $e;
}

header('Location: ../pages/login.php?sucesso=conta_criada');
exit;
