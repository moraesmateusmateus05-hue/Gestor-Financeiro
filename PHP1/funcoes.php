<?php
function calcularSaldo($transacoes) {
    $saldo = 0;
    foreach ($transacoes as $t) {
        $saldo += ($t['tipo'] == 'receita') ? $t['valor'] : -$t['valor'];
    }
    return $saldo;
}

function totalReceitas($transacoes) {
    $total = 0;
    foreach ($transacoes as $t) {
        if ($t['tipo'] == 'receita') $total += $t['valor'];
    }
    return $total;
}

function totalDespesas($transacoes) {
    $total = 0;
    foreach ($transacoes as $t) {
        if ($t['tipo'] == 'despesa') $total += $t['valor'];
    }
    return $total;
}

function calcularPorcentagem($valor, $total) {
    if ($total == 0) return 0;
    return round(($valor / $total) * 100, 2);
}

function formatarMoeda($valor) {
    return 'R$ ' . number_format($valor, 2, ',', '.');
}
?>  