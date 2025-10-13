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
foreach ($publishers as $publisher) {
    $tableBody .= <<<HTML
            <tr>
                <td>{$publisher->name}</td>
                
                <td>
                    <form method='post' action='/publishers/edit'>
                        <input type='hidden' name='id' value='{$publisher->id}'>
                        <button type='submit' name='btn-edit' title='Módosít'><i class='fa fa-edit'></i></button>
                    </form>
                    <form method='post' action='/publishers'>
                        <input type='hidden' name='id' value='{$publisher->id}'>    
                        <input type='hidden' name='_method' value='DELETE'>
                        <button type='submit' name='btn-del' title='Töröl'><i class='fa fa-trash trash'></i></button>
                    </form>
                </td>
            </tr>
            HTML;
}

$html = <<<HTML
        <table class='publisher-table'>
            <thead>
                <tr>
                    <th>Név</th>
                    <th>
                        <form method='post' action='/publishers/create'>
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
