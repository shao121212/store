<?php
require_once __DIR__ . '/database.php';

session_start();
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$cashAtBranch = ($_GET['mode'] ?? '') === 'efectivo';

$products = [];
$databaseError = null;
$savedAddress = null;
$addressLoadError = null;
try {
    $database = getDatabaseConnection();
    $products = getMenuProducts($database);
} catch (PDOException $exception) {
    error_log('No se pudo cargar el catálogo de Sugar Cat para el pago: ' . $exception->getMessage());
    $databaseError = 'No se pudo cargar el catálogo. Inténtalo de nuevo más tarde.';
}

if (isset($_SESSION['customer_id']) && isset($database)) {
    try {
        $loadAddress = $database->prepare(
            'SELECT nombre_completo, telefono, direccion, direccion_detalle, ciudad, estado, codigo_postal, indicaciones
             FROM direcciones_clientes
             WHERE cliente_id = :customer_id'
        );
        $loadAddress->execute(['customer_id' => (int) $_SESSION['customer_id']]);
        $savedAddress = $loadAddress->fetch() ?: null;
    } catch (PDOException $exception) {
        error_log('No se pudo cargar la dirección guardada de Sugar Cat: ' . $exception->getMessage());
        $addressLoadError = 'No se pudo cargar tu dirección guardada. Puedes ingresarla manualmente o volver a intentarlo más tarde.';
    }
}

