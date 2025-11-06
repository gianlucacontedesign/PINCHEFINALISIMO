<?php
session_start();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (isset($input['product'])) {
        $product = $input['product'];
        
        // Intentar agregar a diferentes variables posibles
        $variables = ['cart', 'shopping_cart', 'carrito', 'cart_items', 'items', 'shopping_cart_items'];
        
        foreach ($variables as $var) {
            if (!isset($_SESSION[$var])) {
                $_SESSION[$var] = [];
            }
            
            if (is_array($_SESSION[$var])) {
                // Verificar si ya existe el producto
                $exists = false;
                foreach ($_SESSION[$var] as &$existingProduct) {
                    if ($existingProduct['name'] === $product['name']) {
                        $existingProduct['quantity']++;
                        $exists = true;
                        break;
                    }
                }
                
                if (!$exists) {
                    $_SESSION[$var][] = $product;
                }
                
                echo json_encode(['success' => true, 'variable' => $var]);
                exit;
            }
        }
    }
}

echo json_encode(['success' => false, 'error' => 'No se pudo agregar el producto']);
?>
