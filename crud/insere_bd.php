<?php
include 'conectaBD.php';

//sql para inserir no banco
$sql = "INSERT INTO `ama`.`casa` (`nome`) VALUES ('Copas'),('Chapeleiro'),('Gato'),('Coelho');";

if (mysqli_query($conexao, $sql)) {
    echo "povoamento base criado";
} else {
    echo "Erro: " . $sql . "<br>" . mysqli_error($conexao);
}

mysqli_close($conexao);

header("Location: ../index.php");
exit();
?>