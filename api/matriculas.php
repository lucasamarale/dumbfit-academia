<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$id     = isset($_GET['id']) ? (int)$_GET['id'] : null;

try {
    $pdo = getConn();

    if ($method === 'GET') {
        if ($id) {
            $s = $pdo->prepare("SELECT ma.*, al.nome as aluno_nome, pl.nome as plano_nome, mo.nome as modalidade_nome, ins.nome as instrutor_nome
                FROM matriculas ma
                JOIN alunos al ON al.id=ma.aluno_id
                JOIN planos pl ON pl.id=ma.plano_id
                LEFT JOIN modalidades mo ON mo.id=ma.modalidade_id
                LEFT JOIN instrutores ins ON ins.id=ma.instrutor_id
                WHERE ma.id=?");
            $s->execute([$id]);
            echo json_encode($s->fetch());
        } else {
            $w = []; $p = [];
            if (!empty($_GET['aluno']))  { $w[] = "al.nome LIKE ?"; $p[] = '%'.$_GET['aluno'].'%'; }
            if (!empty($_GET['status'])) { $w[] = "ma.status=?";    $p[] = $_GET['status']; }
            if (!empty($_GET['plano_id'])) { $w[] = "ma.plano_id=?"; $p[] = (int)$_GET['plano_id']; }
            if (!empty($_GET['modalidade_id'])) { $w[] = "ma.modalidade_id=?"; $p[] = (int)$_GET['modalidade_id']; }
            $sql = "SELECT ma.*, al.nome as aluno_nome, pl.nome as plano_nome, mo.nome as modalidade_nome, ins.nome as instrutor_nome
                FROM matriculas ma
                JOIN alunos al ON al.id=ma.aluno_id
                JOIN planos pl ON pl.id=ma.plano_id
                LEFT JOIN modalidades mo ON mo.id=ma.modalidade_id
                LEFT JOIN instrutores ins ON ins.id=ma.instrutor_id"
                . ($w ? " WHERE ".implode(" AND ",$w) : "")
                . " ORDER BY ma.criado_em DESC";
            $s = $pdo->prepare($sql); $s->execute($p);
            echo json_encode($s->fetchAll());
        }
    }

    if ($method === 'POST') {
        $d = json_decode(file_get_contents('php://input'), true);
        $s = $pdo->prepare("INSERT INTO matriculas (aluno_id,plano_id,modalidade_id,instrutor_id,data_inicio,data_fim,status,valor_pago,observações) VALUES (?,?,?,?,?,?,?,?,?)");
        $s->execute([
            (int)$d['aluno_id'], (int)$d['plano_id'],
            $d['modalidade_id'] ? (int)$d['modalidade_id'] : null,
            $d['instrutor_id']  ? (int)$d['instrutor_id']  : null,
            $d['data_inicio'], $d['data_fim'],
            $d['status'] ?? 'ativa',
            (float)$d['valor_pago'],
            $d['observações'] ?? ''
        ]);
        echo json_encode(['id' => (int)$pdo->lastInsertId(), 'message' => 'Matrícula registrada com sucesso']);
    }

    if ($method === 'PUT' && $id) {
        $d = json_decode(file_get_contents('php://input'), true);
        $s = $pdo->prepare("UPDATE matriculas SET aluno_id=?,plano_id=?,modalidade_id=?,instrutor_id=?,data_inicio=?,data_fim=?,status=?,valor_pago=?,observações=? WHERE id=?");
        $s->execute([
            (int)$d['aluno_id'], (int)$d['plano_id'],
            $d['modalidade_id'] ? (int)$d['modalidade_id'] : null,
            $d['instrutor_id']  ? (int)$d['instrutor_id']  : null,
            $d['data_inicio'], $d['data_fim'],
            $d['status'] ?? 'ativa',
            (float)$d['valor_pago'],
            $d['observações'] ?? '',
            $id
        ]);
        echo json_encode(['message' => 'Matrícula atualizada com sucesso']);
    }

    if ($method === 'DELETE' && $id) {
        $pdo->prepare("DELETE FROM matriculas WHERE id=?")->execute([$id]);
        echo json_encode(['message' => 'Matrícula excluida com sucesso']);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
