<?php

abstract class BaseViewModel
{
    abstract public function renderList(string $viewPath): string;

    abstract public function renderForm(string $viewPath, ?int $id = null): string;

    /**
     * Render a pure HTML view template wrapped inside layout.html via str_replace data binding.
     */
    protected function renderView(
        string $viewPath,
        string $pageTitle,
        array $bindings,
        string $activeEntity = ''
    ): string {
        $template = (string) file_get_contents($viewPath);
        $content = str_replace(array_keys($bindings), array_values($bindings), $template);

        $layoutPath = dirname($viewPath) . '/layout.html';
        $layout = (string) file_get_contents($layoutPath);

        $layoutBindings = [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{content}}' => $content,
            '{{nav_penyelenggara_active}}' => $activeEntity === 'penyelenggara' ? 'active' : '',
            '{{nav_beasiswa_active}}' => $activeEntity === 'beasiswa' ? 'active' : '',
            '{{nav_mahasiswa_active}}' => $activeEntity === 'mahasiswa' ? 'active' : '',
            '{{nav_pendaftaran_active}}' => $activeEntity === 'pendaftaran' ? 'active' : '',
        ];

        return str_replace(array_keys($layoutBindings), array_values($layoutBindings), $layout);
    }

    /**
     * Sanitize output for safe HTML binding.
     */
    protected function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Build standard Edit and Delete action links for a table row.
     */
    protected function buildRowActions(string $entity, int $id, string $confirmMessage): string
    {
        $safeEntity = $this->escape($entity);
        $safeMessage = $this->escape($confirmMessage);

        return "<a class=\"action-link action-edit\" href=\"index.php?entity={$safeEntity}&action=edit&id={$id}\">Edit</a>"
            . "<a class=\"action-link action-delete\" href=\"index.php?entity={$safeEntity}&action=delete&id={$id}\" onclick=\"return confirm('{$safeMessage}');\">Hapus</a>";
    }
}
