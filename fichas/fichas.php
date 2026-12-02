<?php
session_start();
include('../crud/conectaBD.php');

$busca = '';
$id =  $_SESSION['idUsuario'];
//sql para pesquisar no banco
$sql = "SELECT ficha.id AS id_ficha, tipo_acesso AS ta, personagem.nome AS nome_personagem, casa.nome AS nome_casa 
            FROM jogador 
            JOIN registro ON jogador.id = registro.jogador_id 
            JOIN ficha ON registro.ficha_id = ficha.id 
            JOIN personagem ON ficha.personagem_id = personagem.id 
            JOIN casa ON personagem.casa_id = casa.id 
            WHERE jogador.id = $id
            ORDER BY personagem.nome ASC;";

$fichas = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fichas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        :root {
            --bg-color: #9AB1DD;
            --text-color: #1a1e36;
            --line-color: #1a1e36;
            --font-family: 'Courier New', Courier, monospace;
        }

        body {
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100vh;
            background-color: #F8F9FB;
            font-family: "Playfair Display", serif;
            margin: 0;
        }

        #nav {
            display: flex;
            flex-direction: row;
            justify-content: flex-end;
            width: 100vw;
            height: 25vh;
        }

        #criar {
            line-height: 1.1;
            margin-top: 40px;
            margin-right: 40px;
            font-size: 16px;
            cursor: pointer;
            height: 50px;
            width: 50px;
            text-align: center;
            border-radius: 10px;
            background-color: #F8F9FB;
            border: 1px solid #7854b4;
            outline: 4px solid #F8F9FB;
            color: #2d2d62;
        }

        #voltar {
            position: absolute;
            top: 20px;
            left: 0;
            margin: 10px;
            border: none;
            background-color: transparent;
            cursor: pointer;
        }

        #voltar .ivoltar {
            display: none;
            font-size: 24px;
            font-weight: bold;
            color: var(--text-color);
            text-decoration: none;
        }

        @media (max-width: 900px) {

            #voltar .logo {
                display: none;
            }

            #voltar .ivoltar {
                display: inline-block;
            }

            #voltar {
                width: 40px;
                height: 40px;
                background-color: var(--bg-color);
                border: 2px solid var(--text-color);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 0;
            }
        }

        #conteiner {
            position: relative;
            width: 100vw;
            height: 75vh;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: row;
            overflow-y: auto;
            /* Adiciona a barra de rolagem vertical quando necessário */
            overflow-x: hidden;
            /* Evita rolagem horizontal indesejada */
            padding: 20px 0;
        }

        #fundo {
            position: fixed;
            width: auto;
            height: 70vh;
            opacity: 0.4;
            pointer-events: none;
        }

        #fichas {
            position: relative;
            z-index: 1;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: flex-start;
            gap: 24px;
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
        }

        .card {
            width: 150px;
            height: auto;
            background-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(4px);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(26, 30, 54, 0.1);
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            cursor: pointer;
            text-align: center;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(120, 84, 180, 0.25);
        }

        .card-img-top {
            width: 150px;
            height: 130px;
            object-fit: contain;
        }

        .card-body {
            border-top: 1px solid rgba(120, 84, 180, 0.2);
        }

        .card-title {
            font-size: 0.9rem;
            font-weight: 300;
            color: var(--text-color);
            margin: 0;
        }

        p {
            font-size: 40px;
            margin: 0;
        }
        a{
            text-decoration: none;
        }
        .modal-body {
            display: flex;
            align-items: center;
            justify-content: space-around;
        }

        .modal-body button {
            width: 90px;
            height: 90px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 20%;
        }

        #casaCoelho {
            background-color: #9ab1dd;
        }

        #casaChapeleiro {
            background-color: #b5d699;
        }

        #casaRainha {
            background-color: #f899b0;
        }

        #casaGato {
            background-color: #d593d3;
        }
    </style>
</head>

