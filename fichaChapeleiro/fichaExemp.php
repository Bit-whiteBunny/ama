<?php
include('../crud/sincronizarFicha.php')
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ficha de Personagem</title>
    <link rel="stylesheet" href="aparenceFichaExemp.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <button id="voltar">
        <a href="../fichas/fichas.php">
            <img class="logo" src="../imagens/logo.jpeg" alt="Brasão da Arcane Mirror Academy" height="100px">
            <span class="ivoltar">&#8592;</span>
        </a>
    </button>
    <form id="from-ficha" action="../crud/salvarFicha.php" method="POST" class="dados-ficha-impressao-area">

        <?php include('../componentes/camposPrincipais.php'); ?>
        <div class="secao-atributos">
            <h3>Atributos:</h3>

            <?php include('../componentes/atribrutos.php'); ?>

            <!-- Coluna contendo checkboxes de perícias ou características -->
            <div class="coluna-checkbox">
                <label class="item-checkbox"><input type="checkbox" name="habilidade1" <?php echo (isset($hAtivas['habilidade1']) && $hAtivas['habilidade1'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Festa Improvisada</label>
                <label class="item-checkbox"><input type="checkbox" name="habilidade2" <?php echo (isset($hAtivas['habilidade2']) && $hAtivas['habilidade2'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Invenção Maluca</label>
                <label class="item-checkbox"><input type="checkbox" name="habilidade3" <?php echo (isset($hAtivas['habilidade3']) && $hAtivas['habilidade3'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Poção Aleatória</label>
                <label class="item-checkbox"><input type="checkbox" name="habilidade4" <?php echo (isset($hAtivas['habilidade4']) && $hAtivas['habilidade4'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Riso Contagiante</label>
                <label class="item-checkbox"><input type="checkbox" name="habilidade5" <?php echo (isset($hAtivas['habilidade5']) && $hAtivas['habilidade5'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Distorção do Espaço</label>
                <label class="item-checkbox"><input type="checkbox" name="habilidade6" <?php echo (isset($hAtivas['habilidade6']) && $hAtivas['habilidade6'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Xícara Infinita</label>
                <label class="item-checkbox"><input type="checkbox" name="habilidade7" <?php echo (isset($hAtivas['habilidade7']) && $hAtivas['habilidade7'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Troca de chapéus</label>
                <label class="item-checkbox"><input type="checkbox" name="habilidade8" <?php echo (isset($hAtivas['habilidade8']) && $hAtivas['habilidade8'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Teoria impossível</label>
                <label class="item-checkbox"><input type="checkbox" name="habilidade9" <?php echo (isset($hAtivas['habilidade9']) && $hAtivas['habilidade9'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Balde de Surpresas</label>
                <label class="item-checkbox"><input type="checkbox" name="habilidade10" <?php echo (isset($hAtivas['habilidade10']) && $hAtivas['habilidade10'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Caos Controlado</label>
            </div>
        </div>

        <div class="secao-status">
            <!-- Grupo de campos para Pontos de Vida (PV) e Pontos de Energia (PE) -->
            <?php include('../componentes/pvEpe.php'); ?>

            <!-- Coluna com checkboxes de status adicionais -->
            <div class="coluna-checkbox">
                <label class="item-checkbox"><input type="checkbox" name="aula1" <?php echo (isset($aAtivas['aula1']) && $aAtivas['aula1'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Relógios &
                    Cronomagia</label>
                <label class="item-checkbox"><input type="checkbox" name="aula2" <?php echo (isset($aAtivas['aula2']) && $aAtivas['aula2'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Artes Lunáticas</label>
                <label class="item-checkbox"><input type="checkbox" name="aula3" <?php echo (isset($aAtivas['aula3']) && $aAtivas['aula3'] === 'on') ? 'checked' : ''; ?> <?php echo $readO; ?>> Alquimia do Chá</label>
            </div>
        </div>

        <!-- Campo de texto para listar equipamentos e itens mágicos -->
        <div class="campo-texto">
            <label for="equipamentos">Equipamentos e Itens Mágicos:</label>
            <textarea id="equipamentos" name="equipamentos" rows="2" <?php echo $readO; ?>><?php echo isset($dados['ed']) ? htmlspecialchars($dados['ed']) : ''; ?></textarea>
        </div>


        <div class="campo-textodesas">
            <input type="text" name="casa" value="Chapeleiro" readonly>
        </div>
        <div class="campo-textodesas">
            <input type="text" name="id" value="<?php echo isset($_GET['id']) ? intval($_GET['id']) : 0; ?>" readonly>
        </div>

        <!-- Campo de texto para descrever armas ou ferramentas mágicas -->
        <div class="campo-texto2">
            <label for="arma">Arma / Ferramenta Mágica:</label>
            <textarea id="arma" name="arma" rows="3" <?php echo $readO; ?>><?php echo isset($dados['ad']) ? htmlspecialchars($dados['ad']) : ''; ?></textarea>
        </div>

        <!-- Imagem decorativa da silhueta do coelho no canto inferior -->
        <svg class="icone-chapeleiro" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 64 64"
            style="width: 50px; height: 50px; color: #46563c;">
            <path d="M0 0h64v64H0z" fill="none" />
            <path fill="currentColor"
                d="M61.338 41.881c-1.663-3.873-5.663-4.015-11.069-3.241c.041-9.028 1.562-17.65 4.452-27.072c1.344-3.374-8.67-9.501-22.72-9.567c-14.05.066-24.065 6.192-22.721 9.566c2.873 9.365 4.384 18.047 4.438 27.07c-5.399-.771-9.394-.627-11.057 3.243C-.961 49.077 10.487 62 32 62c21.514 0 32.961-12.923 29.338-20.119m-48.856 5.962s1.357-4.745 1.14-7.254c11.804 10.624 24.954 10.624 36.757 0c.045 2.56 1.139 7.254 1.139 7.254c-11.62 11.057-27.415 11.057-39.036 0" />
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