<?php
session_start();
if (!isset($_SESSION['nome'])) {
    header("Location: index.php");
    exit;
}

$pagina = isset($_GET['pag']) ? intval($_GET['pag']) : 1;

$conteudos = [
    1 => ["Disponibilidade", "Garantir que sistemas e dados estejam acessíveis sempre que necessário. A disponibilidade evita interrupções e garante continuidade dos serviços."],
    2 => ["Confidencialidade", "Protege informações contra acessos não autorizados. Somente pessoas autorizadas devem visualizar dados sensíveis."],
    3 => ["Integridade", "Garante que os dados não sejam alterados ou corrompidos. Informações devem permanecer completas e confiáveis."],
    4 => ["Backup", "Cópias de segurança permitem recuperar dados em caso de falhas, ataques ou erros humanos, reduzindo prejuízos."],
    5 => ["Engenharia Social", "Técnicas que enganam pessoas para obter informações. O elo mais fraco da segurança costuma ser o ser humano."],
    6 => ["Vírus", "Programas maliciosos que se replicam e infectam arquivos, podendo danificar sistemas ou roubar dados."],
    7 => ["Ransomware", "Tipo de malware que sequestra dados e exige pagamento para devolvê-los. Uma das maiores ameaças atuais."],
    8 => ["Criptografia", "Converte informações em códigos ilegíveis. Apenas quem possui a chave correta pode decifrar."],
    9 => ["VPN", "Rede privada virtual que protege sua conexão e oculta seus dados durante a navegação na internet."],
    10 => ["Segurança da Informação", "Conjunto de práticas que protegem dados contra ameaças, falhas, ataques e acessos indevidos."]
];

$titulo = $conteudos[$pagina][0];
$texto  = $conteudos[$pagina][1];
?>
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<body class="bg-dark text-light">

<div class="container mt-5">
    <div class="card p-4">

        <h2 class="text-center"><?= $titulo ?></h2>

        <p class="mt-3"><?= $texto ?></p>

        <div class="d-flex justify-content-between mt-4">
            <?php if ($pagina > 1): ?>
                <a href="conteudo.php?pag=<?= $pagina - 1 ?>" class="btn btn-primary">Voltar</a>
            <?php else: ?>
                <span></span>
            <?php endif; ?>

            <?php if ($pagina < 10): ?>
                <a href="conteudo.php?pag=<?= $pagina + 1 ?>" class="btn btn-success">Próximo</a>
            <?php else: ?>
                <a href="questionario.php" class="btn btn-warning">Ir para o Questionário</a>
            <?php endif; ?>
        </div>

    </div>
</div>

</body>
