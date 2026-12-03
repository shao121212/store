<?php
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/consumo_inventario.php';

session_start();
header('Content-Type: application/json; charset=utf-8');

function respondWithJson(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respondWithJson(405, ['error' => 'Método no permitido.']);
}

$rawBody = file_get_contents('php://input');
try {
    $payload = json_decode($rawBody, true, 512, JSON_THROW_ON_ERROR);
} catch (JsonException $exception) {
    respondWithJson(400, ['error' => 'La solicitud no contiene JSON válido.']);
}

$sessionToken = $_SESSION['csrf_token'] ?? '';
$requestToken = is_array($payload) ? ($payload['csrf_token'] ?? '') : '';
if (!is_string($requestToken) || $sessionToken === '' || !hash_equals($sessionToken, $requestToken)) {
    respondWithJson(403, ['error' => 'La sesión expiró. Recarga la página e inténtalo de nuevo.']);
}

$saveAddress = $payload['save_address'] ?? false;
if (!is_bool($saveAddress)) {
    respondWithJson(422, ['error' => 'La opción para guardar la dirección no es válida.']);
}
if ($saveAddress && !isset($_SESSION['customer_id'])) {
    respondWithJson(403, ['error' => 'Inicia sesión para guardar una dirección en tu cuenta.']);
}

$paymentMethod = $payload['payment_method'] ?? '';
if (!is_string($paymentMethod) || !in_array($paymentMethod, ['tarjeta', 'oxxo', 'transferencia', 'efectivo'], true)) {
    respondWithJson(422, ['error' => 'Selecciona un método de pago válido.']);
}
if ($paymentMethod === 'efectivo' && $saveAddress) {
    respondWithJson(422, ['error' => 'No se puede guardar una dirección para un pedido de recogida en sucursal.']);
}

$shippingLimits = [
    'email' => 254,
    'full_name' => 120,
    'phone' => 25,
    'address' => 255,
    'address_line2' => 255,
    'city' => 100,
    'state' => 100,
    'postal_code' => 20,
    'notes' => 500,
];
$shipping = array_fill_keys(array_keys($shippingLimits), '');
if ($paymentMethod !== 'efectivo') {
    $shippingInput = $payload['shipping'] ?? null;
    if (!is_array($shippingInput)) {
        respondWithJson(422, ['error' => 'Completa tus datos de envío antes de confirmar el pedido.']);
    }

    foreach ($shippingLimits as $field => $limit) {
        $value = $shippingInput[$field] ?? '';
        if (!is_string($value)) {
            respondWithJson(422, ['error' => 'Hay un dato de envío no válido.']);
        }

        $value = trim($value);
        if (mb_strlen($value, 'UTF-8') > $limit) {
            respondWithJson(422, ['error' => 'Uno de los datos de envío es demasiado largo.']);
        }
        $shipping[$field] = $value;
    }

    foreach (['email', 'full_name', 'phone', 'address', 'city', 'state', 'postal_code'] as $requiredField) {
        if ($shipping[$requiredField] === '') {
            respondWithJson(422, ['error' => 'Completa todos los campos obligatorios de envío.']);
        }
    }
    if (filter_var($shipping['email'], FILTER_VALIDATE_EMAIL) === false) {
        respondWithJson(422, ['error' => 'Escribe un correo electrónico válido.']);
    }
    if (!preg_match('/^[+0-9()\-\s]{7,25}$/', $shipping['phone'])) {
        respondWithJson(422, ['error' => 'Escribe un número de teléfono válido.']);
    }
}

$requestedItems = $payload['items'] ?? null;
if (!is_array($requestedItems) || $requestedItems === [] || count($requestedItems) > 100) {
    respondWithJson(422, ['error' => 'El carrito está vacío o contiene demasiados productos.']);
}

$quantities = [];
foreach ($requestedItems as $requestedItem) {
    if (
        !is_array($requestedItem)
        || !isset($requestedItem['id'], $requestedItem['quantity'])
        || !is_string($requestedItem['id'])
        || !preg_match('/^[a-f0-9]{64}$/', $requestedItem['id'])
        || !is_int($requestedItem['quantity'])
        || $requestedItem['quantity'] < 1
        || $requestedItem['quantity'] > 99
    ) {
        respondWithJson(422, ['error' => 'Hay un producto o cantidad no válida en el carrito.']);
    }

    $id = $requestedItem['id'];
    $quantities[$id] = ($quantities[$id] ?? 0) + $requestedItem['quantity'];
    if ($quantities[$id] > 99) {
        respondWithJson(422, ['error' => 'La cantidad máxima por producto es 99.']);
    }
}

