<?php

/*$html = <<<HTML
<table>
<thead>
    <tr>
        <th>#</th>
        <th>Tantárgy</th>
        <th>
            <form action="/subjects/create" method="post">
                <button type="submit" name="btn-plus" title="Új">Új</button>
            </form>
        </th>
    </tr>
</thead>
<tbody>%s</tbody>
<tfoot></tfoot>
</table>
HTML;*/
use App\Models\AuthorModel;

$tableBody = "";
foreach ($authors as $author) {
    $tableBody .= <<<HTML
            <tr>
                <td>{$author->name}</td>
                <td>{$author->description}</td>
                
                <td class='flex float-right'>
                    <form method='post' action='/authors/edit'>
                        <input type='hidden' name='id' value='{$author->id}'>
                        <button type='submit' name='btn-edit' title='Módosít'><i class='fa fa-edit'></i></button>
                    </form>
                    <form method='post' action='/authors'>
                        <input type='hidden' name='id' value='{$author->id}'>    
                        <input type='hidden' name='_method' value='DELETE'>
                        <button type='submit' name='btn-del' title='Töröl'><i class='fa fa-trash trash'></i></button>
                    </form>
                </td>
            </tr>
            HTML;
}

$html = <<<HTML
        <table class='author-table'>
            <thead>
                <tr>
                    <th>Név</th>
                    <th>Leírás</th>
                    <th>
                        <form method='post' action='/authors/create'>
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

echo sprintf($html, $tableBody);
