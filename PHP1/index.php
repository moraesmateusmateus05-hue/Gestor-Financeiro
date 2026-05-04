<?php
require 'session.php';
require 'funcoes.php';

if (!isset($_SESSION['logado'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['nome'])) {
    $transacao = [
        'nome'  => htmlspecialchars($_POST['nome']),
        'valor' => floatval($_POST['valor']),
        'tipo'  => $_POST['tipo'],
        'data'  => date('d/m/Y H:i')
    ];
    $_SESSION['transacoes'][] = $transacao;
}

$saldo = calcularSaldo($_SESSION['transacoes']);
$receitas = totalReceitas($_SESSION['transacoes']);
$despesas = totalDespesas($_SESSION['transacoes']);
?>

<?php include 'header.php'; ?>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-success h-100">
            <div class="card-body">
                <h6 class="card-title">Total Receitas</h6>
                <h3 class="display-6"><?php echo formatarMoeda($receitas); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-danger h-100">
            <div class="card-body">
                <h6 class="card-title">Total Despesas</h6>
                <h3 class="display-6"><?php echo formatarMoeda($despesas); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-primary h-100">
            <div class="card-body">
                <h6 class="card-title">Saldo Disponível</h6>
                <h3 class="display-6"><?php echo formatarMoeda($saldo); ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="card p-4 mb-5">
    <h4 class="mb-4">Nova Transação</h4>
    <form method="POST" class="row g-3">
        <div class="col-md-5">
            <label class="form-label">Descrição</label>
            <input type="text" name="nome" class="form-control" placeholder="Ex: Salário, Aluguel..." required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Valor (R$)</label>
            <input type="number" name="valor" step="0.01" class="form-control" placeholder="0,00" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Tipo</label>
            <select name="tipo" class="form-select">
                <option value="receita">Receita</option>
                <option value="despesa">Despesa</option>
            </select>
        </div>
        <div class="col-md-1 d-flex align-items-end">
            <button type="submit" class="btn btn-success w-100 py-2">Add</button>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>  