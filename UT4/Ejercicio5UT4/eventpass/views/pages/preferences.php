<h1>Preferencias de interfaz</h1>

<form method="post">
    <p>
        <label for="theme">Tema visual:</label>
        <select name="theme" id="theme">
            <option value="claro" <?= $prefs['theme'] === 'claro' ? 'selected' : '' ?>>Claro</option>
            <option value="oscuro" <?= $prefs['theme'] === 'oscuro' ? 'selected' : '' ?>>Oscuro</option>
        </select>
    </p>

    <p>
        <label for="size">Tamaño de interfaz:</label>
        <select name="size" id="size">
            <option value="normal" <?= $prefs['size'] === 'normal' ? 'selected' : '' ?>>Normal</option>
            <option value="compacto" <?= $prefs['size'] === 'compacto' ? 'selected' : '' ?>>Compacto</option>
        </select>
    </p>

    <button type="submit" name="action" value="save">Guardar preferencias</button>
    <button type="submit" name="action" value="reset">Restablecer valores por defecto</button>
</form>