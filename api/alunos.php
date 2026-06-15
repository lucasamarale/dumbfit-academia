<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$id     = isset($_GET['id']) ? (int)$_GET['id'] : null;

try {
    $pdo = getConn();

    // GET — listar ou buscar um
    if ($method === 'GET') {
        if ($id) {
            $s = $pdo->prepare("SELECT * FROM alunos WHERE id = ?");
            $s->execute([$id]);
            echo json_encode($s->fetch());
        } else {
            $w = []; $p = [];
            if (!empty($_GET['nome']))  { $w[] = "nome LIKE ?";  $p[] = '%'.$_GET['nome'].'%'; }
            if (isset($_GET['ativo']) && $_GET['ativo'] !== '') { $w[] = "ativo = ?"; $p[] = (int)$_GET['ativo']; }
            $sql = "SELECT * FROM alunos" . ($w ? " WHERE ".implode(" AND ",$w) : "") . " ORDER BY nome";
            $s = $pdo->prepare($sql); $s->execute($p);
            echo json_encode($s->fetchAll());
        }
    }

    // POST — criar
    if ($method === 'POST') {
        $d = json_decode(file_get_contents('php://input'), true);
        $s = $pdo->prepare("INSERT INTO alunos (nome,cpf,email,telefone,data_nascimento) VALUES (?,?,?,?,?)");
        $s->execute([$d['nome'], $d['cpf'], $d['email'] ?? '', $d['telefone'] ?? '', $d['data_nascimento'] ?: null]);
        echo json_encode(['id' => (int)$pdo->lastInsertId(), 'message' => 'Aluno cadastrado com sucesso']);
    }

    // PUT — atualizar
    if ($method === 'PUT' && $id) {
        $d = json_decode(file_get_contents('php://input'), true);
        $s = $pdo->prepare("UPDATE alunos SET nome=?,cpf=?,email=?,telefone=?,data_nascimento=?,ativo=? WHERE id=?");
        $s->execute([$d['nome'], $d['cpf'], $d['email'] ?? '', $d['telefone'] ?? '', $d['data_nascimento'] ?: null, (int)$d['ativo'], $id]);
        echo json_encode(['message' => 'Aluno atualizado com sucesso']);
    }

    // DELETE — excluir
    if ($method === 'DELETE' && $id) {
        $c = $pdo->prepare("SELECT COUNT(*) FROM matriculas WHERE aluno_id=? AND status='ativa'");
        $c->execute([$id]);
        if ($c->fetchColumn() > 0) {
            http_response_code(409);
            echo json_encode(['error' => 'Este aluno possui matrículas ativas e nao pode ser excluido.']);
        } else {
            $pdo->prepare("DELETE FROM alunos WHERE id=?")->execute([$id]);
            echo json_encode(['message' => 'Aluno excluido com sucesso']);
        }
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
