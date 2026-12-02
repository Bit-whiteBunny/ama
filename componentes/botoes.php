<button id="rolar" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
    <span id="ii">Rolar dados</span> <span class="irolar"><svg xmlns="http://www.w3.org/2000/svg" width="1em"
            height="1em" viewBox="0 0 16 16">
            <path d="M0 0h16v16H0z" fill="none" />
            <path fill="#000"
                d="M3 0a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V3a3 3 0 0 0-3-3zm1 5.5a1.5 1.5 0 1 1 0-3a1.5 1.5 0 0 1 0 3m8 0a1.5 1.5 0 1 1 0-3a1.5 1.5 0 0 1 0 3m1.5 6.5a1.5 1.5 0 1 1-3 0a1.5 1.5 0 0 1 3 0M12 9.5a1.5 1.5 0 1 1 0-3a1.5 1.5 0 0 1 0 3M5.5 12a1.5 1.5 0 1 1-3 0a1.5 1.5 0 0 1 3 0M4 9.5a1.5 1.5 0 1 1 0-3a1.5 1.5 0 0 1 0 3" />
        </svg>
    </span></button>

<div class="modal" id="staticBackdrop" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Vamos rolar os Dados!</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="perg"><label for="num_dados">Número de dados d6</label> <input type="number" name=""
                        id="num" min="1" onkeydown="if(event.key==='-') event.preventDefault();"> <button
                        class="rolar" onclick="rolar()">Rolar!</button></div>
                <div id="result">
                </div>
            </div>
        </div>
    </div>
</div>

<button <?php echo $eOcul; ?> id="compartilhar" class="btn btn-primary" type="button" data-bs-toggle="offcanvas"
    data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
    <span id="is">Compartilhar ficha</span>
    <span class="ishare"><svg xmlns="http://www.w3.org/2000/svg" width="2em" height="2em" viewBox="0 0 24 24">
            <path d="M0 0h24v24H0z" fill="none" />
            <path fill="#000"
                d="M20.336 3.221L3.873 8.71a.35.35 0 0 0-.027.654l6.05 2.593a.2.2 0 0 0 .196-.021l5.931-4.238c.184-.13.41.096.28.28l-4.238 5.931a.2.2 0 0 0-.02.195l2.592 6.05a.35.35 0 0 0 .654-.026L20.78 3.664a.35.35 0 0 0-.443-.443" />
        </svg>
    </span>
</button>

<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasExampleLabel">Compartilhar!</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div>
            O sistema de compartilhar fichas gera uma cópia de sua ficha a quem você escolheu compartilhar, essa
            pessoa não pode modificar a ficha.
        </div>
        <div class="dropdown mt-3">
            <form id="from-compar" action="../crud/compartilhar.php" method="$_POSTs">
                <label for="">Usuário</label><input type="text" name="nomeJog"> <br>
                <div class="campo-textodesas">
                    <input type="text" name="id" value="<?php echo isset($_GET['id']) ? intval($_GET['id']) : 0; ?>" readonly>
                </div>
                <button type="submit" id="compar" form="from-compar">
                    Compartilhar
                </button>
            </form>
        </div>
    </div>
</div>

<button <?php echo $eOcul; ?> id="printar" class="btn btn-primary" onclick="window.print()">
    <span id="iprint">Imprimir</span> <span class="iprint"><svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16">
            <path d="M0 0h16v16H0z" fill="none" />
            <path fill="#000" d="M4 3.5A1.5 1.5 0 0 1 5.5 2h5A1.5 1.5 0 0 1 12 3.5V4h1a2 2 0 0 1 2 2v4.5a1.5 1.5 0 0 1-1.5 1.5H12v.5a1.5 1.5 0 0 1-1.5 1.5h-5A1.5 1.5 0 0 1 4 12.5V12H2.5A1.5 1.5 0 0 1 1 10.5V6a2 2 0 0 1 2-2h1zm7 0a.5.5 0 0 0-.5-.5h-5a.5.5 0 0 0-.5.5V4h6zm-6 7v2a.5.5 0 0 0 .5.5h5a.5.5 0 0 0 .5-.5v-2a.5.5 0 0 0-.5-.5h-5a.5.5 0 0 0-.5.5" />
        </svg>
    </span></button>

<button <?php echo $eOcul; ?> type="submit" id="envio" form="from-ficha" class="btn btn-primary">
    <span id="isave">Salvar</span> <span class="isave"><svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16">
            <path d="M0 0h16v16H0z" fill="none" />
            <path fill="#000" d="M8.5 1.5A1.5 1.5 0 0 1 10 0h4a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h6c-.314.418-.5.937-.5 1.5v7.793L4.854 6.646a.5.5 0 1 0-.708.708l3.5 3.5a.5.5 0 0 0 .708 0l3.5-3.5a.5.5 0 0 0-.708-.708L8.5 9.293z" />
        </svg>
    </span>
</button>
<div class="campo-textodesas">
    <form action="../crud/excluirFicha.php" id="from-fichaexclui">
        <input type="text" name="id" value="<?php echo isset($_GET['id']) ? intval($_GET['id']) : 0; ?>" readonly>
    </form>
</div>
<button <?php echo $eOcul; ?> type="submit" id="exclui" form="from-fichaexclui" class="btn btn-primary">
    <span id="iex">Excluir</span> <span class="iexclui"><svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
            <path d="M0 0h24v24H0z" fill="none" />
            <path fill="#000" d="M10 2.25a.75.75 0 0 0-.75.75v.75H5a.75.75 0 0 0 0 1.5h14a.75.75 0 0 0 0-1.5h-4.25V3a.75.75 0 0 0-.75-.75zm0 8.4a.75.75 0 0 1 .75.75v7a.75.75 0 0 1-1.5 0v-7a.75.75 0 0 1 .75-.75m4.75.75a.75.75 0 0 0-1.5 0v7a.75.75 0 0 0 1.5 0z" />
            <path fill="#000" fill-rule="evenodd" d="M5.991 7.917a.75.75 0 0 1 .746-.667h10.526a.75.75 0 0 1 .746.667l.2 1.802c.363 3.265.363 6.56 0 9.826l-.02.177a2.85 2.85 0 0 1-2.44 2.51a27 27 0 0 1-7.498 0a2.85 2.85 0 0 1-2.44-2.51l-.02-.177a44.5 44.5 0 0 1 0-9.826zm1.417.833l-.126 1.134a43 43 0 0 0 0 9.495l.02.177a1.35 1.35 0 0 0 1.157 1.191c2.35.329 4.733.329 7.082 0a1.35 1.35 0 0 0 1.157-1.19l.02-.178c.35-3.155.35-6.34 0-9.495l-.126-1.134z" clip-rule="evenodd" />
        </svg>
    </span>
</button>