<?php
session_start();
include('conectaBD.php');

// Pega o ID da ficha da URL de forma segura
$ficha_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($ficha_id <= 0) {
    $_SESSION['erro'] = "ID da ficha não fornecido ou inválido.";
    header("Location: ../fichas/fichas.php");
    exit();
}

mysqli_begin_transaction($conexao);

try {
    $sql_registro = "DELETE FROM registro WHERE ficha_id = $ficha_id";
    mysqli_query($conexao, $sql_registro);


    $sql_ficha = "DELETE FROM ficha WHERE id = $ficha_id";
    
    if (!mysqli_query($conexao, $sql_ficha)) {
        throw new Exception("Erro ao excluir a ficha: " . mysqli_error($conexao));
    }

    mysqli_commit($conexao);
    header("Location: ../fichas/fichas.php");
    exit();

} catch (Exception $e) {
    mysqli_rollback($conexao);
    
    $_SESSION['erro'] = "Ocorreu um erro: " . $e->getMessage();
    header("Location: ../fichas/fichas.php");
    exit();
}