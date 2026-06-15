<?php
require_once '../config/db.php';

$fpdf_path = dirname(__DIR__) . '/fpdf/fpdf.php';
if (!file_exists($fpdf_path)) {
    die('<p style="font-family:sans-serif;color:red;padding:20px;">FPDF nao encontrado. Execute setup.php primeiro.</p>');
}
require_once $fpdf_path;

$pdo = getConn();

// Filtros via GET
$w=[]; $p=[];
if (!empty($_GET['nome']))  { $w[]="nome LIKE ?"; $p[]="%".$_GET['nome']."%"; }
if (isset($_GET['ativo']) && $_GET['ativo'] !== '') { $w[]="ativo=?"; $p[]=(int)$_GET['ativo']; }
$sql = "SELECT * FROM alunos" . ($w?" WHERE ".implode(" AND ",$w):"") . " ORDER BY nome";
$stmt = $pdo->prepare($sql); $stmt->execute($p);
$alunos = $stmt->fetchAll();

class PDF extends FPDF {
    function Header() {
        // Fundo do cabecalho
        $this->SetFillColor(17,17,17);
        $this->Rect(0, 0, 210, 28, 'F');
        // Accent bar
        $this->SetFillColor(200,255,0);
        $this->Rect(0, 0, 4, 28, 'F');
        // Título
        $this->SetTextColor(200,255,0);
        $this->SetFont('Arial','B',16);
        $this->SetXY(10,8);
        $this->Cell(0,8,'DumbFit Academia',0,0,'L');
        $this->SetTextColor(180,180,180);
        $this->SetFont('Arial','',9);
        $this->SetXY(10,18);
        $this->Cell(0,5,'Relatório de Alunos - Gerado em: ' . date('d/m/Y H:i'),0,0,'L');
        $this->SetTextColor(180,180,180);
        $this->SetFont('Arial','',9);
        $this->Cell(0,5,'Página '.$this->PageNo(),0,0,'R');
        $this->Ln(14);
    }
    function Footer() {
        $this->SetY(-12);
        $this->SetFillColor(17,17,17);
        $this->Rect(0, $this->GetY()-2, 210, 16, 'F');
        $this->SetTextColor(120,120,120);
        $this->SetFont('Arial','',8);
        $this->Cell(0,10,'DumbFit Academia - Relatório gerado automaticamente pelo sistema',0,0,'C');
    }
    function TabelaCabecalho($colunas, $larguras) {
        $this->SetFillColor(40,40,40);
        $this->SetTextColor(200,255,0);
        $this->SetFont('Arial','B',8);
        foreach ($colunas as $i => $col) {
            $this->Cell($larguras[$i],8,$col,0,0,'C',true);
        }
        $this->Ln();
        $this->SetFillColor(255,255,255);
    }
    function LinhaCor($i) {
        if ($i % 2 === 0) $this->SetFillColor(245,245,245);
        else              $this->SetFillColor(255,255,255);
    }
}

$pdf = new PDF('L','mm','A4');
$pdf->SetMargins(10,30,10);
$pdf->SetAutoPageBreak(true,15);
$pdf->AddPage();
$pdf->SetFont('Arial','',9);

// Totais
$total   = count($alunos);
$ativos  = count(array_filter($alunos, fn($a) => $a['ativo'] == 1));
$inat    = $total - $ativos;

$pdf->SetFillColor(220,255,150);
$pdf->SetTextColor(40,40,40);
$pdf->SetFont('Arial','B',9);
$pdf->Cell(60,7,'Total de Alunos: ' . $total, 0,0,'L',true);
$pdf->Cell(60,7,'Ativos: ' . $ativos, 0,0,'L',true);
$pdf->Cell(60,7,'Inativos: ' . $inat, 0,0,'L',true);
$pdf->Ln(12);

// Cabecalho da tabela
$cols = ['#','Nome','CPF','Email','Telefone','Nascimento','Cadastro','Status'];
$larg = [10, 55, 30, 55, 30, 22, 22, 18];
$pdf->TabelaCabecalho($cols, $larg);

// Linhas
$pdf->SetFont('Arial','',8);
foreach ($alunos as $idx => $a) {
    $pdf->LinhaCor($idx);
    $pdf->SetTextColor(60,60,60);
    $ativo_txt = $a['ativo'] ? 'Ativo' : 'Inativo';
    $nasc = $a['data_nascimento'] ? date('d/m/Y',strtotime($a['data_nascimento'])) : '-';
    $cad  = date('d/m/Y', strtotime($a['criado_em']));
    $pdf->Cell($larg[0],7,$a['id'],0,0,'C',true);
    $pdf->Cell($larg[1],7,utf8_decode($a['nome']),0,0,'L',true);
    $pdf->Cell($larg[2],7,$a['cpf'],0,0,'C',true);
    $pdf->Cell($larg[3],7,utf8_decode($a['email']),0,0,'L',true);
    $pdf->Cell($larg[4],7,$a['telefone'],0,0,'C',true);
    $pdf->Cell($larg[5],7,$nasc,0,0,'C',true);
    $pdf->Cell($larg[6],7,$cad,0,0,'C',true);
    $pdf->Cell($larg[7],7,$ativo_txt,0,0,'C',true);
    $pdf->Ln();
}

$pdf->Output('I','relatório_alunos_' . date('Ymd') . '.pdf');
