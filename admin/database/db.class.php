<?php

class db
{
    private $host = "localhost";
    private $user = "root";
    private $password = "";
    private $port = "3306";
    private $dbname = "confeitaria_2025";

    function conn()
    {
        try {
            $conn = new PDO(
                "mysql:host=$this->host;dbname=$this->dbname;port=$this->port",
                $this->user,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
                ]
            );
            return $conn;
        } catch (PDOException $e) {
            echo "Erro: " . $e->getMessage();
        }
    }

    /* ======================= USUÁRIOS ======================= */
    public function storeUsuarios($dados)
    {
        $conn = $this->conn();
        $hash = password_hash($dados['senha'], PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nome, email, cpf, telefone, login, senha) VALUES (?, ?, ?, ?, ?, ?)";
        $st = $conn->prepare($sql);
        $st->execute([
            $dados['nome'],
            $dados['email'],
            $dados['cpf'],
            $dados['telefone'],
            $dados['login'],
            $hash
        ]);
    }

    public function updateUsuarios($dados)
    {
        $conn = $this->conn();
        if (!empty($dados['senha'])) {
            $hash = password_hash($dados['senha'], PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET nome=?, email=?, cpf=?, telefone=?, login=?, senha=? WHERE id=?";
            $params = [$dados['nome'],$dados['email'],$dados['cpf'],$dados['telefone'],$dados['login'],$hash,$dados['id']];
        } else {
            $sql = "UPDATE usuarios SET nome=?, email=?, cpf=?, telefone=?, login=? WHERE id=?";
            $params = [$dados['nome'],$dados['email'],$dados['cpf'],$dados['telefone'],$dados['login'],$dados['id']];
        }
        $st = $conn->prepare($sql);
        $st->execute($params);
    }

    public function destroyUsuario($id)
    {
        try {
            $conn = $this->conn();
            $sql = "DELETE FROM usuarios WHERE id=?";
            $st = $conn->prepare($sql);
            $st->execute([$id]);

        } catch (PDOException $e) {

            // Código 23000 = violação de chave estrangeira (tem pedidos vinculados)
            if ($e->getCode() == "23000") {
                echo "<script>
                        alert('Erro: Este usuário possui pedidos e não pode ser deletado.');
                        window.location='UsuarioList.php';
                    </script>";
                exit;
            }

            throw $e;
        }
    }

    public function allUsuarios()
    {
        $conn = $this->conn();
        $sql = "SELECT * FROM usuarios ORDER BY created_at DESC";
        $st = $conn->prepare($sql);
        $st->execute();
        return $st->fetchAll(PDO::FETCH_CLASS);
    }

    public function findUsuario($id)
    {
        $conn = $this->conn();
        $sql = "SELECT * FROM usuarios WHERE id CONTAINS ?";
        $st = $conn->prepare($sql);
        $st->execute([$id]);
        return $st->fetchObject();
    }

    public function findUsuarioByLogin($login)
    {
        $conn = $this->conn();
        $sql = "SELECT * FROM usuarios WHERE login=?";
        $st = $conn->prepare($sql);
        $st->execute([$login]);
        return $st->fetchObject();
    }

    public function searchUsuarios($dados)
    {
        $campo = $dados['tipo'];
        $valor = $dados['valor'];
        $permitidos = ['nome', 'cpf', 'email', 'telefone'];
        if (!in_array($campo, $permitidos)) return [];
        $conn = $this->conn();
        $sql = "SELECT * FROM usuarios WHERE $campo LIKE ?";
        $st = $conn->prepare($sql);
        $st->execute(["%$valor%"]);
        return $st->fetchAll(PDO::FETCH_CLASS);
    }

    /* ======================= BOLOS ======================= */
    public function storeBolo($dados)
    {
        $conn = $this->conn();
        $sql = "INSERT INTO bolos (sabor_massa, recheio, cobertura, valor) VALUES (?, ?, ?, ?)";
        $st = $conn->prepare($sql);
        $st->execute([
            $dados['sabor_massa'],
            $dados['recheio'],
            $dados['cobertura'],
            $dados['valor']
        ]);
    }
    public function destroyBolo($id)
    {
        $conn = $this->conn();

        // Verifica se existe pedido usando este bolo
        $check = $conn->prepare("
            SELECT COUNT(*) 
            FROM pedidos 
            WHERE bolo_id = ?
        ");
        $check->execute([$id]);

        if ($check->fetchColumn() > 0) {
            // Retorna a mensagem solicitada
            return "tem pedidos com esse bolo, impossibilitado de apagar";
        }

        // Apaga o bolo se não houver pedidos
        $stmt = $conn->prepare("
            DELETE FROM bolos WHERE id = ?
        ");
        $stmt->execute([$id]);

        return true;
    }

    public function updateBolo($dados)
    {
        $conn = $this->conn();
        $sql = "UPDATE bolos SET sabor_massa=?, recheio=?, cobertura=?, valor=? WHERE id=?";
        $st = $conn->prepare($sql);
        $st->execute([
            $dados['sabor_massa'],
            $dados['recheio'],
            $dados['cobertura'],
            $dados['valor'],
            $dados['id']
        ]);
    }

    public function allBolos()
    {
        $conn = $this->conn();
        $sql = "SELECT * FROM bolos ORDER BY created_at DESC";
        $st = $conn->prepare($sql);
        $st->execute();
        return $st->fetchAll(PDO::FETCH_CLASS);
    }

    public function findBolo($id)
    {
        $conn = $this->conn();
        $sql = "SELECT * FROM bolos WHERE id=?";
        $st = $conn->prepare($sql);
        $st->execute([$id]);
        return $st->fetchObject();
    }

    public function searchBolos($dados)
    {
        $campo = $dados['tipo'];
        $valor = $dados['valor'];
        $permitidos = ['sabor_massa','recheio','cobertura'];
        if (!in_array($campo,$permitidos)) return [];
        $conn = $this->conn();
        $sql = "SELECT * FROM bolos WHERE $campo LIKE ?";
        $st = $conn->prepare($sql);
        $st->execute(["%$valor%"]);
        return $st->fetchAll(PDO::FETCH_CLASS);
    }

  /* ======================= PEDIDOS ======================= */
public function storePedido($dados)
{
    $conn = $this->conn();

    // Calcula quantidade sugerida: 100g por pessoa = 0.10kg
    if (!empty($dados['num_pessoas'])) {
        $quantidade_sugerida = $dados['num_pessoas'] * 0.10; // em KG
    } else {
        // caso venha preenchido manualmente (quase nunca)
        $quantidade_sugerida = $dados['quantidade_sugerida'] ?? 0;
    }

    $sql = "INSERT INTO pedidos 
            (usuario_id, bolo_id, quantidade_sugerida, data_entrega_prevista, status, forma_pagamento)
            VALUES (?, ?, ?, ?, ?, ?)";

    $st = $conn->prepare($sql);

    $st->execute([
        $dados['usuario_id'],
        $dados['bolo_id'],
        $quantidade_sugerida,
        $dados['data_entrega_prevista'],
        $dados['status'] ?? 'Pendente',
        $dados['forma_pagamento']
    ]);
}

public function updatePedido($dados)
{
    $conn = $this->conn();

    if(isset($dados['status']) && !isset($dados['usuario_id'])){
        $sql = "UPDATE pedidos SET status=? WHERE id=?";
        $st = $conn->prepare($sql);
        $st->execute([$dados['status'], $dados['id']]);
        return;
    }

    // Recalcular
    $quantidade_sugerida = !empty($dados['num_pessoas']) 
        ? $dados['num_pessoas'] * 0.10
        : $dados['quantidade_sugerida'];

    $sql = "UPDATE pedidos 
            SET usuario_id=?, bolo_id=?, quantidade_sugerida=?, data_entrega_prevista=?, status=?, forma_pagamento=? 
            WHERE id=?";

    $st = $conn->prepare($sql);
    $st->execute([
        $dados['usuario_id'],
        $dados['bolo_id'],
        $quantidade_sugerida,
        $dados['data_entrega_prevista'],
        $dados['status'],
        $dados['forma_pagamento'],
        $dados['id']
    ]);
}


public function destroyPedido($id)
{
    $conn = $this->conn();
    $sql = "DELETE FROM pedidos WHERE id=?";
    $st = $conn->prepare($sql);
    $st->execute([$id]);
}

/* ======== LISTAGEM DOS PEDIDOS ========= */

public function allPedidos()
{
    $conn = $this->conn();
    $sql = "SELECT p.*, 
                   u.nome AS cliente, 
                   b.sabor_massa, 
                   b.valor,
                   (b.valor * p.quantidade_sugerida) AS valor_total,
                   p.quantidade_sugerida
            FROM pedidos p
            JOIN usuarios u ON p.usuario_id = u.id
            JOIN bolos b ON p.bolo_id = b.id
            ORDER BY p.data_pedido DESC";

    $st = $conn->prepare($sql);
    $st->execute();
    return $st->fetchAll(PDO::FETCH_CLASS);
}



public function findPedido($id)
{
    $conn = $this->conn();
    $sql = "SELECT p.*, 
                   u.nome AS cliente, 
                   b.sabor_massa, 
                   b.valor,
                   (b.valor * p.quantidade_sugerida) AS valor_total,
                   p.quantidade_sugerida
            FROM pedidos p
            JOIN usuarios u ON p.usuario_id = u.id
            JOIN bolos b ON p.bolo_id = b.id
            WHERE p.id=?";

    $st = $conn->prepare($sql);
    $st->execute([$id]);
    return $st->fetchObject();
}
public function searchPedidos($valor)
{
    $conn = $this->conn();

    $sql = "SELECT p.*, 
                   u.nome AS cliente, 
                   b.sabor_massa, 
                   b.valor,
                   (b.valor * p.quantidade_sugerida) AS valor_total,
                   p.quantidade_sugerida
            FROM pedidos p
            JOIN usuarios u ON p.usuario_id = u.id
            JOIN bolos b ON p.bolo_id = b.id
            WHERE u.nome LIKE ?";

    $st = $conn->prepare($sql);
    $st->execute(["%$valor%"]);

    return $st->fetchAll(PDO::FETCH_CLASS);
}



    /* ======================= RECEITAS ======================= */
    public function storeReceita($dados)
    {
        $conn = $this->conn();
        $sql = "INSERT INTO receitas (nome, ingredientes, modo_preparo, rendimento) VALUES (?, ?, ?, ?)";
        $st = $conn->prepare($sql);
        $st->execute([$dados['nome'],$dados['ingredientes'],$dados['modo_preparo'],$dados['rendimento'] ?? '']);
    }

    public function updateReceita($dados)
    {
        $conn = $this->conn();
        $sql = "UPDATE receitas SET nome=?, ingredientes=?, modo_preparo=?, rendimento=? WHERE id=?";
        $st = $conn->prepare($sql);
        $st->execute([$dados['nome'],$dados['ingredientes'],$dados['modo_preparo'],$dados['rendimento'] ?? '',$dados['id']]);
    }

    public function destroyReceita($id)
    {
        $conn = $this->conn();
        $sql = "DELETE FROM receitas WHERE id=?";
        $st = $conn->prepare($sql);
        $st->execute([$id]);
    }

    public function allReceitas()
    {
        $conn = $this->conn();
        $sql = "SELECT * FROM receitas ORDER BY created_at DESC";
        $st = $conn->prepare($sql);
        $st->execute();
        return $st->fetchAll(PDO::FETCH_CLASS);
    }

    public function findReceita($id)
    {
        $conn = $this->conn();
        $sql = "SELECT * FROM receitas WHERE id=?";
        $st = $conn->prepare($sql);
        $st->execute([$id]);
        return $st->fetchObject();
    }

    public function searchReceitas($dados)
    {
        $conn = $this->conn();
        $campo = $dados['tipo'] ?? 'nome';
        $valor = $dados['valor'] ?? '';
        $permitidos = ['nome','ingredientes','modo_preparo'];
        if(!in_array($campo,$permitidos)) return [];
        $sql = "SELECT * FROM receitas WHERE $campo LIKE ?";
        $st = $conn->prepare($sql);
        $st->execute(["%$valor%"]);
        return $st->fetchAll(PDO::FETCH_CLASS);
    }
        /* ======================= LOGIN ======================= */
    public function login($login, $senha)
    {
        $usuario = $this->findUsuarioByLogin($login);
        if ($usuario && password_verify($senha, $usuario->senha)) {
            
            return [
                'id' => $usuario->id,
                'nome' => $usuario->nome
            ];
        }
        return false; 
    }

}