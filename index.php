<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/conexao.php';

$titulo_pagina = 'Dashboard';
$pagina_atual = 'dashboard';
$pdo = conectar();

$totais = $pdo->query('SELECT situacao, COUNT(*) AS total FROM emprestimos GROUP BY situacao')->fetchAll();
$total_por_situacao = ['disponivel' => 0, 'emprestado' => 0, 'manutencao' => 0];
foreach ($totais as $t) $total_por_situacao[$t['situacao']] = (int)$t['total'];
$total_geral = array_sum($total_por_situacao);

$recentes = $pdo->query(
    'SELECT e.id, e.nome_produto, e.numero_serie, e.situacao, c.categoria
     FROM emprestimos e
     LEFT JOIN categorias c ON c.id = e.categoria_id
     ORDER BY e.id DESC LIMIT 8'
)->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="ti ti-package"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= $total_geral ?></div>
            <div class="stat-label">Total de itens</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="ti ti-circle-check"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= $total_por_situacao['disponivel'] ?></div>
            <div class="stat-label">Disponíveis</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon amber"><i class="ti ti-arrow-left-right"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= $total_por_situacao['emprestado'] ?></div>
            <div class="stat-label">Emprestados</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="ti ti-tool"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= $total_por_situacao['manutencao'] ?></div>
            <div class="stat-label">Em manutenção</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Registros recentes</h2>
        <a href="emprestimos.php" class="btn btn-ghost btn-sm">
            Ver todos <i class="ti ti-arrow-right"></i>
        </a>
    </div>

    <?php if (empty($recentes)): ?>
        <div class="empty-state">
            <i class="ti ti-inbox"></i>
            <p>Nenhum empréstimo cadastrado ainda.</p>
            <a href="emprestimo_form.php" class="btn btn-primary">
                <i class="ti ti-plus"></i> Cadastrar primeiro item
            </a>
        </div>
    <?php else: ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Produto</th>
                        <th>Nº Série / Patrimônio</th>
                        <th>Categoria</th>
                        <th>Situação</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentes as $item): ?>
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
                            <td>
                                <a href="emprestimo_form.php?id=<?= $item['id'] ?>" class="btn btn-ghost btn-sm btn-icon" title="Editar">
                                    <i class="ti ti-edit"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
