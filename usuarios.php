<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/conexao.php';

$titulo_pagina = 'Usuários';
$pagina_atual  = 'usuarios';
$pdo           = conectar();

if (isset($_GET['excluir']) && ctype_digit($_GET['excluir'])) {
    $id_del = (int)$_GET['excluir'];
    if ($id_del === (int)$_SESSION['usuario_id']) {
        $msg_erro = 'Você não pode excluir seu próprio usuário.';
    } else {
        $pdo->prepare('DELETE FROM usuarios WHERE id = ?')->execute([$id_del]);
        header('Location: usuarios.php?msg=excluido');
        exit;
    }
}

$id_edit = isset($_GET['editar']) && ctype_digit($_GET['editar']) ? (int)$_GET['editar'] : 0;
$erros   = [];
$dados   = ['nome' => '', 'email' => ''];

if ($id_edit > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $st = $pdo->prepare('SELECT nome, email FROM usuarios WHERE id = ?');
    $st->execute([$id_edit]);
    $row = $st->fetch();
    if ($row) $dados = $row;
    else $id_edit = 0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_edit        = isset($_POST['id_edit']) && ctype_digit($_POST['id_edit']) ? (int)$_POST['id_edit'] : 0;
    $dados['nome']  = trim($_POST['nome']  ?? '');
    $dados['email'] = trim($_POST['email'] ?? '');
    $senha          = $_POST['senha']       ?? '';
    $senha_conf     = $_POST['senha_conf']  ?? '';

    if ($dados['nome'] === '')   $erros[] = 'O nome é obrigatório.';
    if ($dados['email'] === '')  $erros[] = 'O e-mail é obrigatório.';
    elseif (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) $erros[] = 'E-mail inválido.';
    if ($id_edit === 0 && $senha === '')        $erros[] = 'A senha é obrigatória para novos usuários.';
    if ($senha !== '' && strlen($senha) < 6)    $erros[] = 'A senha deve ter pelo menos 6 caracteres.';
    if ($senha !== '' && $senha !== $senha_conf) $erros[] = 'As senhas não coincidem.';

    if (empty($erros)) {
        $st = $pdo->prepare('SELECT COUNT(*) FROM usuarios WHERE email = ? AND id != ?');
        $st->execute([$dados['email'], $id_edit]);
        if ((int)$st->fetchColumn() > 0) $erros[] = 'Este e-mail já está cadastrado.';
    }

    if (empty($erros)) {
        if ($id_edit > 0) {
            if ($senha !== '') {
                $pdo->prepare('UPDATE usuarios SET nome=?, email=?, senha_hash=? WHERE id=?')
                    ->execute([$dados['nome'], $dados['email'], password_hash($senha, PASSWORD_DEFAULT), $id_edit]);
            } else {
                $pdo->prepare('UPDATE usuarios SET nome=?, email=? WHERE id=?')
                    ->execute([$dados['nome'], $dados['email'], $id_edit]);
            }
        } else {
            $pdo->prepare('INSERT INTO usuarios (nome, email, senha_hash) VALUES (?,?,?)')
                ->execute([$dados['nome'], $dados['email'], password_hash($senha, PASSWORD_DEFAULT)]);
        }
        header('Location: usuarios.php?msg=salvo');
        exit;
    }
}

$msg  = $_GET['msg'] ?? '';
$lista = $pdo->query('SELECT id, nome, email, criado_em FROM usuarios ORDER BY nome')->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="breadcrumb">
    <a href="index.php">Dashboard</a>
    <span class="sep"><i class="ti ti-chevron-right" style="font-size:12px"></i></span>
    <span class="current">Usuários</span>
</div>

<?php if ($msg === 'salvo'): ?>
    <div class="alert alert-success"><i class="ti ti-check"></i> Usuário salvo com sucesso.</div>
<?php elseif ($msg === 'excluido'): ?>
    <div class="alert alert-warning"><i class="ti ti-trash"></i> Usuário excluído.</div>
