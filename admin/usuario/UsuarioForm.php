<?php
session_start();

include  "../header.php";
include "../database/db.class.php";

$db = new db();
$data = null;

if (!empty($_POST)) {

    if ($_POST['senha'] !== $_POST['senha_confirm']) {
        echo "<script>alert('As senhas não conferem!');</script>";
    } else {
        if (empty($_POST['id'])) {
            $db->storeUsuarios($_POST);
        } else {
            $db->updateUsuarios($_POST);
        }
        echo "<script>alert('Usuário salvo com sucesso!'); window.location='UsuarioList.php';</script>";
        exit;
    }
}

if (!empty($_GET['id'])) {
    $data = $db->findUsuario($_GET['id']);
}
?>

<link rel="stylesheet" href="css/style.css">

<div class="container-admin">

    <h2 class="titulo-admin">Cadastro de Usuário</h2>

    <form action="" method="post" class="form-pedido-premium" style="max-width:700px;">
        
        <input type="hidden" name="id" value="<?= $data->id ?? '' ?>">

        
        <div class="campo-card">
            <label>Nome</label>
            <input type="text" name="nome" class="input-texto" value="<?= $data->nome ?? '' ?>" required>
        </div>

        
        <div class="campo-card">
            <label>Email</label>
            <input type="email" name="email" class="input-texto" value="<?= $data->email ?? '' ?>">
        </div>

        
        <div class="campo-card">
            <label>CPF</label>
            <input type="text" name="cpf" class="input-texto" value="<?= $data->cpf ?? '' ?>" required>
        </div>

        
        <div class="campo-card">
            <label>Telefone</label>
            <input type="text" name="telefone" class="input-texto" value="<?= $data->telefone ?? '' ?>">
        </div>

        
        <div class="campo-card">
            <label>Login</label>
            <input type="text" name="login" class="input-texto" value="<?= $data->login ?? '' ?>" required>
        </div>

        
        <div class="campo-card">
            <label>Senha</label>
            <input type="password" name="senha" class="input-texto" <?= empty($data) ? 'required' : '' ?>>
        </div>

        
        <div class="campo-card">
            <label>Confirmação de Senha</label>
            <input type="password" name="senha_confirm" class="input-texto" <?= empty($data) ? 'required' : '' ?>>
        </div>

        
        <div class="botoes-form">
            <button type="submit" class="btn-salvar">Salvar</button>
            <a href="UsuarioList.php" class="btn-voltar">Voltar</a>
        </div>

    </form>

</div>

<?php include '../footer.php'; ?>
