<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * @property IncomingRequest $request
 */
abstract class BaseController extends Controller
{
    /**
     * @var list<string>
     */
    protected $helpers = ['form', 'url'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    /**
     * Render a page inside the shared layout.
     *
     * @param array<string, mixed> $data
     */
    protected function render(string $view, array $data = [], bool $sidebar = false): string
    {
        return view('layouts/header', $data)
            . ($sidebar ? view('layouts/sidebar', $data) : '')
            . view($view, $data)
            . view('layouts/footer', $data);
    }

    protected function userId(): int
    {
        return (int) session('id');
    }
}
