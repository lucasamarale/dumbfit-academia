<?php
$titulo     = 'Instrutores';
$ativo_page = 'instrutores';
require_once 'includes/auth.php';
require_once 'config/db.php';

$pdo = getConn();
$w=[]; $p=[];
$f_nome = trim($_GET['nome'] ?? '');
$f_esp  = trim($_GET['especialidade'] ?? '');
$f_ativo = $_GET['ativo'] ?? '';
if ($f_nome) { $w[]="nome LIKE ?"; $p[]="%$f_nome%"; }
if ($f_esp)  { $w[]="especialidade LIKE ?"; $p[]="%$f_esp%"; }
if ($f_ativo !== '') { $w[]="ativo=?"; $p[]=(int)$f_ativo; }
$sql = "SELECT * FROM instrutores" . ($w?" WHERE ".implode(" AND ",$w):"") . " ORDER BY nome";
$stmt = $pdo->prepare($sql); $stmt->execute($p);
$instrutores = $stmt->fetchAll();
include 'includes/header.php';
?>

<div class="topbar">
  <div><div class="page-title">Instrutores</div><div class="page-sub"><?= count($instrutores) ?> registro(s)</div></div>
  <div class="topbar-actions">
    <button class="btn btn-lime" id="btn-novo-inst"><i class="bi-plus-lg"></i> Novo Instrutor</button>
  </div>
</div>

<form class="filter-bar" method="GET">
  <div class="fg"><label>Nome</label><input type="text" name="nome" value="<?= htmlspecialchars($f_nome) ?>" placeholder="Nome..."></div>
  <div class="fg"><label>Especialidade</label><input type="text" name="especialidade" value="<?= htmlspecialchars($f_esp) ?>" placeholder="Especialidade..."></div>
  <div class="fg" style="max-width:160px;"><label>Status</label>
    <select name="ativo">
      <option value="">Todos</option>
      <option value="1" <?= $f_ativo==='1'?'selected':'' ?>>Ativo</option>
      <option value="0" <?= $f_ativo==='0'?'selected':'' ?>>Inativo</option>
    </select>
  </div>
  <button type="submit" class="btn btn-ghost"><i class="bi-search"></i> Filtrar</button>
  <a href="/instrutores.php" class="btn btn-ghost"><i class="bi-x-lg"></i> Limpar</a>
</form>

<div class="table-wrap">
  <table>
    <thead><tr><th>#</th><th>Nome</th><th>CPF</th><th>Especialidade</th><th>Email</th><th>Telefone</th><th>Contratação</th><th>Status</th><th>Ações</th></tr></thead>
    <tbody>
      <?php if (empty($instrutores)): ?>
        <tr><td colspan="9"><div class="empty-state"><i class="bi-person-badge"></i>Nenhum instrutor encontrado</div></td></tr>
      <?php else: foreach ($instrutores as $i): ?>
        <tr>
          <td style="color:var(--sub);font-size:12px;"><?= $i['id'] ?></td>
          <td style="font-weight:600;"><?= htmlspecialchars($i['nome']) ?></td>
          <td style="font-family:monospace;font-size:13px;"><?= htmlspecialchars($i['cpf']) ?></td>
          <td><span class="badge badge-blue"><?= htmlspecialchars($i['especialidade']) ?></span></td>
          <td><?= htmlspecialchars($i['email']) ?></td>
          <td><?= htmlspecialchars($i['telefone']) ?></td>
          <td><?= $i['data_contratação'] ? date('d/m/Y',strtotime($i['data_contratação'])) : '-' ?></td>
          <td><span class="badge <?= $i['ativo']?'badge-green':'badge-red' ?>"><?= $i['ativo']?'Ativo':'Inativo' ?></span></td>
          <td class="td-actions">
            <button class="btn btn-ghost btn-xs btn-editar" data-row='<?= json_encode($i) ?>'><i class="bi-pencil"></i></button>
            <button class="btn btn-danger btn-xs btn-excluir" data-id="<?= $i['id'] ?>" data-nome="<?= htmlspecialchars($i['nome']) ?>"><i class="bi-trash"></i></button>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<div class="modal-overlay" id="modal-inst">
  <div class="modal">
    <div class="modal-title" id="modal-inst-título">Novo Instrutor</div>
    <form id="form-inst">
      <input type="hidden" id="i-id">
      <div class="g g-2">
        <div class="fg" style="grid-column:1/-1;"><label>Nome completo *</label><input type="text" id="i-nome" required placeholder="Nome do instrutor"></div>
        <div class="fg"><label>CPF *</label><input type="text" id="i-cpf" required placeholder="000.000.000-00"></div>
        <div class="fg"><label>Data de Contratação</label><input type="date" id="i-dtc"></div>
        <div class="fg" style="grid-column:1/-1;"><label>Especialidade</label><input type="text" id="i-esp" placeholder="Ex: Musculação, Yoga..."></div>
        <div class="fg"><label>Email</label><input type="email" id="i-email" placeholder="email@dumbfit.com"></div>
        <div class="fg"><label>Telefone</label><input type="tel" id="i-tel" placeholder="(11) 99999-9999"></div>
        <div class="fg"><label>Status</label><select id="i-ativo"><option value="1">Ativo</option><option value="0">Inativo</option></select></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" data-close-modal>Cancelar</button>
        <button type="submit" class="btn btn-lime" style="flex:1;">Salvar</button>
      </div>
    </form>
  </div>
