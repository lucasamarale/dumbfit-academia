<?php
$titulo     = 'Matrículas';
$ativo_page = 'matriculas';
require_once 'includes/auth.php';
require_once 'config/db.php';

$pdo = getConn();

// Listas para selects
$alunos_list     = $pdo->query("SELECT id,nome FROM alunos WHERE ativo=1 ORDER BY nome")->fetchAll();
$planos_list     = $pdo->query("SELECT id,nome,valor,duração_dias FROM planos WHERE ativo=1 ORDER BY valor")->fetchAll();
$mod_list        = $pdo->query("SELECT id,nome FROM modalidades WHERE ativo=1 ORDER BY nome")->fetchAll();
$inst_list       = $pdo->query("SELECT id,nome FROM instrutores WHERE ativo=1 ORDER BY nome")->fetchAll();

// Filtros
$w=[]; $p=[];
$f_aluno   = trim($_GET['aluno']   ?? '');
$f_status  = $_GET['status']  ?? '';
$f_plano   = $_GET['plano_id'] ?? '';
$f_mod     = $_GET['modalidade_id'] ?? '';

if ($f_aluno)  { $w[]="al.nome LIKE ?"; $p[]="%$f_aluno%"; }
if ($f_status) { $w[]="ma.status=?";    $p[]=$f_status; }
if ($f_plano)  { $w[]="ma.plano_id=?"; $p[]=(int)$f_plano; }
if ($f_mod)    { $w[]="ma.modalidade_id=?"; $p[]=(int)$f_mod; }

$sql = "SELECT ma.*, al.nome as aluno_nome, pl.nome as plano_nome,
               mo.nome as mod_nome, ins.nome as inst_nome
        FROM matriculas ma
        JOIN alunos al     ON al.id  = ma.aluno_id
        JOIN planos pl     ON pl.id  = ma.plano_id
        LEFT JOIN modalidades mo  ON mo.id  = ma.modalidade_id
        LEFT JOIN instrutores ins ON ins.id = ma.instrutor_id"
      . ($w?" WHERE ".implode(" AND ",$w):"")
      . " ORDER BY ma.criado_em DESC";
$stmt = $pdo->prepare($sql); $stmt->execute($p);
$matriculas = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="topbar">
  <div><div class="page-title">Matrículas</div><div class="page-sub"><?= count($matriculas) ?> registro(s)</div></div>
  <div class="topbar-actions">
    <a href="/relatórios/pdf_matrículas.php<?= http_build_query($_GET)?'?'.http_build_query($_GET):'' ?>" target="_blank" class="btn btn-ghost btn-sm">
      <i class="bi-file-earmark-pdf"></i> Exportar PDF
    </a>
    <button class="btn btn-lime" id="btn-nova-mat"><i class="bi-plus-lg"></i> Nova Matrícula</button>
  </div>
</div>

<form class="filter-bar" method="GET">
  <div class="fg"><label>Aluno</label><input type="text" name="aluno" value="<?= htmlspecialchars($f_aluno) ?>" placeholder="Nome do aluno..."></div>
  <div class="fg" style="max-width:160px;"><label>Status</label>
    <select name="status">
      <option value="">Todos</option>
      <option value="ativa"     <?= $f_status==='ativa'?'selected':'' ?>>Ativa</option>
      <option value="vencida"   <?= $f_status==='vencida'?'selected':'' ?>>Vencida</option>
      <option value="cancelada" <?= $f_status==='cancelada'?'selected':'' ?>>Cancelada</option>
    </select>
  </div>
  <div class="fg" style="max-width:180px;"><label>Plano</label>
    <select name="plano_id">
      <option value="">Todos os planos</option>
      <?php foreach($planos_list as $pl): ?><option value="<?= $pl['id'] ?>" <?= $f_plano==$pl['id']?'selected':'' ?>><?= htmlspecialchars($pl['nome']) ?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="fg" style="max-width:180px;"><label>Modalidade</label>
    <select name="modalidade_id">
      <option value="">Todas</option>
      <?php foreach($mod_list as $mo): ?><option value="<?= $mo['id'] ?>" <?= $f_mod==$mo['id']?'selected':'' ?>><?= htmlspecialchars($mo['nome']) ?></option><?php endforeach; ?>
    </select>
  </div>
  <button type="submit" class="btn btn-ghost"><i class="bi-search"></i> Filtrar</button>
  <a href="/matriculas.php" class="btn btn-ghost"><i class="bi-x-lg"></i> Limpar</a>
