<?php
session_start();
include  "../header.php";
include "../database/db.class.php";
$db = new db("receitas");
$receitas = $db->allReceitas();
?>

<link rel="stylesheet" href="css/style.css">

<div class="container-admin">

    <h2 class="titulo-admin">Lista de Receitas</h2>
    <p class="bem-vindo">Gerencie aqui todas as suas receitas cadastradas.</p>

    <a href="ReceitaForm.php" class="btn-card" style="margin-bottom: 25px; display:inline-block;">
            Cadastrar Nova Receita
    </a>

    <table class="tabela">
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Ingredientes</th>
                <th>Modo de Preparo</th>
                <th>Rendimento</th>
                <th>Ação</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($receitas)): ?>
                <?php foreach ($receitas as $r): ?>
                    <tr>
                        <td><?= $r->id ?></td>
                        <td><?= $r->nome ?></td>
                        <td><?= nl2br($r->ingredientes) ?></td>
                        <td><?= nl2br($r->modo_preparo) ?></td>
                        <td><?= $r->rendimento ?></td>
                        <td style="text-align:center;">

                            <a href="ReceitaForm.php?id=<?= $r->id ?>" 
                               class="btn-entregar" 
                               style="background:#ff9ecb;">
                                 Editar
                            </a>

                            <a href="ReceitaList.php?delete_id=<?= $r->id ?>"
                               onclick="return confirm('Deseja deletar?')"
                               class="btn-entregar"
                               style="background:#d63384;">
                                 Deletar
                            </a>

                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align:center; color:#a44;">
                        Nenhuma receita cadastrada.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
            <div class="botoes-form">
            <a href="../index.php" class="btn-voltar">Voltar</a>

           
            </div>
</div>

<?php

if (!empty($_GET['delete_id'])) {
    $db->destroyReceita($_GET['delete_id']);
    echo "<script>window.location='ReceitaList.php';</script>";
}

include '../footer.php';
?>