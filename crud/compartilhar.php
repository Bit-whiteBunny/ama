<?php
session_start();
include('conectaBd.php');
if (!isset($_SESSION['idUsuario'])) {
    echo "<script>alert('Você precisa estar logado para compartilhar a ficha!'); window.location.href = '../login.php';</script>";
    exit;
}
$id_jog = $_SESSION['idUsuario'];
$id_ficha = isset($_GET['id']) ? intval($_GET['id']) : 0;
$jogCom = isset($_GET['nomeJog']) ? trim($_GET['nomeJog']) : '';

// 1. Verifica se a ficha realmente existe no banco de dados
$sqlBuscaFicha = $conexao->prepare('SELECT id FROM ficha WHERE id = ?');
$sqlBuscaFicha->bind_param('i', $id_ficha);
$sqlBuscaFicha->execute();
$resFicha = $sqlBuscaFicha->get_result();

if ($resFicha->num_rows === 0) {
    echo "<script>alert('Você precisa salvar a ficha primeiro!'); window.history.back(); </script>";
    exit;
}

$sqlBuscaJog = $conexao->prepare('SELECT id FROM jogador WHERE jogador.username = ?');
$sqlBuscaJog->bind_param('s', $jogCom);
$sqlBuscaJog->execute();
$resut = $sqlBuscaJog->get_result();
if ($linhaResut = $resut->fetch_assoc()) {
    $idjog = $linhaResut['id'];
} else {
    echo "<script>alert('Jogador não existe!'); window.location.href = '../fichas/fichas.php';</script>";
    exit;
}

$sqlcompar = $conexao->prepare('INSERT INTO registro(jogador_id, ficha_id, tipo_acesso) VALUES (?, ?, ?)');
$tipo_acesso = 1;
$sqlcompar->bind_param('iii', $idjog, $id_ficha, $tipo_acesso);

if ($sqlcompar->execute()) {
    header("Location: ../fichas/fichas.php");
    exit();
} else {
    echo "<script>alert('Erro ao compartilhar a ficha.'); window.location.href = '../fichas/fichas.php';</script>";
    exit();
}
