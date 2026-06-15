<?php
require_once '../config/db.php';

$fpdf_path = dirname(__DIR__) . '/fpdf/fpdf.php';
if (!file_exists($fpdf_path)) {
    die('<p style="font-family:sans-serif;color:red;padding:20px;">FPDF nao encontrado. Execute setup.php primeiro.</p>');
}
require_once $fpdf_path;

$pdo = getConn();

$w=[]; $p=[];
if (!empty($_GET['aluno']))        { $w[]="al.nome LIKE ?";       $p[]="%".$_GET['aluno']."%"; }
if (!empty($_GET['status']))       { $w[]="ma.status=?";          $p[]=$_GET['status']; }
if (!empty($_GET['plano_id']))     { $w[]="ma.plano_id=?";        $p[]=(int)$_GET['plano_id']; }
if (!empty($_GET['modalidade_id'])){ $w[]="ma.modalidade_id=?";   $p[]=(int)$_GET['modalidade_id']; }

$sql = "SELECT ma.*, al.nome as aluno_nome, pl.nome as plano_nome,
               mo.nome as mod_nome, ins.nome as inst_nome
        FROM matriculas ma
        JOIN alunos al ON al.id=ma.aluno_id
        JOIN planos pl ON pl.id=ma.plano_id
        LEFT JOIN modalidades mo  ON mo.id=ma.modalidade_id
        LEFT JOIN instrutores ins ON ins.id=ma.instrutor_id"
      . ($w ? " WHERE ".implode(" AND ",$w) : "")
      . " ORDER BY ma.criado_em DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($p);
$rows = $stmt->fetchAll();

class PDF extends FPDF {
    function Header() {
        $this->SetFillColor(17,17,17);
        $this->Rect(0,0,297,28,'F');
        $this->SetFillColor(200,255,0);
        $this->Rect(0,0,4,28,'F');
        $this->SetTextColor(200,255,0);
        $this->SetFont('Arial','B',16);
        $this->SetXY(10,8);
        $this->Cell(0,8,'DumbFit Academia',0,0,'L');
        $this->SetTextColor(180,180,180);
        $this->SetFont('Arial','',9);
        $this->SetXY(10,18);
        $this->Cell(0,5,'Relatório de Matrículas - Gerado em: ' . date('d/m/Y H:i'),0,0,'L');
        $this->Cell(0,5,'Página '.$this->PageNo(),0,0,'R');
        $this->Ln(14);
    }
    function Footer() {
        $this->SetY(-12);
        $this->SetFillColor(17,17,17);
        $this->Rect(0,$this->GetY()-2,297,16,'F');
        $this->SetTextColor(120,120,120);
        $this->SetFont('Arial','',8);
        $this->Cell(0,10,'DumbFit Academia - Relatório de Matrículas',0,0,'C');
    }
    function Cabecalho($cols,$larg) {
        $this->SetFillColor(40,40,40);
        $this->SetTextColor(200,255,0);
        $this->SetFont('Arial','B',7.5);
        foreach ($cols as $i => $c) $this->Cell($larg[$i],8,$c,0,0,'C',true);
        $this->Ln();
    }
}

$pdf = new PDF('L','mm','A3');
$pdf->SetMargins(8,32,8);
$pdf->SetAutoPageBreak(true,15);
$pdf->AddPage();

// Resumo
$total  = count($rows);
$ativas = count(array_filter($rows, fn($r) => $r['status']==='ativa'));
$receita= array_sum(array_column($rows,'valor_pago'));

$pdf->SetFillColor(220,255,150);
$pdf->SetTextColor(40,40,40);
$pdf->SetFont('Arial','B',9);
$pdf->Cell(70,7,'Total de Registros: '.$total,0,0,'L',true);
$pdf->Cell(60,7,'Ativas: '.$ativas,0,0,'L',true);
$pdf->Cell(80,7,'Receita Total: R$ '.number_format($receita,2,',','.'),0,0,'L',true);
$pdf->Ln(12);

$cols = ['#','Aluno','Plano','Modalidade','Instrutor','Inicio','Vencimento','Valor Pago','Status'];
$larg = [10, 60, 35, 35, 40, 22, 22, 26, 22];

$pdf->Cabecalho($cols,$larg);

$pdf->SetFont('Arial','',7.5);
foreach ($rows as $idx => $r) {
    $fill = $idx % 2 === 0;
    $pdf->SetFillColor($fill ? 245 : 255, $fill ? 245 : 255, $fill ? 245 : 255);
    $pdf->SetTextColor(60,60,60);
    $s = $r['status'];
    $s_txt = ucfirst($s);
    $pdf->Cell($larg[0],7,$r['id'],0,0,'C',true);
    $pdf->Cell($larg[1],7,utf8_decode($r['aluno_nome']),0,0,'L',true);
    $pdf->Cell($larg[2],7,utf8_decode($r['plano_nome']),0,0,'L',true);
    $pdf->Cell($larg[3],7,utf8_decode($r['mod_nome'] ?? '-'),0,0,'L',true);
    $pdf->Cell($larg[4],7,utf8_decode($r['inst_nome'] ?? '-'),0,0,'L',true);
    $pdf->Cell($larg[5],7,date('d/m/Y',strtotime($r['data_inicio'])),0,0,'C',true);
    $pdf->Cell($larg[6],7,date('d/m/Y',strtotime($r['data_fim'])),0,0,'C',true);
    $pdf->Cell($larg[7],7,'R$ '.number_format($r['valor_pago'],2,',','.'),0,0,'R',true);
    $pdf->Cell($larg[8],7,$s_txt,0,0,'C',true);
    $pdf->Ln();
}

$pdf->Output('I','relatório_matrículas_'.date('Ymd').'.pdf');
