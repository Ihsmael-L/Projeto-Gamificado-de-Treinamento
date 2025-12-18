<?php
session_start();

$nome = $_POST['nome'];
$sobrenome = $_POST['sobrenome'];

$_SESSION['nome'] = $nome;
$_SESSION['sobrenome'] = $sobrenome;

header("Location: conteudo.php?pag=1");
exit;
?>
