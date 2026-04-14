<?php
include("conexao.php");

$id = $_POST['id'];
$nome = $_POST['nome'];
$calibre = $_POST['calibre'];
$peso = $_POST['peso'];
$tipo = $_POST['tipo'];
$fabricante = $_POST['fabricante'];

if(empty($id)){
    // INSERT
    $sql = "INSERT INTO arma (nome, calibre, peso, TipoId, FabricanteId)
            VALUES ('$nome', '$calibre', '$peso', '$tipo', '$fabricante')";
}else{
    // UPDATE
    $sql = "UPDATE arma SET
            nome='$nome',
            calibre='$calibre',
            peso='$peso',
            TipoId='$tipo',
            FabricanteId='$fabricante'
            WHERE IdArma=$id";
}

$conn->query($sql);

header("Location: index.php");
?>