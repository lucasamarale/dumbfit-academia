<?php
$titulo     = 'Modalidades';
$ativo_page = 'modalidades';
require_once 'includes/auth.php';
require_once 'config/db.php';

$pdo = getConn();
$w=[]; $p=[];
$f_nome  = trim($_GET['nome'] ?? '');
$f_ativo = $_GET['ativo'] ?? '';
if ($f_nome)  { $w[]="nome LIKE ?"; $p[]="%$f_nome%"; }
if ($f_ativo !== '') { $w[]="ativo=?"; $p[]=(int)$f_ativo; }
$sql = "SELECT mo.*, (SELECT COUNT(*) FROM matriculas ma WHERE ma.modalidade_id=mo.id AND ma.status='ativa') as alunos_ativos
        FROM modalidades mo" . ($w?" WHERE ".implode(" AND ",$w):"") . " ORDER BY mo.nome";
$stmt = $pdo->prepare($sql); $stmt->execute($p);
$modalidades = $stmt->fetchAll();
include 'includes/header.php';
?>

<div class="topbar">
  <div><div class="page-title">Modalidades</div><div class="page-sub"><?= count($modalidades) ?> modalidade(s)</div></div>
  <div class="topbar-actions"><button class="btn btn-lime" id="btn-nova-mod"><i class="bi-plus-lg"></i> Nova Modalidade</button></div>
</div>

<form class="filter-bar" method="GET">
  <div class="fg"><label>Nome</label><input type="text" name="nome" value="<?= htmlspecialchars($f_nome) ?>" placeholder="Buscar..."></div>
  <div class="fg" style="max-width:160px;"><label>Status</label>
    <select name="ativo">
      <option value="">Todos</option>
      <option value="1" <?= $f_ativo==='1'?'selected':'' ?>>Ativo</option>
      <option value="0" <?= $f_ativo==='0'?'selected':'' ?>>Inativo</option>
    </select>
  </div>
  <button type="submit" class="btn btn-ghost"><i class="bi-search"></i> Filtrar</button>
  <a href="/modalidades.php" class="btn btn-ghost"><i class="bi-x-lg"></i> Limpar</a>
</form>

<div class="table-wrap">
  <table>
    <thead><tr><th>#</th><th>Nome</th><th>Descrição</th><th>Capacidade Máx.</th><th>Alunos Ativos</th><th>Status</th><th>Ações</th></tr></thead>
    <tbody>
      <?php if (empty($modalidades)): ?>
        <tr><td colspan="7"><div class="empty-state"><i class="bi-activity"></i>Nenhuma modalidade encontrada</div></td></tr>
      <?php else: foreach ($modalidades as $m): ?>
        <tr>
          <td style="color:var(--sub);font-size:12px;"><?= $m['id'] ?></td>
          <td style="font-weight:600;"><?= htmlspecialchars($m['nome']) ?></td>
          <td style="color:var(--sub);font-size:13px;"><?= htmlspecialchars($m['descrição']) ?></td>
          <td style="text-align:center;"><?= $m['capacidade_max'] ?></td>
          <td style="text-align:center;">
            <span class="badge badge-lime"><?= $m['alunos_ativos'] ?></span>
          </td>
          <td><span class="badge <?= $m['ativo']?'badge-green':'badge-red' ?>"><?= $m['ativo']?'Ativa':'Inativa' ?></span></td>
          <td class="td-actions">
            <button class="btn btn-ghost btn-xs btn-editar" data-row='<?= json_encode($m) ?>'><i class="bi-pencil"></i></button>
            <button class="btn btn-danger btn-xs btn-excluir" data-id="<?= $m['id'] ?>" data-nome="<?= htmlspecialchars($m['nome']) ?>"><i class="bi-trash"></i></button>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<div class="modal-overlay" id="modal-mod">
  <div class="modal">
    <div class="modal-title" id="modal-mod-título">Nova Modalidade</div>
    <form id="form-mod">
      <input type="hidden" id="m-id">
      <div class="fg"><label>Nome *</label><input type="text" id="m-nome" required placeholder="Nome da modalidade"></div>
      <div class="fg"><label>Descrição</label><textarea id="m-desc" placeholder="Breve descrição da modalidade..."></textarea></div>
      <div class="g g-2">
        <div class="fg"><label>Capacidade Máxima</label><input type="number" id="m-cap" min="1" value="20"></div>
        <div class="fg"><label>Status</label><select id="m-ativo"><option value="1">Ativa</option><option value="0">Inativa</option></select></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" data-close-modal>Cancelar</button>
        <button type="submit" class="btn btn-lime" style="flex:1;">Salvar</button>
      </div>
    </form>
  </div>
</div>

<script>
const ov = document.getElementById('modal-mod');
document.getElementById('btn-nova-mod').addEventListener('click', function() {
    document.getElementById('modal-mod-título').textContent = 'Nova Modalidade';
    document.getElementById('form-mod').reset();
    document.getElementById('m-id').value = '';
    document.getElementById('m-cap').value = 20;
    document.getElementById('m-ativo').value = '1';
    ov.classList.add('open');
});
document.querySelectorAll('.btn-editar').forEach(function(btn) {
    btn.addEventListener('click', function() {
        const d = JSON.parse(this.dataset.row);
        document.getElementById('modal-mod-título').textContent = 'Editar Modalidade';
        document.getElementById('m-id').value    = d.id;
        document.getElementById('m-nome').value  = d.nome;
        document.getElementById('m-desc').value  = d.descrição;
        document.getElementById('m-cap').value   = d.capacidade_max;
        document.getElementById('m-ativo').value = d.ativo;
        ov.classList.add('open');
    });
});
document.querySelectorAll('.btn-excluir').forEach(function(btn) {
    btn.addEventListener('click', function() {
        if (!confirm('Excluir a modalidade "' + this.dataset.nome + '"?')) return;
        fetch('/api/modalidades.php?id=' + this.dataset.id, {method:'DELETE'})
            .then(r=>r.json()).then(d=>{if(d.error)alert(d.error);else location.reload();});
    });
});
document.getElementById('form-mod').addEventListener('submit', function(e) {
    e.preventDefault();
    const id = document.getElementById('m-id').value;
    const body = {
        nome: document.getElementById('m-nome').value,
        descrição: document.getElementById('m-desc').value,
        capacidade_max: document.getElementById('m-cap').value,
        ativo: document.getElementById('m-ativo').value,
    };
    const url = id ? '/api/modalidades.php?id='+id : '/api/modalidades.php';
    fetch(url,{method:id?'PUT':'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(body)})
        .then(r=>r.json()).then(d=>{if(d.error)alert(d.error);else location.reload();});
});
</script>
<?php include 'includes/footer.php'; ?>
