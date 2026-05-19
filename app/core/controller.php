<?php
// app/Core/Controller.php

namespace App\Core;

class Controller
{
    protected function render($view, $data = array())
    {
        extract($data);
        $viewFile = __DIR__ . '/../Views/' . $view . '.php';
        if (file_exists($viewFile)) {
            include $viewFile;
        }
    }

    protected function renderAuth($view, $data = array())
    {
        extract($data);
        $viewFile = __DIR__ . '/../Views/' . $view . '.php';
        if (file_exists($viewFile)) {
            include $viewFile;
        }
    }
}