<?php
session_start();

include  "../header.php";
include "../database/db.class.php";

$db = new db("receitas");
$data = null;


if (!empty($_POST)) {
    if (empty($_POST['id'])) {
        $db->storeReceita($_POST);
    } else {
        $db->updateReceita($_POST);
    }
    echo "<script>alert('Receita salva com sucesso!'); window.location='ReceitaForm.php';</script>";
    exit;
}


if (!empty($_GET['id'])) {
    $data = $db->findReceita($_GET['id']);
}
?>

<link rel="stylesheet" href="css/style.css">

<div class="container-admin">
    
    <h2 class="titulo-formulario">Cadastro de Receita</h2>

    <form action="" method="post" class="form-pedido-premium">

        <input type="hidden" name="id" value="<?= $data->id ?? '' ?>">

        
        <div class="campo-card">
            <label for="nome">Nome da Receita</label>
            <input type="text" id="nome" name="nome" class="input-texto" value="<?= $data->nome ?? '' ?>" required>
        </div>

       
        <div class="campo-card">
            <label for="ingredientes">Ingredientes</label>
            <textarea id="ingredientes" name="ingredientes" rows="4" class="input-texto" required><?= $data->ingredientes ?? '' ?></textarea>
        </div>

        
        <div class="campo-card">
            <label for="modo_preparo">Modo de Preparo</label>
            <textarea id="modo_preparo" name="modo_preparo" rows="4" class="input-texto" required><?= $data->modo_preparo ?? '' ?></textarea>
        </div>

        
        <div class="campo-card">
            <label for="rendimento">Rendimento</label>
            <input type="text" id="rendimento" name="rendimento" class="input-texto" value="<?= $data->rendimento ?? '' ?>">
        </div>

        
        <div class="botoes-form">
            <button type="submit" class="btn-salvar">Salvar</button>
            <a href="ReceitaForm.php" class="btn-voltar">Limpar</a>
            <a href="ReceitaList.php" class="btn-voltar">Lista</a>
            <a href="../index.php" class="btn-voltar">Voltar</a>
        </div>

    </form>
</div>

<?php include '../footer.php'; ?>
