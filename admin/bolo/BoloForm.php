<?php
session_start();

include  "../header.php";
include "../database/db.class.php";

$db = new db("bolos");
$data = null;

// SALVAR
if (!empty($_POST)) {
    if (empty($_POST['id'])) {
        $db->storeBolo($_POST);
    } else {
        $db->updateBolo($_POST);
    }

    echo "<script>alert('Salvo com sucesso!'); window.location='BoloList.php';</script>";
    exit;
}

// EDITAR
if (!empty($_GET['id'])) {
    $data = $db->findBolo($_GET['id']);
}
?>

<link rel="stylesheet" href="css/style.css">

<div class="container form-container mt-4">
    
    <h3 class="titulo-formulario">Cadastro de Bolos</h3>

    <form action="" method="post" class="form-pedido-premium">

        <input type="hidden" name="id" value="<?= $data->id ?? '' ?>">

        <div class="campo-card">
            <label>Sabor da Massa:</label>
            <input type="text" class="input-texto" name="sabor_massa" 
                   value="<?= $data->sabor_massa ?? '' ?>" required>
        </div>

        <div class="campo-card">
            <label>Recheio:</label>
            <input type="text" class="input-texto" name="recheio" 
                   value="<?= $data->recheio ?? '' ?>" required>
        </div>

        <div class="campo-card">
            <label>Cobertura:</label>
            <input type="text" class="input-texto" name="cobertura" 
                   value="<?= $data->cobertura ?? '' ?>">
        </div>

        <div class="campo-card">
            <label>Valor (R$):</label>
            <input type="number" step="0.01" class="input-texto" 
                   name="valor" value="<?= $data->valor ?? '' ?>" required>
        </div>

        <div class="botoes-form">
            <button type="submit" class="btn-salvar">Salvar</button>
            <a href="BoloList.php" class="btn-voltar">Lista de Bolos</a>
            <a href="../index.php" class="btn-voltar">Voltar</a>
        </div>

    </form>
</div>

<?php include '../footer.php'; ?>
