<?php
session_start();

include  "../header.php";
include "../database/db.class.php";

$db = new db("bolos");

if (!empty($_GET['id'])) {
    $resultado = $db->destroyBolo($_GET['id']);

    if ($resultado !== true) {
        echo "<script>
            alert('$resultado');
            window.location='BoloList.php';
        </script>";
    } else {
        echo "<script>
            alert('Bolo apagado com sucesso');
            window.location='BoloList.php';
        </script>";
    }
    exit;
}


// Buscar bolos por sabor
if (!empty($_POST['valor'])) {
    $dados = $db->searchBolos([
        'tipo' => 'sabor_massa',
        'valor' => $_POST['valor']
    ]);
} else {
    $dados = $db->allBolos();
}
?>

<link rel="stylesheet" href="css/style.css">

<div class="container-admin">

    

    <h3 class="titulo-admin">Listagem de Bolos</h3>

    <form action="" method="post" class="form-pedido-premium" style="max-width:500px; margin-bottom:40px;">
        <div class="campo-card">
            <label>Buscar por Sabor da Massa:</label>
            <input type="text" name="valor" value="<?= $_POST['valor'] ?? '' ?>" placeholder="Digite o sabor" class="input-texto">
        </div>

        <div class="botoes-form" style="justify-content:center;">
            <button type="submit" class="btn-salvar">Buscar</button>
            <a href="BoloForm.php" class="btn-voltar" style="background:#d63384; color:white;">Cadastrar Bolo</a>
        </div>
    </form>

    <table class="tabela">
        <thead>
            <tr>
                <th>#</th>
                <th>Sabor da Massa</th>
                <th>Recheio</th>
                <th>Cobertura</th>
                <th>Valor (R$)</th>
                <th>Ação</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($dados)): ?>
                <?php foreach ($dados as $b): ?>
                    <tr>
                        <td><?= $b->id ?></td>
                        <td><?= $b->sabor_massa ?></td>
                        <td><?= $b->recheio ?></td>
                        <td><?= $b->cobertura ?></td>
                        <td><?= number_format($b->valor, 2, ',', '.') ?></td>
                        <td>
                            <a class="btn-entregar" style="background:#b30059;" href="BoloForm.php?id=<?= $b->id ?>">Editar</a>
                            <a class="btn-entregar" style="background:#d63384;" onclick="return confirm('Deseja deletar?')" href="BoloList.php?id=<?= $b->id ?>">Deletar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">Nenhum bolo encontrado</td>
                </tr>
            <?php endif; ?>
        </tbody>
        
        </table>
    <div style="margin-top:25px; text-align:center;">
        <a href="../index.php" class="btn-voltar">
            Voltar
        </a>
    </div>

</div>
<?php include '../footer.php';?>