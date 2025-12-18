
<a href="login_admin.php"><button>Área Administrativa</button></a>


<?php session_start(); ?>
<link rel="stylesheet" href="style.css">
<!DOCTYPE html>
<html>
<head>
    <title>Cadastro - Segurança da Informação</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

<div class="container mt-5">
    <h2 class="text-center">Iniciar Teste</h2>
    <div class="card bg-secondary p-4 mt-4">

        <form action="salvar_usuario.php" method="POST">
            <div class="mb-3">
                <label>Nome:</label>
                <input type="text" class="form-control" name="nome" required>
            </div>

            <div class="mb-3">
                <label>Sobrenome:</label>
                <input type="text" class="form-control" name="sobrenome" required>
            </div>

            <button class="btn btn-primary w-100">Iniciar</button>
        </form>

    </div>
</div>

</body>
</html>
