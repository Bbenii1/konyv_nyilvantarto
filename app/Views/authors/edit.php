<?php
echo <<<HTML
<h2>Szerző szerkesztése</h2>

<form method='post' action='/authors'>
    <input type="hidden" name="_method" value="PATCH">
    <input type="hidden" name="id" value="{$authors->id}">
    <fieldset>
        <label for="name">Név</label>
        <input type="text" name="name" id="name" value="{$authors->name}">
        <br>
        <label for="description">Leírás</label>
        <textarea name="description" id="description" style="width: 100%; height: 200px;">{$authors->description}</textarea>
        </fieldset>
        <button type="submit" name="btn-update"><i class="fa fa-save"></i>&nbsp;Mentés</button>
</form>

<form method='post' action='/authors'>
    <input type="hidden" name="_method" value="GET">
    <button type="submit" name="btn-cancel"><i class="fa fa-arrow-left"></i>&nbsp;Vissza</button>
</form>

HTML;