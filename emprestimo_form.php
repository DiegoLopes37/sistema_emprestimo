<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/conexao.php';

$pdo = conectar();
$id  = isset($_GET['id']) && ctype_digit($_GET['id']) ? (int)$_GET['id'] : 0;

$item = null;
if ($id > 0) {
    $st = $pdo->prepare('SELECT * FROM emprestimos WHERE id = ?');
    $st->execute([$id]);
    $item = $st->fetch();
    if (!$item) { header('Location: emprestimos.php'); exit; }
}

$titulo_pagina = $id > 0 ? 'Editar Empréstimo' : 'Novo Empréstimo';
$pagina_atual  = $id > 0 ? 'emprestimos' : 'emprestimo_novo';
$categorias = $pdo->query('SELECT id, categoria FROM categorias ORDER BY categoria')->fetchAll();

$erros = [];
$dados = $item ?? ['nome_produto' => '', 'descricao' => '', 'categoria_id' => '', 'numero_serie' => '', 'situacao' => 'disponivel'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados['nome_produto'] = trim($_POST['nome_produto'] ?? '');
    $dados['descricao'] = trim($_POST['descricao'] ?? '');
    $dados['categoria_id'] = $_POST['categoria_id'] ?? '';
    $dados['numero_serie'] = trim($_POST['numero_serie'] ?? '');
    $dados['situacao'] = $_POST['situacao'] ?? '';

    if ($dados['nome_produto'] === '') $erros[] = 'O nome do produto é obrigatório.';
    if (strlen($dados['nome_produto']) > 120) $erros[] = 'O nome deve ter no máximo 120 caracteres.';
    if ($dados['descricao'] === '') $erros[] = 'A descrição é obrigatória.';
    if (!ctype_digit((string)$dados['categoria_id']) || (int)$dados['categoria_id'] < 1)
                                         $erros[] = 'Selecione uma categoria válida.';
    if ($dados['numero_serie'] === '') $erros[] = 'O número de série / patrimônio é obrigatório.';
    if (!in_array($dados['situacao'], ['disponivel', 'emprestado', 'manutencao'], true))
                                         $erros[] = 'Selecione uma situação válida.';

    if (empty($erros)) {
        if ($id > 0) {
            $pdo->prepare('UPDATE emprestimos SET nome_produto=?,descricao=?,categoria_id=?,numero_serie=?,situacao=? WHERE id=?')
                ->execute([$dados['nome_produto'], $dados['descricao'], (int)$dados['categoria_id'], $dados['numero_serie'], $dados['situacao'], $id]);
        } else {
            $pdo->prepare('INSERT INTO emprestimos (nome_produto,descricao,categoria_id,numero_serie,situacao) VALUES(?,?,?,?,?)')
                ->execute([$dados['nome_produto'], $dados['descricao'], (int)$dados['categoria_id'], $dados['numero_serie'], $dados['situacao']]);
        }
        header('Location: emprestimos.php?msg=salvo');
        exit;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="breadcrumb">
    <a href="index.php">Dashboard</a>
    <span class="sep"><i class="ti ti-chevron-right" style="font-size:12px"></i></span>
    <a href="emprestimos.php">Empréstimos</a>
    <span class="sep"><i class="ti ti-chevron-right" style="font-size:12px"></i></span>
    <span class="current"><?= $id > 0 ? 'Editar' : 'Novo' ?></span>
</div>

<?php if (!empty($erros)): ?>
    <div class="alert alert-danger">
        <div>
            <i class="ti ti-alert-triangle"></i>
            <strong>Corrija os erros antes de salvar:</strong>
            <ul style="margin:.5rem 0 0 1.25rem">
                <?php foreach ($erros as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>

<div class="card" style="max-width:760px">
    <div class="card-header">
        <h2 class="card-title">
            <i class="ti ti-<?= $id > 0 ? 'edit' : 'plus-circle' ?>" style="margin-right:6px"></i>
            <?= $id > 0 ? "Editar empréstimo #$id" : 'Cadastrar novo item' ?>
        </h2>
    </div>
    <div class="card-body">
        <form method="POST" action="emprestimo_form.php<?= $id > 0 ? "?id=$id" : '' ?>" novalidate>

            <div class="form-grid">

                <div class="form-group full">
                    <label for="nome_produto">Nome do produto <span style="color:var(--red)">*</span></label>
                    <input type="text" id="nome_produto" name="nome_produto" maxlength="120"
                        placeholder="Ex: Notebook Dell Inspiron 15"
                        value="<?= htmlspecialchars($dados['nome_produto']) ?>" required>
                </div>

                <div class="form-group full">
                    <label for="descricao">Descrição <span style="color:var(--red)">*</span></label>
                    <textarea id="descricao" name="descricao"
                        placeholder="Descreva o produto: características, observações, condições…" required
                    ><?= htmlspecialchars($dados['descricao']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="categoria_id">Categoria <span style="color:var(--red)">*</span></label>
                    <?php if (empty($categorias)): ?>
                        <div class="alert alert-warning" style="font-size:13px;margin:0">
                            <i class="ti ti-alert-triangle"></i>
                            <a href="categorias.php">Cadastre uma categoria</a> primeiro.
                        </div>
                    <?php else: ?>
                        <select id="categoria_id" name="categoria_id" required>
                            <option value="">Selecione…</option>
                            <?php foreach ($categorias as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= (string)$dados['categoria_id'] === (string)$c['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['categoria']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="form-hint">
                            <a href="categorias.php" target="_blank" style="color:var(--navy)">Gerenciar categorias</a>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="numero_serie">Nº de série / Patrimônio <span style="color:var(--red)">*</span></label>
                    <input type="text" id="numero_serie" name="numero_serie"
                        placeholder="Ex: PAT-0042"
                        value="<?= htmlspecialchars($dados['numero_serie']) ?>" required>
                    <p class="form-hint">Identificador único do equipamento.</p>
                </div>

                <div class="form-group full">
                    <label>Situação <span style="color:var(--red)">*</span></label>
                    <div class="radio-group">
                        <label class="radio-option">
                            <input type="radio" name="situacao" value="disponivel" <?= $dados['situacao'] === 'disponivel' ? 'checked' : '' ?>>
                            <span class="badge etiqueta-disponivel" style="cursor:pointer">Disponível</span>
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="situacao" value="emprestado" <?= $dados['situacao'] === 'emprestado' ? 'checked' : '' ?>>
                            <span class="badge etiqueta-emprestado" style="cursor:pointer">Emprestado</span>
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="situacao" value="manutencao" <?= $dados['situacao'] === 'manutencao' ? 'checked' : '' ?>>
                            <span class="badge etiqueta-manutencao" style="cursor:pointer">Em manutenção</span>
                        </label>
                    </div>
                </div>

            </div>

            <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:.5rem;border-top:1px solid var(--border);padding-top:1.25rem">
                <a href="emprestimos.php" class="btn btn-ghost">
                    <i class="ti ti-x"></i> Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-device-floppy"></i>
                    <?= $id > 0 ? 'Salvar alterações' : 'Cadastrar item' ?>
                </button>
            </div>

        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
