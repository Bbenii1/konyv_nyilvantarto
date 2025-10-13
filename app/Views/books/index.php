<?php
use App\Models\BookModel;

$tableBody = "";
foreach ($books as $book) {
    $publisher = $book->publisher_name ?? '';
    $authors = $book->authors ?? '';
    $tableBody .= <<<HTML
            <tr>
                <td>{$book->title}</td>
                <td>{$book->pages}</td>
                <td>{$book->ISBN}</td>
                <td>{$book->release_year}</td>
                <td>{$book->language}</td>
                <td>{$publisher}</td>
                <td>{$authors}</td>
                <td ><img style="width: 100px" src="{$book->cover}" alt="cover"></td>
                <td class='flex float-right'>
                    <form method='post' action='/books/edit'>
                        <input type='hidden' name='id' value='{$book->id}'>
                        <button type='submit' name='btn-edit' title='Módosít'><i class='fa fa-edit'></i></button>
                    </form>
                    <form method='post' action='/books'>
                        <input type='hidden' name='id' value='{$book->id}'>    
                        <input type='hidden' name='_method' value='DELETE'>
                        <button type='submit' name='btn-del' title='Töröl'><i class='fa fa-trash trash'></i></button>
                    </form>
                </td>
            </tr>
            HTML;
}

$html = <<<HTML
        <table class='book-table'>
            <thead>
                <tr>
                    <th>Cím</th>
                    <th>Oldalak</th>
                    <th>ISBN</th>
                    <th>Kiadás éve</th>
                    <th>Nyelv</th>
                    <th>Kiadó</th>
                    <th>Szerzők</th>
                    <th>Borító</th>
                    <th>
                        <form method='post' action='/books/create'>
                            <button type="submit" name='btn-plus' title='Új' style="padding:6px 10px; font-size:14px">
                                <i class='fa fa-plus plus'></i>&nbsp;Új</button>
                        </form>
                    </th>
                </tr>
            </thead>
             <tbody>%s</tbody>
            <tfoot>
            </tfoot>
        </table>
        HTML;

if (!isset($filters)) $filters = [];
if (!isset($authors)) $authors = [];
if (!isset($publishers)) $publishers = [];
if (!isset($languages)) $languages = [];
if (!isset($years)) $years = [];
echo "<form method='get' action='/books' style='margin-bottom:20px; display:flex; gap:10px; flex-wrap:wrap;'>
    <input type='text' name='title' placeholder='Cím' value='" . htmlspecialchars($filters['title'] ?? '') . "' style='min-width:120px;'>
    <select name='author_id'>
        <option value=''>Szerző</option>";
foreach ($authors as $author) {
    $selected = ($filters['author_id'] ?? '') == $author->id ? 'selected' : '';
    echo "<option value='{$author->id}' $selected>" . htmlspecialchars($author->name) . "</option>";
}
echo "</select>
    <select name='publisher_id'>
        <option value=''>Kiadó</option>";
foreach ($publishers as $publisher) {
    $selected = ($filters['publisher_id'] ?? '') == $publisher->id ? 'selected' : '';
    echo "<option value='{$publisher->id}' $selected>" . htmlspecialchars($publisher->name) . "</option>";
}
echo "</select>
    <select name='language'>
        <option value=''>Nyelv</option>";
foreach ($languages as $lang) {
    $selected = ($filters['language'] ?? '') == $lang ? 'selected' : '';
    echo "<option value='" . htmlspecialchars($lang) . "' $selected>" . htmlspecialchars($lang) . "</option>";
}
echo "</select>
    <select name='release_year'>
        <option value=''>Kiadás éve</option>";
foreach ($years as $year) {
    $selected = ($filters['release_year'] ?? '') == $year ? 'selected' : '';
    echo "<option value='" . htmlspecialchars($year) . "' $selected>" . htmlspecialchars($year) . "</option>";
}
echo "</select>
    <button type='submit'>Szűrés</button>
    <a href='/books' style='padding:6px 12px; background:#eee; border-radius:4px; text-decoration:none;'>Alaphelyzet</a>
</form>";

echo sprintf($html, $tableBody);
