<?php
require_once __DIR__ . '/database.php';

session_start();

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function respondWithJson(int $status, array $data): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function readJsonPayload(): array
{
    try {
        $payload = json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        respondWithJson(400, ['error' => 'La solicitud no contiene JSON válido.']);
    }

    if (!is_array($payload)) {
        respondWithJson(400, ['error' => 'La solicitud no contiene datos válidos.']);
    }

    return $payload;
}

function requireValidCsrfToken(array $payload): void
{
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    $requestToken = $payload['csrf_token'] ?? '';

    if (!is_string($requestToken) || $sessionToken === '' || !hash_equals($sessionToken, $requestToken)) {
        respondWithJson(403, ['error' => 'La sesión expiró. Recarga la página e inténtalo de nuevo.']);
    }
}

function parseCartItems(mixed $items): array
{
    if (!is_array($items) || count($items) > 100) {
        respondWithJson(422, ['error' => 'El carrito contiene productos no válidos.']);
    }

    $quantities = [];
    foreach ($items as $item) {
        if (
            !is_array($item)
            || !isset($item['id'], $item['quantity'])
            || !is_string($item['id'])
            || !preg_match('/^[a-f0-9]{64}$/', $item['id'])
            || !is_int($item['quantity'])
            || $item['quantity'] < 1
            || $item['quantity'] > 99
        ) {
            respondWithJson(422, ['error' => 'Hay un producto o cantidad no válida en el carrito.']);
        }

        $quantities[$item['id']] = ($quantities[$item['id']] ?? 0) + $item['quantity'];
        if ($quantities[$item['id']] > 99) {
            respondWithJson(422, ['error' => 'La cantidad máxima por producto es 99.']);
        }
    }

    return $quantities;
}

function saveCustomerCart(PDO $database, int $customerId, array $quantities): void
{
    $database->prepare('DELETE FROM carrito_clientes WHERE cliente_id = :customer_id')
        ->execute(['customer_id' => $customerId]);

    $insert = $database->prepare(
        'INSERT INTO carrito_clientes (cliente_id, producto_id, cantidad)
         VALUES (:customer_id, :product_id, :quantity)'
    );

    foreach ($quantities as $productId => $quantity) {
        $insert->execute([
            'customer_id' => $customerId,
            'product_id' => $productId,
            'quantity' => $quantity,
        ]);
    }
}

function getCustomerCart(PDO $database, int $customerId): array
{
    $statement = $database->prepare(
        'SELECT producto_id, cantidad
         FROM carrito_clientes
         WHERE cliente_id = :customer_id'
    );
    $statement->execute(['customer_id' => $customerId]);

    $quantities = [];
    foreach ($statement->fetchAll() as $row) {
        $quantities[$row['producto_id']] = (int) $row['cantidad'];
    }

    $catalog = [];
    foreach (getMenuProducts($database) as $product) {
        $catalog[$product['id']] = $product;
    }

    $items = [];
    foreach ($quantities as $productId => $quantity) {
        if (isset($catalog[$productId])) {
            $items[] = array_merge($catalog[$productId], ['quantity' => $quantity]);
        }
    }

    return $items;
}

