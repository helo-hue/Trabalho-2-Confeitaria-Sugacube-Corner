<?php
session_start();

include  "../header.php";
include "../database/db.class.php";

$db = new db();


if (!empty($_GET['id'])) {
    if (isset($_GET['delete']) && $_GET['delete'] == 1) {
        $db->destroyUsuario($_GET['id']);
        echo "<script>window.location='UsuarioList.php'</script>";
        exit;
    }
}


if (!empty($_POST['tipo']) && !empty($_POST['valor'])) {
    $dados = $db->searchUsuarios([
        'tipo' => $_POST['tipo'],
        'valor' => $_POST['valor']
    ]);
} else {
    $dados = $db->allUsuarios();
}
?>

<link rel="stylesheet" href="css/style.css">

<div class="container-admin">

   
    <div class="topo-logo-centralizado">
        <h1 class="nome-confeitaria">Listagem de Usuário</h1>
    </div>


    
    <form action="" method="post" class="form-inline mb-3" style="display:flex; gap:10px; justify-content:center; margin-bottom:30px;">
        
        <select name="tipo" class="input-select" style="max-width:160px;">
            <option value="nome">Nome</option>
            <option value="cpf">CPF</option>
            <option value="email">Email</option>
            <option value="telefone">Telefone</option>
        </select>

        <input type="text" name="valor" placeholder="Pesquisar..." class="input-texto" style="max-width:250px;">

        <button type="submit" class="btn-salvar">Buscar</button>

        <a href="UsuarioForm.php" class="btn-salvar" style="background:#FFB7CF;">Cadastrar</a>
    </form>


    <table class="tabela">
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Email</th>
                <th>CPF</th>
                <th>Telefone</th>
                <th>Login</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($dados)) foreach ($dados as $u): ?>
                <tr>
                    <td><?= $u->id ?></td>
                    <td><?= $u->nome ?></td>
                    <td><?= $u->email ?></td>
                    <td><?= $u->cpf ?></td>
                    <td><?= $u->telefone ?></td>
                    <td><?= $u->login ?></td>

                    <td style="text-align:center;">

                        <a href="UsuarioForm.php?id=<?= $u->id ?>" 
                           class="btn-entregar" 
                           style="background:#FFB7CF; margin-right:5px;">
                           Editar
                        </a>

                        <a onclick="return confirm('Deseja deletar este usuário?')" 
                           href="UsuarioList.php?id=<?= $u->id ?>&delete=1"
                           class="btn-entregar"
                           style="background:#d63384;">
                           Deletar
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($dados)): ?>
                <tr>
                    <td colspan="7" class="text-center" style="padding:20px; color:#d63384;">
                        Nenhum usuário encontrado
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    
    <div style="text-align:center; margin-top: 30px;">
        <a href="../index.php" class="btn-voltar">Voltar</a>
    </div>

</div>

<?php include '../footer.php'; ?>
