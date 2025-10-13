<?php
echo <<<HTML
<h2>Szerző hozzáadása</h2>
<form method='post' action='/authors'>
    <fieldset>
        <label for="name">Név</label>
        <input type="text" name="name" id="name" required>
        <br>
        <label for="description">Leírás</label>
        <textarea name="description" id="description" style="width: 100%; height: 200px;"></textarea>
        <button type="submit" name="btn-save"><i class="fa fa-save"></i>&nbsp;Mentés</button>
    </fieldset>
</form>
<form method='post' action='/authors'>
    <input type="hidden" name="_method" value="GET">
    <button type="submit" name="btn-cancel"><i class="fa fa-arrow-left"></i>&nbsp;Vissza</button>
</form>
HTML;