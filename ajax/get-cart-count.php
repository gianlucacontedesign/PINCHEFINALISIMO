<?php
/**
 * AJAX Endpoint: Obtener cantidad de items en el carrito
 * Devuelve JSON con el conteo total de productos
 */

require_once __DIR__ . '/../config/config.php';
header('Content-Type: application/json');

// La sesión ya fue iniciada en config.php

// Calcular total de items en el carrito
$cartCount = 0;

if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        if (isset($item['quantity'])) {
            $cartCount += (int)$item['quantity'];
        }
    }
}

// Devolver respuesta JSON
echo json_encode([
    'success' => true,
    'count' => $cartCount
]);
