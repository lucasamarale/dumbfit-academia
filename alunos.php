<?php
$titulo     = 'Alunos';
$ativo_page = 'alunos';
require_once 'includes/auth.php';
require_once 'config/db.php';

$pdo = getConn();
$w=[]; $p=[];
$f_nome  = trim($_GET['nome']  ?? '');
$f_ativo = $_GET['ativo'] ?? '';
if ($f_nome)  { $w[] = "nome LIKE ?"; $p[] = "%$f_nome%"; }
if ($f_ativo !== '') { $w[] = "ativo=?"; $p[] = (int)$f_ativo; }
$sql = "SELECT * FROM alunos" . ($w?" WHERE ".implode(" AND ",$w):"") . " ORDER BY nome";
$stmt = $pdo->prepare($sql); $stmt->execute($p);
$alunos = $stmt->fetchAll();
include 'includes/header.php';
?>

<div class="topbar">
  <div>
    <div class="page-title">Alunos</div>
    <div class="page-sub"><?= count($alunos) ?> registro(s) encontrado(s)</div>
  </div>
  <div class="topbar-actions">
    <a href="/relatórios/pdf_alunos.php<?= $f_nome || $f_ativo !== '' ? '?'.http_build_query($_GET) : '' ?>" target="_blank" class="btn btn-ghost btn-sm">
      <i class="bi-file-earmark-pdf"></i> Exportar PDF
    </a>
    <button class="btn btn-lime" id="btn-novo-aluno"><i class="bi-plus-lg"></i> Novo Aluno</button>
  </div>
</div>

<form class="filter-bar" method="GET">
  <div class="fg"><label>Nome</label><input type="text" name="nome" value="<?= htmlspecialchars($f_nome) ?>" placeholder="Buscar por nome..."></div>
  <div class="fg" style="max-width:160px;"><label>Status</label>
    <select name="ativo">
      <option value="">Todos</option>
      <option value="1" <?= $f_ativo==='1'?'selected':'' ?>>Ativo</option>
      <option value="0" <?= $f_ativo==='0'?'selected':'' ?>>Inativo</option>
    </select>
  </div>
  <button type="submit" class="btn btn-ghost"><i class="bi-search"></i> Filtrar</button>
  <a href="/alunos.php" class="btn btn-ghost"><i class="bi-x-lg"></i> Limpar</a>
</form>

<div class="table-wrap">
  <table>
    <thead><tr><th>#</th><th>Nome</th><th>CPF</th><th>Email</th><th>Telefone</th><th>Nascimento</th><th>Cadastro</th><th>Status</th><th>Ações</th></tr></thead>
    <tbody>
      <?php if (empty($alunos)): ?>
        <tr><td colspan="9"><div class="empty-state"><i class="bi-people"></i>Nenhum aluno encontrado</div></td></tr>
      <?php else: foreach ($alunos as $a): ?>
        <tr>
          <td style="color:var(--sub);font-size:12px;"><?= $a['id'] ?></td>
          <td style="font-weight:600;"><?= htmlspecialchars($a['nome']) ?></td>
          <td style="font-family:monospace;font-size:13px;"><?= htmlspecialchars($a['cpf']) ?></td>
          <td><?= htmlspecialchars($a['email']) ?></td>
          <td><?= htmlspecialchars($a['telefone']) ?></td>
          <td><?= $a['data_nascimento'] ? date('d/m/Y',strtotime($a['data_nascimento'])) : '-' ?></td>
          <td style="color:var(--sub);font-size:12px;"><?= date('d/m/Y',strtotime($a['criado_em'])) ?></td>
          <td><span class="badge <?= $a['ativo']?'badge-green':'badge-red' ?>"><?= $a['ativo']?'Ativo':'Inativo' ?></span></td>
          <td class="td-actions">
            <button class="btn btn-ghost btn-xs btn-editar" data-row='<?= json_encode($a) ?>'><i class="bi-pencil"></i></button>
            <button class="btn btn-danger btn-xs btn-excluir" data-id="<?= $a['id'] ?>" data-nome="<?= htmlspecialchars($a['nome']) ?>"><i class="bi-trash"></i></button>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<!-- Modal -->
<div class="modal-overlay" id="modal-aluno">
  <div class="modal">
    <div class="modal-title" id="modal-aluno-título">Novo Aluno</div>
    <form id="form-aluno">
      <input type="hidden" id="a-id">
      <div class="g g-2">
        <div class="fg" style="grid-column:1/-1;"><label>Nome completo *</label><input type="text" id="a-nome" required placeholder="Nome completo do aluno"></div>
        <div class="fg"><label>CPF *</label><input type="text" id="a-cpf" required placeholder="000.000.000-00"></div>
        <div class="fg"><label>Data de Nascimento</label><input type="date" id="a-nasc"></div>
        <div class="fg"><label>Email</label><input type="email" id="a-email" placeholder="email@exemplo.com"></div>
        <div class="fg"><label>Telefone</label><input type="tel" id="a-tel" placeholder="(11) 99999-9999"></div>
        <div class="fg"><label>Status</label><select id="a-ativo"><option value="1">Ativo</option><option value="0">Inativo</option></select></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" data-close-modal>Cancelar</button>
        <button type="submit" class="btn btn-lime" style="flex:1;">Salvar</button>
      </div>
    </form>
  </div>
</div>

<script>
const overlay = document.getElementById('modal-aluno');

document.getElementById('btn-novo-aluno').addEventListener('click', function() {
    document.getElementById('modal-aluno-título').textContent = 'Novo Aluno';
    document.getElementById('form-aluno').reset();
    document.getElementById('a-id').value = '';
    document.getElementById('a-ativo').value = '1';
    overlay.classList.add('open');
});

document.querySelectorAll('.btn-editar').forEach(function(btn) {
    btn.addEventListener('click', function() {
        const d = JSON.parse(this.dataset.row);
        document.getElementById('modal-aluno-título').textContent = 'Editar Aluno';
        document.getElementById('a-id').value    = d.id;
        document.getElementById('a-nome').value  = d.nome;
        document.getElementById('a-cpf').value   = d.cpf;
        document.getElementById('a-email').value = d.email;
        document.getElementById('a-tel').value   = d.telefone;
        document.getElementById('a-nasc').value  = d.data_nascimento;
        document.getElementById('a-ativo').value = d.ativo;
        overlay.classList.add('open');
    });
});

document.querySelectorAll('.btn-excluir').forEach(function(btn) {
    btn.addEventListener('click', function() {
        if (!confirm('Excluir o aluno "' + this.dataset.nome + '"?')) return;
        fetch('/api/alunos.php?id=' + this.dataset.id, { method: 'DELETE' })
            .then(r => r.json())
            .then(d => { if (d.error) alert(d.error); else location.reload(); });
    });
});

document.getElementById('form-aluno').addEventListener('submit', function(e) {
    e.preventDefault();
    const id = document.getElementById('a-id').value;
    const body = {
        nome: document.getElementById('a-nome').value,
        cpf:  document.getElementById('a-cpf').value,
        email: document.getElementById('a-email').value,
        telefone: document.getElementById('a-tel').value,
        data_nascimento: document.getElementById('a-nasc').value,
        ativo: document.getElementById('a-ativo').value,
    };
    const url = id ? '/api/alunos.php?id=' + id : '/api/alunos.php';
    fetch(url, { method: id ? 'PUT' : 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify(body) })
        .then(r => r.json())
        .then(d => { if (d.error) alert(d.error); else location.reload(); });
});
</script>
<?php include 'includes/footer.php'; ?>
