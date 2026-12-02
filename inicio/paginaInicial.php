<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagina de início</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="aparenceInicio.css">
</head>

<body>
    <div id="atalhos">
        <button>
            <a href="../livroDeRegras/livro.php"><svg id="in"
                    xmlns="http://www.w3.org/2000/svg" width="3em" height="3em" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                    <!--  <path d="M0 0h24v24H0z" fill="none" /> -->
                    <path
                        d="M19 3.25H6.75a2.43 2.43 0 0 0-2.5 2.35V18a2.85 2.85 0 0 0 2.94 2.75H19a.76.76 0 0 0 .75-.75V4a.76.76 0 0 0-.75-.75m-.75 16H7.19A1.35 1.35 0 0 1 5.75 18a1.35 1.35 0 0 1 1.44-1.25h11.06Zm0-4H7.19a3 3 0 0 0-1.44.37V5.6a.94.94 0 0 1 1-.85h11.5Z" />
                    <path
                        d="M8.75 8.75h6.5a.75.75 0 0 0 0-1.5h-6.5a.75.75 0 0 0 0 1.5m0 3.5h6.5a.75.75 0 0 0 0-1.5h-6.5a.75.75 0 0 0 0 1.5" />
                </svg>

            </a>
            Regras
        </button>
        <button>
            <a href="../fichas/fichas.php"><svg id="in2" xmlns="http://www.w3.org/2000/svg"
                    width="3em" height="3em" viewBox="0 0 32 32" fill="none"
                    stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
             <!--        <path d="M0 0h32v32H0z" fill="none" /> -->
                    <g fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 9h4m-4 7h12m-12 4h12m-12 4h4m-6 5h16a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v22a2 2 0 0 0 2 2" />
                        <circle cx="22" cy="9" r=".5" fill="currentColor" />
                    </g>
                </svg>
            </a>
            Fichas
        </button>
        <button>
            <a href="../dashboard/dastela.php"><svg id="in3" xmlns="http://www.w3.org/2000/svg"
                    width="3em" height="3em" viewBox="0 0 32 32" fill="none"
                    stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
             <!--        <path d="M0 0h32v32H0z" fill="none" /> -->
                    <g fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 9h4m-4 7h12m-12 4h12m-12 4h4m-6 5h16a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v22a2 2 0 0 0 2 2" />
                        <circle cx="22" cy="9" r=".5" fill="currentColor" />
                    </g>
                </svg>
            </a>
            Relátorios
        </button>
    </div>
    <img src="../imagens/arcaneMirrorAcademy.jpeg" alt="Brasão da Arcane Mirror Academy" id="brasao">

    <script src="../jquery-4.0.0.min.js"></script>
    <script src="../jquery.drawsvg.min.js"></script>
    <script>
        var livroSVG = $('#in').drawsvg({ duration: 1200 });
        var fichaSVG = $('#in2').drawsvg({ duration: 1200 });
        var relatorioSVG = $('#in3').drawsvg({ duration: 1200 });
        
        livroSVG.drawsvg('animate');
        fichaSVG.drawsvg('animate');
        relatorioSVG.drawsvg('animate');
    </script>
    <a href="../configuracoes/configUserAMA.php" id="config"><svg xmlns="http://www.w3.org/2000/svg" width="40px" height="40px" style="color: #2d2d62;"
            viewBox="0 0 36 36">
            <path d="M0 0h36v36H0z" fill="none" />
            <path fill="currentColor"
                d="M18.1 11c-3.9 0-7 3.1-7 7s3.1 7 7 7s7-3.1 7-7s-3.1-7-7-7m0 12c-2.8 0-5-2.2-5-5s2.2-5 5-5s5 2.2 5 5s-2.2 5-5 5"
                class="clr-i-outline clr-i-outline-path-1" />
            <path fill="currentColor"
                d="m32.8 14.7l-2.8-.9l-.6-1.5l1.4-2.6c.3-.6.2-1.4-.3-1.9l-2.4-2.4c-.5-.5-1.3-.6-1.9-.3l-2.6 1.4l-1.5-.6l-.9-2.8C21 2.5 20.4 2 19.7 2h-3.4c-.7 0-1.3.5-1.4 1.2L14 6c-.6.1-1.1.3-1.6.6L9.8 5.2c-.6-.3-1.4-.2-1.9.3L5.5 7.9c-.5.5-.6 1.3-.3 1.9l1.3 2.5c-.2.5-.4 1.1-.6 1.6l-2.8.9c-.6.2-1.1.8-1.1 1.5v3.4c0 .7.5 1.3 1.2 1.5l2.8.9l.6 1.5l-1.4 2.6c-.3.6-.2 1.4.3 1.9l2.4 2.4c.5.5 1.3.6 1.9.3l2.6-1.4l1.5.6l.9 2.9c.2.6.8 1.1 1.5 1.1h3.4c.7 0 1.3-.5 1.5-1.1l.9-2.9l1.5-.6l2.6 1.4c.6.3 1.4.2 1.9-.3l2.4-2.4c.5-.5.6-1.3.3-1.9l-1.4-2.6l.6-1.5l2.9-.9c.6-.2 1.1-.8 1.1-1.5v-3.4c0-.7-.5-1.4-1.2-1.6m-.8 4.7l-3.6 1.1l-.1.5l-.9 2.1l-.3.5l1.8 3.3l-2 2l-3.3-1.8l-.5.3q-1.05.6-2.1.9l-.5.1l-1.1 3.6h-2.8l-1.1-3.6l-.5-.1l-2.1-.9l-.5-.3l-3.3 1.8l-2-2l1.8-3.3l-.3-.5Q8 22.05 7.7 21l-.1-.5L4 19.4v-2.8l3.4-1l.2-.5c.2-.8.5-1.5.9-2.2l.3-.5l-1.7-3.3l2-2l3.2 1.8l.5-.3c.7-.4 1.4-.7 2.2-.9l.5-.2L16.6 4h2.8l1.1 3.5l.5.2q1.05.3 2.1.9l.5.3l3.3-1.8l2 2l-1.8 3.3l.3.5q.6 1.05.9 2.1l.1.5l3.6 1.1z"
                class="clr-i-outline clr-i-outline-path-2" />
            <path fill="none" d="M0 0h36v36H0z" />
        </svg>
    </a>
</body>

</html>
