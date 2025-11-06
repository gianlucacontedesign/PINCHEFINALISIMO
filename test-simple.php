<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Carrito Simple</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .header { background: #333; color: white; padding: 15px; text-align: center; margin-bottom: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .btn { background: #e74c3c; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin: 5px; }
        .btn:hover { background: #c0392b; }
        .btn-clear { background: #666; }
        .btn-clear:hover { background: #555; }
        .btn-secondary { background: #3498db; }
        .btn-secondary:hover { background: #2980b9; }
        .cart-item { background: #f8f9fa; padding: 10px; margin: 5px 0; border-radius: 5px; }
        .success { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px; border-radius: 5px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Test Carrito Simple</h1>
    </div>
    
    <div class="container">
        <div class="card">
            <h2>Agregar Productos al Carrito</h2>
            <p>Usa estos botones para simular productos en el carrito:</p>
            
            <button class="btn" onclick="addProduct('Minimix Ink', 2000)">Agregar Minimix Ink ($2.000)</button>
            <button class="btn" onclick="addProduct('Pedal Económico', 10500)">Agregar Pedal Económico ($10.500)</button>
            <button class="btn" onclick="addProduct('Cable USB', 1500)">Agregar Cable USB ($1.500)</button>
            <button class="btn" onclick="addProduct('Adaptador Jack', 800)">Agregar Adaptador Jack ($800)</button>
            <button class="btn" onclick="addProduct('Fuente de Poder', 3500)">Agregar Fuente de Poder ($3.500)</button>
            
            <div style="margin-top: 20px;">
                <button class="btn-clear" onclick="clearCart()">Limpiar Carrito</button>
                <a href="checkout-minimal.php"><button class="btn-secondary">Ir al Checkout Minimal</button></a>
                <a href="cart.php"><button class="btn-secondary">Ver Carrito Original</button></a>
            </div>
        </div>
        
        <div class="card">
            <h2>Estado Actual del Carrito</h2>
            <div id="cart-status">
                <?php
                $variables = ['cart', 'shopping_cart', 'carrito', 'cart_items', 'items', 'shopping_cart_items'];
                $encontrados = [];
                
                foreach ($variables as $var) {
                    if (isset($_SESSION[$var]) && is_array($_SESSION[$var]) && !empty($_SESSION[$var])) {
                        $encontrados[] = $var;
                    }
                }
                
                if (empty($encontrados)) {
                    echo '<p style="color: #666;">No hay productos en el carrito.</p>';
                } else {
                    echo '<div class="success">';
                    echo '<strong>Variables con datos:</strong> ' . implode(', ', $encontrados) . '<br>';
                    foreach ($encontrados as $var) {
                        echo $var . ': ' . count($_SESSION[$var]) . ' elementos<br>';
                    }
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </div>
    
    <script>
        function addProduct(nombre, precio) {
            // Crear objeto de producto
            const producto = {
                id: Date.now() + Math.random(),
                name: nombre,
                price: precio,
                quantity: 1
            };
            
            // Intentar agregar a diferentes variables posibles
            fetch('add-to-cart.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({product: producto, variable: 'cart'})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Producto agregado: ' + nombre);
                    location.reload();
                } else {
                    // Si falla, intentar agregar manualmente a sesión
                    addManually(nombre, precio);
                }
            })
            .catch(error => {
                console.log('Error, agregando manualmente');
                addManually(nombre, precio);
            });
        }
        
        function addManually(nombre, precio) {
            // Agregar directamente a la sesión usando sessionStorage como workaround
            const cartData = JSON.parse(localStorage.getItem('test_cart') || '[]');
            cartData.push({
                id: Date.now() + Math.random(),
                name: nombre,
                price: precio,
                quantity: 1
            });
            localStorage.setItem('test_cart', JSON.stringify(cartData));
            alert('Producto agregado (modo manual): ' + nombre);
            location.reload();
        }
        
        function clearCart() {
            if (confirm('¿Limpiar todos los datos de carrito?')) {
                fetch('clear-cart.php', {method: 'POST'})
                .then(response => response.json())
                .then(data => {
                    localStorage.removeItem('test_cart');
                    alert('Carrito limpiado');
                    location.reload();
                })
                .catch(error => {
                    localStorage.removeItem('test_cart');
                    alert('Carrito limpiado (modo manual)');
                    location.reload();
                });
            }
        }
    </script>
</body>
</html>
