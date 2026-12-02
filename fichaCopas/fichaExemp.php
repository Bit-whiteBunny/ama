<?php
include('../crud/sincronizarFicha.php')
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ficha de Personagem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="aparenceFichaExemp.css">
</head>

<body>

    <button id="voltar">
        <a href="../fichas/fichas.php">
            <img class="logo" src="../imagens/logo.jpeg" alt="Brasão da Arcane Mirror Academy" height="100px">
            <span class="ivoltar">&#8592;</span>
        </a>
    </button>

    <!-- Formulário principal da ficha -->
    <form id="from-ficha" action="../crud/salvarFicha.php" method="POST" class="dados-ficha-impressao-area">

        <?php include('../componentes/camposPrincipais.php'); ?>
        <div class="secao-atributos">
            <h3>Atributos:</h3>

            <?php include('../componentes/atribrutos.php'); ?>

            <!-- Coluna contendo checkboxes de perícias ou características -->
            <div class="coluna-checkbox">
                <label class="item-checkbox"><input type="checkbox" name="habilidade1" <?php echo (isset($hAtivas['habilidade1']) && $hAtivas['habilidade1'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Coração Protetor</label>
                <label class="item-checkbox"><input type="checkbox" name="habilidade2" <?php echo (isset($hAtivas['habilidade2']) && $hAtivas['habilidade2'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Comando Determinado</label>
                <label class="item-checkbox"><input type="checkbox" name="habilidade3" <?php echo (isset($hAtivas['habilidade3']) && $hAtivas['habilidade3'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Olhar Imponente</label>
                <label class="item-checkbox"><input type="checkbox" name="habilidade4" <?php echo (isset($hAtivas['habilidade4']) && $hAtivas['habilidade4'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Decisão Justa</label>
                <label class="item-checkbox"><input type="checkbox" name="habilidade5" <?php echo (isset($hAtivas['habilidade5']) && $hAtivas['habilidade5'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Coroa de Inspiração</label>
                <label class="item-checkbox"><input type="checkbox" name="habilidade6" <?php echo (isset($hAtivas['habilidade6']) && $hAtivas['habilidade6'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Grito de Guerra</label>
                <label class="item-checkbox"><input type="checkbox" name="habilidade7" <?php echo (isset($hAtivas['habilidade7']) && $hAtivas['habilidade7'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Força da União</label>
                <label class="item-checkbox"><input type="checkbox" name="habilidade8" <?php echo (isset($hAtivas['habilidade8']) && $hAtivas['habilidade8'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Lealdade Inquebrável</label>
                <label class="item-checkbox"><input type="checkbox" name="habilidade9" <?php echo (isset($hAtivas['habilidade9']) && $hAtivas['habilidade9'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Disciplina Rígida</label>
                <label class="item-checkbox"><input type="checkbox" name="habilidade10" <?php echo (isset($hAtivas['habilidade10']) && $hAtivas['habilidade10'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Aura de Justiça</label>
            </div>
        </div>

        <div class="secao-status">
            <!-- Grupo de campos para Pontos de Vida (PV) e Pontos de Energia (PE) -->
            <?php include('../componentes/pvEpe.php'); ?>


            <!-- Coluna com checkboxes de status adicionais -->
            <div class="coluna-checkbox">
                <label class="item-checkbox"><input type="checkbox" name="aula1" <?php echo (isset($aAtivas['aula1']) && $aAtivas['aula1'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Retórica & Comando</label>
                <label class="item-checkbox"><input type="checkbox" name="aula2" <?php echo (isset($aAtivas['aula2']) && $aAtivas['aula2'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Estratégia de
                    Tabuleiro Vivo</label>
                <label class="item-checkbox"><input type="checkbox" name="aula3" <?php echo (isset($aAtivas['aula3']) && $aAtivas['aula3'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Ofício de Cartas
                    Encantadas</label>
            </div>
        </div>

        <!-- Campo de texto para listar equipamentos e itens mágicos -->
        <div class="campo-texto">
            <label for="equipamentos">Equipamentos e Itens Mágicos:</label>
            <textarea id="equipamentos" name="equipamentos" rows="2" <?php echo $readO; ?>><?php echo isset($dados['ed']) ? htmlspecialchars($dados['ed']) : ''; ?></textarea>
        </div>

        <div class="campo-textodesas">
            <input type="text" name="casa" value="Copas" readonly>
        </div>
        <div class="campo-textodesas">
            <input type="text" name="id" value="<?php echo isset($_GET['id']) ? intval($_GET['id']) : 0; ?>" readonly>
        </div>

        <!-- Campo de texto para descrever armas ou ferramentas mágicas -->
        <div class="campo-texto2">
            <label for="arma">Arma / Ferramenta Mágica:</label>
            <textarea id="arma" name="arma" rows="3" <?php echo $readO; ?>><?php echo isset($dados['ad']) ? htmlspecialchars($dados['ad']) : ''; ?></textarea>
        </div>

        <svg class="icone-casa" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"
            style="width: 50px; height: 50px; color: #6f2f3f;">
            <path d="M0 0h24v24H0z" fill="none" />
            <path fill="currentColor"
                d="m12 21.35l-1.45-1.32C5.4 15.36 2 12.27 2 8.5C2 5.41 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.08C13.09 3.81 14.76 3 16.5 3C19.58 3 22 5.41 22 8.5c0 3.77-3.4 6.86-8.55 11.53z" />
        </svg>
    </form>

    <?php include('../componentes/botoes.php'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script src="../jquery-4.0.0.min.js"></script>
    <script src="../jquery.drawsvg.min.js"></script>
    <script>
        document.querySelectorAll('input[type="number"]').forEach(input => {
            input.addEventListener('input', function() {
                if (this.value >= 100) this.value = 99;
                if (this.value < 0) this.value = 0;
            });
        });
    </script>
    <script>
        // Inicializa a animação drawsvg para cada ícone com seu respectivo tempo de duração
        var cafeSVG = $('#in').drawsvg({
            duration: 1200
        });
        var imaginSVG = $('#in2').drawsvg({
            duration: 2500
        });
        var caosSVG = $('#in3').drawsvg({
            duration: 2500
        });
        var amorSVG = $('#in4').drawsvg({
            duration: 1200
        });

        // Dispara o efeito de animação de desenho nos SVGs
        cafeSVG.drawsvg('animate');
        imaginSVG.drawsvg('animate');
        caosSVG.drawsvg('animate');
        amorSVG.drawsvg('animate');

        function rolar() {
            if ($('#num').val() > 1000) {
                alert("Erro! Você pode rolar no máximo 1000 dados!");
            } else {
                let numDeDados = $('#num').val();
                let valores = [];
                let somaDosDados = 0;
                for (let i = 0; i < numDeDados; i++) {
                    valores[i] = Math.floor(Math.random() * (6 - 1 + 1)) + 1;
                    somaDosDados += valores[i];
                }
                $('#perg').css('display', 'none');
                let modeloRes = ' ';
                for (let i = 0; i < valores.length; i++) {
                    modeloRes += `<div class="dado">${valores[i]}</div>`;
                }
                let modeloSoma = `<br><div>Soma dos dados: ${somaDosDados}</div>`
                $('#result').append(modeloRes);
                $('#result').append(modeloSoma);
                $('#result').css('display', 'flex');
            }
        }
        $('#staticBackdrop').on('hidden.bs.modal', function() {
            $('#perg').css('display', 'block');
            $('#result').css('display', 'none').empty();
            $('#num').val('');
        });
    </script>
</body>

</html>