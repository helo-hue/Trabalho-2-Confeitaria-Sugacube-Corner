<?php
session_start();
include  "../header.php";
include "../database/db.class.php";

$db = new db("pedidos");
$data = [];


if (!empty($_POST)) {
    if (empty($_POST['id'])) {
        $db->storePedido($_POST);
        $alert_msg = "Pedido salvo com sucesso!";
    } else {
        $db->updatePedido($_POST);
        $alert_msg = "Pedido atualizado com sucesso!";
    }

    echo "<script>alert('$alert_msg');</script>";
}

// SE FOR EDITAR
if (!empty($_GET['id'])) {
    $data = $db->findPedido($_GET['id']); // <--- retorna ARRAY
}
$usuarios = $db->allUsuarios();
$bolos = $db->allBolos();
?>


<link rel="stylesheet" href="../css/style.css">


<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<h3 class="titulo-formulario">Cadastro de Pedidos</h3>

<form action="" method="post" class="form-pedido-premium">
    <input type="hidden" name="id" value="<?= $data->id ?? '' ?>">

    <div class="campo-card">
        <label>Cliente:</label>
        <select name="usuario_id" id="usuarioSelect" required class="input-select">
            <?php foreach($usuarios as $u): ?>
                <option value="<?= $u->id ?>" <?= ($data->usuario_id ?? '') == $u->id ? 'selected' : '' ?>>
                    <?= $u->nome ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    

   
    <div class="campo-card">
        <label>Bolo:</label>
        <select name="bolo_id" id="boloSelect" required class="input-select">
            <?php foreach($bolos as $b): ?>
                <option value="<?= $b->id ?>" <?= ($data->bolo_id ?? '') == $b->id ? 'selected' : '' ?>>
                    <?= $b->sabor_massa ?> - R$ <?= number_format($b->valor,2,',','.') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="campo-card">
        <label>Número de Pessoas:</label>
        <input type="number" name="num_pessoas" value="<?= $data->num_pessoas ?? 1 ?>" min="1" required
               onchange="atualizarQuantidadeSugerida()" class="input-texto">
    </div>

    <div class="campo-card">
        <input type="number" name="quantidade_sugerida" id="quantidade_sugerida" 
            value="<?= isset($data->quantidade_sugerida) ? number_format($data->quantidade_sugerida, 2, '.', '') : '0.10' ?>"
            min="0.01" step="0.01" required readonly class="input-texto">

    </div>

    <div class="campo-card">
        <label>Data de Entrega:</label>
        <input type="date" name="data_entrega_prevista" value="<?= $data->data_entrega_prevista ?? '' ?>" required class="input-texto">
    </div>

    <div class="campo-card">
        <label>Status:</label>
        <select name="status" class="input-select">
            <option value="Pendente" <?= ($data->status ?? '') == 'Pendente' ? 'selected' : '' ?>>Pendente</option>
            <option value="Entregue" <?= ($data->status ?? '') == 'Entregue' ? 'selected' : '' ?>>Entregue</option>
        </select>
    </div>

    <div class="campo-card">
        <label>Forma de Pagamento:</label>
        <select name="forma_pagamento" required class="input-select">
            <?php
            $formas = ['Dinheiro','Pix','Cartão','Débito','Crédito'];
            foreach($formas as $f):
            ?>
                <option value="<?= $f ?>" <?= ($data->forma_pagamento ?? '') == $f ? 'selected' : '' ?>><?= $f ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="botoes-form">
    <button type="submit" class="btn-salvar">Salvar Pedido</button>
    <a href="../index.php" class="btn-voltar">Voltar</a>
    <a href="pedidolist.php" class="btn-voltar">Lista de Pedidos</a>
</div>

    </div>

</form>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    
    $(document).ready(function() {
        $('#usuarioSelect').select2({
            width: '100%',
            placeholder: 'Selecione um cliente'
        });

        $('#boloSelect').select2({
            width: '100%',
            placeholder: 'Selecione um bolo'
        });
    });

    function atualizarQuantidadeSugerida() {
        const numPessoas = document.querySelector('input[name="num_pessoas"]').value;
        const quantidade = (numPessoas * 0.15).toFixed(2);
        document.getElementById('quantidade').value = quantidade;
    }

    atualizarQuantidadeSugerida();
</script>
<?php include '../footer.php'; ?>