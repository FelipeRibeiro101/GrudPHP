<?php include("conexao.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fabricantes</title>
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
        <h2>Fabricantes</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM fabricante");

                while($row = $result->fetch_assoc()){
                    echo "<tr>
                            <td>{$row['IdFabricante']}</td>
                            <td>{$row['nome']}</td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>

    </section>
</main>

</body>
</html>