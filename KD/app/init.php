<?php

// Gunakan __DIR__ untuk path absolut agar tidak tergantung dari mana script dipanggil (public/index.php)

// Config (../config/config.php dari folder app/)
require_once __DIR__ . '/../config/config.php';

// Core Classes
require_once __DIR__ . '/core/App.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/core/Database.php';

// Autoload Models
spl_autoload_register(function($className) {
    // Path ke models: app/models/
    $file = __DIR__ . '/models/' . $className . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});
