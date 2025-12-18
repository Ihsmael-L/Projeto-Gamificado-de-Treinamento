<?php
session_start();
include "conexao.php";

if (!isset($_SESSION['nome'])) {
    header("Location: index.php");
    exit;
}

// Lista das categorias existentes
$categorias = [
    'disponibilidade',
    'confidencialidade',
    'integridade',
    'backup',
    'engenharia_social',
    'virus',
    'ransomware',
    'criptografia',
    'vpn',
    'seguranca_info'
];

$perguntas = [];

// 1) PEGAR 1 PERGUNTA DE CADA CATEGORIA
foreach ($categorias as $cat) {

    $sql = "SELECT * FROM questoes WHERE categoria='$cat' ORDER BY RAND() LIMIT 1";
    $res = $conn->query($sql);

    if ($res->num_rows > 0) {
        $perguntas[] = $res->fetch_assoc();
    }
}

// 2) PEGAR O RESTANTE ATÉ 15 PERGUNTAS
$total = count($perguntas);
$faltam = 15 - $total;

if ($faltam > 0) {
    // Evitar pegar questões repetidas
    $ids_existentes = array_column($perguntas, 'id');
    $ids_str = implode(",", $ids_existentes);

    $sql_extra = "SELECT * FROM questoes 
                  WHERE id NOT IN ($ids_str)
                  ORDER BY RAND()
                  LIMIT $faltam";

    $res_extra = $conn->query($sql_extra);

    while ($q = $res_extra->fetch_assoc()) {
        $perguntas[] = $q;
    }
}

// 3) EMBARALHAR TODAS AS PERGUNTAS ANTES DE EXIBIR
shuffle($perguntas);
?>

<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<body class="bg-light">
<div class="container mt-5">

    <h2 class="text-center">Questionário de Segurança da Informação</h2>

    <form action="resultado.php" method="POST">

        <?php
        $n = 1;
        foreach ($perguntas as $q):
        ?>

        <div class="card p-3 mt-3">
            <strong><?= $n++ ?>) <?= $q['pergunta'] ?></strong>
            <input type="hidden" name="ids[]" value="<?= $q['id'] ?>">

            <div><input type="radio" name="q<?= $q['id'] ?>" value="A" required> A) <?= $q['alternativa_a'] ?></div>
            <div><input type="radio" name="q<?= $q['id'] ?>" value="B"> B) <?= $q['alternativa_b'] ?></div>
            <div><input type="radio" name="q<?= $q['id'] ?>" value="C"> C) <?= $q['alternativa_c'] ?></div>
            <div><input type="radio" name="q<?= $q['id'] ?>" value="D"> D) <?= $q['alternativa_d'] ?></div>
        </div>

        <?php endforeach; ?>

        <button class="btn btn-success w-100 mt-3">Enviar Respostas</button>

    </form>

</div>
</body>
