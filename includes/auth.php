<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (empty($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

function iniciais(string $nome): string {
    $partes = explode(' ', trim($nome));
    $ini = mb_strtoupper(mb_substr($partes[0], 0, 1));
    if (count($partes) > 1) $ini .= mb_strtoupper(mb_substr(end($partes), 0, 1));
    return $ini;
}
