<?php
include("conexao.php");

$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID não informado.");
}

$result = $conn->query("SELECT * FROM arma WHERE IdArma = $id");
$row = $result->fetch_assoc();

if (!$row) {
    die("Arma não encontrada.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Arma</title>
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
        <h2>Editar Arma</h2>

        <form action="salvar_edicao.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $row['IdArma']; ?>">

            <input type="text" name="nome" placeholder="Nome da arma" value="<?php echo $row['nome']; ?>" required>

            <input type="text" name="calibre" placeholder="Calibre" value="<?php echo $row['calibre']; ?>" required>

            <input type="number" step="0.01" name="peso" placeholder="Peso (kg)" value="<?php echo $row['peso']; ?>" required>

            <select name="tipo" required>
                <option value="">Selecione o tipo</option>
                <?php
                $t = $conn->query("SELECT * FROM tipoarma");
                while($tipo = $t->fetch_assoc()){
                    $selected = ($tipo['idTipoArma'] == $row['TipoId']) ? "selected" : "";
                    echo "<option value='{$tipo['idTipoArma']}' $selected>{$tipo['descricao']}</option>";
                }
                ?>
            </select>

            <select name="fabricante" required>
                <option value="">Selecione o fabricante</option>
                <?php
                $f = $conn->query("SELECT * FROM fabricante");
                while($fab = $f->fetch_assoc()){
                    $selected = ($fab['IdFabricante'] == $row['FabricanteId']) ? "selected" : "";
                    echo "<option value='{$fab['IdFabricante']}' $selected>{$fab['nome']}</option>";
                }
                ?>
            </select>

            <button type="submit" class="btn save">Atualizar</button>
        </form>
    </section>
</main>

</body>
</html>