<?php

spl_autoload_register(function ($class) {
    // Convertit Safari\Animaux\Lion -> Safari/Animaux/Lion.php
    $path = __DIR__ . '/' . str_replace('\\', '/', $class) . '.php';

    if (file_exists($path)) {
        require_once $path;
    }
});
