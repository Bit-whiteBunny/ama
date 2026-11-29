<?php
session_start();
include('conectaBD.php');
/* 
var_dump($_POST);
exit(); */


if (!isset($_SESSION['idUsuario'])) {
    echo "<script>alert('Você precisa estar logado para criar um personagem!'); window.location.href = '../login.php';</script>";
    exit;
}

$id_jog = $_SESSION['idUsuario'];

$id_ficha = isset($_POST['id']) ? intval($_POST['id']) : 0;

if ($id_ficha > 0) {
    $nome        = trim($_POST['nome'] ?? '');
    $idade       =  trim($_POST['idade'] ?? '');
    $serie        = trim($_POST['ano'] ?? '');
    $descricao   = trim($_POST['descricao'] ?? '');

    $attr_cafe   = intval($_POST['attr_cafe'] ?? '0');
    $attr_imaginario  = intval($_POST['attr_imagi'] ?? '0');
    $attr_caos   = intval($_POST['attr_caos'] ?? '0');
    $attr_amor   = intval($_POST['attr_amor'] ?? '0');

    $pv          = intval($_POST['pv'] ?? '');
    $pe          = intval($_POST['pe'] ?? '');

    $equipamentos = trim($_POST['equipamentos'] ?? '');
    $arma         = trim($_POST['arma'] ?? '');
    $casa         = trim($_POST['casa']);

    $habilidades = [];
    for ($i = 1; $i <= 10; $i++) {
        if (!empty($_POST["habilidade$i"]))
            $habilidades["habilidade$i"] = $_POST["habilidade$i"];
    }

    $aulas = [];
    for ($i = 1; $i <= 3; $i++) {
        if (!empty($_POST["aula$i"]))
            $aulas["aula$i"] = $_POST["aula$i"];
    }

    if (empty($nome)) {
        echo "<script>alert('O nome do personagem é obrigatório!'); window.history.back();</script>";
        exit;
    }

    $sqlBuscaPer = $conexao->prepare("SELECT personagem_id FROM ficha WHERE id = ?");
    $sqlBuscaPer->bind_param("i", $id_ficha);
    $sqlBuscaPer->execute();
    $resBuscaPer = $sqlBuscaPer->get_result();
    if ($rowBuscaPer = $resBuscaPer->fetch_assoc()) {
        $id_per = $rowBuscaPer['personagem_id'];
    } else {
        $_SESSION['erro'] = "Ficha não encontrada.";
        header("Location: ../fichas/fichas.php");
        exit();
    }
    $sqlBuscaPer->close();

     
    $sqlCasa = $conexao->prepare("SELECT id FROM casa WHERE nome = ? LIMIT 1");
    $sqlCasa->bind_param("s", $casa);
    $sqlCasa->execute();
    $id_casa = 0;
    $sqlCasa->bind_result($id_casa);
    $sqlCasa->fetch();
    $sqlCasa->close();

    $sqlPersonagem = $conexao->prepare("UPDATE personagem SET nome = ?, idade = ?, serie = ?, descricao = ?, casa_id = ?, attr_cafe = ?, attr_imaginario = ?, attr_caos = ?, attr_amor = ?, pv = ?, pe = ? WHERE id = ?");

    $sqlPersonagem->bind_param("ssssissssssi", $nome, $idade, $serie, $descricao, $id_casa, $attr_cafe, $attr_imaginario, $attr_caos, $attr_amor, $pv, $pe, $id_per);

    if ($sqlPersonagem->execute()) {
        $_SESSION['msgficha'] = "Cadastro do personagem enviado com sucesso!";
    } else {
        $_SESSION['erro'] = "Ocorreu um erro ao atualizar o personagem: " . $sqlPersonagem->error;
        $sqlPersonagem->close();
        exit;
    }
    $sqlPersonagem->close();

   $sqlVerificaArma = $conexao->prepare("SELECT id FROM arma WHERE personagem_id = ?");
    $sqlVerificaArma->bind_param("i", $id_per);
    $sqlVerificaArma->execute();
    $temArma = $sqlVerificaArma->get_result()->num_rows > 0;
    $sqlVerificaArma->close();

    if ($temArma) {
        $sqlArma = $conexao->prepare("UPDATE arma SET descricao = ? WHERE personagem_id = ?");
        $sqlArma->bind_param("si", $arma, $id_per);
    } else {
        $sqlArma = $conexao->prepare("INSERT INTO arma (descricao, personagem_id) VALUES (?, ?)");
        $sqlArma->bind_param("si", $arma, $id_per);
    }
    $sqlArma->execute();
    $sqlArma->close();

    $sqlVerificaEquip = $conexao->prepare("SELECT id FROM equipamento WHERE personagem_id = ?");
    $sqlVerificaEquip->bind_param("i", $id_per);
    $sqlVerificaEquip->execute();
    $temEquip = $sqlVerificaEquip->get_result()->num_rows > 0;
    $sqlVerificaEquip->close();

    if ($temEquip) {
        $sqlEquipamento = $conexao->prepare("UPDATE equipamento SET descricao = ? WHERE personagem_id = ?");
        $sqlEquipamento->bind_param("si", $equipamentos, $id_per);
    } else {
        $sqlEquipamento = $conexao->prepare("INSERT INTO equipamento (descricao, personagem_id) VALUES (?, ?)");
        $sqlEquipamento->bind_param("si", $equipamentos, $id_per);
    }
    $sqlEquipamento->execute();
    $sqlEquipamento->close();

    $sqlDelHab = $conexao->prepare("DELETE FROM habilidade WHERE personagem_id = ?");
    $sqlDelHab->bind_param("i", $id_per);
    $sqlDelHab->execute();
    $sqlDelHab->close();

    for ($i = 1; $i <= 10; $i++) {
        if (!empty($_POST["habilidade$i"])) {
            $nomeHabi = 'habilidade' . $i;
            $ativaHabi = $_POST["habilidade$i"];

            $sqlHabilidade = $conexao->prepare("INSERT INTO habilidade (nome, ativa, personagem_id) VALUES (?, ?, ?)");
            $sqlHabilidade->bind_param("ssi", $nomeHabi, $ativaHabi, $id_per);
            $sqlHabilidade->execute();
            $sqlHabilidade->close();
        }
    }

    $sqlDelAula = $conexao->prepare("DELETE FROM aula WHERE personagem_id = ?");
    $sqlDelAula->bind_param("i", $id_per);
    $sqlDelAula->execute();
    $sqlDelAula->close();

    for ($i = 1; $i <= 3; $i++) {
        if (!empty($_POST["aula$i"])) {
            $nomeAula = 'aula' . $i;
            $ativaAula = $_POST["aula$i"];

            $sqlAula = $conexao->prepare("INSERT INTO aula (nome, ativa, personagem_id) VALUES (?, ?, ?)");
            $sqlAula->bind_param("ssi", $nomeAula, $ativaAula, $id_per);
            $sqlHabilidade = $conexao->prepare("INSERT INTO aula (nome, ativa, personagem_id) VALUES (?, ?, ?)"); // Corrigido abaixo no uso correto
            $sqlAula->execute();
            $sqlAula->close();
        }
    }

    $_SESSION['msgficha'] = "Personagem atualizado com sucesso!";
    header("Location: ../fichas/fichas.php");
    exit();

} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome        = trim($_POST['nome'] ?? '');
    $idade       =  trim($_POST['idade'] ?? '');
    $serie        = trim($_POST['ano'] ?? '');
    $descricao   = trim($_POST['descricao'] ?? '');

    $attr_cafe   = intval($_POST['attr_cafe'] ?? '0');
    $attr_imaginario  = intval($_POST['attr_imagi'] ?? '0');
    $attr_caos   = intval($_POST['attr_caos'] ?? '0');
    $attr_amor   = intval($_POST['attr_amor'] ?? '0');

    $pv          = intval($_POST['pv'] ?? '');
    $pe          = intval($_POST['pe'] ?? '');

    $equipamentos = trim($_POST['equipamentos'] ?? '');
    $arma         = trim($_POST['arma'] ?? '');
    $casa         = trim($_POST['casa']);

    $habilidades = [];
    for ($i = 1; $i <= 10; $i++) {
        if (!empty($_POST["habilidade$i"]))
            $habilidades["habilidade$i"] = $_POST["habilidade$i"];
    }

    $aulas = [];
    for ($i = 1; $i <= 3; $i++) {
        if (!empty($_POST["aula$i"]))
            $aulas["aula$i"] = $_POST["aula$i"];
    }

    if (empty($nome)) {
        echo "<script>alert('O nome do personagem é obrigatório!'); window.history.back();</script>";
        exit;
    }

    $sqlCasa = $conexao->prepare("SELECT id FROM casa WHERE nome = ? LIMIT 1");
    $sqlCasa->bind_param("s", $casa);
    $sqlCasa->execute();
    $id_casa = 0;
    $sqlCasa->bind_result($id_casa);
    $sqlCasa->fetch();
    $sqlCasa->close();

    $sqlPersonagem = $conexao->prepare("INSERT INTO personagem (nome, idade, serie, descricao, casa_id, attr_cafe, attr_imaginario, attr_caos, attr_amor, pv, pe) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $sqlPersonagem->bind_param("ssssissssss", $nome, $idade, $serie, $descricao, $id_casa, $attr_cafe, $attr_imaginario, $attr_caos, $attr_amor, $pv, $pe);

    if ($sqlPersonagem->execute()) {
        $_SESSION['msgficha'] = "Cadastro do personagem enviado com sucesso!";
        $id_per = $conexao->insert_id;
    } else {
        $_SESSION['erro'] = "Ocorreu um erro ao cadastrar o personagem: " . $sqlPersonagem->error;
        $sqlPersonagem->close();
        exit;
    }
    $sqlPersonagem->close();

    $sqlArma = $conexao->prepare("INSERT INTO arma (descricao, personagem_id) VALUES(? , ?)");

    $sqlArma->bind_param("si", $arma, $id_per);

    if ($sqlArma->execute()) {
        $_SESSION['msgficha'] = "Cadastro da arma enviado com sucesso!";
    } else {
        $_SESSION['erro'] = "Ocorreu um erro ao cadastrar a arma: " . $sqlArma->error;
        $sqlArma->close();
        exit;
    }
    $sqlArma->close();

    $sqlEquipamento = $conexao->prepare("INSERT INTO equipamento (descricao, personagem_id) VALUES(? , ?)");

    $sqlEquipamento->bind_param("si", $equipamentos, $id_per);

    if ($sqlEquipamento->execute()) {
        $_SESSION['msgficha'] = "Cadastro da equipamento enviado com sucesso!";
    } else {
        $_SESSION['erro'] = "Ocorreu um erro ao cadastrar a arma: " . $sqlEquipamento->error;
        $sqlEquipamento->close();
        exit;
    }
    $sqlEquipamento->close();

    for ($i = 1; $i <= 10; $i++) {
        if (!empty($habilidades["habilidade$i"])) {
            $nomeHabi = 'habilidade' . $i;
            $ativaHabi = $habilidades["habilidade$i"];

            $sqlHabilidade = $conexao->prepare("INSERT INTO habilidade(nome, ativa, personagem_id) VALUES(?, ?, ?)");
            $sqlHabilidade->bind_param("ssi", $nomeHabi, $ativaHabi, $id_per);

            if ($sqlHabilidade->execute()) {
                $_SESSION['msgficha'] = "Cadastro de habilidades enviado com sucesso!";
            } else {
                $_SESSION['erro'] = "Ocorreu um erro ao cadastrar a habilidade: " . $sqlHabilidade->error;
                $sqlHabilidade->close();
                exit;
            }

            $sqlHabilidade->close();
        }
    }

    for ($i = 1; $i <= 3; $i++) {
        if (!empty($aulas["aula$i"])) {
            $nomeAula = 'aula' . $i;
            $ativaAula = $aulas["aula$i"];

            $sqlAula = $conexao->prepare("INSERT INTO aula(nome, ativa, personagem_id) VALUES(?, ?, ?)");
            $sqlAula->bind_param("ssi", $nomeAula, $ativaAula, $id_per);

            if ($sqlAula->execute()) {
                $_SESSION['msgficha'] = "Cadastro de aulas enviado com sucesso!";
            } else {
                $_SESSION['erro'] = "Ocorreu um erro ao cadastrar a aula: " . $sqlAula->error;
                $sqlAula->close();
                exit;
            }

            $sqlAula->close();
        }
    }

    $sqlFicha = $conexao->prepare("INSERT INTO ficha (personagem_id) VALUES(?)");

    $sqlFicha->bind_param("i", $id_per);

    if ($sqlFicha->execute()) {
        $_SESSION['msgficha'] = "Cadastro da arma enviado com sucesso!";
        $id_ficha = $conexao->insert_id;
    } else {
        $_SESSION['erro'] = "Ocorreu um erro ao cadastrar a arma: " . $sqlFicha->error;
        $sqlFicha->close();
        exit;
    }
    $sqlFicha->close();

    $sqlRegistro = $conexao->prepare("INSERT INTO registro (jogador_id, ficha_id, tipo_acesso) VALUES(?, ?, ?)");
    $tipo_acesso = 0;
    $sqlRegistro->bind_param("iii", $id_jog, $id_ficha, $tipo_acesso);

    if ($sqlRegistro->execute()) {
        $_SESSION['msgficha'] = "Cadastro da arma enviado com sucesso!";
    } else {
        $_SESSION['erro'] = "Ocorreu um erro ao cadastrar a arma: " . $sqlRegistro->error;
        $sqlRegistro->close();
        exit;
    }
    $sqlRegistro->close();



    header("Location: ../fichas/fichas.php");
    exit();
}