</div>

<script>
const ov = document.getElementById('modal-inst');
document.getElementById('btn-novo-inst').addEventListener('click', function() {
    document.getElementById('modal-inst-título').textContent = 'Novo Instrutor';
    document.getElementById('form-inst').reset();
    document.getElementById('i-id').value = '';
    document.getElementById('i-ativo').value = '1';
    ov.classList.add('open');
});
document.querySelectorAll('.btn-editar').forEach(function(btn) {
    btn.addEventListener('click', function() {
        const d = JSON.parse(this.dataset.row);
        document.getElementById('modal-inst-título').textContent = 'Editar Instrutor';
        document.getElementById('i-id').value    = d.id;
        document.getElementById('i-nome').value  = d.nome;
        document.getElementById('i-cpf').value   = d.cpf;
        document.getElementById('i-esp').value   = d.especialidade;
        document.getElementById('i-email').value = d.email;
        document.getElementById('i-tel').value   = d.telefone;
        document.getElementById('i-dtc').value   = d.data_contratação;
        document.getElementById('i-ativo').value = d.ativo;
        ov.classList.add('open');
    });
});
document.querySelectorAll('.btn-excluir').forEach(function(btn) {
    btn.addEventListener('click', function() {
        if (!confirm('Excluir o instrutor "' + this.dataset.nome + '"?')) return;
        fetch('/api/instrutores.php?id=' + this.dataset.id, {method:'DELETE'})
            .then(r=>r.json()).then(d=>{if(d.error)alert(d.error);else location.reload();});
    });
});
document.getElementById('form-inst').addEventListener('submit', function(e) {
    e.preventDefault();
    const id = document.getElementById('i-id').value;
    const body = {
        nome: document.getElementById('i-nome').value,
        cpf:  document.getElementById('i-cpf').value,
        especialidade: document.getElementById('i-esp').value,
        email: document.getElementById('i-email').value,
        telefone: document.getElementById('i-tel').value,
        data_contratação: document.getElementById('i-dtc').value,
        ativo: document.getElementById('i-ativo').value,
    };
    const url = id ? '/api/instrutores.php?id='+id : '/api/instrutores.php';
    fetch(url, {method:id?'PUT':'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(body)})
        .then(r=>r.json()).then(d=>{if(d.error)alert(d.error);else location.reload();});
});
</script>
<?php include 'includes/footer.php'; ?>
