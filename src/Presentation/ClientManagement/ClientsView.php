<?php

declare(strict_types=1);

namespace App\Presentation\ClientManagement;

final class ClientsView
{
    /**
     * @param array{
     *   created?: array{id:string,name:string,active:bool},
     *   updated?: string,
     *   error?: string,
     *   recent?: list<array{id:string,name:string,active:bool}>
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
            $c = $model['created'];
            $msg = '<p class="ok">Created client #' . htmlspecialchars($c['id']) . ' — ' . htmlspecialchars($c['name']) . '</p>';
        }

        $recentRows = '';
        foreach ($model['recent'] ?? [] as $c) {
            $recentRows .= '<tr>'
                . '<td>' . htmlspecialchars($c['id']) . '</td>'
                . '<td>' . htmlspecialchars($c['name']) . '</td>'
                . '<td>' . ($c['active'] ? 'yes' : 'no') . '</td>'
                . '</tr>';
        }
        if ('' === $recentRows) {
            $recentRows = '<tr><td colspan="3"><i>No recent clients yet</i></td></tr>';
        }

        return <<<HTML
            <section>
              <h2>Clients</h2>
              {$msg}
              <details open>
                <summary>Create client</summary>
                <form method="post" action="/clients/create">
                  <label>Name <input type="text" name="name" required /></label>
                  <button type="submit">Create</button>
                </form>
              </details>

              <details>
                <summary>Rename client</summary>
                <form method="post" action="/clients/rename">
                  <label>Client ID <input type="text" name="id" required /></label>
                  <label>New name <input type="text" name="name" required /></label>
                  <button type="submit">Rename</button>
                </form>
              </details>

              <details>
                <summary>Deactivate client</summary>
                <form method="post" action="/clients/deactivate">
                  <label>Client ID <input type="text" name="id" required /></label>
                  <button type="submit">Deactivate</button>
                </form>
              </details>

              <h3>Recently touched</h3>
              <table>
                <thead><tr><th>ID</th><th>Name</th><th>Active</th></tr></thead>
                <tbody>
                  {$recentRows}
                </tbody>
              </table>
            </section>
            HTML;
    }
}
