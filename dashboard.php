<?php
$titulo     = 'Dashboard';
$ativo_page = 'dashboard';
require_once 'includes/auth.php';
require_once 'config/db.php';

$pdo = getConn();

// ---- Stats ----
$total_alunos      = $pdo->query("SELECT COUNT(*) FROM alunos WHERE ativo=1")->fetchColumn();
$total_instrutores = $pdo->query("SELECT COUNT(*) FROM instrutores WHERE ativo=1")->fetchColumn();
$matriculas_ativas = $pdo->query("SELECT COUNT(*) FROM matriculas WHERE status='ativa'")->fetchColumn();
// SQLite: strftime('%m','now') | MySQL: MONTH(CURDATE())
$receita_mes       = $pdo->query("SELECT COALESCE(SUM(valor_pago),0) FROM matriculas WHERE status='ativa' AND strftime('%m',data_inicio)=strftime('%m','now') AND strftime('%Y',data_inicio)=strftime('%Y','now')")->fetchColumn();

// ---- Alunos por modalidade (para grafico de barras) ----
$stmt = $pdo->query("
    SELECT mo.nome, COUNT(ma.id) as total
    FROM modalidades mo
    LEFT JOIN matriculas ma ON ma.modalidade_id = mo.id AND ma.status='ativa'
    GROUP BY mo.id, mo.nome ORDER BY total DESC
");
$por_modalidade = $stmt->fetchAll();

// ---- Matrículas recentes ----
$recentes = $pdo->query("
    SELECT ma.id, al.nome as aluno, pl.nome as plano, mo.nome as modalidade,
           ma.data_inicio, ma.data_fim, ma.status, ma.valor_pago
    FROM matriculas ma
    JOIN alunos al     ON al.id = ma.aluno_id
    JOIN planos pl     ON pl.id = ma.plano_id
    LEFT JOIN modalidades mo ON mo.id = ma.modalidade_id
    ORDER BY ma.criado_em DESC LIMIT 8
")->fetchAll();

include 'includes/header.php';
?>

<div class="topbar">
  <div>
    <div class="page-title">Olá, <?= htmlspecialchars($_SESSION['nome']) ?></div>
    <div class="page-sub"><?= date('l, d \d\e F \d\e Y') ?></div>
  </div>
</div>

<!-- Stats -->
<div class="g g-4" style="margin-bottom:24px;">
  <div class="card">
    <div class="card-title"><i class="bi-people-fill"></i> Alunos Ativos</div>
    <div class="stat-val"><?= $total_alunos ?></div>
    <div class="stat-label">alunos cadastrados e ativos</div>
    <div class="stat-change stat-lime"><i class="bi-person-plus"></i> Total ativo</div>
  </div>
  <div class="card">
    <div class="card-title"><i class="bi-clipboard-check-fill"></i> Matrículas Ativas</div>
    <div class="stat-val"><?= $matriculas_ativas ?></div>
    <div class="stat-label">matrículas em vigor</div>
    <div class="stat-change stat-lime"><i class="bi-check-circle"></i> Em vigor</div>
  </div>
  <div class="card">
    <div class="card-title"><i class="bi-person-badge-fill"></i> Instrutores</div>
    <div class="stat-val"><?= $total_instrutores ?></div>
    <div class="stat-label">profissionais na equipe</div>
    <div class="stat-change stat-up"><i class="bi-star"></i> Equipe ativa</div>
  </div>
  <div class="card">
    <div class="card-title"><i class="bi-currency-dollar"></i> Receita do Mês</div>
    <div class="stat-val">R$ <?= number_format($receita_mes, 0, ',', '.') ?></div>
    <div class="stat-label">total faturado este mes</div>
    <div class="stat-change stat-lime"><i class="bi-graph-up"></i> Faturamento</div>
  </div>
</div>

<!-- Charts -->
<div class="g g-2" style="margin-bottom:24px;">
  <div class="card">
    <div class="card-title"><i class="bi-bar-chart-fill"></i> Alunos por Modalidade</div>
    <div class="chart-box"><canvas id="chart-bar"></canvas></div>
  </div>
  <div class="card">
    <div class="card-title"><i class="bi-pie-chart-fill"></i> Distribuicao de Planos</div>
    <div class="chart-box"><canvas id="chart-donut"></canvas></div>
  </div>
</div>

<!-- Matrículas recentes -->
<div class="card">
  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;">
    <div style="font-size:15px;font-weight:700;">Matrículas Recentes</div>
    <a href="/matriculas.php" class="btn btn-ghost btn-sm"><i class="bi-arrow-right"></i> Ver todas</a>
  </div>
  <div class="table-wrap" style="border:none;">
    <table>
      <thead>
        <tr>
          <th>#</th><th>Aluno</th><th>Plano</th><th>Modalidade</th>
          <th>Inicio</th><th>Vencimento</th><th>Status</th><th>Valor</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recentes as $r): ?>
          <tr>
            <td style="color:var(--sub)"><?= $r['id'] ?></td>
            <td style="font-weight:600"><?= htmlspecialchars($r['aluno']) ?></td>
            <td><?= htmlspecialchars($r['plano']) ?></td>
            <td><?= htmlspecialchars($r['modalidade'] ?? '-') ?></td>
            <td><?= date('d/m/Y', strtotime($r['data_inicio'])) ?></td>
            <td><?= date('d/m/Y', strtotime($r['data_fim'])) ?></td>
            <td>
              <?php $s = $r['status']; ?>
              <span class="badge <?= $s==='ativa'?'badge-green':($s==='vencida'?'badge-yellow':'badge-red') ?>">
                <?= ucfirst($s) ?>
              </span>
            </td>
            <td>R$ <?= number_format($r['valor_pago'], 2, ',', '.') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const LIME   = '#C8FF00';
const COLORS = ['#C8FF00','#4ADE80','#60A5FA','#A78BFA','#FACC15','#FB923C'];
const GRID   = 'rgba(255,255,255,.06)';
const FONT   = "'Plus Jakarta Sans', sans-serif";

// --- BAR: alunos por modalidade ---
const barLabels = <?= json_encode(array_column($por_modalidade, 'nome')) ?>;
const barData   = <?= json_encode(array_map('intval', array_column($por_modalidade, 'total'))) ?>;
const barBg     = barData.map((_, i) => i === 0 ? LIME : 'rgba(255,255,255,.10)');
const barBorder = barData.map((_, i) => i === 0 ? LIME : 'transparent');

new Chart(document.getElementById('chart-bar'), {
    type: 'bar',
    data: {
        labels: barLabels,
        datasets: [{ data: barData, backgroundColor: barBg, borderColor: barBorder, borderWidth: 2, borderRadius: 8, borderSkipped: false }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { color: GRID }, ticks: { color: 'rgba(255,255,255,.5)', font: { family: FONT, size: 12 } } },
            y: { grid: { color: GRID }, ticks: { color: 'rgba(255,255,255,.5)', font: { family: FONT, size: 12 } }, beginAtZero: true, precision: 0 }
        }
    }
});

// --- DONUT: distribuicao planos ---
<?php
$dist = $pdo->query("
    SELECT pl.nome, COUNT(ma.id) as total
    FROM planos pl
    LEFT JOIN matriculas ma ON ma.plano_id = pl.id AND ma.status='ativa'
    GROUP BY pl.id, pl.nome ORDER BY total DESC
")->fetchAll();
?>
const donutLabels = <?= json_encode(array_column($dist, 'nome')) ?>;
const donutData   = <?= json_encode(array_map('intval', array_column($dist, 'total'))) ?>;

new Chart(document.getElementById('chart-donut'), {
    type: 'doughnut',
    data: {
        labels: donutLabels,
        datasets: [{ data: donutData, backgroundColor: COLORS, borderColor: '#1A1A1A', borderWidth: 3, hoverOffset: 6 }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        cutout: '65%',
        plugins: {
            legend: {
                position: 'right',
                labels: { color: 'rgba(255,255,255,.7)', font: { family: FONT, size: 12 }, padding: 14, boxWidth: 12, boxHeight: 12 }
            }
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>
