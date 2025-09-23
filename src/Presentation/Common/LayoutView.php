<?php

declare(strict_types=1);

namespace App\Presentation\Common;

final class LayoutView
{
    /**
     * @param array{title:string, content:string} $model
     */
    public function render(array $model): string
    {
        $title = htmlspecialchars($model['title']);
        $content = $model['content'];

        return <<<HTML
            <!doctype html>
            <html lang="en">
            <head>
              <meta charset="utf-8"/>
              <meta name="viewport" content="width=device-width, initial-scale=1"/>
              <title>{$title}</title>
              <style>
                body{font-family: system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, Arial, sans-serif; margin: 2rem;}
                header{margin-bottom: 1rem;}
                nav a{margin-right: .75rem;}
                form{margin: .5rem 0; padding: .75rem; border: 1px solid #ddd; border-radius: 6px;}
                input, select{padding: .4rem;}
                .ok{color: #0a0;}
                .err{color: #a00;}
                table{border-collapse: collapse;}
                th,td{border:1px solid #ddd; padding:.4rem .6rem;}
              </style>
            </head>
            <body>
            <header>
              <h1>Clean Architecture / DDD — Demo</h1>
              <nav>
                <a href="?">Home</a>
                <a href="?action=clients">Clients</a>
                <a href="?action=projects">Projects</a>
              </nav>
            </header>
            <main>
              {$content}
            </main>
            </body>
            </html>
            HTML;
    }
}
