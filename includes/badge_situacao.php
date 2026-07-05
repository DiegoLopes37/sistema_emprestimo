<?php
$_sit = $item['situacao'] ?? '';
$_cfg = [
    'disponivel' => ['etiqueta-disponivel', 'Disponível'],
    'emprestado' => ['etiqueta-emprestado', 'Emprestado'],
    'manutencao' => ['etiqueta-manutencao', 'Em manutenção'],
];
[$_cls, $_label] = $_cfg[$_sit] ?? ['', ucfirst($_sit)];
echo '<span class="badge ' . $_cls . '">' . htmlspecialchars($_label) . '</span>';
