<?php
session_start();
include('../crud/conectaBD.php');

$id_ficha = isset($_GET['id']) ? intval($_GET['id']) : 0;
$tipo_acesso = isset($_GET['ta']) ? $_GET['ta'] : '';

$sql = "SELECT personagem.nome AS np, idade, serie, personagem.descricao AS pd, attr_cafe, attr_imaginario AS attr_imagi, attr_caos, attr_amor, pv, pe,
            arma.descricao AS ad, 
            equipamento.descricao AS ed 
            FROM ficha
            JOIN personagem ON ficha.personagem_id = personagem.id 
            JOIN casa ON personagem.casa_id = casa.id 
            LEFT JOIN arma ON arma.personagem_id = personagem.id 
            LEFT JOIN equipamento ON equipamento.personagem_id = personagem.id 
            WHERE ficha.id = $id_ficha
            ORDER BY personagem.nome ASC";

$ficha = mysqli_query($conexao, $sql);
$dados = mysqli_fetch_assoc($ficha);

$sql_habilidades = "SELECT h.nome, h.ativa FROM habilidade h JOIN personagem p ON h.personagem_id = p.id JOIN ficha f ON f.personagem_id = p.id WHERE f.id = $id_ficha";
$res_habilidades = mysqli_query($conexao, $sql_habilidades);
$hAtivas = [];
while ($row = mysqli_fetch_assoc($res_habilidades)) {
    if (isset($row['ativa']) && ($row['ativa'] == 1 || $row['ativa'] === 'on')) {
        $hAtivas[$row['nome']] = 'on';
    }
}

$sql_aula = "SELECT a.nome, a.ativa FROM aula a JOIN personagem p ON a.personagem_id = p.id JOIN ficha f ON f.personagem_id = p.id WHERE f.id = $id_ficha";
$res_aula = mysqli_query($conexao, $sql_aula);

$aAtivas = [];
$i = 1;
while ($row = mysqli_fetch_assoc($res_aula)) {
    if (isset($row['ativa']) && ($row['ativa'] == 1 || $row['ativa'] === 'on')) {
        $aAtivas[$row['nome']] = 'on';
    }
    $i++;
}

$eOcul = ($tipo_acesso == 1) ? 'style="display: none;"' : '';
$readO = ($tipo_acesso == 1) ? 'disabled' : ''; ?>