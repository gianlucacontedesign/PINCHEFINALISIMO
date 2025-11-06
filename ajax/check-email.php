<?php
/**
 * AJAX Endpoint - Verificar disponibilidad de email
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/class.database.php';
require_once __DIR__ . '/../includes/class.customer.php';

header('Content-Type: application/json');

// Obtener email del query string
$email = $_GET['email'] ?? '';

// Validar formato de email
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['available' => false, 'message' => 'Email inválido']);
    exit;
}

// Verificar disponibilidad
$customerModel = new Customer();
$exists = $customerModel->emailExists($email);

echo json_encode([
    'available' => !$exists,
    'message' => $exists ? 'Email ya registrado' : 'Email disponible'
]);
