<?php

declare(strict_types=1);

namespace App\Core;

use App\Core\{Database, Manager};

class Controller
{
    protected Database $database;
    protected Manager $manager;
    private array $redirects;

    public function __construct()
    {
        $this->redirects = require(REDIRECTS_FILE);
    }

    public function setManager(): void
    {
        if (!isset($this->manager)) {
            $this->database = new Database();
            $this->manager = new Manager($this->database);

            $this->database->connect();
        }
    }

    public function getManager(): Manager
    {
        $this->setManager();

        return $this->manager;
    }

    public function redirectToRoute(string $route): array
    {
        if (isset($this->redirects[$route])) {
            $path = $this->redirects[$route];
        } else {
            $path = '/';
        }

        return array('redirection' => true, 'path' => $path);
    }
}
