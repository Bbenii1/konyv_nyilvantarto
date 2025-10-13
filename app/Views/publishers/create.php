<?php
echo <<<HTML
<h2>Kiadó hozzáadása</h2>
<form method='post' action='/publishers'>
    <fieldset>
        <label for="name">Név</label>
        <input type="text" name="name" id="name" required>

        <button type="submit" name="btn-save"><i class="fa fa-save"></i>&nbsp;Mentés</button>
    </fieldset>
</form>
<form method='post' action='/publishers'>
    <input type="hidden" name="_method" value="GET">
    <button type="submit" name="btn-cancel"><i class="fa fa-arrow-left"></i>&nbsp;Vissza</button>
</form>
HTML;