<?php
$titulo     = 'Planos';
$ativo_page = 'planos';
require_once 'includes/auth.php';
require_once 'config/db.php';

$pdo = getConn();
$w=[]; $p=[];
$f_nome  = trim($_GET['nome'] ?? '');
$f_ativo = $_GET['ativo'] ?? '';
if ($f_nome)  { $w[]="nome LIKE ?"; $p[]="%$f_nome%"; }
if ($f_ativo !== '') { $w[]="ativo=?"; $p[]=(int)$f_ativo; }
$sql = "SELECT pl.*, (SELECT COUNT(*) FROM matriculas ma WHERE ma.plano_id=pl.id AND ma.status='ativa') as total_matrículas
        FROM planos pl" . ($w?" WHERE ".implode(" AND ",$w):"") . " ORDER BY pl.valor";
$stmt = $pdo->prepare($sql); $stmt->execute($p);
$planos = $stmt->fetchAll();
include 'includes/header.php';
?>

<div class="topbar">
  <div><div class="page-title">Planos</div><div class="page-sub"><?= count($planos) ?> plano(s)</div></div>
  <div class="topbar-actions"><button class="btn btn-lime" id="btn-novo-pl"><i class="bi-plus-lg"></i> Novo Plano</button></div>
</div>

<form class="filter-bar" method="GET">
  <div class="fg"><label>Nome</label><input type="text" name="nome" value="<?= htmlspecialchars($f_nome) ?>" placeholder="Buscar plano..."></div>
  <div class="fg" style="max-width:160px;"><label>Status</label>
    <select name="ativo"><option value="">Todos</option><option value="1" <?= $f_ativo==='1'?'selected':'' ?>>Ativo</option><option value="0" <?= $f_ativo==='0'?'selected':'' ?>>Inativo</option></select>
  </div>
  <button type="submit" class="btn btn-ghost"><i class="bi-search"></i> Filtrar</button>
  <a href="/planos.php" class="btn btn-ghost"><i class="bi-x-lg"></i> Limpar</a>
</form>

<div class="table-wrap">
  <table>
    <thead><tr><th>#</th><th>Plano</th><th>Descrição</th><th>Valor</th><th>Duração</th><th>Matrículas Ativas</th><th>Status</th><th>Ações</th></tr></thead>
    <tbody>
      <?php if (empty($planos)): ?>
        <tr><td colspan="8"><div class="empty-state"><i class="bi-card-list"></i>Nenhum plano encontrado</div></td></tr>
      <?php else: foreach ($planos as $pl): ?>
        <tr>
          <td style="color:var(--sub);font-size:12px;"><?= $pl['id'] ?></td>
          <td style="font-weight:700;"><?= htmlspecialchars($pl['nome']) ?></td>
          <td style="color:var(--sub);font-size:13px;"><?= htmlspecialchars($pl['descrição']) ?></td>
          <td style="font-weight:700;color:var(--lime);">R$ <?= number_format($pl['valor'],2,',','.') ?></td>
          <td><?= $pl['duração_dias'] ?> dias</td>
          <td style="text-align:center;"><span class="badge badge-lime"><?= $pl['total_matrículas'] ?></span></td>
          <td><span class="badge <?= $pl['ativo']?'badge-green':'badge-red' ?>"><?= $pl['ativo']?'Ativo':'Inativo' ?></span></td>
          <td class="td-actions">
            <button class="btn btn-ghost btn-xs btn-editar" data-row='<?= json_encode($pl) ?>'><i class="bi-pencil"></i></button>
            <button class="btn btn-danger btn-xs btn-excluir" data-id="<?= $pl['id'] ?>" data-nome="<?= htmlspecialchars($pl['nome']) ?>"><i class="bi-trash"></i></button>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<div class="modal-overlay" id="modal-pl">
  <div class="modal">
    <div class="modal-title" id="modal-pl-título">Novo Plano</div>
    <form id="form-pl">
      <input type="hidden" id="pl-id">
      <div class="fg"><label>Nome do Plano *</label><input type="text" id="pl-nome" required placeholder="Ex: Mensal, Trimestral..."></div>
      <div class="fg"><label>Descrição</label><textarea id="pl-desc" placeholder="Descrição do plano..."></textarea></div>
      <div class="g g-2">
        <div class="fg"><label>Valor (R$) *</label><input type="number" id="pl-valor" required min="0" step="0.01" placeholder="0.00"></div>
        <div class="fg"><label>Duração (dias) *</label><input type="number" id="pl-dias" required min="1" placeholder="30"></div>
        <div class="fg"><label>Status</label><select id="pl-ativo"><option value="1">Ativo</option><option value="0">Inativo</option></select></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" data-close-modal>Cancelar</button>
        <button type="submit" class="btn btn-lime" style="flex:1;">Salvar</button>
      </div>
    </form>
  </div>
</div>

<script>
const ov = document.getElementById('modal-pl');
document.getElementById('btn-novo-pl').addEventListener('click', function() {
    document.getElementById('modal-pl-título').textContent = 'Novo Plano';
    document.getElementById('form-pl').reset();
    document.getElementById('pl-id').value = '';
    document.getElementById('pl-ativo').value = '1';
    ov.classList.add('open');
});
document.querySelectorAll('.btn-editar').forEach(function(btn) {
    btn.addEventListener('click', function() {
        const d = JSON.parse(this.dataset.row);
        document.getElementById('modal-pl-título').textContent = 'Editar Plano';
        document.getElementById('pl-id').value    = d.id;
        document.getElementById('pl-nome').value  = d.nome;
        document.getElementById('pl-desc').value  = d.descrição;
        document.getElementById('pl-valor').value = d.valor;
        document.getElementById('pl-dias').value  = d.duração_dias;
        document.getElementById('pl-ativo').value = d.ativo;
        ov.classList.add('open');
    });
});
document.querySelectorAll('.btn-excluir').forEach(function(btn) {
    btn.addEventListener('click', function() {
        if (!confirm('Excluir o plano "' + this.dataset.nome + '"?')) return;
        fetch('/api/planos.php?id=' + this.dataset.id, {method:'DELETE'})
            .then(r=>r.json()).then(d=>{if(d.error)alert(d.error);else location.reload();});
    });
});
document.getElementById('form-pl').addEventListener('submit', function(e) {
    e.preventDefault();
    const id = document.getElementById('pl-id').value;
    const body = {
        nome: document.getElementById('pl-nome').value,
        descrição: document.getElementById('pl-desc').value,
        valor: document.getElementById('pl-valor').value,
        duração_dias: document.getElementById('pl-dias').value,
        ativo: document.getElementById('pl-ativo').value,
    };
    const url = id ? '/api/planos.php?id='+id : '/api/planos.php';
    fetch(url,{method:id?'PUT':'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(body)})
        .then(r=>r.json()).then(d=>{if(d.error)alert(d.error);else location.reload();});
});
</script>
<?php include 'includes/footer.php'; ?>
