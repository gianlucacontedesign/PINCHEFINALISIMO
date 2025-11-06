<?php
/**
 * Autoload de clases
 * Pinche Supplies - Sistema de E-commerce
 */

// Autoload de clases desde la carpeta /classes
spl_autoload_register(function ($class_name) {
    $file = ROOT_PATH . '/classes/' . $class_name . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Autoload de clases desde /includes con prefijo class.
spl_autoload_register(function ($class_name) {
    $file = INCLUDES_PATH . '/class.' . strtolower($class_name) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});