<body>
    <div id="nav">
        <button id="voltar">
            <a href="../inicio/paginaInicial.php"> <img src="../imagens/logo.jpeg" class="logo"
                    alt="Brasão da Arcane Mirror Academy" height="100px">
                <span class="ivoltar">&#8592;</span>
            </a>
        </button>
        <button id="criar" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
            <p>+</p>
        </button>
    </div>
    <div class="modal" id="staticBackdrop" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Escolha sua casa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <button id="casaRainha">
                        <a href="../fichaCopas/fichaExemp.php"><svg xmlns="http://www.w3.org/2000/svg" width="1em"
                                height="1em" viewBox="0 0 24 24" style="width: 50px; height: 50px; color: #6f2f3f;">
                                <path d="M0 0h24v24H0z" fill="none" />
                                <path fill="currentColor"
                                    d="m12 21.35l-1.45-1.32C5.4 15.36 2 12.27 2 8.5C2 5.41 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.08C13.09 3.81 14.76 3 16.5 3C19.58 3 22 5.41 22 8.5c0 3.77-3.4 6.86-8.55 11.53z" />
                            </svg></a>
                    </button>
                    <button id="casaChapeleiro">
                        <a href="../fichaChapeleiro/fichaExemp.php"> <svg xmlns="http://www.w3.org/2000/svg"
                                width="1em" height="1em" viewBox="0 0 64 64"
                                style="width: 50px; height: 50px; color: #46563c;">
                                <path d="M0 0h64v64H0z" fill="none" />
                                <path fill="currentColor"
                                    d="M61.338 41.881c-1.663-3.873-5.663-4.015-11.069-3.241c.041-9.028 1.562-17.65 4.452-27.072c1.344-3.374-8.67-9.501-22.72-9.567c-14.05.066-24.065 6.192-22.721 9.566c2.873 9.365 4.384 18.047 4.438 27.07c-5.399-.771-9.394-.627-11.057 3.243C-.961 49.077 10.487 62 32 62c21.514 0 32.961-12.923 29.338-20.119m-48.856 5.962s1.357-4.745 1.14-7.254c11.804 10.624 24.954 10.624 36.757 0c.045 2.56 1.139 7.254 1.139 7.254c-11.62 11.057-27.415 11.057-39.036 0" />
                            </svg></a>
                    </button>
                    <button id="casaGato">
                        <a href="../fichaGato/fichaExemp.php"><img src="../imagens/gato.png"
                                alt="Imagem do sorriso do gato" style="width: 50px; height: 50px;"></a>
                    </button>
                    <button id="casaCoelho">
                        <a href="../fichaCoelho/fichaExemp.php"><img src="../imagens/coelho.png"
                                alt="Imagem do coelho" style="width: 60px; height: 60px;"></a>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div id="conteiner">
        <img src="../imagens/arcaneMirrorAcademy.jpeg" alt="Brasão da Arcane Mirror Academy" id="fundo">
        <div id="fichas">
            <?php
            if (mysqli_num_rows($fichas) > 0) {
                // imprime os resultados na tela
                $resp = ' ';
                while ($tupla = mysqli_fetch_assoc($fichas)) {
                    $resp = '<a href ="../ficha' . $tupla["nome_casa"] . '/fichaExemp.php?id=' . $tupla["id_ficha"] . '&ta=' . $tupla["ta"] . '"><div class="card">
                <img src="../imagens/' . $tupla["nome_casa"] . '.jpg" class="card-img-top" alt="Coelho">
                <div class="card-body">
                    <h5 class="card-title">' . $tupla["nome_personagem"] . '</h5>
                </div>
                </div></a>';
                    echo $resp; // Mostra a linha na tela
                    $resp = '';
                }
            } else {
                echo 'Sem fichas, crie uma!';
            }
            ?>

        </div>
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>
<script src="../jquery-4.0.0.min.js"></script>

</html>