</form>

<div class="table-wrap">
  <table>
    <thead><tr><th>#</th><th>Aluno</th><th>Plano</th><th>Modalidade</th><th>Instrutor</th><th>Inicio</th><th>Vencimento</th><th>Valor</th><th>Status</th><th>Ações</th></tr></thead>
    <tbody>
      <?php if (empty($matriculas)): ?>
        <tr><td colspan="10"><div class="empty-state"><i class="bi-clipboard-check"></i>Nenhuma matrícula encontrada</div></td></tr>
      <?php else: foreach ($matriculas as $ma): ?>
        <tr>
          <td style="color:var(--sub);font-size:12px;"><?= $ma['id'] ?></td>
          <td style="font-weight:600;"><?= htmlspecialchars($ma['aluno_nome']) ?></td>
          <td><?= htmlspecialchars($ma['plano_nome']) ?></td>
          <td><?= $ma['mod_nome'] ? htmlspecialchars($ma['mod_nome']) : '<span style="color:var(--sub)">-</span>' ?></td>
          <td><?= $ma['inst_nome'] ? htmlspecialchars($ma['inst_nome']) : '<span style="color:var(--sub)">-</span>' ?></td>
          <td><?= date('d/m/Y',strtotime($ma['data_inicio'])) ?></td>
          <td><?= date('d/m/Y',strtotime($ma['data_fim'])) ?></td>
          <td style="font-weight:600;">R$ <?= number_format($ma['valor_pago'],2,',','.') ?></td>
          <td><?php $s=$ma['status']; ?><span class="badge <?= $s==='ativa'?'badge-green':($s==='vencida'?'badge-yellow':'badge-red') ?>"><?= ucfirst($s) ?></span></td>
          <td class="td-actions">
            <button class="btn btn-ghost btn-xs btn-editar" data-row='<?= json_encode($ma) ?>'><i class="bi-pencil"></i></button>
            <button class="btn btn-danger btn-xs btn-excluir" data-id="<?= $ma['id'] ?>" data-nome="<?= htmlspecialchars($ma['aluno_nome']) ?>"><i class="bi-trash"></i></button>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<!-- Modal Matrícula -->
