<?php include("conexao.php"); ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Arma</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Cadastro de Armas</h1>
    <nav>
        <a href="index.php">Armas</a>
        <a href="fabricantes.php">Fabricantes</a>
        <a href="tipos.php">Tipos</a>
        <a href="cadastro.php" class="nav-btn">Cadastrar</a>
    </nav>
</header>

<main>
    <section class="card">
        <h2>Nova Arma</h2>

        <form action="salvar.php" method="POST">
            <input type="hidden" name="id" id="id">

            <input type="text" name="nome" placeholder="Nome da arma" required>

            <input type="text" name="calibre" placeholder="Calibre" required>

            <input type="number" step="0.01" name="peso" placeholder="Peso (kg)" required>

            
            <select name="tipo" required>
                <option value="">Selecione o tipo</option>
                <?php
                $t = $conn->query("SELECT * FROM tipoarma");
                while($row = $t->fetch_assoc()){
                    echo "<option value='{$row['idTipoArma']}'>{$row['descricao']}</option>";
                }
                ?>
            </select>

            <select name="fabricante" required>
                <option value="">Selecione o fabricante</option>
                <?php
                $f = $conn->query("SELECT * FROM fabricante");
                while($row = $f->fetch_assoc()){
                    echo "<option value='{$row['IdFabricante']}'>{$row['nome']}</option>";
                }
                ?>
            </select>

            <button type="submit" class="btn save">Salvar</button>
        </form>
    </section>
</main>

</body>
</html>