if (isset($_GET['action'])) {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET' || $_GET['action'] !== 'cart') {
        header('Allow: GET');
        respondWithJson(405, ['error' => 'Método no permitido.']);
    }

    if (!isset($_SESSION['customer_id'])) {
        respondWithJson(401, ['error' => 'Inicia sesión para consultar tu carrito.']);
    }

    try {
        $database = getDatabaseConnection();
        respondWithJson(200, ['items' => getCustomerCart($database, (int) $_SESSION['customer_id'])]);
    } catch (PDOException $exception) {
        error_log('No se pudo cargar el carrito de Sugar Cat: ' . $exception->getMessage());
        respondWithJson(500, ['error' => 'No se pudo cargar tu carrito. Verifica la base de datos e inténtalo de nuevo.']);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = readJsonPayload();
    requireValidCsrfToken($payload);
    $action = $payload['action'] ?? '';

    if ($action === 'logout') {
        unset($_SESSION['customer_id'], $_SESSION['customer_username'], $_SESSION['customer_email']);
        session_regenerate_id(true);
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        respondWithJson(200, ['logged_out' => true]);
    }

    if ($action === 'save_cart' && !isset($_SESSION['customer_id'])) {
        respondWithJson(401, ['error' => 'Inicia sesión para guardar tu carrito.']);
    }

    try {
        $database = getDatabaseConnection();

        if ($action === 'save_cart') {
            $quantities = parseCartItems($payload['items'] ?? null);
            $catalogIds = array_fill_keys(
                array_column(getMenuProducts($database), 'id'),
                true
            );
            foreach ($quantities as $productId => $_quantity) {
                if (!isset($catalogIds[$productId])) {
                    respondWithJson(422, ['error' => 'Uno de los productos ya no está disponible. Recarga el menú.']);
                }
            }

            $database->beginTransaction();
            saveCustomerCart($database, (int) $_SESSION['customer_id'], $quantities);
            $database->commit();
            respondWithJson(200, ['saved' => true]);
        }

        if ($action !== 'register' && $action !== 'login') {
            respondWithJson(400, ['error' => 'La acción solicitada no es válida.']);
        }

        $guestQuantities = parseCartItems($payload['items'] ?? []);
        $catalog = [];
        foreach (getMenuProducts($database) as $product) {
            $catalog[$product['id']] = $product;
        }
        foreach ($guestQuantities as $productId => $_quantity) {
            if (!isset($catalog[$productId])) {
                respondWithJson(422, ['error' => 'Uno de los productos de tu carrito ya no está disponible. Recarga la tienda e inténtalo de nuevo.']);
            }
        }

        if ($action === 'register') {
            $email = $payload['email'] ?? '';
            $username = $payload['username'] ?? '';
            $password = $payload['password'] ?? '';
            $confirmPassword = $payload['confirm_password'] ?? '';

            if (!is_string($email) || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
                respondWithJson(422, ['error' => 'Escribe un correo electrónico válido.']);
            }
            if (!is_string($username) || !preg_match('/^[\p{L}\p{N}_.-]{3,30}$/u', $username)) {
                respondWithJson(422, ['error' => 'El nombre de usuario debe tener entre 3 y 30 letras o números.']);
            }
            if (!is_string($password) || strlen($password) < 8 || strlen($password) > 72) {
                respondWithJson(422, ['error' => 'La contraseña debe tener entre 8 y 72 caracteres.']);
            }
            if (!is_string($confirmPassword) || !hash_equals($password, $confirmPassword)) {
                respondWithJson(422, ['error' => 'Las contraseñas no coinciden.']);
            }

            $database->beginTransaction();
            try {
                $insertCustomer = $database->prepare(
                    'INSERT INTO cuentas_clientes (email, username, password_hash)
                     VALUES (:email, :username, :password_hash)'
                );
                $insertCustomer->execute([
                    'email' => $email,
                    'username' => $username,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                ]);
                $customerId = (int) $database->lastInsertId();
            } catch (PDOException $exception) {
                $database->rollBack();
                if ($exception->getCode() === '23000') {
                    respondWithJson(409, ['error' => 'Ese correo o nombre de usuario ya está registrado.']);
                }
                throw $exception;
            }
        } else {
            $identifier = $payload['identifier'] ?? '';
            $password = $payload['password'] ?? '';
            if (!is_string($identifier) || trim($identifier) === '' || !is_string($password)) {
                respondWithJson(422, ['error' => 'Escribe tu correo o nombre de usuario y contraseña.']);
            }
            $identifier = trim($identifier);

            $findCustomer = $database->prepare(
                'SELECT id, email, username, password_hash
                 FROM cuentas_clientes
                 WHERE email = :email OR username = :username
                 LIMIT 1'
            );
            $findCustomer->execute(['email' => $identifier, 'username' => $identifier]);
            $customer = $findCustomer->fetch();
            if (!$customer || !password_verify($password, $customer['password_hash'])) {
                respondWithJson(401, ['error' => 'El correo, usuario o contraseña son incorrectos.']);
            }

            $customerId = (int) $customer['id'];
            $email = $customer['email'];
            $username = $customer['username'];
            $database->beginTransaction();
        }

        $quantities = [];
        $existingCart = $database->prepare(
            'SELECT producto_id, cantidad
             FROM carrito_clientes
             WHERE cliente_id = :customer_id'
        );
        $existingCart->execute(['customer_id' => $customerId]);
        foreach ($existingCart->fetchAll() as $item) {
            $productId = $item['producto_id'];
            if (isset($catalog[$productId])) {
                $quantities[$productId] = (int) $item['cantidad'];
            }
        }

        foreach ($guestQuantities as $productId => $quantity) {
            $quantities[$productId] = min(99, ($quantities[$productId] ?? 0) + $quantity);
        }
        saveCustomerCart($database, $customerId, $quantities);
        $database->commit();

        session_regenerate_id(true);
        $_SESSION['customer_id'] = $customerId;
        $_SESSION['customer_username'] = $username;
        $_SESSION['customer_email'] = $email;
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        respondWithJson(200, [
            'authenticated' => true,
            'username' => $username,
        ]);
    } catch (PDOException $exception) {
        if (isset($database) && $database->inTransaction()) {
            $database->rollBack();
        }
        error_log('No se pudo procesar la cuenta de Sugar Cat: ' . $exception->getMessage());
        respondWithJson(500, ['error' => 'No se pudo procesar la solicitud. Verifica la base de datos e inténtalo de nuevo.']);
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET, POST');
    http_response_code(405);
    exit('Método no permitido.');
}

$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$isAuthenticated = isset($_SESSION['customer_id']);
$username = $_SESSION['customer_username'] ?? '';
$csrfToken = $escape($_SESSION['csrf_token']);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fff7fa">
    <title>Mi cuenta | Sugar Cat</title>
    <style>
        :root {
            color-scheme: light;
            font-family: "Trebuchet MS", Arial, sans-serif;
            color: #392733;
            background: #fff7fa;
        }
        * { box-sizing: border-box; }
        .account-card [hidden] { display: none !important; }
        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 28px 16px;
            background:
                radial-gradient(circle at 12% 18%, rgba(237, 131, 182, .12), transparent 25%),
                radial-gradient(circle at 90% 85%, rgba(237, 131, 182, .13), transparent 26%),
                #fff7fa;
        }
        a { color: inherit; }
        .account-card {
            width: min(100%, 440px);
            padding: 28px;
            border: 1px solid #f0cadd;
            border-radius: 24px;
            background: #fff;
            box-shadow: 0 18px 55px rgba(104, 57, 82, .11);
        }
        .brand {
            display: grid;
            justify-items: center;
            gap: 8px;
            margin: 0 0 22px;
            color: #d95c99;
            font: 900 1.15rem Georgia, serif;
            letter-spacing: .08em;
            text-decoration: none;
            text-transform: uppercase;
        }
        .brand img { width: 92px; height: 92px; object-fit: contain; }
        h1 { margin: 0; font: 700 1.55rem Georgia, serif; text-align: center; }
        .intro { margin: 9px 0 23px; color: #806875; line-height: 1.5; text-align: center; }
        .tabs { display: grid; grid-template-columns: 1fr 1fr; gap: 7px; margin-bottom: 20px; }
        .tab {
            padding: 10px;
            border: 1px solid #efc8da;
            border-radius: 999px;
            background: #fff;
            color: #806875;
            cursor: pointer;
        }
        .tab[aria-selected="true"] { border-color: #d95c99; background: #ffe3f1; color: #8d315f; font-weight: 700; }
        form { display: grid; gap: 13px; }
        .field { display: grid; gap: 6px; color: #65515d; font-size: .88rem; font-weight: 700; }
        .field input {
            width: 100%;
            min-height: 48px;
            padding: 11px 15px;
            border: 1px solid #eadde3;
            border-radius: 999px;
            outline: 0;
            background: #f3f4ef;
            color: #392733;
            font: inherit;
            font-weight: 400;
        }
        .field input:focus { border-color: #d95c99; box-shadow: 0 0 0 3px rgba(217, 92, 153, .13); }
        .submit, .continue, .logout {
            min-height: 48px;
            padding: 11px 16px;
            border: 0;
            border-radius: 999px;
            background: #d95c99;
            color: #fff;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }
        .continue { display: block; text-align: center; text-decoration: none; }
        .submit:hover, .continue:hover, .logout:hover { background: #b9407b; }
        .submit:disabled, .logout:disabled { opacity: .65; cursor: wait; }
        .message { min-height: 1.3em; margin: 12px 0 0; color: #a43555; font-size: .9rem; text-align: center; }
        .footer { margin: 22px 0 0; color: #806875; text-align: center; }
        .footer a { color: #b9407b; font-weight: 700; }
        .account-summary { margin: 22px 0; padding: 18px; border-radius: 16px; background: #fff1f7; text-align: center; }
        .account-summary p { margin: 6px 0; }
        .logout { width: 100%; margin-top: 12px; background: #806875; }
        @media (max-width: 480px) { .account-card { padding: 23px 18px; } }
    </style>
</head>
<body data-authenticated="<?= $isAuthenticated ? 'true' : 'false' ?>" data-csrf-token="<?= $csrfToken ?>">
    <main class="account-card">
        <a class="brand" href="index2.php" aria-label="Sugar Cat, volver a la tienda">
            <img src="cat-doodle.png" alt="">
            <span>Sugar Cat</span>
        </a>
        <?php if ($isAuthenticated): ?>
            <h1>¡Qué gusto verte!</h1>
            <p class="intro">Tu cuenta y los productos que guardaste en el carrito están listos.</p>
            <div class="account-summary">
                <p>Sesión iniciada como</p>
                <strong><?= $escape($username) ?></strong>
            </div>
            <a class="continue" href="index2.php">Volver a la tienda</a>
            <button class="logout" id="logout-button" type="button">Cerrar sesión</button>
            <p class="message" id="form-message" role="status" aria-live="polite"></p>
        <?php else: ?>
            <h1 id="form-title">Tu siguiente antojo comienza aquí</h1>
            <p class="intro" id="form-intro">Crea una cuenta para guardar tus datos y tu carrito.</p>
            <div class="tabs" role="tablist" aria-label="Acceso a tu cuenta">
                <button class="tab" id="register-tab" type="button" role="tab" aria-selected="true" aria-controls="register-panel">Crear cuenta</button>
                <button class="tab" id="login-tab" type="button" role="tab" aria-selected="false" aria-controls="login-panel">Iniciar sesión</button>
            </div>
            <form id="register-panel" role="tabpanel" aria-labelledby="register-tab" novalidate>
                <label class="field">Correo electrónico
                    <input name="email" type="email" autocomplete="email" maxlength="254" required>
                </label>
                <label class="field">Nombre de usuario
                    <input name="username" type="text" autocomplete="username" minlength="3" maxlength="30" required>
                </label>
                <label class="field">Contraseña
                    <input name="password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required>
                </label>
                <label class="field">Confirma tu contraseña
                    <input name="confirm_password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required>
                </label>
                <button class="submit" type="submit">Crear cuenta</button>
            </form>
            <form id="login-panel" role="tabpanel" aria-labelledby="login-tab" hidden novalidate>
                <label class="field">Correo o nombre de usuario
                    <input name="identifier" type="text" autocomplete="username" maxlength="254" required>
                </label>
                <label class="field">Contraseña
                    <input name="password" type="password" autocomplete="current-password" maxlength="72" required>
                </label>
                <button class="submit" type="submit">Iniciar sesión</button>
            </form>
            <p class="message" id="form-message" role="status" aria-live="polite"></p>
            <p class="footer"><a href="index2.php">Volver a la tienda</a></p>
        <?php endif; ?>
    </main>
    <script>
        const page = document.body;
        const message = document.querySelector('#form-message');
        const csrfToken = page.dataset.csrfToken;
        const guestCartKey = 'sugar-cat-guest-cart';

        function getGuestItems() {
            try {
                const items = JSON.parse(localStorage.getItem(guestCartKey) || '[]');
                return Array.isArray(items) ? items : [];
            } catch (error) {
                throw new Error('No se pudo leer el carrito de este navegador.');
            }
        }

        async function sendRequest(payload) {
            const response = await fetch('cuentaregi.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ ...payload, csrf_token: csrfToken }),
            });
            const result = await response.json();
            if (!response.ok) {
                throw new Error(result.error || 'No se pudo completar la solicitud.');
            }
            return result;
        }

        if (page.dataset.authenticated === 'true') {
            document.querySelector('#logout-button').addEventListener('click', async (event) => {
                const button = event.currentTarget;
                button.disabled = true;
                message.textContent = '';
                try {
                    await sendRequest({ action: 'logout' });
                    window.location.href = 'index2.php';
                } catch (error) {
                    message.textContent = error.message;
                    button.disabled = false;
                }
            });
        } else {
            const registerForm = document.querySelector('#register-panel');
            const loginForm = document.querySelector('#login-panel');
            const registerTab = document.querySelector('#register-tab');
            const loginTab = document.querySelector('#login-tab');
            const title = document.querySelector('#form-title');
            const intro = document.querySelector('#form-intro');

            function selectForm(isRegister) {
                registerForm.hidden = !isRegister;
                loginForm.hidden = isRegister;
                registerTab.setAttribute('aria-selected', String(isRegister));
                loginTab.setAttribute('aria-selected', String(!isRegister));
                title.textContent = isRegister ? 'Tu siguiente antojo comienza aquí' : '¡Qué gusto verte de nuevo!';
                intro.textContent = isRegister
                    ? 'Crea una cuenta para guardar tus datos y tu carrito.'
                    : 'Inicia sesión para continuar con los productos de tu carrito.';
                message.textContent = '';
            }

            registerTab.addEventListener('click', () => selectForm(true));
            loginTab.addEventListener('click', () => selectForm(false));

            async function submitForm(form, action) {
                const button = form.querySelector('button[type="submit"]');
                const fields = Object.fromEntries(new FormData(form).entries());
                button.disabled = true;
                message.textContent = '';

                try {
                    if (action === 'register' && fields.password !== fields.confirm_password) {
                        throw new Error('Las contraseñas no coinciden.');
                    }

                    await sendRequest({
                        ...fields,
                        action,
                        items: getGuestItems(),
                    });
                    localStorage.removeItem(guestCartKey);
                    window.location.href = 'index2.php';
                } catch (error) {
                    message.textContent = error.message;
                    button.disabled = false;
                }
            }

            registerForm.addEventListener('submit', (event) => {
                event.preventDefault();
                if (!registerForm.reportValidity()) return;
                submitForm(registerForm, 'register');
            });
            loginForm.addEventListener('submit', (event) => {
                event.preventDefault();
                if (!loginForm.reportValidity()) return;
                submitForm(loginForm, 'login');
            });
        }
    </script>
</body>
</html>
