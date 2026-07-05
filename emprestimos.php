<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/conexao.php';

$titulo_pagina = 'Empréstimos';
$pagina_atual = 'emprestimos';
$pdo = conectar();

if (isset($_GET['excluir']) && ctype_digit($_GET['excluir'])) {
    $pdo->prepare('DELETE FROM emprestimos WHERE id = ?')->execute([(int)$_GET['excluir']]);
    header('Location: emprestimos.php?msg=excluido');
    exit;
}

$msg = $_GET['msg'] ?? '';
$busca = trim($_GET['busca'] ?? '');
$situacao = $_GET['situacao'] ?? '';
$cat_id = isset($_GET['cat_id']) && ctype_digit($_GET['cat_id']) ? (int)$_GET['cat_id'] : 0;

$por_pagina = 10;
$pagina = max(1, (int)($_GET['p'] ?? 1));
$offset = ($pagina - 1) * $por_pagina;

$where = [];
$params = [];

if ($busca !== '') {
    $where[] = '(e.nome_produto LIKE ? OR e.numero_serie LIKE ? OR e.descricao LIKE ?)';
    $like  = "%$busca%";
    $params = array_merge($params, [$like, $like, $like]);
}
if (in_array($situacao, ['disponivel', 'emprestado', 'manutencao'], true)) {
    $where[] = 'e.situacao = ?';
    $params[] = $situacao;
}
if ($cat_id > 0) {
    $where[] = 'e.categoria_id = ?';
    $params[] = $cat_id;
}

$sql_where = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$cnt = $pdo->prepare("SELECT COUNT(*) FROM emprestimos e LEFT JOIN categorias c ON c.id = e.categoria_id $sql_where");
$cnt->execute($params);
$total_rows = (int)$cnt->fetchColumn();
$total_pags = (int)ceil($total_rows / $por_pagina);

$stmt = $pdo->prepare(
    "SELECT e.id, e.nome_produto, e.numero_serie, e.situacao, c.categoria
     FROM emprestimos e
     LEFT JOIN categorias c ON c.id = e.categoria_id
     $sql_where
     ORDER BY e.id DESC
     LIMIT $por_pagina OFFSET $offset"
);
$stmt->execute($params);
$itens = $stmt->fetchAll();

$categorias = $pdo->query('SELECT id, categoria FROM categorias ORDER BY categoria')->fetchAll();

function qs(array $extra = []): string {
    $p = array_merge($_GET, $extra);
    unset($p['p']);
    return http_build_query($p);
}

require_once __DIR__ . '/includes/header.php';
?>

<?php if ($msg === 'salvo'): ?>
    <div class="alert alert-success"><i class="ti ti-check"></i> Registro salvo com sucesso.</div>
<?php elseif ($msg === 'excluido'): ?>
    <div class="alert alert-warning"><i class="ti ti-trash"></i> Registro excluído.</div>
<?php endif; ?>

<div class="card" style="margin-bottom:1.25rem">
    <div class="card-body" style="padding:1rem 1.5rem">
        <form method="GET" action="emprestimos.php" style="display:flex;flex-wrap:wrap;gap:.75rem;align-items:flex-end">
            <div style="flex:1;min-width:200px">
                <label style="margin-bottom:4px">Buscar</label>
                <div class="search-bar" style="max-width:100%;background:var(--surface)">
                    <i class="ti ti-search"></i>
                    <input type="text" name="busca" placeholder="Nome, nº série ou descrição…" value="<?= htmlspecialchars($busca) ?>">
                </div>
            </div>
            <div>
                <label style="margin-bottom:4px">Situação</label>
                <select name="situacao" style="width:160px">
                    <option value="">Todas</option>
                    <option value="disponivel" <?= $situacao === 'disponivel' ? 'selected' : '' ?>>Disponível</option>
                    <option value="emprestado"  <?= $situacao === 'emprestado'  ? 'selected' : '' ?>>Emprestado</option>
                    <option value="manutencao"  <?= $situacao === 'manutencao'  ? 'selected' : '' ?>>Em manutenção</option>
                </select>
            </div>
            <div>
                <label style="margin-bottom:4px">Categoria</label>
                <select name="cat_id" style="width:160px">
                    <option value="0">Todas</option>
                    <?php foreach ($categorias as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $cat_id === $c['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['categoria']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="display:flex;gap:6px">
                <button type="submit" class="btn btn-primary"><i class="ti ti-filter"></i> Filtrar</button>
                <a href="emprestimos.php" class="btn btn-ghost">Limpar</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Todos os empréstimos</h2>
            <p style="font-size:13px;color:var(--text-muted);margin-top:2px">
                <?= $total_rows ?> registro<?= $total_rows !== 1 ? 's' : '' ?> encontrado<?= $total_rows !== 1 ? 's' : '' ?>
            </p>
        </div>
        <a href="emprestimo_form.php" class="btn btn-accent btn-sm">
            <i class="ti ti-plus"></i> Novo
        </a>
    </div>

    <?php if (empty($itens)): ?>
        <div class="empty-state">
            <i class="ti ti-inbox"></i>
            <p>Nenhum empréstimo encontrado.</p>
            <a href="emprestimo_form.php" class="btn btn-primary"><i class="ti ti-plus"></i> Cadastrar item</a>
        </div>
    <?php else: ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width:50px">#</th>
                        <th>Produto</th>
                        <th>Nº Série / Patrimônio</th>
                        <th>Categoria</th>
                        <th>Situação</th>
                        <th style="width:100px;text-align:right">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($itens as $item): ?>
                        <tr>
                            <td class="td-muted"><?= $item['id'] ?></td>
                            <td><strong><?= htmlspecialchars($item['nome_produto']) ?></strong></td>
                            <td class="td-muted"><?= htmlspecialchars($item['numero_serie']) ?></td>
                            <td>
                                <?php if ($item['categoria']): ?>
                                    <span class="badge-category"><?= htmlspecialchars($item['categoria']) ?></span>
                                <?php else: ?>
                                    <span class="td-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td><?php include __DIR__ . '/includes/badge_situacao.php'; ?></td>
                            <td style="text-align:right">
                                <div style="display:flex;gap:4px;justify-content:flex-end">
                                    <a href="emprestimo_form.php?id=<?= $item['id'] ?>"
                                        class="btn btn-ghost btn-sm btn-icon" title="Editar">
                                        <i class="ti ti-edit"></i>
                                    </a>
                                    <button class="btn btn-danger btn-sm btn-icon" title="Excluir"
                                        onclick="confirmarExclusao('emprestimos.php?excluir=<?= $item['id'] ?>',
                                            'Excluir &quot;<?= htmlspecialchars(addslashes($item['nome_produto'])) ?>&quot;?')">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($total_pags > 1): ?>
            <div class="pagination">
                <a href="?<?= qs(['p' => $pagina - 1]) ?>" class="page-link <?= $pagina <= 1 ? 'disabled' : '' ?>">
                    <i class="ti ti-chevron-left"></i>
                </a>
                <?php for ($i = 1; $i <= $total_pags; $i++): ?>
                    <a href="?<?= qs(['p' => $i]) ?>" class="page-link <?= $i === $pagina ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>
                <a href="?<?= qs(['p' => $pagina + 1]) ?>" class="page-link <?= $pagina >= $total_pags ? 'disabled' : '' ?>">
                    <i class="ti ti-chevron-right"></i>
                </a>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
