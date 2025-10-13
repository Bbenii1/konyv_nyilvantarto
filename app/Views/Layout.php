<?php

namespace App\Views;

class Layout
{
    public static function header($title = "Könyvek"):void
    {
        echo <<<HTML
                <!doctype html>
                <html lang="en">
                <head>
                <meta charset="UTF-8">
                             <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
                                         <meta http-equiv="X-UA-Compatible" content="ie=edge">
                             <title>$title</title>
                             <link rel="stylesheet" href="../css/style.css">
                             <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css">
                </head>
                <body>
            HTML;
        self::navbar();
        self::handleMessage();
        echo "<div class='container'>";
    }

    public static function handleMessage():void{
        //TODO
    }

    public static function navbar():void
    {
        echo <<<HTML
                <nav class="navbar">
                    <div class="button-list">
                        <a href="/"><button title="Kezdőlap">Kezdőlap</button></a>
                        <a href="/books"><button title="Könyvek">Könyvek</button></a>
                        <a href="/authors"><button title="Szerzők">Szerzők</button></a>
                        <a href="/publishers"><button title="Kiadók">Kiadók</button></a>

                    </div>
                </nav>
                HTML;
    }

    public static function footer():void
    {
        echo <<<HTML
                </div>
                    <footer>
                        <hr>
                        <p>2025 &copy; Szlonkai Benedek</p>
                    </footer>
                </body>
                </html>
                HTML;
    }
}