$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$productCatalogJson = json_encode(
    $products,
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR
);
$catalogErrorJson = json_encode(
    $databaseError,
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR
);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fff4fa">
    <link rel="icon" type="image/jpeg" href="favicon.jpg">
    <title>Finalizar pedido | Sugar Cat</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #392733;
            --muted: #806875;
            --pink: #ed83b6;
            --pink-dark: #d95c99;
            --pink-light: #ffe3f1;
            --paper: #fff9fc;
            font-family: "Trebuchet MS", Arial, sans-serif;
            color: var(--ink);
            background: var(--paper);
        }
        * { box-sizing: border-box; }
        [hidden] { display: none !important; }
        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            background-color: var(--paper);
            background-image:
                linear-gradient(90deg, transparent 39px, rgba(211, 157, 191, 0.2) 40px, transparent 41px),
                linear-gradient(transparent 39px, rgba(211, 157, 191, 0.2) 40px, transparent 41px);
            background-size: 40px 40px;
        }
        button, input, textarea { font: inherit; }
        .site-header, main, footer { width: min(100% - 36px, 1060px); margin: 0 auto; }
        .school-warning {
            margin: 0;
            padding: 12px 18px;
            background: #fff1d6;
            color: #694b1b;
            font-size: 0.9rem;
            font-weight: 700;
            line-height: 1.5;
            text-align: center;
        }
        .site-header {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            border-bottom: 1px solid #f1d6e4;
        }
        .brand {
            color: var(--pink-dark);
            font-family: Georgia, serif;
            font-size: 1.4rem;
            font-weight: 900;
            text-decoration: none;
            text-transform: uppercase;
        }
        .back-link { color: var(--muted); font-size: 0.9rem; text-decoration: none; }
        .back-link:hover { color: var(--pink-dark); }
        main { padding: 38px 0 52px; }
        h1 {
            margin: 0 0 8px;
            color: var(--pink-dark);
            font-family: Georgia, serif;
            font-size: clamp(1.7rem, 4vw, 2.2rem);
        }
        .intro { margin: 0 0 28px; color: var(--muted); }
        .checkout-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(290px, 0.85fr);
            align-items: start;
            gap: 26px;
        }
        .checkout-form, .order-summary {
            padding: 22px;
            border: 1px solid #efb5d0;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 4px 4px 0 rgba(217, 92, 153, 0.1);
        }
        .form-section + .form-section { margin-top: 25px; }
        h2 {
            margin: 0 0 15px;
            font-family: Georgia, serif;
            font-size: 1.15rem;
        }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 13px; }
        .field { display: grid; gap: 6px; min-width: 0; }
        .field-wide { grid-column: 1 / -1; }
        label { font-size: 0.82rem; font-weight: 700; }
        .save-address-option {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-top: 16px;
            color: var(--muted);
            font-size: 0.85rem;
            line-height: 1.45;
            cursor: pointer;
        }
        .save-address-option input {
            width: 18px;
            min-height: 18px;
            height: 18px;
            flex: 0 0 18px;
            margin: 0;
            accent-color: var(--pink-dark);
        }
        input, textarea {
            width: 100%;
            min-height: 42px;
            padding: 10px 11px;
            border: 1px solid #e8c9d9;
            border-radius: 2px;
            background: #fff;
            color: var(--ink);
        }
        textarea { min-height: 78px; resize: vertical; }
        input:focus, textarea:focus { outline: 2px solid #efb5d0; outline-offset: 1px; }
        .required-note { margin: 13px 0 0; color: var(--muted); font-size: 0.78rem; }
        .order-summary { position: sticky; top: 18px; }
        .order-items { display: grid; gap: 13px; }
        .order-item { display: grid; grid-template-columns: 58px minmax(0, 1fr) auto; align-items: center; gap: 11px; }
        .order-art {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            overflow: hidden;
            border: 1px solid #efb5d0;
            background: #fff0f7;
            font-size: 1.8rem;
        }
        .order-art img { width: 100%; height: 100%; object-fit: contain; }
        .item-name { margin: 0 0 4px; font-family: Georgia, serif; font-size: 0.9rem; }
        .item-quantity, .item-price { color: var(--muted); font-size: 0.78rem; }
        .item-price { color: var(--ink); font-weight: 700; white-space: nowrap; }
        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid #f1d6e4;
            font-size: 0.9rem;
        }
        .summary-row.total { color: var(--pink-dark); font-size: 1.1rem; font-weight: 700; }
        .shipping-note { margin: 12px 0 0; color: var(--muted); font-size: 0.77rem; line-height: 1.5; }
        .submit-button {
            width: 100%;
            margin-top: 20px;
            padding: 12px 16px;
            border: 0;
            background: var(--pink-dark);
            color: #fff;
            font-weight: 700;
            cursor: pointer;
        }
        .submit-button:hover:not(:disabled) { background: #b9407b; }
        .submit-button:disabled { opacity: 0.6; cursor: wait; }
        .status-message { min-height: 1.4em; margin: 12px 0 0; color: var(--muted); font-size: 0.86rem; }
        .status-message.error { color: #a32652; }
        .status-message.success { color: #287044; }
        .checkout-progress { display: flex; gap: 12px; margin: 0 0 24px; color: var(--muted); font-size: 0.86rem; }
        .checkout-progress span { padding: 8px 12px; border: 1px solid #efb5d0; background: #fff; }
        .checkout-progress .active { border-color: var(--pink-dark); background: var(--pink-light); color: var(--pink-dark); font-weight: 700; }
        .payment-methods { display: grid; gap: 12px; }
        .payment-option {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px;
            border: 1px solid #e8c9d9;
            background: #fff;
            cursor: pointer;
            transition: border-color 160ms ease, background 160ms ease;
        }
        .payment-option.selected { border-color: var(--pink-dark); background: #fff5fa; }
        .payment-option input { width: 18px; min-height: 18px; height: 18px; flex: 0 0 18px; margin: 2px 0 0; accent-color: var(--pink-dark); }
        .payment-icon { width: 34px; flex: 0 0 34px; color: var(--pink-dark); font-size: 1.35rem; text-align: center; }
        .payment-option strong { display: block; margin-bottom: 4px; font-family: Georgia, serif; }
        .payment-option small { display: block; color: var(--muted); font-size: 0.78rem; line-height: 1.45; }
        .payment-note { margin: 16px 0 0; padding: 12px; border-left: 3px solid var(--pink); background: #fff5fa; color: var(--muted); font-size: 0.82rem; line-height: 1.5; }
        .oxxo-demo { margin-top: 16px; padding: 18px; border: 1px solid #efb5d0; background: rgba(255, 255, 255, 0.94); box-shadow: 4px 4px 0 rgba(217, 92, 153, 0.1); }
        .oxxo-demo h3 { margin: 0 0 8px; font-family: Georgia, serif; }
        .oxxo-demo-warning { margin: 0 0 14px; padding: 10px; border-left: 3px solid #d88a21; background: #fff8e9; color: #694b1b; font-size: 0.8rem; line-height: 1.5; }
        .oxxo-demo-row { display: flex; justify-content: space-between; gap: 12px; margin: 9px 0; font-size: 0.88rem; }
        .oxxo-demo-reference { font-family: ui-monospace, Consolas, monospace; font-weight: 700; letter-spacing: 0.06em; overflow-wrap: anywhere; }
        .fake-barcode {
            position: relative;
            display: flex;
            align-items: stretch;
            justify-content: center;
            gap: 2px;
            height: 68px;
            margin: 14px 0 8px;
            padding: 8px;
            overflow: hidden;
            border: 1px solid #ecdce4;
            background: #fff;
        }
        .fake-barcode span { display: block; flex: 0 0 auto; height: 100%; background: #211a1e; }
        .fake-barcode-label { margin: 0; color: var(--muted); font-size: 0.72rem; text-align: center; }
        .transfer-demo { margin-top: 16px; padding: 18px; border: 1px solid #efb5d0; background: rgba(255, 255, 255, 0.94); box-shadow: 4px 4px 0 rgba(217, 92, 153, 0.1); }
        .transfer-demo h3 { margin: 0 0 8px; font-family: Georgia, serif; }
        .transfer-demo-warning { margin: 0 0 14px; padding: 10px; border-left: 3px solid #d88a21; background: #fff8e9; color: #694b1b; font-size: 0.8rem; line-height: 1.5; }
        .transfer-demo-row { display: flex; justify-content: space-between; gap: 12px; margin: 9px 0; font-size: 0.88rem; }
        .transfer-demo-value { font-family: ui-monospace, Consolas, monospace; font-weight: 700; letter-spacing: 0.04em; overflow-wrap: anywhere; }
        .transfer-contact { display: inline-block; margin-top: 12px; padding: 10px 14px; background: var(--pink-dark); color: #fff !important; text-decoration: none; }
        .transfer-contact:hover { background: #b9407b; }
        .card-entry { margin-top: 16px; padding: 16px; border: 1px solid #e8c9d9; background: #fff; }
        .card-entry h3 { margin: 0 0 10px; font-family: Georgia, serif; font-size: 1rem; }
        .card-demo-warning { margin: 0 0 14px; padding: 10px; border-left: 3px solid #d88a21; background: #fff8e9; color: #694b1b; font-size: 0.8rem; line-height: 1.5; }
        .card-number-field { position: relative; }
        .card-fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-top: 12px; }
        .card-fields .field-wide { grid-column: 1 / -1; }
        .card-save-disabled { opacity: 0.65; cursor: not-allowed; }
        .card-save-disabled input { width: 18px; min-height: 18px; height: 18px; flex: 0 0 18px; margin: 0; }
        .card-save-disabled small { display: block; margin: 4px 0 0 27px; color: var(--muted); font-size: 0.76rem; }
        .step-actions { display: flex; gap: 10px; }
        .step-actions .submit-button { flex: 1; }
        .secondary-button {
            margin-top: 20px;
            padding: 12px 16px;
            border: 1px solid #e58ab7;
            background: #fff;
            color: var(--pink-dark);
            cursor: pointer;
        }
        .confirmation-panel { padding: 0; border: 0; background: transparent; }
        .confirmation-panel h2 { color: var(--pink-dark); }
        .confirmation-panel a { color: var(--pink-dark); font-weight: 700; }
        .confirmation-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 16px; }
        .confirmation-actions .submit-button, .confirmation-actions .secondary-button { width: auto; margin-top: 0; }
        .ticket {
            margin-top: 20px;
            padding: 22px;
            border: 1px solid #efb5d0;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 4px 4px 0 rgba(217, 92, 153, 0.1);
        }
        .ticket h3 { margin: 0 0 15px; font-family: Georgia, serif; font-size: 1.15rem; }
        .ticket-meta, .ticket-shipping { color: var(--muted); font-size: 0.84rem; line-height: 1.55; }
        .ticket-items { display: grid; gap: 13px; margin: 0; padding: 0; list-style: none; }
        .ticket-item { display: grid; grid-template-columns: 58px minmax(0, 1fr) auto; align-items: center; gap: 11px; }
        .ticket-item-art {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            overflow: hidden;
            border: 1px solid #efb5d0;
            background: #fff0f7;
            font-size: 1.8rem;
        }
        .ticket-item-art img { width: 100%; height: 100%; object-fit: contain; }
        .ticket-item-name { margin: 0 0 4px; font-family: Georgia, serif; font-size: 0.9rem; }
        .ticket-item-quantity, .ticket-item-price { color: var(--muted); font-size: 0.78rem; }
        .ticket-item-price { color: var(--ink); font-weight: 700; white-space: nowrap; }
        .ticket-summary-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid #f1d6e4;
            font-size: 0.9rem;
        }
        .ticket-summary-row.total { color: var(--pink-dark); font-size: 1.1rem; font-weight: 700; }
        .ticket-shipping-section { margin-top: 18px; padding-top: 14px; border-top: 1px solid #f1d6e4; }
        .ticket-shipping-section h4 { margin: 0 0 7px; font-family: Georgia, serif; font-size: 0.95rem; }
        .ticket-shipping { margin: 0; overflow-wrap: anywhere; }
        .empty-order { margin: 0; color: var(--muted); line-height: 1.5; }
        footer { padding: 0 0 28px; color: var(--muted); font-size: 0.82rem; text-align: center; }
        footer p { margin: 4px 0; }
        @media print {
            body { min-width: 0; background: #fff; }
            body * { visibility: hidden !important; }
            #print-ticket, #print-ticket * { visibility: visible !important; }
            #print-ticket { position: absolute; inset: 0 auto auto 0; width: 100%; margin: 0; border: 0; padding: 0; box-shadow: none; }
        }
        @media (max-width: 720px) {
            .checkout-layout { grid-template-columns: 1fr; }
            .order-summary { position: static; grid-row: 1; }
        }
        @media (max-width: 460px) {
            .site-header, main, footer { width: min(100% - 24px, 1060px); }
            .school-warning { padding: 10px 12px; font-size: 0.82rem; }
            main { padding-top: 26px; }
            .checkout-form, .order-summary { padding: 16px; }
            .form-grid { grid-template-columns: 1fr; }
            .field-wide { grid-column: auto; }
        }
    </style>
</head>
<body data-authenticated="<?= isset($_SESSION['customer_id']) ? 'true' : 'false' ?>"
    data-checkout-mode="<?= $cashAtBranch ? 'efectivo' : 'en-linea' ?>"
    data-csrf-token="<?= $escape($_SESSION['csrf_token']) ?>">
    <p class="school-warning" role="alert">Proyecto escolar, este sitio web no es real, no puedes realizar ninguna compra, todos los datos son falsos y no puedes realizar pagos.</p>
    <header class="site-header">
        <a class="brand" href="index2.php">Sugar Cat</a>
        <a class="back-link" href="index2.php">♡ Volver a la tienda</a>
    </header>
    <main>
        <h1 id="checkout-title"><?= $cashAtBranch ? 'Confirmar pedido en sucursal' : 'Finalizar pedido' ?></h1>
        <p class="intro" id="checkout-intro"><?= $cashAtBranch ? 'Registrando tu pedido para recoger y pagar en efectivo en sucursal.' : 'Completa tus datos de contacto y envío para preparar tu pedido.' ?></p>
        <p class="status-message" id="cash-status" role="status" aria-live="polite" <?= $cashAtBranch ? '' : 'hidden' ?>></p>
        <button class="secondary-button" id="retry-cash-order" type="button" hidden>Intentar de nuevo</button>
        <p id="cash-empty-cart-link" hidden><a href="index2.php">Volver a la tienda y agregar productos</a></p>
        <nav class="checkout-progress" aria-label="Pasos para completar tu pedido" <?= $cashAtBranch ? 'hidden' : '' ?>>
            <span class="active" id="shipping-progress">1. Envío</span>
            <span id="payment-progress">2. Pago</span>
        </nav>
        <div class="checkout-layout">
            <form class="checkout-form" id="checkout-form">
                <div id="shipping-step" <?= $cashAtBranch ? 'hidden' : '' ?>>
                    <section class="form-section" aria-labelledby="contact-title">
                        <h2 id="contact-title">Información de contacto</h2>
                        <div class="form-grid">
                            <div class="field field-wide">
                                <label for="email">Correo electrónico *</label>
                                <input id="email" name="email" type="email" autocomplete="email" maxlength="254" value="<?= $escape($_SESSION['customer_email'] ?? '') ?>" required>
                            </div>
                            <div class="field field-wide">
                                <label for="phone">Teléfono *</label>
                                <input id="phone" name="phone" type="tel" autocomplete="tel" maxlength="25" value="<?= $escape($savedAddress['telefono'] ?? '') ?>" required>
                            </div>
                        </div>
                    </section>
                    <section class="form-section" aria-labelledby="address-title">
                        <h2 id="address-title">Dirección de envío</h2>
                        <?php if ($savedAddress !== null): ?>
                            <p class="shipping-note">Cargamos la dirección guardada en tu cuenta. Puedes editarla antes de continuar.</p>
                        <?php elseif ($addressLoadError !== null): ?>
                            <p class="status-message error" role="status"><?= $escape($addressLoadError) ?></p>
                        <?php endif; ?>
                        <div class="form-grid">
                            <div class="field field-wide">
                                <label for="full-name">Nombre completo *</label>
                                <input id="full-name" name="full_name" type="text" autocomplete="name" maxlength="120" value="<?= $escape($savedAddress['nombre_completo'] ?? '') ?>" required>
                            </div>
                            <div class="field field-wide">
                                <label for="address">Calle y número *</label>
                                <input id="address" name="address" type="text" autocomplete="street-address" maxlength="255" value="<?= $escape($savedAddress['direccion'] ?? '') ?>" required>
                            </div>
                            <div class="field field-wide">
                                <label for="address-line2">Colonia, departamento o interior</label>
                                <input id="address-line2" name="address_line2" type="text" maxlength="255" value="<?= $escape($savedAddress['direccion_detalle'] ?? '') ?>">
                            </div>
                            <div class="field">
                                <label for="city">Ciudad o municipio *</label>
                                <input id="city" name="city" type="text" autocomplete="address-level2" maxlength="100" value="<?= $escape($savedAddress['ciudad'] ?? '') ?>" required>
                            </div>
                            <div class="field">
                                <label for="state">Estado *</label>
                                <input id="state" name="state" type="text" autocomplete="address-level1" maxlength="100" value="<?= $escape($savedAddress['estado'] ?? '') ?>" required>
                            </div>
                            <div class="field">
                                <label for="postal-code">Código postal *</label>
                                <input id="postal-code" name="postal_code" type="text" autocomplete="postal-code" maxlength="20" value="<?= $escape($savedAddress['codigo_postal'] ?? '') ?>" required>
                            </div>
                            <div class="field field-wide">
                                <label for="delivery-notes">Referencias o indicaciones de entrega</label>
                                <textarea id="delivery-notes" name="notes" maxlength="500"><?= $escape($savedAddress['indicaciones'] ?? '') ?></textarea>
                            </div>
                        </div>
                        <p class="required-note">* Campos obligatorios</p>
                        <?php if (isset($_SESSION['customer_id'])): ?>
                            <label class="save-address-option" for="save-address">
                                <input id="save-address" name="save_address" type="checkbox" value="1" <?= $savedAddress !== null ? 'checked' : '' ?>>
                                <span>Guardar esta dirección en mi cuenta para futuras compras.</span>
                            </label>
                        <?php endif; ?>
                    </section>
                    <button class="submit-button" id="continue-payment" type="button" disabled>Continuar al pago</button>
                    <p class="status-message" id="shipping-status" role="status" aria-live="polite"></p>
                    <p id="empty-cart-link" hidden><a href="index2.php">Volver a la tienda y agregar productos</a></p>
                </div>

                <section id="payment-step" aria-labelledby="payment-title" hidden>
                    <h2 id="payment-title">Selecciona un método de pago</h2>
                    <div class="payment-methods" role="radiogroup" aria-label="Método de pago">
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="tarjeta" disabled>
                            <span class="payment-icon" aria-hidden="true">▣</span>
                            <span><strong>Tarjeta de crédito o débito</strong><small>Formulario de demostración. Sin una pasarela segura no se pueden procesar pagos con tarjeta.</small></span>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="oxxo" disabled>
                            <span class="payment-icon" aria-hidden="true">▤</span>
                            <span><strong>OXXO</strong><small>Te compartiremos las instrucciones para realizar el pago en tienda.</small></span>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="transferencia" disabled>
                            <span class="payment-icon" aria-hidden="true">⇄</span>
                            <span><strong>Transferencia bancaria</strong><small>Te proporcionaremos los datos bancarios para completar tu pago.</small></span>
                        </label>
                    </div>
                    <section class="card-entry" id="card-entry" aria-labelledby="card-entry-title" hidden>
                        <h3 id="card-entry-title">Datos de tarjeta (demostración)</h3>
                        <p class="card-demo-warning" id="card-demo-warning">No introduzcas una tarjeta real. Estos campos son solo una vista previa: los datos no se envían ni se guardan y no se realizará ningún cobro.</p>
                        <div class="field card-number-field">
                            <label for="card-number">Número de tarjeta de prueba</label>
                            <input id="card-number" type="text" inputmode="numeric" autocomplete="off" maxlength="23" placeholder="Solo datos ficticios" aria-describedby="card-demo-warning" disabled>
                        </div>
                        <div class="card-fields">
                            <div class="field">
                                <label for="card-expiry">Vencimiento de prueba</label>
                                <input id="card-expiry" type="text" inputmode="numeric" autocomplete="off" maxlength="5" placeholder="MM/AA" disabled>
                            </div>
                            <div class="field">
                                <label for="card-cvv">Código de seguridad ficticio</label>
                                <input id="card-cvv" type="password" inputmode="numeric" autocomplete="off" maxlength="4" placeholder="CVV" disabled>
                            </div>
                            <div class="field field-wide">
                                <label for="card-holder">Nombre de prueba</label>
                                <input id="card-holder" type="text" autocomplete="off" maxlength="120" placeholder="Nombre ficticio" disabled>
                            </div>
                        </div>
                        <?php if (isset($_SESSION['customer_id'])): ?>
                            <label class="save-address-option card-save-disabled">
                                <input type="checkbox" disabled aria-describedby="card-save-note">
                                <span>Guardar tarjeta para futuras compras</span>
                            </label>
                            <small id="card-save-note">Disponible cuando se integre una pasarela que guarde tarjetas mediante token seguro.</small>
                        <?php endif; ?>
                    </section>
                    <p class="payment-note">El pedido quedará pendiente de pago. Las instrucciones se coordinarán contigo por WhatsApp; aquí no se procesan cobros ni datos bancarios.</p>
                    <div class="step-actions">
                        <button class="secondary-button" id="back-to-shipping" type="button">Volver a envío</button>
                        <button class="submit-button" id="confirm-order" type="submit" disabled>Confirmar método de pago</button>
                    </div>
                    <p class="status-message" id="payment-status" role="status" aria-live="polite"></p>
                </section>

                <section class="oxxo-demo" id="oxxo-demo" aria-labelledby="oxxo-demo-title" hidden>
                    <h3 id="oxxo-demo-title">Referencia OXXO de demostración</h3>
                    <p class="oxxo-demo-warning">Este código aleatorio es ficticio, no está asociado a un servicio de pago y no se puede pagar. No acudas a una tienda con esta referencia.</p>
                    <div class="oxxo-demo-row"><span>Importe del pedido</span><strong id="oxxo-demo-total"></strong></div>
                    <div class="oxxo-demo-row"><span>Referencia ficticia</span><strong class="oxxo-demo-reference" id="oxxo-demo-reference"></strong></div>
                    <div class="fake-barcode" id="oxxo-demo-barcode" role="img" aria-label="Código de barras ficticio, no válido para pago"></div>
                    <p class="fake-barcode-label">CÓDIGO ALEATORIO · NO VÁLIDO PARA PAGAR</p>
                </section>

                <section class="transfer-demo" id="transfer-demo" aria-labelledby="transfer-demo-title" hidden>
                    <h3 id="transfer-demo-title">Datos de transferencia de demostración</h3>
                    <p class="transfer-demo-warning">Estos datos son completamente ficticios y no pertenecen a una cuenta bancaria. No realices ninguna transferencia ni envíes comprobantes reales.</p>
                    <div class="transfer-demo-row"><span>Nombre de cuenta (ficticio)</span><strong>Zuemmy Hernandez</strong></div>
                    <div class="transfer-demo-row"><span>Número de tarjeta (falso)</span><strong class="transfer-demo-value">0000 0000 0000 0000</strong></div>
                    <a class="transfer-contact" id="transfer-contact" href="https://wa.me/527831464872?text=Hola%2C%20quiero%20consultar%20sobre%20mi%20pedido." target="_blank" rel="noopener noreferrer">Abrir WhatsApp para enviar comprobante</a>
                </section>

                <section class="confirmation-panel" id="order-confirmation" aria-live="polite" hidden>
                    <h2>Pedido registrado</h2>
                    <p id="confirmation-message"></p>
                    <p id="delivery-estimate"></p>
                    <div class="confirmation-actions">
                        <button class="submit-button" id="print-ticket-button" type="button">Imprimir ticket</button>
                        <a class="secondary-button" id="payment-contact" href="https://wa.me/527831464872" target="_blank" rel="noopener noreferrer">Coordinar el pago por WhatsApp</a>
                    </div>
                    <section class="ticket" id="print-ticket" aria-label="Ticket del pedido">
                        <h3>Resumen de tu pedido</h3>
                        <p class="ticket-meta" id="ticket-meta"></p>
                        <ul class="ticket-items" id="ticket-items"></ul>
                        <div class="ticket-summary-row"><span>Subtotal</span><strong id="ticket-subtotal"></strong></div>
                        <div class="ticket-summary-row"><span id="ticket-shipping-label">Envío</span><strong id="ticket-shipping-cost">Por confirmar</strong></div>
                        <div class="ticket-summary-row total"><span>Total de productos</span><strong id="ticket-total"></strong></div>
                        <div class="ticket-shipping-section">
                            <h4 id="ticket-shipping-title">Datos de entrega</h4>
                            <p class="ticket-shipping" id="ticket-shipping"></p>
                            <p class="ticket-meta" id="ticket-delivery-estimate"></p>
                            <p class="ticket-meta" id="ticket-payment-status">Estado del pago: pendiente de confirmación.</p>
                        </div>
                    </section>
                </section>
            </form>

            <aside class="order-summary" id="order-summary" aria-labelledby="summary-title">
                <h2 id="summary-title">Resumen de tu pedido</h2>
                <div class="order-items" id="order-items" aria-live="polite"></div>
                <div class="summary-row"><span>Subtotal</span><strong id="subtotal">$0.00</strong></div>
                <div class="summary-row"><span id="summary-shipping-label">Envío</span><strong id="summary-shipping-cost">Por confirmar</strong></div>
                <div class="summary-row total"><span>Total de productos</span><strong id="total">$0.00</strong></div>
                <p class="shipping-note"><?= $cashAtBranch ? 'Recogerás tu pedido y pagarás en efectivo en sucursal.' : 'El costo y la fecha de envío se confirman contigo antes de la entrega.' ?></p>
            </aside>
        </div>
    </main>
    <footer>
        <p>¿Tienes dudas? <a href="https://wa.me/527831464872?text=Hola%2C%20tengo%20una%20duda%20sobre%20mi%20pedido%20en%20Sugar%20Cat." target="_blank" rel="noopener noreferrer">Escríbenos</a> ♡</p>
        <p>&copy; <?= $escape(date('Y')) ?> Sugar Cat · Hecho con amor</p>
    </footer>
    <script>
        const catalog = new Map(<?= $productCatalogJson ?>.map((product) => [product.id, product]));
        const catalogError = <?= $catalogErrorJson ?>;
        const checkoutForm = document.querySelector('#checkout-form');
        const shippingStep = document.querySelector('#shipping-step');
        const paymentStep = document.querySelector('#payment-step');
        const orderConfirmation = document.querySelector('#order-confirmation');
        const checkoutTitle = document.querySelector('#checkout-title');
        const checkoutIntro = document.querySelector('#checkout-intro');
        const shippingProgress = document.querySelector('#shipping-progress');
        const paymentProgress = document.querySelector('#payment-progress');
        const continuePaymentButton = document.querySelector('#continue-payment');
        const emptyCartLink = document.querySelector('#empty-cart-link');
        const backToShippingButton = document.querySelector('#back-to-shipping');
        const orderItemsElement = document.querySelector('#order-items');
        const orderSummary = document.querySelector('#order-summary');
        const confirmOrderButton = document.querySelector('#confirm-order');
        const ticketItemsElement = document.querySelector('#ticket-items');
        const printTicketButton = document.querySelector('#print-ticket-button');
        const shippingStatus = document.querySelector('#shipping-status');
        const paymentStatus = document.querySelector('#payment-status');
        const cashStatus = document.querySelector('#cash-status');
        const retryCashOrderButton = document.querySelector('#retry-cash-order');
        const cashEmptyCartLink = document.querySelector('#cash-empty-cart-link');
        const oxxoDemo = document.querySelector('#oxxo-demo');
        const oxxoDemoReference = document.querySelector('#oxxo-demo-reference');
        const oxxoDemoBarcode = document.querySelector('#oxxo-demo-barcode');
        const oxxoDemoTotal = document.querySelector('#oxxo-demo-total');
        const transferDemo = document.querySelector('#transfer-demo');
        const transferContact = document.querySelector('#transfer-contact');
        const cardEntry = document.querySelector('#card-entry');
        const cardInputs = cardEntry.querySelectorAll('input:not([type="checkbox"])');
        const subtotalElement = document.querySelector('#subtotal');
        const totalElement = document.querySelector('#total');
        const paymentOptions = document.querySelectorAll('input[name="payment_method"]');
        const guestCartKey = 'sugar-cat-guest-cart';
        const cashAtBranch = document.body.dataset.checkoutMode === 'efectivo';
        const money = new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' });
        let cartItems = [];
        let shippingDetails = null;
        let saveAddress = false;
        let oxxoDemoCreated = false;

        function setStatus(element, message, type = '') {
            element.textContent = message;
            element.className = `status-message${type ? ` ${type}` : ''}`;
        }

        function readGuestCart() {
            let savedItems;
            try {
                savedItems = JSON.parse(localStorage.getItem(guestCartKey) || '[]');
            } catch (error) {
                throw new Error('No se pudo leer el carrito guardado. Regresa a la tienda y vuelve a intentarlo.');
            }
            if (!Array.isArray(savedItems)) {
                throw new Error('El carrito guardado no es válido. Regresa a la tienda y vuelve a intentarlo.');
            }
            return savedItems.map((item) => {
                if (
                    !item
                    || typeof item.id !== 'string'
                    || !/^[a-f0-9]{64}$/.test(item.id)
                    || !Number.isInteger(item.quantity)
                    || item.quantity < 1
                    || item.quantity > 99
                ) {
                    throw new Error('Hay un producto o cantidad no válida en el carrito. Regresa a la tienda.');
                }
                return { id: item.id, quantity: item.quantity };
            });
        }

        function createOrderItem(product, quantity) {
            const row = document.createElement('article');
            row.className = 'order-item';

            const art = document.createElement('div');
            art.className = 'order-art';
            if (product.image) {
                const image = document.createElement('img');
                image.src = product.image;
                image.alt = '';
                art.append(image);
            } else {
                art.textContent = product.emoji || '♡';
                art.setAttribute('aria-hidden', 'true');
            }

            const description = document.createElement('div');
            const name = document.createElement('h3');
            name.className = 'item-name';
            name.textContent = product.name;
            const count = document.createElement('span');
            count.className = 'item-quantity';
            count.textContent = `Cantidad: ${quantity}`;
            description.append(name, count);

            const price = document.createElement('span');
            price.className = 'item-price';
            price.textContent = money.format(Math.round(Number(product.price) * 100) * quantity / 100);
            row.append(art, description, price);
            return row;
        }

        function renderOrder() {
            orderItemsElement.replaceChildren();
            let subtotal = 0;
            cartItems.forEach((item) => {
                const product = catalog.get(item.id);
                if (!product) {
                    throw new Error('Uno de los productos ya no está disponible. Regresa a la tienda y actualiza tu carrito.');
                }
                subtotal += Math.round(Number(product.price) * 100) * item.quantity;
                orderItemsElement.append(createOrderItem(product, item.quantity));
            });
            if (cartItems.length === 0) {
                const emptyMessage = document.createElement('p');
                emptyMessage.className = 'empty-order';
                emptyMessage.textContent = 'Tu carrito está vacío. Regresa a la tienda para elegir tus productos.';
                orderItemsElement.append(emptyMessage);
                continuePaymentButton.disabled = false;
                emptyCartLink.hidden = false;
                setStatus(shippingStatus, 'Agrega productos al carrito antes de continuar.', 'error');
            } else {
                continuePaymentButton.disabled = false;
                emptyCartLink.hidden = true;
                setStatus(shippingStatus, '');
            }
            confirmOrderButton.disabled = cartItems.length === 0
                || !Array.from(paymentOptions).some((option) => option.checked);
            subtotalElement.textContent = money.format(subtotal / 100);
            totalElement.textContent = money.format(subtotal / 100);
        }

        function showPaymentStep() {
            shippingStep.hidden = true;
            shippingStep.querySelectorAll('input, textarea').forEach((field) => { field.disabled = true; });
            paymentStep.hidden = false;
            paymentOptions.forEach((option) => { option.disabled = false; });
            const selectedPayment = Array.from(paymentOptions).find((option) => option.checked);
            setCardDemoVisibility(selectedPayment?.value === 'tarjeta');
            shippingProgress.classList.remove('active');
            paymentProgress.classList.add('active');
            checkoutTitle.textContent = 'Método de pago';
            checkoutIntro.textContent = 'Elige cómo deseas pagar tu pedido.';
            paymentStep.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function showShippingStep() {
            paymentStep.hidden = true;
            paymentOptions.forEach((option) => { option.disabled = true; });
            setCardDemoVisibility(false);
            shippingStep.hidden = false;
            shippingStep.querySelectorAll('input, textarea').forEach((field) => { field.disabled = false; });
            shippingProgress.classList.add('active');
            paymentProgress.classList.remove('active');
            checkoutTitle.textContent = 'Finalizar pedido';
            checkoutIntro.textContent = 'Completa tus datos de contacto y envío para preparar tu pedido.';
            setStatus(paymentStatus, '');
            shippingStep.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        continuePaymentButton.addEventListener('click', () => {
            if (cartItems.length === 0) {
                setStatus(shippingStatus, 'Agrega productos al carrito antes de continuar.', 'error');
                emptyCartLink.hidden = false;
                return;
            }

            const shippingFields = shippingStep.querySelectorAll('input:not([type="checkbox"]), textarea');
            for (const field of shippingFields) {
                if (!field.checkValidity()) {
                    const label = shippingStep.querySelector(`label[for="${field.id}"]`);
                    setStatus(shippingStatus, `${label?.textContent.replace('*', '').trim() || 'Revisa tus datos'}: ${field.validationMessage}`, 'error');
                    field.reportValidity();
                    return;
                }
            }

            const formData = new FormData(checkoutForm);
            const fields = ['email', 'phone', 'full_name', 'address', 'address_line2', 'city', 'state', 'postal_code', 'notes'];
            shippingDetails = Object.fromEntries(fields.map((field) => [field, String(formData.get(field) || '').trim()]));
            saveAddress = document.querySelector('#save-address')?.checked === true;
            setStatus(shippingStatus, '');
            showPaymentStep();
        });

        backToShippingButton.addEventListener('click', showShippingStep);
        printTicketButton.addEventListener('click', () => window.print());

        function clearCardDemoFields() {
            cardInputs.forEach((field) => {
                field.value = '';
                field.setCustomValidity('');
            });
        }

        function setCardDemoVisibility(show) {
            cardEntry.hidden = !show;
            cardInputs.forEach((field) => {
                field.required = show;
                field.disabled = !show;
            });
            if (!show) clearCardDemoFields();
        }

        function createOxxoDemo() {
            if (oxxoDemoCreated) return;
            const randomBytes = new Uint8Array(12);
            crypto.getRandomValues(randomBytes);
            const reference = Array.from(randomBytes, (value) => String(value % 10)).join('');
            oxxoDemoReference.textContent = `DEMO-${reference}`;
            oxxoDemoTotal.textContent = money.format(Number(totalElement.textContent.replace(/[^\d.-]/g, '')) || 0);

            const stripeCount = 56;
            const stripeWidths = new Uint8Array(stripeCount);
            crypto.getRandomValues(stripeWidths);
            oxxoDemoBarcode.replaceChildren();
            stripeWidths.forEach((value, index) => {
                if (index % 2 === 0) {
                    const stripe = document.createElement('span');
                    stripe.style.width = `${1 + value % 3}px`;
                    oxxoDemoBarcode.append(stripe);
                }
            });
            oxxoDemoCreated = true;
        }

        paymentOptions.forEach((option) => {
            option.addEventListener('change', () => {
                document.querySelectorAll('.payment-option').forEach((label) => {
                    label.classList.toggle('selected', label.querySelector('input').checked);
                });
                setCardDemoVisibility(option.value === 'tarjeta' && option.checked);
                const showOxxoDemo = option.value === 'oxxo' && option.checked;
                oxxoDemo.hidden = !showOxxoDemo;
                transferDemo.hidden = !(option.value === 'transferencia' && option.checked);
                if (showOxxoDemo) createOxxoDemo();
                confirmOrderButton.disabled = cartItems.length === 0
                    || !Array.from(paymentOptions).some((paymentOption) => paymentOption.checked);
            });
        });

        async function initializeCheckout() {
            if (catalogError) {
                throw new Error(catalogError);
            }
            if (document.body.dataset.authenticated === 'true') {
                const response = await fetch('cuentaregi.php?action=cart', {
                    headers: { 'Accept': 'application/json' },
                });
                const result = await response.json();
                if (!response.ok) {
                    throw new Error(result.error || 'No se pudo recuperar tu carrito.');
                }
                cartItems = result.items.map((item) => ({ id: item.id, quantity: item.quantity }));
            } else {
                cartItems = readGuestCart();
            }
            renderOrder();
        }

        async function submitOrder(paymentMethod, submittedShipping, shouldSaveAddress) {
            const isCashAtBranch = paymentMethod === 'efectivo';
            const statusElement = isCashAtBranch ? cashStatus : paymentStatus;
            if (isCashAtBranch) {
                retryCashOrderButton.hidden = true;
                setStatus(cashStatus, 'Registrando tu pedido para recoger en sucursal…');
            } else {
                confirmOrderButton.disabled = true;
                setStatus(paymentStatus, 'Registrando tu pedido…');
                clearCardDemoFields();
            }

            try {
                const response = await fetch('venta.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        csrf_token: document.body.dataset.csrfToken,
                        items: cartItems,
                        shipping: submittedShipping,
                        save_address: shouldSaveAddress,
                        payment_method: paymentMethod,
                    }),
                });
                const result = await response.json();
                if (!response.ok) {
                    throw new Error(result.error || 'No se pudo registrar tu pedido.');
                }

                if (isCashAtBranch) {
                    window.history.replaceState({}, '', 'pagos.php');
                }

                let cartCleanupWarning = false;
                if (document.body.dataset.authenticated !== 'true') {
                    try {
                        localStorage.removeItem(guestCartKey);
                    } catch (error) {
                        cartCleanupWarning = true;
                    }
                }
                const paymentNames = {
                    tarjeta: 'tarjeta',
                    oxxo: 'OXXO',
                    transferencia: 'transferencia bancaria',
                    efectivo: 'efectivo en sucursal',
                };
                const paymentName = paymentNames[result.payment_method] || paymentNames[paymentMethod];
                const purchasedItems = cartItems.map((item) => ({
                    product: catalog.get(item.id),
                    quantity: item.quantity,
                }));
                const estimatedDelivery = 'Tiempo estimado: aproximadamente 3 días después de confirmar el pago.';
                ticketItemsElement.replaceChildren();
                purchasedItems.forEach(({ product, quantity }) => {
                    if (!product) return;
                    const row = document.createElement('li');
                    row.className = 'ticket-item';
                    const art = document.createElement('div');
                    art.className = 'ticket-item-art';
                    if (product.image) {
                        const image = document.createElement('img');
                        image.src = product.image;
                        image.alt = '';
                        art.append(image);
                    } else {
                        art.textContent = product.emoji || '♡';
                        art.setAttribute('aria-hidden', 'true');
                    }
                    const description = document.createElement('div');
                    const name = document.createElement('h4');
                    name.className = 'ticket-item-name';
                    name.textContent = product.name;
                    const itemQuantity = document.createElement('span');
                    itemQuantity.className = 'ticket-item-quantity';
                    itemQuantity.textContent = `Cantidad: ${quantity}`;
                    description.append(name, itemQuantity);
                    const price = document.createElement('strong');
                    price.className = 'ticket-item-price';
                    price.textContent = money.format(Math.round(Number(product.price) * 100) * quantity / 100);
                    row.append(art, description, price);
                    ticketItemsElement.append(row);
                });
                document.querySelector('#ticket-meta').textContent =
                    `Pedido #${result.sale_id} · ${new Intl.DateTimeFormat('es-MX', { dateStyle: 'medium', timeStyle: 'short' }).format(new Date())} · Método: ${paymentName}`;
                document.querySelector('#ticket-total').textContent = money.format(result.total);
                document.querySelector('#ticket-subtotal').textContent = money.format(result.total);
                document.querySelector('#ticket-shipping-title').textContent =
                    isCashAtBranch ? 'Recogida en sucursal' : 'Datos de entrega';
                document.querySelector('#ticket-shipping').textContent = isCashAtBranch
                    ? 'Pedido para recoger y pagar en efectivo en sucursal.'
                    : `${submittedShipping.full_name} · ${submittedShipping.phone} · ${submittedShipping.email} · ${submittedShipping.address}${submittedShipping.address_line2 ? `, ${submittedShipping.address_line2}` : ''}, ${submittedShipping.city}, ${submittedShipping.state}, C.P. ${submittedShipping.postal_code}${submittedShipping.notes ? `. Referencias: ${submittedShipping.notes}` : ''}`;
                document.querySelector('#ticket-delivery-estimate').textContent = estimatedDelivery;
                document.querySelector('#ticket-delivery-estimate').hidden = isCashAtBranch;
                document.querySelector('#ticket-payment-status').textContent = isCashAtBranch
                    ? 'Estado del pago: pendiente; pagarás al recoger en sucursal.'
                    : 'Estado del pago: pendiente de confirmación.';
                document.querySelector('#ticket-shipping-label').textContent = isCashAtBranch ? 'Entrega' : 'Envío';
                document.querySelector('#ticket-shipping-cost').textContent = isCashAtBranch ? 'Recoger en sucursal' : 'Por confirmar';
                document.querySelector('#summary-shipping-label').textContent = isCashAtBranch ? 'Entrega' : 'Envío';
                document.querySelector('#summary-shipping-cost').textContent = isCashAtBranch ? 'Recoger en sucursal' : 'Por confirmar';
                cartItems = [];
                renderOrder();
                orderSummary.hidden = true;
                shippingStep.hidden = true;
                paymentStep.hidden = true;
                oxxoDemo.hidden = paymentMethod !== 'oxxo';
                transferDemo.hidden = paymentMethod !== 'transferencia';
                orderConfirmation.hidden = false;
                checkoutTitle.textContent = 'Pedido registrado';
                checkoutIntro.textContent = isCashAtBranch
                    ? 'Tu pedido quedó registrado y el pago está pendiente en sucursal.'
                    : 'Tu pedido quedó pendiente de pago.';
                document.querySelector('#confirmation-message').textContent = isCashAtBranch
                    ? `Registramos el pedido #${result.sale_id} por ${money.format(result.total)}. Elegiste pagar en efectivo al recoger en sucursal. El pago quedó pendiente.${cartCleanupWarning ? ' El carrito guardado no se pudo limpiar automáticamente.' : ''}`
                    : `Registramos el pedido #${result.sale_id} por ${money.format(result.total)}. Elegiste pagar con ${paymentName}. Aún no se ha realizado ningún cobro; contáctanos para recibir las instrucciones y completar el pago.${cartCleanupWarning ? ' El carrito guardado no se pudo limpiar automáticamente.' : ''}`;
                document.querySelector('#delivery-estimate').textContent = estimatedDelivery;
                document.querySelector('#delivery-estimate').hidden = isCashAtBranch;
                document.querySelector('#payment-contact').hidden = isCashAtBranch;
                const transferMessage = `Hola, quiero consultar sobre mi pedido #${result.sale_id} y enviar mi comprobante.`;
                transferContact.href = `https://wa.me/527831464872?text=${encodeURIComponent(transferMessage)}`;
                setStatus(statusElement, '');
            } catch (error) {
                setStatus(statusElement, error.message || 'Ocurrió un error al registrar tu pedido.', 'error');
                if (isCashAtBranch) {
                    retryCashOrderButton.hidden = false;
                } else {
                    confirmOrderButton.disabled = !Array.from(paymentOptions).some((option) => option.checked);
                }
            }
        }

        retryCashOrderButton.addEventListener('click', () => {
            if (cartItems.length > 0) submitOrder('efectivo', null, false);
        });

        checkoutForm.addEventListener('submit', (event) => {
            event.preventDefault();
            if (paymentStep.hidden) {
                continuePaymentButton.click();
                return;
            }
            const selectedPayment = Array.from(paymentOptions).find((option) => option.checked);
            if (!selectedPayment || !shippingDetails || cartItems.length === 0) return;
            if (selectedPayment.value === 'tarjeta') {
                const invalidCardField = Array.from(cardInputs).find((field) => !field.reportValidity());
                if (invalidCardField) return;
            }
            submitOrder(selectedPayment.value, shippingDetails, saveAddress);
        });

        initializeCheckout().then(() => {
            if (!cashAtBranch) return;
            document.querySelector('#summary-shipping-label').textContent = 'Entrega';
            document.querySelector('#summary-shipping-cost').textContent = 'Recoger en sucursal';
            if (cartItems.length === 0) {
                setStatus(cashStatus, 'El carrito está vacío. Agrega productos antes de confirmar.', 'error');
                cashEmptyCartLink.hidden = false;
                return;
            }
            submitOrder('efectivo', null, false);
        }).catch((error) => {
            continuePaymentButton.disabled = true;
            confirmOrderButton.disabled = true;
            if (cashAtBranch) {
                setStatus(cashStatus, error.message || 'No se pudo cargar el resumen del pedido.', 'error');
                cashEmptyCartLink.hidden = false;
            } else {
                setStatus(shippingStatus, error.message || 'No se pudo cargar el resumen del pedido.', 'error');
            }
        });
    </script>
</body>
</html>
