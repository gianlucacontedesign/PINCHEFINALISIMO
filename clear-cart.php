<?php
session_start();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $variables = ['cart', 'shopping_cart', 'carrito', 'cart_items', 'items', 'shopping_cart_items'];
    
    foreach ($variables as $var) {
        unset($_SESSION[$var]);
    }
    
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
}
?>
