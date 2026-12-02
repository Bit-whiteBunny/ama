<?php
include('../crud/conectaBD.php');

// 1. Listagem simples (Jogadores)
$sqlList = 'SELECT username as n from jogador';
$resul = mysqli_query($conexao, $sqlList);

// 2. Group By e Função Agregada (Contagem de personagens por casa)
$sqlCasa = 'SELECT casa.id, casa.nome as casa_nome, count(personagem.id) as numPer from personagem inner join casa on (casa.id = casa_id) group by casa.id';
$resul2 = mysqli_query($conexao, $sqlCasa);

// 3. Consulta Aninhada / Subconsulta (Habilidades ativas com EXISTS)
$sqlHabi = 'SELECT p.id, p.nome as pNome FROM personagem p
WHERE EXISTS (
    SELECT 1 
    FROM habilidade h 
    WHERE h.personagem_id = p.id AND h.ativa = "on"
);';
$resul3 = mysqli_query($conexao, $sqlHabi);

// 4. Junção Simples (Personagem e nome da casa)
$sqlNomeCasa = 'SELECT 
    p.id AS personagem_id,
    p.nome AS nome_personagem,
    c.nome AS nome_casa
FROM 
    personagem p
INNER JOIN casa c ON (p.casa_id = c.id)';
$resul4 = mysqli_query($conexao, $sqlNomeCasa);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arcane Mirror Academy - Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <style>
        body {
            background-color: #F4F5F7;
            font-family: 'Playfair Display', serif;
            color: #2c3e50;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        #nav {
            padding: 2rem 0;
            text-align: center;
            background: linear-gradient(to bottom, #ffffff, #F4F5F7);
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 2rem;
        }

        h1 {
            font-weight: 800;
            font-size: 2.8rem;
            letter-spacing: 1px;
            color: #1a202c;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: transform 0.2s ease-in-out;
            background-color: #ffffff;
        }

        .card:hover {
            transform: translateY(-4px);
        }

        .card-title {
            font-weight: 700;
            color: #2d3748;
            border-bottom: 2px solid #edf2f7;
            padding-bottom: 0.5rem;
            margin-bottom: 1rem;
        }

        .scrollable-card {
            max-height: 300px;
            overflow-y: auto;
        }

        .badge-custom {
            background-color: #edf2f7;
            color: #4a5568;
            font-weight: 600;
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
            display: inline-block;
            margin-bottom: 0.4rem;
            width: 100%;
            text-align: left;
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
        <h1>Arcane Mirror Academy</h1>
        <p class="text-muted">Painel de Relatórios</p>
    </div>

    <div class="container pb-5">
        <div class="row g-4">

            <!-- Card 1: Lista Simples de Jogadores -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100">
                    <div class="card-body scrollable-card">
                        <h5 class="card-title"> Jogadores</h5>
                        <?php
                        if ($resul && mysqli_num_rows($resul) > 0) {
                            while ($tupla = mysqli_fetch_assoc($resul)) {
                                echo '<div class="badge-custom"> ' . htmlspecialchars($tupla['n']) . '</div>';
                            }
                        } else {
                            echo '<p class="text-muted">Sem Jogadores!</p>';
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Card 2: Consulta Aninhada (Habilidades Ativas) -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100">
                    <div class="card-body scrollable-card">
                        <h5 class="card-title"> Habilidades Ativas</h5>
                        <?php
                        if ($resul3 && mysqli_num_rows($resul3) > 0) {
                            while ($tupla = mysqli_fetch_assoc($resul3)) {
                                echo '<div class="badge-custom"> ' . htmlspecialchars($tupla['pNome']) . '</div>';
                            }
                        } else {
                            echo '<p class="text-muted">Sem Personagens com hab. ativas</p>';
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Card 3: Group By e Função Agregada (Casa Mais Escolhida) -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title"> Casa em Destaque</h5>
                        <?php
                        if ($resul2 != null && mysqli_num_rows($resul2) > 0) {
                            $nomeMais = '';
                            $maisPer = 0;
                            while ($tupla = mysqli_fetch_assoc($resul2)) {
                                if ($tupla['numPer'] > $maisPer) {
                                    $maisPer = $tupla['numPer'];
                                    $nomeMais = $tupla['casa_nome'];
                                }
                            }
                            if ($nomeMais != '') {
                                echo '<img src="../imagens/' . htmlspecialchars($nomeMais) . '.jpg" class="img-fluid rounded mb-3" alt="Brasão da Casa" style="max-height: 120px;">' .
                                    '<h6 class="fw-bold text-primary">' . htmlspecialchars($nomeMais) . '</h6>' .
                                    '<p class="text-muted small">Com ' . intval($maisPer) . ' personagens</p>';
                            } else {
                                echo '<p class="text-muted">Sem fichas!</p>';
                            }
                        } else {
                            echo '<p class="text-muted">Sem fichas!</p>';
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Card 4: Junção Simples (Personagem & Nome da Casa) -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100">
                    <div class="card-body scrollable-card">
                        <h5 class="card-title"> Personagem & Casa</h5>
                        <?php
                        if ($resul4 && mysqli_num_rows($resul4) > 0) {
                            while ($tupla = mysqli_fetch_assoc($resul4)) {
                                echo '<div class="badge-custom">';
                                echo '<strong>' . htmlspecialchars($tupla['nome_personagem']) . '</strong><br>';
                                echo '<small class="text-muted">Casa: ' . htmlspecialchars($tupla['nome_casa']) . '</small>';
                                echo '</div>';
                            }
                        } else {
                            echo '<p class="text-muted">Nenhum personagem encontrado</p>';
                        }
                        ?>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    <script src="../jquery-4.0.0.min.js"></script>
    <script src="../jquery.drawsvg.min.js"></script>
</body>

</html>