<div class="modal-overlay" id="modal-mat">
  <div class="modal" style="max-width:640px;">
    <div class="modal-title" id="modal-mat-título">Nova Matrícula</div>
    <form id="form-mat">
      <input type="hidden" id="ma-id">
      <div class="g g-2">
        <div class="fg" style="grid-column:1/-1;">
          <label>Aluno *</label>
          <select id="ma-aluno" required>
            <option value="">Selecione o aluno...</option>
            <?php foreach ($alunos_list as $al): ?><option value="<?= $al['id'] ?>"><?= htmlspecialchars($al['nome']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="fg">
          <label>Plano *</label>
          <select id="ma-plano" required>
            <option value="">Selecione o plano...</option>
            <?php foreach ($planos_list as $pl): ?><option value="<?= $pl['id'] ?>" data-dias="<?= $pl['duração_dias'] ?>" data-valor="<?= $pl['valor'] ?>"><?= htmlspecialchars($pl['nome']) ?> — R$ <?= number_format($pl['valor'],2,',','.') ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="fg">
          <label>Modalidade</label>
          <select id="ma-mod">
            <option value="">Sem modalidade</option>
            <?php foreach ($mod_list as $mo): ?><option value="<?= $mo['id'] ?>"><?= htmlspecialchars($mo['nome']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="fg">
          <label>Instrutor</label>
          <select id="ma-inst">
            <option value="">Sem instrutor</option>
            <?php foreach ($inst_list as $ins): ?><option value="<?= $ins['id'] ?>"><?= htmlspecialchars($ins['nome']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="fg"><label>Data de Inicio *</label><input type="date" id="ma-ini" required></div>
        <div class="fg"><label>Data de Vencimento</label><input type="date" id="ma-fim" readonly style="opacity:.7"></div>
        <div class="fg"><label>Valor Pago (R$)</label><input type="number" id="ma-valor" step="0.01" min="0" placeholder="0.00"></div>
        <div class="fg"><label>Status</label>
          <select id="ma-status">
            <option value="ativa">Ativa</option>
            <option value="vencida">Vencida</option>
            <option value="cancelada">Cancelada</option>
          </select>
        </div>
        <div class="fg" style="grid-column:1/-1;"><label>Observações</label><textarea id="ma-obs" placeholder="Observações opcionais..."></textarea></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" data-close-modal>Cancelar</button>
        <button type="submit" class="btn btn-lime" style="flex:1;">Salvar</button>
      </div>
    </form>
  </div>
</div>

<script>
const ov = document.getElementById('modal-mat');

// Auto-calcula data fim e valor ao selecionar plano
document.getElementById('ma-plano').addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    const dias = parseInt(opt.dataset.dias || 0);
    const valor = parseFloat(opt.dataset.valor || 0);
    if (dias && document.getElementById('ma-ini').value) {
        const ini = new Date(document.getElementById('ma-ini').value);
        ini.setDate(ini.getDate() + dias);
        document.getElementById('ma-fim').value = ini.toISOString().split('T')[0];
    }
    if (valor) document.getElementById('ma-valor').value = valor.toFixed(2);
});
document.getElementById('ma-ini').addEventListener('change', function() {
    const opt = document.getElementById('ma-plano').options[document.getElementById('ma-plano').selectedIndex];
    const dias = parseInt(opt.dataset.dias || 0);
    if (dias) {
        const ini = new Date(this.value);
        ini.setDate(ini.getDate() + dias);
        document.getElementById('ma-fim').value = ini.toISOString().split('T')[0];
    }
});

document.getElementById('btn-nova-mat').addEventListener('click', function() {
    document.getElementById('modal-mat-título').textContent = 'Nova Matrícula';
    document.getElementById('form-mat').reset();
    document.getElementById('ma-id').value = '';
    document.getElementById('ma-ini').value = new Date().toISOString().split('T')[0];
    document.getElementById('ma-status').value = 'ativa';
    ov.classList.add('open');
});

document.querySelectorAll('.btn-editar').forEach(function(btn) {
    btn.addEventListener('click', function() {
        const d = JSON.parse(this.dataset.row);
        document.getElementById('modal-mat-título').textContent = 'Editar Matrícula';
        document.getElementById('ma-id').value      = d.id;
        document.getElementById('ma-aluno').value   = d.aluno_id;
        document.getElementById('ma-plano').value   = d.plano_id;
        document.getElementById('ma-mod').value     = d.modalidade_id || '';
        document.getElementById('ma-inst').value    = d.instrutor_id || '';
        document.getElementById('ma-ini').value     = d.data_inicio;
        document.getElementById('ma-fim').value     = d.data_fim;
        document.getElementById('ma-valor').value   = d.valor_pago;
        document.getElementById('ma-status').value  = d.status;
        document.getElementById('ma-obs').value     = d.observações || '';
        ov.classList.add('open');
    });
});

document.querySelectorAll('.btn-excluir').forEach(function(btn) {
    btn.addEventListener('click', function() {
        if (!confirm('Excluir a matrícula de "' + this.dataset.nome + '"?')) return;
        fetch('/api/matrículas.php?id=' + this.dataset.id, {method:'DELETE'})
            .then(r=>r.json()).then(d=>{if(d.error)alert(d.error);else location.reload();});
    });
});

document.getElementById('form-mat').addEventListener('submit', function(e) {
    e.preventDefault();
    const id = document.getElementById('ma-id').value;
    const body = {
        aluno_id:      document.getElementById('ma-aluno').value,
        plano_id:      document.getElementById('ma-plano').value,
        modalidade_id: document.getElementById('ma-mod').value,
        instrutor_id:  document.getElementById('ma-inst').value,
        data_inicio:   document.getElementById('ma-ini').value,
        data_fim:      document.getElementById('ma-fim').value,
        valor_pago:    document.getElementById('ma-valor').value,
        status:        document.getElementById('ma-status').value,
        observações:   document.getElementById('ma-obs').value,
    };
    const url = id ? '/api/matrículas.php?id='+id : '/api/matrículas.php';
    fetch(url,{method:id?'PUT':'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(body)})
        .then(r=>r.json()).then(d=>{if(d.error)alert(d.error);else location.reload();});
});
</script>
<?php include 'includes/footer.php'; ?>
