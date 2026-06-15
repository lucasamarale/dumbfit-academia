<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$id     = isset($_GET['id']) ? (int)$_GET['id'] : null;

try {
    $pdo = getConn();

    if ($method === 'GET') {
        if ($id) {
            $s = $pdo->prepare("SELECT * FROM planos WHERE id=?"); $s->execute([$id]);
            echo json_encode($s->fetch());
        } else {
            $w = []; $p = [];
            if (!empty($_GET['nome'])) { $w[] = "nome LIKE ?"; $p[] = '%'.$_GET['nome'].'%'; }
            if (isset($_GET['ativo']) && $_GET['ativo'] !== '') { $w[] = "ativo=?"; $p[] = (int)$_GET['ativo']; }
            $sql = "SELECT * FROM planos" . ($w ? " WHERE ".implode(" AND ",$w) : "") . " ORDER BY valor";
            $s = $pdo->prepare($sql); $s->execute($p);
            echo json_encode($s->fetchAll());
        }
    }

    if ($method === 'POST') {
        $d = json_decode(file_get_contents('php://input'), true);
        $s = $pdo->prepare("INSERT INTO planos (nome,descrição,valor,duração_dias) VALUES (?,?,?,?)");
        $s->execute([$d['nome'],$d['descrição']??'',(float)$d['valor'],(int)$d['duração_dias']]);
        echo json_encode(['id' => (int)$pdo->lastInsertId(), 'message' => 'Plano cadastrado com sucesso']);
    }

    if ($method === 'PUT' && $id) {
        $d = json_decode(file_get_contents('php://input'), true);
        $s = $pdo->prepare("UPDATE planos SET nome=?,descrição=?,valor=?,duração_dias=?,ativo=? WHERE id=?");
        $s->execute([$d['nome'],$d['descrição']??'',(float)$d['valor'],(int)$d['duração_dias'],(int)$d['ativo'],$id]);
        echo json_encode(['message' => 'Plano atualizado com sucesso']);
    }

    if ($method === 'DELETE' && $id) {
        $c = $pdo->prepare("SELECT COUNT(*) FROM matriculas WHERE plano_id=? AND status='ativa'");
        $c->execute([$id]);
        if ($c->fetchColumn() > 0) {
            http_response_code(409);
            echo json_encode(['error' => 'Existem matrículas ativas com este plano.']);
        } else {
            $pdo->prepare("DELETE FROM planos WHERE id=?")->execute([$id]);
            echo json_encode(['message' => 'Plano excluido com sucesso']);
        }
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
