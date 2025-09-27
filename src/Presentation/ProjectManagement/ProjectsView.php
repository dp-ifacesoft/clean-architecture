<?php

declare(strict_types=1);

namespace App\Presentation\ProjectManagement;

final class ProjectsView
{
    /**
     * @param array{
     *   created?: array{id:string,clientId:string,name:string,active:bool},
     *   updated?: string,
     *   error?: string,
     *   recent?: list<array{id:string,clientId:string,name:string,active:bool}>
     * } $model
     */
    public function render(array $model): string
    {
        $msg = '';
        if (isset($model['error'])) {
            $msg = '<p class="err">' . htmlspecialchars($model['error']) . '</p>';
        } elseif (isset($model['updated'])) {
            $msg = '<p class="ok">' . htmlspecialchars($model['updated']) . '</p>';
        } elseif (isset($model['created'])) {
            $p = $model['created'];
            $msg = '<p class="ok">Created project #' . htmlspecialchars($p['id']) . ' — ' . htmlspecialchars($p['name']) . '</p>';
        }

        $recentRows = '';
        foreach ($model['recent'] ?? [] as $p) {
            $recentRows .= '<tr>'
                . '<td>' . htmlspecialchars($p['id']) . '</td>'
                . '<td>' . htmlspecialchars($p['clientId']) . '</td>'
                . '<td>' . htmlspecialchars($p['name']) . '</td>'
                . '<td>' . ($p['active'] ? 'yes' : 'no') . '</td>'
                . '</tr>';
        }
        if ('' === $recentRows) {
            $recentRows = '<tr><td colspan="4"><i>No recent projects yet</i></td></tr>';
        }

        return <<<HTML
            <section>
              <h2>Projects</h2>
              {$msg}
              <details open>
                <summary>Create project</summary>
                <form method="post" action="/projects/create">
                  <label>Client ID <input type="text" name="clientId" required /></label>
                  <label>Name <input type="text" name="name" required /></label>
                  <button type="submit">Create</button>
                </form>
              </details>

              <details>
                <summary>Rename project</summary>
                <form method="post" action="/projects/rename">
                  <label>Project ID <input type="text" name="id" required /></label>
                  <label>New name <input type="text" name="name" required /></label>
                  <button type="submit">Rename</button>
                </form>
              </details>

              <details>
                <summary>Deactivate project</summary>
                <form method="post" action="/projects/deactivate">
                  <label>Project ID <input type="text" name="id" required /></label>
                  <button type="submit">Deactivate</button>
                </form>
              </details>

              <h3>Recently touched</h3>
              <table>
                <thead><tr><th>ID</th><th>Client ID</th><th>Name</th><th>Active</th></tr></thead>
                <tbody>
                  {$recentRows}
                </tbody>
              </table>
            </section>
            HTML;
    }
}
