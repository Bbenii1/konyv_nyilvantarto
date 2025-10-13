<?php
echo <<<HTML
<h2>Könyv szerkesztése</h2>
<form method='post' action='/books'>
    <input type="hidden" name="_method" value="PATCH">
    <input type="hidden" name="id" value="{$books->id}">
    <fieldset>
        <label for="title">Cím</label>
        <input type="text" name="title" id="title" value="{$books->title}">
        <br>
        <label for="pages">Oldalak</label>
        <input type="number" name="pages" id="pages" value="{$books->pages}">
        <br>
        <label for="ISBN">ISBN</label>
        <input type="text" name="ISBN" id="ISBN" value="{$books->ISBN}">
        <br>
        <label for="release_year">Kiadás éve</label>
        <input type="number" name="release_year" id="release_year" value="{$books->release_year}">
        <br>
        <label for="language">Nyelv</label>
        <input type="text" name="language" id="language" value="{$books->language}">
        <br>
        <label for="publisher_id">Kiadó ID</label>
        <input type="number" name="publisher_id" id="publisher_id" value="{$books->publisher_id}">
        <br>  
        <label for="author_id">Szerző ID</label>
        <input type="number" name="author_id" id="author_id" value="{$books->author}">
        <br>
        <label for="cover">Borítókép link</label>
        <input type="url" name="cover" id="cover" value="{$books->cover}">
        <br>
        <button type="submit" name="btn-update"><i class="fa fa-save"></i>&nbsp;Mentés</button>
    </fieldset>
</form>

<form method='post' action='/books'>
    <input type="hidden" name="_method" value="GET">
    <button type="submit" name="btn-cancel"><i class="fa fa-arrow-left"></i>&nbsp;Vissza</button>
</form>

HTML;