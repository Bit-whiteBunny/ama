<div class="campo-linha">
    <label for="nome">Nome:</label>
    <input type="text" id="nome" name="nome" value="<?php echo isset($dados['np']) ? htmlspecialchars($dados['np']) : ''; ?>" <?php echo $readO; ?>>
</div>

<!-- Campo para inserir a idade do personagem -->
<div class="campo-linha">
    <label for="idade">Idade:</label>
    <input type="text" id="idade" name="idade" value="<?php echo isset($dados['idade']) ? htmlspecialchars($dados['idade']) : ''; ?>" <?php echo $readO; ?>>
</div>

<!-- Campo para inserir o ano escolar ou período -->
<div class="campo-linha">
    <label for="ano">Ano:</label>
    <input type="text" id="ano" name="ano" placeholder="(1º, 2º, 3º...)" value="<?php echo isset($dados['serie']) ? htmlspecialchars($dados['serie']) : ''; ?>" <?php echo $readO; ?>>
</div>

<!-- Área de texto para descrição física e personalidade -->
<div class="campo-texto">
    <label for="descricao">Descrição Física/Personalidade:</label>
    <textarea id="descricao" name="descricao" rows="3" <?php echo $readO; ?>><?php echo isset($dados['pd']) ? htmlspecialchars($dados['pd']) : ''; ?></textarea>
</div>