try {
    $database = getDatabaseConnection();
    $catalog = [];
    foreach (getMenuProducts($database, true) as $product) {
        $catalog[$product['id']] = $product;
    }

    $saleItems = [];
    $totalCents = 0;
    foreach ($quantities as $id => $quantity) {
        if (!isset($catalog[$id])) {
            respondWithJson(422, ['error' => 'Uno de los productos ya no está disponible. Recarga el menú.']);
        }

        $product = $catalog[$id];
        $unitCents = (int) round($product['price'] * 100);
        $lineCents = $unitCents * $quantity;
        $totalCents += $lineCents;
        $saleItems[] = [
            'product' => $product,
            'quantity' => $quantity,
            'unit_cents' => $unitCents,
            'line_cents' => $lineCents,
        ];
    }

    $database->beginTransaction();
    applyRecipeConsumption($database, $saleItems);

    $insertSale = $database->prepare(
        'INSERT INTO ventas (total, metodo_pago, estado_pago)
         VALUES (:total, :payment_method, :payment_status)'
    );
    $insertSale->execute([
        'total' => number_format($totalCents / 100, 2, '.', ''),
        'payment_method' => $paymentMethod,
        'payment_status' => 'pendiente',
    ]);
    $saleId = (int) $database->lastInsertId();

    if ($paymentMethod !== 'efectivo') {
        $insertShipping = $database->prepare(
            'INSERT INTO venta_envios
                (venta_id, correo, nombre_completo, telefono, direccion, direccion_detalle, ciudad, estado, codigo_postal, indicaciones)
             VALUES
                (:sale_id, :email, :full_name, :phone, :address, :address_line2, :city, :state, :postal_code, :notes)'
        );
        $insertShipping->execute([
            'sale_id' => $saleId,
            'email' => $shipping['email'],
            'full_name' => $shipping['full_name'],
            'phone' => $shipping['phone'],
            'address' => $shipping['address'],
            'address_line2' => $shipping['address_line2'],
            'city' => $shipping['city'],
            'state' => $shipping['state'],
            'postal_code' => $shipping['postal_code'],
            'notes' => $shipping['notes'],
        ]);
    }

    if ($saveAddress) {
        $saveCustomerAddress = $database->prepare(
            'INSERT INTO direcciones_clientes
                (cliente_id, nombre_completo, telefono, direccion, direccion_detalle, ciudad, estado, codigo_postal, indicaciones)
             VALUES
                (:customer_id, :full_name, :phone, :address, :address_line2, :city, :state, :postal_code, :notes)
             ON DUPLICATE KEY UPDATE
                nombre_completo = VALUES(nombre_completo),
                telefono = VALUES(telefono),
                direccion = VALUES(direccion),
                direccion_detalle = VALUES(direccion_detalle),
                ciudad = VALUES(ciudad),
                estado = VALUES(estado),
                codigo_postal = VALUES(codigo_postal),
                indicaciones = VALUES(indicaciones)'
        );
        $saveCustomerAddress->execute([
            'customer_id' => (int) $_SESSION['customer_id'],
            'full_name' => $shipping['full_name'],
            'phone' => $shipping['phone'],
            'address' => $shipping['address'],
            'address_line2' => $shipping['address_line2'],
            'city' => $shipping['city'],
            'state' => $shipping['state'],
            'postal_code' => $shipping['postal_code'],
            'notes' => $shipping['notes'],
        ]);
    }

    $insertDetail = $database->prepare(
        'INSERT INTO venta_detalles
            (venta_id, categoria, producto, descripcion, cantidad, precio_unitario, subtotal)
         VALUES
            (:sale_id, :category, :product, :description, :quantity, :unit_price, :subtotal)'
    );

    foreach ($saleItems as $item) {
        $product = $item['product'];
        $insertDetail->execute([
            'sale_id' => $saleId,
            'category' => $product['category'],
            'product' => $product['name'],
            'description' => $product['details'],
            'quantity' => $item['quantity'],
            'unit_price' => number_format($item['unit_cents'] / 100, 2, '.', ''),
            'subtotal' => number_format($item['line_cents'] / 100, 2, '.', ''),
        ]);
    }

    if (isset($_SESSION['customer_id'])) {
        $clearCart = $database->prepare('DELETE FROM carrito_clientes WHERE cliente_id = :customer_id');
        $clearCart->execute(['customer_id' => (int) $_SESSION['customer_id']]);
    }

    $database->commit();
    respondWithJson(201, [
        'sale_id' => $saleId,
        'total' => number_format($totalCents / 100, 2, '.', ''),
        'payment_method' => $paymentMethod,
        'payment_status' => 'pendiente',
    ]);
} catch (InventoryStockException $exception) {
    if (isset($database) && $database->inTransaction()) {
        $database->rollBack();
    }
    respondWithJson(409, ['error' => $exception->getMessage()]);
} catch (InventoryConsumptionConfigurationException $exception) {
    if (isset($database) && $database->inTransaction()) {
        $database->rollBack();
    }
    error_log('No se pudo calcular el consumo de inventario de Sugar Cat: ' . $exception->getMessage());
    respondWithJson(500, ['error' => 'No se pudo calcular el consumo de ingredientes. El pedido no se guardó.']);
} catch (PDOException $exception) {
    if (isset($database) && $database->inTransaction()) {
        $database->rollBack();
    }
    error_log('No se pudo registrar la venta de Sugar Cat: ' . $exception->getMessage());
    respondWithJson(500, ['error' => 'No se pudo guardar el pedido. Verifica la base de datos e inténtalo de nuevo.']);
}