<?php
session_start();
include '../header.php';
include '../database/db.class.php';

$db = new db();


if (!empty($_POST['marcar_entregue_id'])) {
    $db->updatePedido([
        'id' => $_POST['marcar_entregue_id'],
        'status' => 'Entregue'
    ]);
    echo "<script>alert('Pedido marcado como entregue!');</script>";
}


if (!empty($_GET['delete'])) {
    $db->destroyPedido($_GET['delete']);
    echo "<script>alert('Pedido excluído com sucesso!'); window.location='PedidoList.php';</script>";
    exit;
}


$pedidos = [];

if (!empty($_GET['buscar'])) {
    $pedidos = $db->searchPedidos($_GET['buscar']);
} else {
    $pedidos = $db->allPedidos();
}

?>

<link rel="stylesheet" href="../css/style.css">

<div class="container-admin">

    <h2 class="titulo-formulario">Lista de Pedidos</h2>

    
    <form action="" method="get" class="form-busca" style="margin-bottom: 20px; display:flex; gap:10px;">

        <input type="text" name="buscar" placeholder="Buscar..." class="input-texto">

        <button type="submit" class="btn-salvar">Buscar</button>
        <a href="PedidoList.php" class="btn-voltar">Limpar</a>
        <a href="../index.php" class="btn-voltar">Voltar</a>
    </form>

 <table class="tabela">
    <thead>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Bolo</th>
            <th>Quantidade (Kg)</th>
            <th>Valor Total</th>
            <th>Entrega Prevista</th>
            <th>Status</th>
            <th>Pagamento</th>
            <th>Ações</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($pedidos as $p): ?>
        <tr class="<?= $p->status == 'Entregue' ? 'linha-entregue' : '' ?>">

            <td><?= $p->id ?></td>
            <td><?= $p->cliente ?></td>
            <td><?= $p->sabor_massa ?></td>

            
            <td><?= number_format($p->quantidade_sugerida, 2, ',', '.') ?> Kg</td>

            <td>R$ <?= number_format($p->valor_total, 2, ',', '.') ?></td>

            <td><?= date("d/m/Y", strtotime($p->data_entrega_prevista)) ?></td>

            <td>
                <?php if ($p->status == 'Pendente'): ?>
                    <span class="badge-pendente">Pendente</span>
                <?php else: ?>
                    <span class="badge-entregue">Entregue</span>
                <?php endif; ?>
            </td>

            <td><?= $p->forma_pagamento ?></td>

            <td style="display:flex; gap:6px;">

                <a href="../pedidos/PedidoForm.php?id=<?= $p->id ?>" 
                   class="btn-salvar"
                   style="padding:6px 12px; font-size:14px;">Editar</a>

                <?php if ($p->status != 'Entregue'): ?>
                    <form action="" method="post" style="display:inline;">
                        <input type="hidden" name="marcar_entregue_id" value="<?= $p->id ?>">
                        <button type="submit" class="btn-entregar" style="padding:6px 12px; font-size:14px;">
                            Entregar
                        </button>
                    </form>
                <?php endif; ?>

                <a href="PedidoList.php?delete=<?= $p->id ?>"
                   class="btn-excluir"
                   onclick="return confirm('Deseja realmente excluir este pedido?')"
                   style="padding:6px 12px; font-size:14px; background:#ff4d6d; color:#fff; border-radius:8px;">
                   Excluir
                </a>

            </td>

        </tr>
        <?php endforeach; ?>
    </tbody>
</table>