<?php
$titulo     = 'Relatórios';
$ativo_page = 'relatorios';
require_once '../includes/auth.php';
require_once '../config/db.php';

$pdo = getConn();

// Stats rapidos para exibir na página
$total_alunos      = $pdo->query("SELECT COUNT(*) FROM alunos WHERE ativo=1")->fetchColumn();
$matriculas_ativas = $pdo->query("SELECT COUNT(*) FROM matriculas WHERE status='ativa'")->fetchColumn();
$receita_total     = $pdo->query("SELECT COALESCE(SUM(valor_pago),0) FROM matriculas")->fetchColumn();
$receita_mes       = $pdo->query("SELECT COALESCE(SUM(valor_pago),0) FROM matriculas WHERE strftime('%m',data_inicio)=strftime('%m','now') AND strftime('%Y',data_inicio)=strftime('%Y','now')")->fetchColumn();

include '../includes/header.php';
?>

<div class="topbar">
  <div><div class="page-title">Relatórios</div><div class="page-sub">Emissão de relatórios em PDF via FPDF</div></div>
</div>

<!-- Stats resumo -->
<div class="g g-4" style="margin-bottom:28px;">
  <div class="card"><div class="card-title">Alunos Ativos</div><div class="stat-val"><?= $total_alunos ?></div></div>
  <div class="card"><div class="card-title">Matrículas Ativas</div><div class="stat-val"><?= $matriculas_ativas ?></div></div>
  <div class="card"><div class="card-title">Receita Total</div><div class="stat-val" style="font-size:26px;">R$ <?= number_format($receita_total,2,',','.') ?></div></div>
  <div class="card"><div class="card-title">Receita do Mês</div><div class="stat-val" style="font-size:26px;color:var(--lime)">R$ <?= number_format($receita_mes,2,',','.') ?></div></div>
</div>

<!-- Cards de relatórios -->
<div class="g g-3">

  <div class="card" style="display:flex;flex-direction:column;gap:16px;">
    <div>
      <div style="font-size:32px;margin-bottom:8px;color:var(--lime);"><i class="bi-people-fill"></i></div>
      <div style="font-size:17px;font-weight:800;margin-bottom:6px;">Relatório de Alunos</div>
      <div style="font-size:13px;color:var(--sub);">Lista completa de alunos com dados cadastrais, status e datas. Pode ser filtrado por nome e status.</div>
    </div>
    <div style="margin-top:auto;display:flex;flex-direction:column;gap:8px;">
      <a href="pdf_alunos.php" target="_blank" class="btn btn-lime"><i class="bi-file-earmark-pdf-fill"></i> Todos os Alunos</a>
      <a href="pdf_alunos.php?ativo=1" target="_blank" class="btn btn-ghost"><i class="bi-person-check"></i> Somente Ativos</a>
    </div>
  </div>

  <div class="card" style="display:flex;flex-direction:column;gap:16px;">
    <div>
      <div style="font-size:32px;margin-bottom:8px;color:var(--lime);"><i class="bi-clipboard-check-fill"></i></div>
      <div style="font-size:17px;font-weight:800;margin-bottom:6px;">Relatório de Matrículas</div>
      <div style="font-size:13px;color:var(--sub);">Relatório de matrículas com aluno, plano, modalidade, instrutor, datas e valores pagos.</div>
    </div>
    <div style="margin-top:auto;display:flex;flex-direction:column;gap:8px;">
      <a href="pdf_matriculas.php" target="_blank" class="btn btn-lime"><i class="bi-file-earmark-pdf-fill"></i> Todas as Matrículas</a>
      <a href="pdf_matriculas.php?status=ativa" target="_blank" class="btn btn-ghost"><i class="bi-clipboard-check"></i> Somente Ativas</a>
    </div>
  </div>

  <div class="card" style="display:flex;flex-direction:column;gap:16px;">
    <div>
      <div style="font-size:32px;margin-bottom:8px;color:var(--lime);"><i class="bi-cash-stack"></i></div>
      <div style="font-size:17px;font-weight:800;margin-bottom:6px;">Relatório Financeiro</div>
      <div style="font-size:13px;color:var(--sub);">Resumo financeiro por plano e modalidade, receita total e media por aluno.</div>
    </div>
    <div style="margin-top:auto;display:flex;flex-direction:column;gap:8px;">
      <a href="pdf_financeiro.php" target="_blank" class="btn btn-lime"><i class="bi-file-earmark-pdf-fill"></i> Gerar Financeiro</a>
    </div>
  </div>

</div>

<?php
// Aviso se FPDF nao instalado
if (!file_exists(dirname(__DIR__) . '/fpdf/fpdf.php')): ?>
<div class="alert alert-info" style="margin-top:24px;">
  <i class="bi-info-circle"></i>
  <strong>FPDF nao encontrado.</strong> Execute <code>php /caminho/academia/setup.php</code> no terminal para instalar automaticamente, ou baixe manualmente em <a href="http://www.fpdf.org" target="_blank" style="color:var(--lime)">fpdf.org</a> e coloque o arquivo <code>fpdf.php</code> na pasta <code>fpdf/</code>.
</div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
