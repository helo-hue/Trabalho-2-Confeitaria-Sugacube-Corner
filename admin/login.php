<?php
session_start();
include "../admin/database/db.class.php"; 

$erro = '';

if (isset($_POST['login']) && isset($_POST['senha'])) {
    $login = $_POST['login'];
    $senha = $_POST['senha'];

    $db = new db();
    $usuario = $db->login($login, $senha);

    if ($usuario) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];

        header("Location: index.php");
        exit;
    } else {
        $erro = "Login ou senha incorretos!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Confeitaria</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    
    
    <link rel="stylesheet" href="../admin/css/style.css">
    
    
    <link rel="stylesheet" href="../admin/css/login.css">
</head>
<body class="d-flex justify-content-center align-items-center vh-100">

    <div class="form-pedido-premium login-card">
        
        <div class="topo-logo-centralizado mb-4">
            <img src="../categoria/logoconfeitaria.png" alt="Logo Confeitaria" class="logo-confeitaria">
            <h1 class="nome-confeitaria">Sugarcube Corner</h1>
        </div>

        <h3 class="titulo-formulario mb-3">Login Administrativo</h3>

        <?php if ($erro): ?>
            <div class="alert alert-danger"><?= $erro ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="campo-card">
                <label>Login</label>
                <input type="text" name="login" class="input-texto" required>
            </div>
            <div class="campo-card">
                <label>Senha</label>
                <input type="password" name="senha" class="input-texto" required>
            </div>
            <div class="botoes-form">
                <button type="submit" class="btn-salvar w-100">Entrar</button>
            </div>
        </form>

        <div class="mt-3 text-center">
            <a href="usuario/UsuarioForm.php" class="btn-voltar w-100">Cadastrar Novo Usuário</a>
        </div>
    </div>

</body>
</html>
