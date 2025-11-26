<?php
session_start();

if(!isset($_SESSION['usuario_id'])){
    header("Location: login.php");
    exit;
}

include '../admin/headeradmin.php';
include '../admin/database/db.class.php';
?>

<link rel="stylesheet" href="../css/style.css">

<?php
$db = new db();

if(!empty($_POST['marcar_entregue_id'])){
    $db->updatePedido([
        'id' => $_POST['marcar_entregue_id'],
        'status' => 'Entregue'
    ]);
    echo "<script>window.location='index.php';</script>";
    exit;
}

$ultimosPedidos = $db->allPedidos();
$ultimosPedidos = array_slice($ultimosPedidos, 0, 5);

$mostrarTodos = isset($_GET['listar_todos']);
if($mostrarTodos){
    $todosPedidos = $db->allPedidos();
}
?>
<div class="topo-logo-centralizado">
    <img src="../categoria/logoconfeitaria.png" alt="Logo Confeitaria" class="logo-confeitaria">

    <h1 class="nome-confeitaria">Confeitaria Sugarcube Corner</h1>
</div>

<div class="container-admin">
    

    <h2 class="titulo-admin">Painel Administrativo</h2>
    <p class="bem-vindo">Bem-vindo, <strong><?php echo $_SESSION['usuario_nome']; ?></strong>!</p>

    <div class="dashboard">
        <div class="card">
            <h3>Pedidos</h3>
            <p>Cadastro de pedidos</p>
            <a href="pedidos/PedidoForm.php" class="btn-card">Abrir</a>
        </div>
        <div class="card">
            <h3>Bolos</h3>
            <p>Cadastro de bolos</p>
            <a href="bolo/BoloForm.php" class="btn-card">Abrir</a>
        </div>
        <div class="card">
            <h3>Usuários</h3>
            <p>Lista e cadastro de usuários</p>
            <a href="usuario/UsuarioList.php" class="btn-card">Abrir</a>
        </div>
        <div class="card">
            <h3>Receitas</h3>
            <p>Cadastro de receitas</p>
            <a href="receitas/ReceitaForm.php" class="btn-card">Abrir</a>
        </div>
    </div>

    <h3 class="titulo-tabela">Últimos Pedidos</h3>

    <table class="tabela">
        <thead>
            <tr>
                <th>#</th>
                <th>Cliente</th>
                <th>Bolo</th>
                <th>Quantidade (kg)</th>
                <th>Valor Total</th>
                <th>Status</th>
                <th>Entrega</th>
                <th>Ação</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($ultimosPedidos as $p): ?>
                <tr>
                    <td><?= $p->id ?></td>
                    <td><?= $p->cliente ?></td>
                    <td><?= $p->sabor_massa ?></td>
                    <td><?= $p->quantidade_sugerida ?></td>
                    <td>R$ <?= number_format($p->valor_total,2,',','.') ?></td>
                    <td><?= $p->status ?></td>
                    <td><?= date('d/m/Y', strtotime($p->data_entrega_prevista)) ?></td>
                    <td>
                        <?php if($p->status != 'Entregue'): ?>
                            <form method="post">
                                <input type="hidden" name="marcar_entregue_id" value="<?= $p->id ?>">
                                <button type="submit" class="btn-entregar">Marcar como Entregue</button>
                            </form>
                        <?php else: ?>
                            <span class="badge-entregue">✔Entregue</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <form method="get">
        <button type="submit" name="listar_todos" value="1" class="btn-listar">Listar Todos os Pedidos</button>
    </form>

    <?php if($mostrarTodos): ?>
        <h3 class="titulo-tabela">Todos os Pedidos</h3>

        <table class="tabela">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Cliente</th>
                    <th>Bolo</th>
                    <th>Quantidade (kg)</th>
                    <th>Valor Unitário</th>
                    <th>Valor Total</th>
                    <th>Data Pedido</th>
                    <th>Entrega</th>
                    <th>Status</th>
                    <th>Pagamento</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($todosPedidos as $p): ?>
                    <tr>
                        <td><?= $p->id ?></td>
                        <td><?= $p->cliente ?></td>
                        <td><?= $p->sabor_massa ?></td>
                        <td><?= $p->quantidade_sugerida ?></td>
                        <td>R$ <?= number_format($p->valor,2,',','.') ?></td>
                        <td>R$ <?= number_format($p->valor_total,2,',','.') ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($p->data_pedido)) ?></td>
                        <td><?= date('d/m/Y', strtotime($p->data_entrega_prevista)) ?></td>
                        <td><?= $p->status ?></td>
                        <td><?= $p->forma_pagamento ?></td>
                        <td>
                            <?php if($p->status != 'Entregue'): ?>
                                <form method="post">
                                    <input type="hidden" name="marcar_entregue_id" value="<?= $p->id ?>">
                                    <button type="submit" class="btn-entregar">Entregar</button>
                                </form>
                            <?php else: ?>
                                <span class="badge-entregue">✔Entregue</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</div>

<?php include "../admin/footer.php"; ?>
