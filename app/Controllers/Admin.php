<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class Admin extends BaseController
{
    /**
     * Map of allowed pages to their legacy view files.
     * Keeping AdminLTE views under the existing /application tree for now.
     *
     * @var array<string, string>
     */
    private array $pageMap = [
        'dashboard' => 'application/views/modules/dashboard.php',
        'domains'   => 'application/views/modules/domains.php',
        'tasks'     => 'application/views/modules/tasks.php',
        'models'    => 'application/views/modules/models.php',
        'routing'   => 'application/views/modules/routing.php',
        'usage'     => 'application/views/modules/usage.php',
    ];

    public function index(): string
    {
        $page = strtolower((string) ($this->request->getGet('page') ?? 'dashboard'));
        return $this->renderPage($page);
    }

    public function page(string $page = 'dashboard'): string
    {
        return $this->renderPage($page);
    }

    private function renderPage(string $page): string
    {
        $page = strtolower($page);
        if (! isset($this->pageMap[$page])) {
            throw PageNotFoundException::forPageNotFound("Page {$page}");
        }

        // Ensure URL helper is available; common.php will only define base_url if missing.
        helper('url');
        require_once ROOTPATH . 'application/helpers/common.php';

        $viewPath = ROOTPATH . $this->pageMap[$page];
        ob_start();
        include $viewPath;
        return ob_get_clean();
    }
}
