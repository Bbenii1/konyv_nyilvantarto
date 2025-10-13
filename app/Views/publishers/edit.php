<?php
echo <<<HTML
<h2>Kiadó szerkesztése</h2>
<form method='post' action='/publishers'>
    <input type="hidden" name="_method" value="PATCH">
    <input type="hidden" name="id" value="{$publishers->id}">
    <fieldset>
        <label for="name">Név</label>
        <input type="text" name="name" id="name" value="{$publishers->name}">

        <button type="submit" name="btn-update"><i class="fa fa-save"></i>&nbsp;Mentés</button>
    </fieldset>
</form>

<form method='post' action='/publishers'>
    <input type="hidden" name="_method" value="GET">
    <button type="submit" name="btn-cancel"><i class="fa fa-arrow-left"></i>&nbsp;Vissza</button>
</form>
HTML;