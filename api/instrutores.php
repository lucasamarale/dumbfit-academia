<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$id     = isset($_GET['id']) ? (int)$_GET['id'] : null;

try {
    $pdo = getConn();

    if ($method === 'GET') {
        if ($id) {
            $s = $pdo->prepare("SELECT * FROM instrutores WHERE id=?");
            $s->execute([$id]);
            echo json_encode($s->fetch());
        } else {
            $w = []; $p = [];
            if (!empty($_GET['nome']))  { $w[] = "nome LIKE ?";  $p[] = '%'.$_GET['nome'].'%'; }
            if (!empty($_GET['especialidade'])) { $w[] = "especialidade LIKE ?"; $p[] = '%'.$_GET['especialidade'].'%'; }
            if (isset($_GET['ativo']) && $_GET['ativo'] !== '') { $w[] = "ativo=?"; $p[] = (int)$_GET['ativo']; }
            $sql = "SELECT * FROM instrutores" . ($w ? " WHERE ".implode(" AND ",$w) : "") . " ORDER BY nome";
            $s = $pdo->prepare($sql); $s->execute($p);
            echo json_encode($s->fetchAll());
        }
    }

    if ($method === 'POST') {
        $d = json_decode(file_get_contents('php://input'), true);
        $s = $pdo->prepare("INSERT INTO instrutores (nome,cpf,email,telefone,especialidade,data_contratação) VALUES (?,?,?,?,?,?)");
        $s->execute([$d['nome'],$d['cpf'],$d['email']??'',$d['telefone']??'',$d['especialidade']??'',$d['data_contratação']?:null]);
        echo json_encode(['id' => (int)$pdo->lastInsertId(), 'message' => 'Instrutor cadastrado com sucesso']);
    }

    if ($method === 'PUT' && $id) {
        $d = json_decode(file_get_contents('php://input'), true);
        $s = $pdo->prepare("UPDATE instrutores SET nome=?,cpf=?,email=?,telefone=?,especialidade=?,data_contratação=?,ativo=? WHERE id=?");
        $s->execute([$d['nome'],$d['cpf'],$d['email']??'',$d['telefone']??'',$d['especialidade']??'',$d['data_contratação']?:null,(int)$d['ativo'],$id]);
        echo json_encode(['message' => 'Instrutor atualizado com sucesso']);
    }

    if ($method === 'DELETE' && $id) {
        $c = $pdo->prepare("SELECT COUNT(*) FROM matriculas WHERE instrutor_id=? AND status='ativa'");
        $c->execute([$id]);
        if ($c->fetchColumn() > 0) {
            http_response_code(409);
            echo json_encode(['error' => 'Este instrutor possui matrículas ativas vinculadas.']);
        } else {
            $pdo->prepare("DELETE FROM instrutores WHERE id=?")->execute([$id]);
            echo json_encode(['message' => 'Instrutor excluido com sucesso']);
        }
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
