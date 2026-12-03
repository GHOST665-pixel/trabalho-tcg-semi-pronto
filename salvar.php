<?php
require_once 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario_username  = trim($_POST['usuario_username'] ?? '');
    $usuario_primnome  = trim($_POST['usuario_primnome'] ?? '');
    $usuario_sobrenome = trim($_POST['usuario_sobrenome'] ?? '');
    $usuario_email     = trim($_POST['usuario_email'] ?? '');
    $usuario_telefone  = preg_replace('/\D/', '', $_POST['usuario_telefone'] ?? '');
    $usuario_senha     = $_POST['usuario_senha'] ?? '';
    $confirmar_senha   = $_POST['confirmar_senha'] ?? '';

    if (empty($usuario_username) || empty($usuario_primnome) || empty($usuario_sobrenome) || empty($usuario_email) || empty($usuario_senha)) {
        header("Location: cadastro.php?erro=" . urlencode("Preencha todos os campos obrigatórios."));
        exit;
    }

    if (strlen($usuario_username) > 45) {
        header("Location: cadastro.php?erro=" . urlencode("O nome de usuário deve ter no máximo 45 caracteres."));
        exit;
    }

    if (!filter_var($usuario_email, FILTER_VALIDATE_EMAIL)) {
        header("Location: cadastro.php?erro=" . urlencode("Digite um endereço de e-mail válido."));
        exit;
    }

    if (!empty($usuario_telefone) && (strlen($usuario_telefone) < 10 || strlen($usuario_telefone) > 14)) {
        header("Location: cadastro.php?erro=" . urlencode("O telefone deve conter entre 10 e 14 números."));
        exit;
    }

    if (strlen($usuario_senha) < 8 || !preg_match('/[A-Za-z]/', $usuario_senha) || !preg_match('/[0-9]/', $usuario_senha)) {
        header("Location: cadastro.php?erro=" . urlencode("A senha deve ter pelo menos 8 caracteres, uma letra e um número."));
        exit;
    }

    if ($usuario_senha !== $confirmar_senha) {
        header("Location: cadastro.php?erro=" . urlencode("As senhas não coincidem."));
        exit;
    }

    // Verifica se o username ou e-mail já existem
    $verifica = $conn->prepare("SELECT usuario_id FROM usuario WHERE usuario_username = ? OR usuario_email = ?");
    $verifica->bind_param("ss", $usuario_username, $usuario_email);
    $verifica->execute();
    $verifica->store_result();

    if ($verifica->num_rows > 0) {
        $verifica->close();
        $conn->close();
        header("Location: cadastro.php?erro=" . urlencode("Nome de usuário ou e-mail já cadastrado no sistema."));
        exit;
    }
    $verifica->close();

    // Gera hash SHA-256 binário de exatamente 32 bytes para o campo binary(32)
    $senha_binaria = hash('sha256', $usuario_senha, true);
    $telefone_db   = !empty($usuario_telefone) ? $usuario_telefone : null;

    $stmt = $conn->prepare(
        "INSERT INTO usuario (usuario_username, usuario_senha, usuario_primnome, usuario_sobrenome, usuario_email, usuario_telefone) 
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("ssssss", $usuario_username, $senha_binaria, $usuario_primnome, $usuario_sobrenome, $usuario_email, $telefone_db);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: cadastro.php?sucesso=1");
        exit;
    } else {
        $erro = $stmt->error;
        $stmt->close();
        $conn->close();
        header("Location: cadastro.php?erro=" . urlencode("Erro ao salvar usuário: " . $erro));
        exit;
    }
} else {
    header("Location: cadastro.php");
    exit;
}

