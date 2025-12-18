<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header("Location: login_admin.php");
    exit();
}

require_once "conexao.php";

$sql = "SELECT nome, percentual, acertos, data_teste FROM resultados";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Relatório</title>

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

.pagina1 { background-image: url('certificado_pg1.png'); }
.pagina2 { background-image: url('certificado_pg2.png'); }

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
<div class="container mt-5">

<h2 class="mb-4">Resultados dos Testes</h2>

<table class="table table-bordered text-center align-middle">
<thead class="table-dark">
<tr>
    <th>Nome</th>
    <th>Acertos</th>
    <th>Percentual</th>
    <th>Data</th>
    <th>Certificado</th>
</tr>
</thead>
<tbody>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($row['nome']) ?></td>
    <td><?= $row['acertos'] ?></td>
    <td><?= number_format($row['percentual'],1) ?>%</td>
    <td><?= date('d/m/Y H:i', strtotime($row['data_teste'])) ?></td>

    <td>
        <?php if ($row['percentual'] >= 60): ?>
            <button class="btn btn-success btn-sm"
                onclick="baixarPDF(
                    '<?= addslashes($row['nome']) ?>',
                    '<?= number_format($row['percentual'],1) ?>'
                )">PDF</button>

            <button class="btn btn-primary btn-sm"
                onclick="baixarJPG(
                    '<?= addslashes($row['nome']) ?>',
                    '<?= number_format($row['percentual'],1) ?>'
                )">JPG</button>
        <?php else: ?>
            <span class="text-danger">Reprovado</span>
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>

</tbody>
</table>

<!-- CERTIFICADO OCULTO (IGUAL AO ORIGINAL) -->
<div id="certificado" style="display:none">

    <div class="pagina-certificado pagina1" id="pagina1">
        <div class="nome-aluno" id="certNome"></div>
        <div class="desempenho" id="certPercentual"></div>
    </div>

    <div class="pagina-certificado pagina2" id="pagina2"></div>

</div>

<a href="index.php" class="btn btn-secondary mt-4">Voltar</a>
</div>

<script>
function preencher(nome, percentual) {
    document.getElementById("certNome").innerText = nome;
    document.getElementById("certPercentual").innerText =
        "DESEMPENHO: " + percentual + "%";
}

async function baixarPDF(nome, percentual) {
    preencher(nome, percentual);

    const cert = document.getElementById("certificado");
    cert.style.display = "block";

    const pdf = new jspdf.jsPDF("landscape", "pt", "a4");
    const paginas = ["pagina1", "pagina2"];

    for (let i = 0; i < paginas.length; i++) {
        const canvas = await html2canvas(
            document.getElementById(paginas[i]),
            { scale: 2 }
        );

        const img = canvas.toDataURL("image/jpeg", 1.0);
        const w = pdf.internal.pageSize.getWidth();
        const h = (canvas.height * w) / canvas.width;

        if (i > 0) pdf.addPage();
        pdf.addImage(img, "JPEG", 0, 0, w, h);
    }

    pdf.save("certificado_" + nome.replace(/\s/g,'_') + ".pdf");
    cert.style.display = "none";
}

function baixarJPG(nome, percentual) {
    preencher(nome, percentual);

    const cert = document.getElementById("certificado");
    cert.style.display = "block";

    html2canvas(document.getElementById("pagina1"), { scale: 2 })
        .then(canvas => {
            const link = document.createElement("a");
            link.download = "certificado_" + nome.replace(/\s/g,'_') + ".jpg";
            link.href = canvas.toDataURL("image/jpeg", 1.0);
            link.click();
            cert.style.display = "none";
        });
}
</script>

</body>
</html>