<?php endif; ?>
<?php if (isset($msg_erro)): ?>
    <div class="alert alert-danger"><i class="ti ti-alert-circle"></i> <?= htmlspecialchars($msg_erro) ?></div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 380px;gap:1.25rem;align-items:start">

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Usuários do sistema</h2>
            <span style="font-size:13px;color:var(--text-muted)"><?= count($lista) ?> usuário<?= count($lista) !== 1 ? 's' : '' ?></span>
        </div>

        <?php if (empty($lista)): ?>
            <div class="empty-state">
                <i class="ti ti-users"></i>
                <p>Nenhum usuário cadastrado.</p>
            </div>
        <?php else: ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Criado em</th>
                            <th style="width:100px;text-align:right">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lista as $u): ?>
                            <tr>
                                <td class="td-muted"><?= $u['id'] ?></td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:8px">
                                        <div class="user-avatar" style="width:28px;height:28px;font-size:11px;flex-shrink:0">
                                            <?= iniciais($u['nome']) ?>
                                        </div>
                                        <strong><?= htmlspecialchars($u['nome']) ?></strong>
                                        <?php if ((int)$u['id'] === (int)$_SESSION['usuario_id']): ?>
                                            <span style="font-size:11px;background:var(--blue-bg);color:var(--blue-text);padding:1px 7px;border-radius:20px;font-weight:600">você</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="td-muted"><?= htmlspecialchars($u['email']) ?></td>
                                <td class="td-muted"><?= date('d/m/Y', strtotime($u['criado_em'])) ?></td>
                                <td style="text-align:right">
                                    <div style="display:flex;gap:4px;justify-content:flex-end">
                                        <a href="usuarios.php?editar=<?= $u['id'] ?>"
                                            class="btn btn-ghost btn-sm btn-icon" title="Editar">
                                            <i class="ti ti-edit"></i>
                                        </a>
                                        <?php if ((int)$u['id'] !== (int)$_SESSION['usuario_id']): ?>
                                            <button class="btn btn-danger btn-sm btn-icon" title="Excluir"
                                                onclick="confirmarExclusao('usuarios.php?excluir=<?= $u['id'] ?>',
                                                    'Excluir o usuário &quot;<?= htmlspecialchars(addslashes($u['nome'])) ?>&quot;?')">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-ghost btn-sm btn-icon" disabled
                                                style="opacity:.3;cursor:not-allowed"
                                                title="Não é possível excluir seu próprio usuário">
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
                <i class="ti ti-<?= $id_edit > 0 ? 'edit' : 'user-plus' ?>" style="margin-right:6px"></i>
                <?= $id_edit > 0 ? "Editar usuário #$id_edit" : 'Novo usuário' ?>
            </h2>
        </div>
        <div class="card-body">

            <?php if (!empty($erros)): ?>
                <div class="alert alert-danger">
                    <div>
                        <i class="ti ti-alert-triangle"></i>
                        <ul style="margin:.4rem 0 0 1.1rem">
                            <?php foreach ($erros as $e): ?>
                                <li><?= htmlspecialchars($e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" action="usuarios.php" novalidate>
                <input type="hidden" name="id_edit" value="<?= $id_edit ?>">

                <div class="form-group">
                    <label for="nome">Nome completo <span style="color:var(--red)">*</span></label>
                    <input type="text" id="nome" name="nome" maxlength="100"
                        placeholder="Ex: João Silva"
                        value="<?= htmlspecialchars($dados['nome']) ?>" required autofocus>
                </div>

                <div class="form-group">
                    <label for="email">E-mail <span style="color:var(--red)">*</span></label>
                    <input type="email" id="email" name="email" maxlength="120"
                        placeholder="joao@email.com"
                        value="<?= htmlspecialchars($dados['email']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="senha">
                        Senha <?= $id_edit > 0 ? '<span style="font-weight:400;color:var(--text-muted)">(deixe em branco para não alterar)</span>' : '<span style="color:var(--red)">*</span>' ?>
                    </label>
                    <input type="password" id="senha" name="senha"
                        placeholder="<?= $id_edit > 0 ? 'Nova senha (opcional)' : 'Mínimo 6 caracteres' ?>"
                        autocomplete="new-password">
                </div>

                <div class="form-group">
                    <label for="senha_conf">Confirmar senha <?= $id_edit === 0 ? '<span style="color:var(--red)">*</span>' : '' ?></label>
                    <input type="password" id="senha_conf" name="senha_conf"
                        placeholder="Repita a senha" autocomplete="new-password">
                </div>

                <div style="display:flex;gap:8px;margin-top:.5rem">
                    <?php if ($id_edit > 0): ?>
                        <a href="usuarios.php" class="btn btn-ghost" style="flex:1;justify-content:center">
                            <i class="ti ti-x"></i> Cancelar
                        </a>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center">
                        <i class="ti ti-device-floppy"></i>
                        <?= $id_edit > 0 ? 'Salvar alterações' : 'Criar usuário' ?>
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
