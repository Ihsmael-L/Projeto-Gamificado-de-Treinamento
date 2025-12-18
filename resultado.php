<?php
include "conexao.php";
session_start();

/* =====================================================
   PROTEÇÃO: impede acesso direto ao arquivo
===================================================== */
if (!isset($_POST['ids']) || !is_array($_POST['ids'])) {
    die("Acesso inválido. Volte e refaça o questionário.");
}

$ids = $_POST['ids'];
$acertos = 0;

/* =====================================================
   PROCESSA AS RESPOSTAS
===================================================== */
foreach ($ids as $id) {

    // Garante que a resposta existe
    if (!isset($_POST["q$id"])) {
        continue;
    }

    $resposta = $_POST["q$id"];

    $sql = "SELECT correta FROM questoes WHERE id = $id";
    $resultado = $conn->query($sql);

    if ($resultado && $resultado->num_rows > 0) {
        $correta = $resultado->fetch_assoc()['correta'];

        if ($resposta === $correta) {
            $acertos++;
        }
    }
}

/* =====================================================
   CALCULA PERCENTUAL (sem risco de erro)
===================================================== */
$total = count($ids);
$percentual = ($total > 0) ? ($acertos / $total) * 100 : 0;

/* =====================================================
   DADOS DO USUÁRIO
===================================================== */
$nome = $_SESSION['nome'] ?? 'Usuário';
$sobrenome = $_SESSION['sobrenome'] ?? '';
$nome_usuario = trim("$nome $sobrenome");
$nome_usuario = $conn->real_escape_string($nome_usuario);

/* =====================================================
   SALVA RESULTADO NO BANCO
===================================================== */
$conn->query("
    INSERT INTO resultados (nome, acertos, percentual)
    VALUES ('$nome_usuario', $acertos, $percentual)
");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <style>
        .pagina-certificado {
            width: 1123px;
            height: 794px;
            position: relative;
            background-size: cover;
            background-position: center;
            margin: 40px auto;
            box-sizing: border-box;
        }

        .pagina1 {
            background-image: url('certificado_pg1.png');
        }

        .pagina2 {
            background-image: url('certificado_pg2.png');
        }

        .nome-aluno {
            position: absolute;
            top: 420px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 36px;
            font-weight: 500;
            color: #3d3d3d;
        }

        .desempenho {
            position: absolute;
            bottom: 120px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 34px;
            font-weight: bold;
            color: #5A2BAE;
        }
    </style>
</head>

<body>
<div class="container mt-5 text-center">

    <h2>
        Seu resultado foi: <?= number_format($percentual, 1) ?>%
    </h2>

    <?php if ($percentual >= 60): ?>
        <h3 class="text-success">Aprovado!</h3>

        <div id="certificado">

            <div class="pagina-certificado pagina1" id="pagina1">
                <div class="nome-aluno">
                    <?= htmlspecialchars($nome_usuario) ?>
                </div>

                <div class="desempenho">
                    DESEMPENHO: <?= number_format($percentual, 1) ?>%
                </div>
            </div>

            <div class="pagina-certificado pagina2" id="pagina2"></div>

        </div>

        <button class="btn btn-success mt-4" onclick="baixarPDF()">Baixar PDF</button>
        <button class="btn btn-primary mt-4" onclick="baixarJPG()">Baixar JPG</button>

    <?php else: ?>
        <h3 class="text-danger">Reprovado. Tente novamente.</h3>
    <?php endif; ?>

    <a href="index.php" class="btn btn-light mt-4">Voltar</a>
</div>

<script>
async function baixarPDF() {
    const pdf = new jspdf.jsPDF("landscape", "pt", "a4");
    const paginas = ["pagina1", "pagina2"];

    for (let i = 0; i < paginas.length; i++) {
        const elemento = document.getElementById(paginas[i]);
        const canvas = await html2canvas(elemento, { scale: 2 });
        const imgData = canvas.toDataURL("image/jpeg", 1.0);

        const largura = pdf.internal.pageSize.getWidth();
        const altura = (canvas.height * largura) / canvas.width;

        if (i > 0) pdf.addPage();
        pdf.addImage(imgData, "JPEG", 0, 0, largura, altura);
    }

    pdf.save("certificado_proz.pdf");
}

function baixarJPG() {
    html2canvas(document.getElementById("pagina1"), { scale: 2 })
        .then(canvas => {
            const link = document.createElement("a");
            link.download = "certificado_proz.jpg";
            link.href = canvas.toDataURL("image/jpeg", 1.0);
            link.click();
        });
}
</script>

</body>
</html>
