<?php
session_start();

// Usuário e senha fixos
$usuario_correto = "admin@g07proz";
$senha_correta = "g07@proz2025++";

if(isset($_POST['login'])){
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    if($usuario === $usuario_correto && $senha === $senha_correta){
        $_SESSION['logado'] = true;
        header("Location: relatorio.php");
        exit();
    } else {
        $erro = "Usuário ou senha incorretos!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Administrativo</title>
</head>
<body>
    <h2>Login Administrativo</h2>
    <?php if(isset($erro)) echo "<p style='color:red;'>$erro</p>"; ?>
    <form method="POST">
        Usuário: <input type="text" name="usuario" required><br><br>
        Senha: <input type="password" name="senha" required><br><br>
        <button type="submit" name="login">Entrar</button>
    </form>

    <a href="index.php"><button>Voltar</button></a>
</body>
</html>
