<div class="grupo-pv-pe">
    <div class="item-pv-pe">
        <label for="pv">PV =</label>
        <input type="number" min="1" id="pv" name="pv" value="<?php echo isset($dados['pv']) ? htmlspecialchars($dados['pv']) : ''; ?>" <?php echo $readO; ?>>
    </div>
    <div class="item-pv-pe">
        <label for="pe">PE =</label>
        <input type="number" min="1" id="pe" name="pe" value="<?php echo isset($dados['pe']) ? htmlspecialchars($dados['pe']) : ''; ?>" <?php echo $readO; ?>>
    </div>
</div>