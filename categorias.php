<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/conexao.php';

$titulo_pagina = 'Categorias';
$pagina_atual  = 'categorias';
$pdo = conectar();

if (isset($_GET['excluir']) && ctype_digit($_GET['excluir'])) {
    $id_del = (int)$_GET['excluir'];
    $st = $pdo->prepare('SELECT COUNT(*) FROM emprestimos WHERE categoria_id = ?');
    $st->execute([$id_del]);
    if ((int)$st->fetchColumn() > 0) {
        $msg_erro = 'Esta categoria possui empréstimos vinculados e não pode ser excluída.';
    } else {
        $pdo->prepare('DELETE FROM categorias WHERE id = ?')->execute([$id_del]);
        header('Location: categorias.php?msg=excluida');
        exit;
    }
}

$id_edit = isset($_GET['editar']) && ctype_digit($_GET['editar']) ? (int)$_GET['editar'] : 0;
$erros = [];
$nome_cat = '';

if ($id_edit > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $st = $pdo->prepare('SELECT categoria FROM categorias WHERE id = ?');
    $st->execute([$id_edit]);
    $row = $st->fetch();
    if ($row) $nome_cat = $row['categoria'];
    else $id_edit = 0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_edit  = isset($_POST['id_edit']) && ctype_digit($_POST['id_edit']) ? (int)$_POST['id_edit'] : 0;
    $nome_cat = trim($_POST['categoria'] ?? '');

    if ($nome_cat === '') $erros[] = 'O nome da categoria é obrigatório.';
    elseif (strlen($nome_cat) > 80) $erros[] = 'O nome deve ter no máximo 80 caracteres.';
    else {
        $st = $pdo->prepare('SELECT COUNT(*) FROM categorias WHERE LOWER(categoria) = LOWER(?) AND id != ?');
        $st->execute([$nome_cat, $id_edit]);
        if ((int)$st->fetchColumn() > 0) $erros[] = 'Já existe uma categoria com este nome.';
    }

    if (empty($erros)) {
        if ($id_edit > 0) {
            $pdo->prepare('UPDATE categorias SET categoria = ? WHERE id = ?')->execute([$nome_cat, $id_edit]);
        } else {
            $pdo->prepare('INSERT INTO categorias (categoria) VALUES (?)')->execute([$nome_cat]);
        }
        header('Location: categorias.php?msg=salva');
        exit;
    }
}

$msg  = $_GET['msg'] ?? '';
$lista = $pdo->query(
    'SELECT c.id, c.categoria,
     (SELECT COUNT(*) FROM emprestimos e WHERE e.categoria_id = c.id) AS total
     FROM categorias c ORDER BY c.categoria'
)->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="breadcrumb">
    <a href="index.php">Dashboard</a>
    <span class="sep"><i class="ti ti-chevron-right" style="font-size:12px"></i></span>
    <span class="current">Categorias</span>
</div>

<?php if ($msg === 'salva'): ?>
    <div class="alert alert-success"><i class="ti ti-check"></i> Categoria salva com sucesso.</div>
<?php elseif ($msg === 'excluida'): ?>
    <div class="alert alert-warning"><i class="ti ti-trash"></i> Categoria excluída.</div>
<?php endif; ?>
<?php if (isset($msg_erro)): ?>
    <div class="alert alert-danger"><i class="ti ti-alert-circle"></i> <?= htmlspecialchars($msg_erro) ?></div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 360px;gap:1.25rem;align-items:start">

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Categorias cadastradas</h2>
            <span style="font-size:13px;color:var(--text-muted)"><?= count($lista) ?> categorias</span>
        </div>

        <?php if (empty($lista)): ?>
            <div class="empty-state">
                <i class="ti ti-tag"></i>
                <p>Nenhuma categoria cadastrada ainda.</p>
            </div>
        <?php else: ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nome</th>
                            <th style="text-align:center">Itens</th>
                            <th style="width:100px;text-align:right">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lista as $cat): ?>
                            <tr>
                                <td class="td-muted"><?= $cat['id'] ?></td>
                                <td><span class="badge-category"><?= htmlspecialchars($cat['categoria']) ?></span></td>
                                <td style="text-align:center"><span style="font-weight:600"><?= $cat['total'] ?></span></td>
                                <td style="text-align:right">
                                    <div style="display:flex;gap:4px;justify-content:flex-end">
                                        <a href="categorias.php?editar=<?= $cat['id'] ?>"
                                            class="btn btn-ghost btn-sm btn-icon" title="Editar">
                                            <i class="ti ti-edit"></i>
                                        </a>
                                        <?php if ((int)$cat['total'] === 0): ?>
                                            <button class="btn btn-danger btn-sm btn-icon" title="Excluir"
                                                onclick="confirmarExclusao('categorias.php?excluir=<?= $cat['id'] ?>',
                                                    'Excluir a categoria &quot;<?= htmlspecialchars(addslashes($cat['categoria'])) ?>&quot;?')">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-ghost btn-sm btn-icon" disabled
                                                title="Possui itens vinculados" style="opacity:.4;cursor:not-allowed">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">
                <i class="ti ti-<?= $id_edit > 0 ? 'edit' : 'plus-circle' ?>" style="margin-right:6px"></i>
                <?= $id_edit > 0 ? "Editar categoria #$id_edit" : 'Nova categoria' ?>
            </h2>
        </div>
        <div class="card-body">

            <?php if (!empty($erros)): ?>
                <div class="alert alert-danger">
                    <div>
                        <i class="ti ti-alert-triangle"></i>
                        <?php foreach ($erros as $e): echo htmlspecialchars($e); endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" action="categorias.php" novalidate>
                <input type="hidden" name="id_edit" value="<?= $id_edit ?>">
                <div class="form-group">
                    <label for="categoria">Nome da categoria <span style="color:var(--red)">*</span></label>
                    <input type="text" id="categoria" name="categoria" maxlength="80"
                        placeholder="Ex: Notebook, Data show, Câmera…"
                        value="<?= htmlspecialchars($nome_cat) ?>" required autofocus>
                    <p class="form-hint">Exemplos: Notebook, Data show, Roteador, Câmera.</p>
                </div>
                <div style="display:flex;gap:8px;margin-top:.5rem">
                    <?php if ($id_edit > 0): ?>
                        <a href="categorias.php" class="btn btn-ghost" style="flex:1;justify-content:center">
                            <i class="ti ti-x"></i> Cancelar
                        </a>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center">
                        <i class="ti ti-device-floppy"></i>
                        <?= $id_edit > 0 ? 'Salvar' : 'Criar categoria' ?>
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
