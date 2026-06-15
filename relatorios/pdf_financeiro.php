<?php
require_once '../config/db.php';

$fpdf_path = dirname(__DIR__) . '/fpdf/fpdf.php';
if (!file_exists($fpdf_path)) {
    die('<p style="font-family:sans-serif;color:red;padding:20px;">FPDF nao encontrado. Execute setup.php primeiro.</p>');
}
require_once $fpdf_path;

$pdo = getConn();

// Por plano
$por_plano = $pdo->query("
    SELECT pl.nome, COUNT(ma.id) as qtd, COALESCE(SUM(ma.valor_pago),0) as total,
           COALESCE(AVG(ma.valor_pago),0) as media
    FROM planos pl LEFT JOIN matriculas ma ON ma.plano_id=pl.id
    GROUP BY pl.id, pl.nome ORDER BY total DESC
")->fetchAll();

// Por modalidade
$por_mod = $pdo->query("
    SELECT mo.nome, COUNT(ma.id) as qtd, COALESCE(SUM(ma.valor_pago),0) as total
    FROM modalidades mo LEFT JOIN matriculas ma ON ma.modalidade_id=mo.id
    GROUP BY mo.id, mo.nome ORDER BY total DESC
")->fetchAll();

// Totais gerais
$totais = $pdo->query("
    SELECT COUNT(*) as total_mat,
           SUM(CASE WHEN status='ativa' THEN 1 ELSE 0 END) as ativas,
           COALESCE(SUM(valor_pago),0) as receita,
           COALESCE(AVG(valor_pago),0) as media
    FROM matriculas
")->fetch();

class PDF extends FPDF {
    function Header() {
        $this->SetFillColor(17,17,17);
        $this->Rect(0,0,210,28,'F');
        $this->SetFillColor(200,255,0);
        $this->Rect(0,0,4,28,'F');
        $this->SetTextColor(200,255,0);
        $this->SetFont('Arial','B',16);
        $this->SetXY(10,8);
        $this->Cell(0,8,'DumbFit Academia',0,0,'L');
        $this->SetTextColor(180,180,180);
        $this->SetFont('Arial','',9);
        $this->SetXY(10,18);
        $this->Cell(0,5,'Relatório Financeiro - ' . date('d/m/Y H:i'),0,0,'L');
        $this->Cell(0,5,'Página '.$this->PageNo(),0,0,'R');
        $this->Ln(14);
    }
    function Footer() {
        $this->SetY(-12);
        $this->SetFillColor(17,17,17);
        $this->Rect(0,$this->GetY()-2,210,16,'F');
        $this->SetTextColor(120,120,120);
        $this->SetFont('Arial','',8);
        $this->Cell(0,10,'DumbFit Academia - Relatório Financeiro',0,0,'C');
    }
    function SecTitle($txt) {
        $this->SetFont('Arial','B',11);
        $this->SetTextColor(40,40,40);
        $this->SetFillColor(200,255,0);
        $this->Cell(0,8,' ' . $txt,0,1,'L',true);
        $this->Ln(2);
    }
    function Cabecalho($cols,$larg) {
        $this->SetFillColor(40,40,40);
        $this->SetTextColor(200,255,0);
        $this->SetFont('Arial','B',9);
        foreach ($cols as $i => $c) $this->Cell($larg[$i],8,$c,0,0,'C',true);
        $this->Ln();
    }
}

$pdf = new PDF();
$pdf->SetMargins(15,32,15);
$pdf->SetAutoPageBreak(true,20);
$pdf->AddPage();

// Bloco de totais gerais
$pdf->SetFont('Arial','B',10);
$pdf->SetFillColor(230,255,200);
$pdf->SetTextColor(30,30,30);
$pdf->Cell(0,8,'  Resumo Geral',0,1,'L',true);
$pdf->Ln(1);
$pdf->SetFont('Arial','',10);
$pdf->SetFillColor(248,248,248);
$itens = [
    ['Total de Matrículas', $totais['total_mat']],
    ['Matrículas Ativas',   $totais['ativas']],
    ['Receita Total',       'R$ '.number_format($totais['receita'],2,',','.')],
    ['Ticket Medio',        'R$ '.number_format($totais['media'],2,',','.')],
];
foreach ($itens as $item) {
    $pdf->Cell(80,7,' '.$item[0].':',0,0,'L',true);
    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(80,7,$item[1],0,1,'L',true);
    $pdf->SetFont('Arial','',10);
}
$pdf->Ln(6);

// Por plano
$pdf->SecTitle('Receita por Plano');
$pdf->Cabecalho(['Plano','Matrículas','Receita Total','Ticket Medio'],[80,35,45,30]);
$pdf->SetFont('Arial','',9);
foreach ($por_plano as $idx => $r) {
    $fill = $idx % 2 === 0;
    $pdf->SetFillColor($fill?245:255,$fill?245:255,$fill?245:255);
    $pdf->SetTextColor(60,60,60);
    $pdf->Cell(80,7,utf8_decode($r['nome']),0,0,'L',true);
    $pdf->Cell(35,7,$r['qtd'],0,0,'C',true);
    $pdf->Cell(45,7,'R$ '.number_format($r['total'],2,',','.'),0,0,'R',true);
    $pdf->Cell(30,7,'R$ '.number_format($r['media'],2,',','.'),0,0,'R',true);
    $pdf->Ln();
}
$pdf->Ln(8);

// Por modalidade
$pdf->SecTitle('Receita por Modalidade');
$pdf->Cabecalho(['Modalidade','Matrículas','Receita Total'],[100,40,50]);
$pdf->SetFont('Arial','',9);
foreach ($por_mod as $idx => $r) {
    $fill = $idx % 2 === 0;
    $pdf->SetFillColor($fill?245:255,$fill?245:255,$fill?245:255);
    $pdf->SetTextColor(60,60,60);
    $pdf->Cell(100,7,utf8_decode($r['nome']),0,0,'L',true);
    $pdf->Cell(40,7,$r['qtd'],0,0,'C',true);
    $pdf->Cell(50,7,'R$ '.number_format($r['total'],2,',','.'),0,0,'R',true);
    $pdf->Ln();
}

$pdf->Output('I','relatório_financeiro_'.date('Ymd').'.pdf');
