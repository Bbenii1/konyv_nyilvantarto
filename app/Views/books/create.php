<?php
echo <<<HTML
<h2>Könyv hozzáadása</h2>
<form method='post' action='/books'>
    <fieldset>
        <label for="title">Cím</label>
        <input type="text" name="title" id="title" required>
        <br>
        <label for="pages">Oldalak</label>
        <input type="number" name="pages" id="pages" min="1">
        <br>
        <label for="ISBN">ISBN</label>
        <input type="text" name="ISBN" id="ISBN">
        <br>
        <label for="release_year">Kiadás éve</label>
        <input type="number" name="release_year" id="release_year" min="0">
        <br>
        <label for="language">Nyelv</label>
        <input type="text" name="language" id="language">
        <br>
        <label for="publisher_id">Kiadó ID</label>
        <input type="number" name="publisher_id" id="publisher_id" min="1">
        <br>
        <label for="cover">Borítókép link</label>
        <input type="url" name="cover" id="cover">
        <br>
        <button type="submit" name="btn-save"><i class="fa fa-save"></i>&nbsp;Mentés</button>
    </fieldset>
</form>
<form method='post' action='/books'>
    <input type="hidden" name="_method" value="GET">
    <button type="submit" name="btn-cancel"><i class="fa fa-arrow-left"></i>&nbsp;Vissza</button>
</form>
HTML;