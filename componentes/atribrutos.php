<div class="grupo-animacao">
    <div class="linha-icone">
        <svg id="in" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"
            fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round"
            stroke-linejoin="round">
            <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                stroke-width="2">
                <path
                    d="M3 14c.83.642 2.077 1.017 3.5 1c1.423.017 2.67-.358 3.5-1s2.077-1.017 3.5-1c1.423-.017 2.67.358 3.5 1M8 3a2.4 2.4 0 0 0-1 2a2.4 2.4 0 0 0 1 2m4-4a2.4 2.4 0 0 0-1 2a2.4 2.4 0 0 0 1 2" />
                <path d="M3 10h14v5a6 6 0 0 1-6 6H9a6 6 0 0 1-6-6z" />
                <path d="M16.746 16.726a3 3 0 1 0 .252-5.555" />
            </g>
        </svg>
        <input type="number" name="attr_cafe" value="<?php echo isset($dados['attr_cafe']) ? htmlspecialchars($dados['attr_cafe']) : ''; ?>" <?php echo $readO; ?>>
    </div>
    <!-- Segundo atributo com ícone SVG -->
    <div class="linha-icone">
        <svg id="in2" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 48 48"
            fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round"
            stroke-linejoin="round">
            <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                stroke-width="4">
                <path
                    d="M40 30V15L27.5 7.969m-7 0L8 15v15m3 4.688L24 42l8-4.5l5-2.812M21 18.75l-3 1.75v7l3 1.75L24 31l3-1.75l3-1.75v-7l-3-1.75L24 17zM24 17v-7m6 17l7 4m-19-4l-7 4" />
                <circle cx="24" cy="7" r="3" />
                <circle cx="8" cy="33" r="3" />
                <circle cx="40" cy="33" r="3" />
            </g>
        </svg>
        <input type="number" name="attr_imagi" value="<?php echo isset($dados['attr_imagi']) ? htmlspecialchars($dados['attr_imagi']) : ''; ?>" <?php echo $readO; ?>>
    </div>
    <div class="linha-icone">
        <svg id="in3" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 48 48"
            fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round"
            stroke-linejoin="round">
            <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                stroke-width="4">
                <path
                    d="M8 12a4 4 0 1 0 0-8a4 4 0 0 0 0 8m2 30a6 6 0 1 0 0-12a6 6 0 0 0 0 12m28 2a6 6 0 1 0 0-12a6 6 0 0 0 0 12M22 28a8 8 0 1 0 0-16a8 8 0 0 0 0 16m12-16a4 4 0 1 0 0-8a4 4 0 0 0 0 8"
                    clip-rule="evenodd" />
                <path d="m11 11l4 4m15-3l-2 2m6 19.5L28 26m-14 5l4-4" />
            </g>
        </svg>
        <input type="number" name="attr_caos" value="<?php echo isset($dados['attr_caos']) ? htmlspecialchars($dados['attr_caos']) : ''; ?>" <?php echo $readO; ?>>
    </div>
    <div class="linha-icone">
        <svg id="in4" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 512 512"
            fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round"
            stroke-linejoin="round">
            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                stroke-width="32"
                d="M352.92 80C288 80 256 144 256 144s-32-64-96.92-64c-52.76 0-94.54 44.14-95.08 96.81c-1.1 109.33 86.73 187.08 183 252.42a16 16 0 0 0 18 0c96.26-65.34 184.09-143.09 183-252.42c-.54-52.67-42.32-96.81-95.08-96.81" />
        </svg>
        <input type="number" name="attr_amor" value="<?php echo isset($dados['attr_amor']) ? htmlspecialchars($dados['attr_amor']) : ''; ?>" <?php echo $readO; ?>>
    </div>
</div>