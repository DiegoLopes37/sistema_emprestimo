<?php
$pagina_atual = $pagina_atual ?? '';
$nome_usuario = $_SESSION['usuario_nome'] ?? 'Usuário';
$ini_usuario = iniciais($nome_usuario);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo_pagina ?? 'Gestão de Empréstimos') ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <a href="index.php" class="logo">
            <div class="logo-icon"><i class="ti ti-package" style="color:#1A3A8F;font-size:20px"></i></div>
            <div class="logo-text">
                Gestão de Empréstimos
                <span>Sistema de Controle</span>
            </div>
        </a>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Principal</div>
        <a href="index.php" class="nav-link <?= $pagina_atual === 'dashboard' ? 'active' : '' ?>">
            <i class="ti ti-layout-dashboard nav-icon"></i> Dashboard
        </a>

        <div class="nav-section-label">Gestão</div>
        <a href="usuarios.php" class="nav-link <?= $pagina_atual === 'usuarios' ? 'active' : '' ?>">
            <i class="ti ti-users nav-icon"></i> Usuários
        </a>
        <a href="emprestimos.php" class="nav-link <?= $pagina_atual === 'emprestimos' ? 'active' : '' ?>">
            <i class="ti ti-arrow-left-right nav-icon"></i> Empréstimos
        </a>
        <a href="emprestimo_form.php" class="nav-link <?= $pagina_atual === 'emprestimo_novo' ? 'active' : '' ?>">
            <i class="ti ti-plus-circle nav-icon"></i> Novo Empréstimo
        </a>
        <a href="categorias.php" class="nav-link <?= $pagina_atual === 'categorias' ? 'active' : '' ?>">
            <i class="ti ti-tag nav-icon"></i> Categorias
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar"><?= htmlspecialchars($ini_usuario) ?></div>
            <div class="user-info">
                <div class="user-name"><?= htmlspecialchars($nome_usuario) ?></div>
                <div class="user-role">Administrador</div>
            </div>
            <a href="logout.php" class="logout-btn" title="Sair">
                <i class="ti ti-logout"></i>
            </a>
        </div>
    </div>
</aside>

<div class="main-wrapper">
    <header class="topbar">
        <div style="display:flex;align-items:center;gap:12px">
            <button class="hamburger" id="hamburger" aria-label="Abrir menu">
                <i class="ti ti-menu-2"></i>
            </button>
            <h1 class="topbar-title"><?= htmlspecialchars($titulo_pagina ?? 'Dashboard') ?></h1>
        </div>
        <div class="topbar-actions">
            <a href="emprestimo_form.php" class="btn btn-accent btn-sm">
                <i class="ti ti-plus"></i> Novo Empréstimo
            </a>
        </div>
    </header>

    <main class="page-content">
