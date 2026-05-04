<?php
require 'session.php';
require 'funcoes.php';

if (!isset($_SESSION['logado'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['limpar'])) {
    $_SESSION['transacoes'] = [];
}

$transacoes = $_SESSION['transacoes'];
$totalDesp = totalDespesas($transacoes);
?>

<?php include 'header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Histórico Financeiro</h2>
    <form method="POST" onsubmit="return confirm('Tem certeza que deseja limpar tudo?');">
        <button type="submit" name="limpar" class="btn btn-outline-danger">Limpar Tudo</button>
    </form>
</div>

<div class="card shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Data</th>
                    <th>Descrição</th>
                    <th>Tipo</th>
                    <th>Valor</th>
                    <th>% Relevância</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($transacoes) > 0): ?>
                    <?php foreach ($transacoes as $t): 
                        $porcentagem = ($t['tipo'] == 'despesa') ? calcularPorcentagem($t['valor'], $totalDesp) . '%' : '-';
                        $corValor = ($t['tipo'] == 'receita') ? 'text-success' : 'text-danger';
                    ?>
                    <tr>
                        <td class="text-muted small"><?php echo $t['data']; ?></td>
                        <td><strong><?php echo htmlspecialchars($t['nome']); ?></strong></td>
                        <td>
                            <span class="badge rounded-pill <?php echo ($t['tipo'] == 'receita') ? 'bg-success' : 'bg-danger'; ?>">
                                <?php echo ucfirst($t['tipo']); ?>
                            </span>
                        </td>
                        <td class="<?php echo $corValor; ?> fw-bold">
                            <?php echo ($t['tipo'] == 'receita' ? '+ ' : '- ') . formatarMoeda($t['valor']); ?>
                        </td>
                        <td><?php echo $porcentagem; ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted">Nenhuma movimentação encontrada.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>  