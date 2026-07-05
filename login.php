<?php
require_once __DIR__ . '/includes/conexao.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if (!empty($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

$erro = '';
$sucesso = '';
$aba = $_GET['aba'] ?? 'login';
$pdo = conectar();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'cadastro') {
    $aba = 'cadastro';
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email_cad'] ?? '');
    $senha = $_POST['senha_cad'] ?? '';
    $senha_conf = $_POST['senha_conf'] ?? '';

    if ($nome === '') $erro = 'O nome é obrigatório.';
    elseif ($email === '') $erro = 'O e-mail é obrigatório.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erro = 'E-mail inválido.';
    elseif ($senha === '') $erro = 'A senha é obrigatória.';
    elseif (strlen($senha) < 6) $erro = 'A senha deve ter no mínimo 6 caracteres.';
    elseif ($senha !== $senha_conf) $erro = 'As senhas não coincidem.';
    else {
        $st = $pdo->prepare('SELECT COUNT(*) FROM usuarios WHERE email = ?');
        $st->execute([$email]);
        if ((int)$st->fetchColumn() > 0) {
            $erro = 'Este e-mail já está cadastrado.';
        } else {
            $pdo->prepare('INSERT INTO usuarios (nome, email, senha_hash) VALUES (?,?,?)')
                ->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT)]);
            $aba = 'login';
            $sucesso = 'Conta criada com sucesso! Faça login para continuar.';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'login') {
    $aba = 'login';
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($email === '' || $senha === '') {
        $erro = 'Preencha todos os campos.';
    } else {
        $st = $pdo->prepare('SELECT id, nome, senha_hash FROM usuarios WHERE email = ? LIMIT 1');
        $st->execute([$email]);
        $user = $st->fetch();
        if ($user && password_verify($senha, $user['senha_hash'])) {
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario_nome'] = $user['nome'];
            header('Location: index.php');
            exit;
        } else {
            $erro = 'E-mail ou senha incorretos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Gestão de Empréstimos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .tabs { display:flex; border-bottom:1px solid var(--border); margin-bottom:1.5rem; }
        .tab-btn {
            flex:1; padding:.75rem; background:none; border:none; cursor:pointer;
            font-size:14px; font-weight:600; color:var(--text-muted);
            border-bottom:2px solid transparent; margin-bottom:-1px;
            transition:color .15s, border-color .15s;
            display:flex; align-items:center; justify-content:center; gap:6px;
        }
        .tab-btn.ativa { color:var(--navy); border-bottom-color:var(--navy); }
        .tab-panel { display:none; }
        .tab-panel.ativa { display:block; }
        .ou { display:flex; align-items:center; gap:10px; margin:1rem 0; color:var(--text-muted); font-size:12px; }
        .ou::before, .ou::after { content:''; flex:1; height:1px; background:var(--border); }
    </style>
</head>
<body>
<div class="login-page">
    <div class="login-panel">
        <div class="login-card">

            <div class="login-logo">
                <div class="login-logo-icon"><i class="ti ti-package"></i></div>
                <h1 class="login-title">Gestão de Empréstimos</h1>
                <p class="login-subtitle">Sistema de Controle</p>
            </div>

            <?php if ($sucesso): ?>
                <div class="alert alert-success"><i class="ti ti-circle-check"></i> <?= htmlspecialchars($sucesso) ?></div>
            <?php endif; ?>
            <?php if ($erro): ?>
                <div class="alert alert-danger"><i class="ti ti-alert-circle"></i> <?= htmlspecialchars($erro) ?></div>
            <?php endif; ?>

            <div class="tabs">
                <button class="tab-btn <?= $aba === 'login' ? 'ativa' : '' ?>" onclick="trocarAba('login')">
                    <i class="ti ti-login"></i> Entrar
                </button>
                <button class="tab-btn <?= $aba === 'cadastro' ? 'ativa' : '' ?>" onclick="trocarAba('cadastro')">
                    <i class="ti ti-user-plus"></i> Criar conta
                </button>
            </div>

            <div class="tab-panel <?= $aba === 'login' ? 'ativa' : '' ?>" id="painel-login">
                <form method="POST" action="login.php" novalidate>
                    <input type="hidden" name="acao" value="login">
                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" placeholder="seu@email.com"
                            value="<?= $aba === 'login' ? htmlspecialchars($_POST['email'] ?? '') : '' ?>"
                            required autocomplete="email">
                    </div>
                    <div class="form-group">
                        <label for="senha">Senha</label>
                        <input type="password" id="senha" name="senha"
                            placeholder="••••••••" required autocomplete="current-password">
                    </div>
                    <button type="submit" class="btn btn-primary"
                        style="width:100%;justify-content:center;padding:.7rem;font-size:15px;margin-top:.25rem">
                        <i class="ti ti-login"></i> Entrar no sistema
                    </button>
                </form>
                <div class="ou">ou</div>
                <button onclick="trocarAba('cadastro')" class="btn btn-ghost"
                    style="width:100%;justify-content:center;padding:.6rem">
                    <i class="ti ti-user-plus"></i> Criar uma conta nova
                </button>
            </div>

            <div class="tab-panel <?= $aba === 'cadastro' ? 'ativa' : '' ?>" id="painel-cadastro">
                <form method="POST" action="login.php" novalidate>
                    <input type="hidden" name="acao" value="cadastro">
                    <div class="form-group">
                        <label for="nome">Nome completo</label>
                        <input type="text" id="nome" name="nome" maxlength="100" placeholder="Ex: João Silva"
                            value="<?= $aba === 'cadastro' ? htmlspecialchars($_POST['nome'] ?? '') : '' ?>"
                            required autocomplete="name">
                    </div>
                    <div class="form-group">
                        <label for="email_cad">E-mail</label>
                        <input type="email" id="email_cad" name="email_cad" maxlength="120" placeholder="seu@email.com"
                            value="<?= $aba === 'cadastro' ? htmlspecialchars($_POST['email_cad'] ?? '') : '' ?>"
                            required autocomplete="email">
                    </div>
                    <div class="form-group">
                        <label for="senha_cad">Senha</label>
                        <input type="password" id="senha_cad" name="senha_cad"
                            placeholder="Mínimo 6 caracteres" required autocomplete="new-password">
                    </div>
                    <div class="form-group">
                        <label for="senha_conf">Confirmar senha</label>
                        <input type="password" id="senha_conf" name="senha_conf"
                            placeholder="Repita a senha" required autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn btn-accent"
                        style="width:100%;justify-content:center;padding:.7rem;font-size:15px;margin-top:.25rem;color:#fff">
                        <i class="ti ti-user-check"></i> Criar minha conta
                    </button>
                </form>
                <div class="ou">ou</div>
                <button onclick="trocarAba('login')" class="btn btn-ghost"
                    style="width:100%;justify-content:center;padding:.6rem">
                    <i class="ti ti-login"></i> Já tenho uma conta
                </button>
            </div>

        </div>
    </div>
</div>
<script>
function trocarAba(aba) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('ativa'));
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('ativa'));
    document.getElementById('painel-' + aba).classList.add('ativa');
    document.querySelectorAll('.tab-btn').forEach(b => {
        if (b.textContent.trim().toLowerCase().includes(aba === 'login' ? 'entrar' : 'criar'))
            b.classList.add('ativa');
    });
}
</script>
</body>
</html>
