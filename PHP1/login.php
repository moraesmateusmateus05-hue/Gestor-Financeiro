<?php
session_start();

$usuario = "admin";
$senhaHash = password_hash("1234", PASSWORD_DEFAULT);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST['usuario'] == $usuario && password_verify($_POST['senha'], $senhaHash)) {
        $_SESSION['logado'] = true;
        header("Location: index.php");
        exit;
    } else {
        $erro = "Login inválido";
    }
}
?>

<link rel="stylesheet" href="style.css">

<h2>Login</h2>

<?php if (isset($erro)) echo "<p>$erro</p>"; ?>

<form method="POST">
    <input name="usuario" placeholder="Usuário"><br>
    <input type="password" name="senha" placeholder="Senha"><br>
    <button type="submit">Entrar</button>
</form>