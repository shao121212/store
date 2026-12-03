<?php
require_once __DIR__ . '/database.php';

session_start();
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$year = date('Y');
$products = [];
$databaseError = null;

try {
    $database = getDatabaseConnection();
    $products = getMenuProducts($database);
} catch (PDOException $exception) {
    error_log('No se pudieron cargar los productos de Sugar Cat: ' . $exception->getMessage());
    $databaseError = 'No se pudieron cargar los productos. Verifica las tablas de categorías en la base de datos sugar.';
}

$categories = array_keys(getMenuCategoryTables());
$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fff4fa">
    <link rel="icon" type="image/jpeg" href="favicon.jpg">
    <title>Sugar Cat | Dulzura hecha con amor</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #392733;
            --muted: #806875;
            --pink: #ed83b6;
            --pink-dark: #d95c99;
            --pink-light: #ffe3f1;
            --paper: #fff9fc;
            --grid: rgba(211, 157, 191, 0.2);
            font-family: "Trebuchet MS", Arial, sans-serif;
            color: var(--ink);
            background: var(--paper);
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            background-color: var(--paper);
            background-image:
                linear-gradient(90deg, transparent 39px, var(--grid) 40px, transparent 41px),
                linear-gradient(transparent 39px, var(--grid) 40px, transparent 41px);
            background-size: 40px 40px;
        }

        a { color: inherit; }
        button, input { font: inherit; }
        button { color: inherit; }
        .site-header {
            width: min(100% - 40px, 1120px);
            min-height: 88px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }
        .brand {
            color: var(--pink-dark);
            font-family: Georgia, serif;
            font-size: 1.55rem;
            font-weight: 900;
            line-height: 0.82;
            text-decoration: none;
            text-transform: uppercase;
            transform: rotate(-4deg);
        }
        .brand span { display: block; margin-left: 9px; }
        .main-nav { display: flex; align-items: center; gap: 14px; }
        .main-nav a {
            padding: 7px 13px;
            border: 2px solid var(--pink);
            background: rgba(255, 255, 255, 0.7);
            font-family: Georgia, serif;
            font-size: 1.05rem;
            text-decoration: none;
            transition: background 160ms ease, transform 160ms ease;
        }
        .main-nav a:hover { background: var(--pink-light); transform: translateY(-2px); }
        .header-actions { display: flex; align-items: center; gap: 12px; }
        .search-wrap {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border: 1px solid #ecc8dc;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.8);
        }
        .search-wrap input {
            width: 105px;
            border: 0;
            outline: 0;
            background: transparent;
            color: var(--ink);
            font-size: 0.85rem;
        }
        .search-wrap input::placeholder { color: #997f8d; }
        .cart-button {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            border: 1px solid #ecc8dc;
            border-radius: 999px;
            background: #fff;
            cursor: pointer;
        }
        .cart-count {
            min-width: 21px;
            height: 21px;
            padding: 2px 5px;
            border-radius: 50%;
            background: var(--pink);
            color: #fff;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .account-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 5px 12px 5px 5px;
            border: 1px solid #ecc8dc;
            border-radius: 999px;
            background: #fff;
            font-size: 0.85rem;
            text-decoration: none;
        }
        .account-avatar { width: 32px; height: 32px; display: block; overflow: hidden; border-radius: 50%; }
        .account-button img { width: 100%; height: 100%; object-fit: cover; }
        .account-button:hover { background: var(--pink-light); }
        .account-button:focus-visible { outline: 2px solid var(--pink-dark); outline-offset: 2px; }
        .cart-view {
            min-height: 65vh;
            padding: 38px 0 52px;
        }
        .cart-view h1 { margin-bottom: 30px; }
        .cart-items { display: grid; gap: 14px; }
        .cart-item {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 105px 132px 100px 38px;
            align-items: center;
            gap: 16px;
            padding: 14px;
            border: 1px solid #efb5d0;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 3px 3px 0 rgba(217, 92, 153, 0.1);
        }
        .cart-product { display: flex; align-items: center; gap: 14px; min-width: 0; }
        .cart-product-art {
            width: 76px;
            height: 70px;
            flex: 0 0 76px;
            display: grid;
            place-items: center;
            overflow: hidden;
            border: 1px solid #efb5d0;
            background: #f4b2d2;
            font-size: 2.5rem;
        }
        .cart-product-art img { width: 100%; height: 100%; object-fit: contain; }
        .cart-product-name { margin: 0 0 5px; font-family: Georgia, serif; font-size: 1rem; }
        .cart-product-details { margin: 0; color: var(--muted); font-size: 0.78rem; }
        .cart-unit-price, .cart-line-total { text-align: center; }
        .cart-line-total { color: var(--pink-dark); font-weight: 700; }
        .quantity-control {
            display: flex;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
            border: 1px solid #ecc8dc;
            border-radius: 999px;
            background: #fff;
        }
        .quantity-control button {
            width: 38px;
            height: 36px;
            border: 0;
            background: transparent;
            color: var(--pink-dark);
            font-size: 1.15rem;
            cursor: pointer;
        }
        .quantity-control button:hover { background: var(--pink-light); }
        .quantity-value { min-width: 28px; text-align: center; }
        .remove-item {
            width: 34px;
            height: 34px;
            border: 1px solid #ecc8dc;
            border-radius: 50%;
            background: #fff;
            color: var(--pink-dark);
            font-size: 1.15rem;
            cursor: pointer;
        }
        .remove-item:hover { background: var(--pink-light); }
        .cart-summary {
            max-width: 540px;
            margin: 24px 0 0 auto;
            padding: 18px 22px;
            border: 1px solid #f1d6e4;
            background: rgba(255, 255, 255, 0.9);
        }
        .cart-summary-row { display: flex; justify-content: space-between; gap: 18px; margin: 7px 0; }
        .cart-summary-total {
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1px solid #f1d6e4;
            color: var(--pink-dark);
            font-size: 1.15rem;
            font-weight: 700;
        }
        .register-sale { margin-top: 16px; padding: 12px 16px; }
        .register-sale:disabled { opacity: 0.6; cursor: wait; }
        .cart-feedback { min-height: 1.4em; margin: 12px 0 0; color: var(--muted); text-align: right; }
        .cart-empty { padding: 32px 15px; border: 1px dashed #e58ab7; background: rgba(255,255,255,.7); color: var(--muted); text-align: center; }

        main { width: min(100% - 40px, 1120px); margin: 0 auto; }
        .school-warning {
            margin: 0 0 22px;
            padding: 13px 18px;
            border-left: 4px solid #d88a21;
            background: #fff1d6;
            color: #694b1b;
            font-size: 0.9rem;
            font-weight: 700;
            line-height: 1.5;
            text-align: center;
        }
        .hero {
            position: relative;
            min-height: 230px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr 190px;
            align-items: center;
            gap: 20px;
            padding: 30px clamp(24px, 5vw, 62px);
            border: 2px solid #e975aa;
            background:
                linear-gradient(90deg, rgba(255, 218, 237, 0.97), rgba(255, 191, 223, 0.96)),
                var(--pink-light);
            box-shadow: 7px 7px 0 rgba(217, 92, 153, 0.13);
        }
        .hero::after {
            position: absolute;
            right: -15px;
            bottom: -22px;
            width: 142px;
            height: 160px;
            background-color: rgba(217, 92, 153, 0.14);
            background-image: linear-gradient(90deg, transparent 50%, rgba(255,255,255,.65) 50%), linear-gradient(transparent 50%, rgba(255,255,255,.65) 50%);
            background-size: 24px 24px;
            content: "";
            transform: rotate(-7deg);
        }
        .hero-copy, .hero-links, .cat-doodle { position: relative; z-index: 1; }
        .hero-copy ul { margin: 0; padding-left: 24px; list-style: circle; }
        .hero-copy li {
            margin: 3px 0;
            font-family: Georgia, serif;
            font-size: clamp(1.35rem, 3vw, 2rem);
            font-style: italic;
        }
        .hero-links { display: grid; gap: 13px; }
        .hero-links a {
            width: fit-content;
            color: #60354b;
            font-family: Georgia, serif;
            font-size: 1.12rem;
            text-decoration: none;
        }
        .hero-links a:hover { color: #a12b69; text-decoration: underline; }
        .cat-doodle { width: 175px; height: auto; justify-self: center; }
        .about-section {
            min-height: 420px;
            margin-bottom: 28px;
            border: 2px solid #e975aa;
            background: rgba(255, 255, 255, 0.92);
            box-shadow: 7px 7px 0 rgba(217, 92, 153, 0.13);
        }
        .about-banner {
            min-height: 220px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 28px clamp(24px, 5vw, 64px);
            border-bottom: 2px solid #e975aa;
            background: linear-gradient(90deg, #ffdaed, #ffbfdf);
        }
        .about-heading h1 {
            margin: 0;
            color: #60354b;
            font-family: Georgia, serif;
            font-size: clamp(2.8rem, 7vw, 5.2rem);
        }
        .about-heading h1 span {
            display: block;
            margin-top: 5px;
            color: var(--pink-dark);
            font-family: "Segoe Script", "Brush Script MT", cursive;
            font-size: 0.38em;
        }
        .about-kicker {
            margin: 0 0 8px;
            color: var(--pink-dark);
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }
        .about-banner img { width: 190px; max-height: 190px; object-fit: contain; }
        .about-story {
            display: grid;
            grid-template-columns: 1fr 0.72fr;
            gap: clamp(24px, 5vw, 50px);
            padding: clamp(28px, 5vw, 48px);
        }
        .about-copy {
            color: #4d3945;
            font-family: Georgia, serif;
            font-size: 1.08rem;
            line-height: 1.62;
        }
        .about-copy p { margin: 0 0 1.35em; }
        .about-copy p:last-child { margin-bottom: 0; }
        .about-side { display: flex; flex-direction: column; gap: 22px; }
        .about-quote {
            margin: 0;
            padding: 24px;
            border: 2px solid #392733;
            border-radius: 18px 18px 18px 3px;
            background: #fff4fa;
            color: #392733;
            font-family: Georgia, serif;
            font-size: 1.25rem;
            font-style: italic;
            line-height: 1.45;
        }
        .about-team { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .team-name {
            margin: 0;
            padding: 12px 8px;
            border: 1px solid #efb5d0;
            background: #fff4fa;
            color: #60354b;
            font-family: Georgia, serif;
            text-align: center;
        }
        .menu-view { min-height: 420px; padding: 42px 0; }
        .menu-intro { margin: -14px 0 26px; color: var(--muted); text-align: center; }
        .category-buttons {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
            margin-bottom: 30px;
        }
        .category-button {
            padding: 10px 20px;
            border: 1px solid #e58ab7;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.85);
            cursor: pointer;
            transition: background 160ms ease, color 160ms ease, transform 160ms ease;
        }
        .category-button:hover { transform: translateY(-2px); }
        .category-button[aria-pressed="true"] {
            border-color: var(--pink-dark);
            background: var(--pink-dark);
            color: #fff;
        }
        .category-panel {
            min-height: 190px;
            text-align: center;
        }
        .category-panel h2 { margin: 0 0 24px; color: var(--pink-dark); font-family: Georgia, serif; }
        .category-panel p { margin: 32px 0; color: var(--muted); }
        .back-home {
            display: block;
            margin: 24px auto 0;
            padding: 9px 16px;
            border: 1px solid #e58ab7;
            background: #fff;
            cursor: pointer;
        }
        [hidden] { display: none !important; }

        .products-section { padding: 36px 0 42px; }
        .section-title {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 18px;
            margin: 0 0 30px;
            color: var(--pink-dark);
            font-family: Georgia, serif;
            font-size: clamp(1.55rem, 3vw, 2rem);
            text-align: center;
        }
        .section-title::before, .section-title::after {
            width: min(14vw, 130px);
            height: 13px;
            border-top: 2px solid var(--pink);
            border-radius: 50%;
            content: "";
        }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 22px;
        }
        .product-card {
            padding: 10px;
            border: 2px solid #e58ab7;
            background: rgba(255, 255, 255, 0.83);
            box-shadow: 4px 4px 0 rgba(217, 92, 153, 0.12);
            text-align: center;
            transition: transform 180ms ease, box-shadow 180ms ease;
        }
        .product-card:hover { transform: translateY(-4px); box-shadow: 6px 8px 0 rgba(217, 92, 153, 0.16); }
        .product-art {
            min-height: 126px;
            display: grid;
            place-items: center;
            overflow: hidden;
            border: 1px solid #efb5d0;
            background:
                linear-gradient(90deg, transparent 47%, rgba(255,255,255,.22) 48%, transparent 50%),
                linear-gradient(transparent 47%, rgba(255,255,255,.22) 48%, transparent 50%),
                #f4b2d2;
            background-size: 18px 18px;
        }
        .product-emoji {
            display: block;
            font-size: clamp(4rem, 8vw, 6rem);
            line-height: 1;
            filter: drop-shadow(0 5px 1px rgba(91, 45, 68, 0.12));
            transition: transform 180ms ease;
        }
        .product-card:hover .product-emoji { transform: rotate(-5deg) scale(1.08); }
        .product-image {
            display: block;
            width: min(100%, 150px);
            height: 110px;
            object-fit: contain;
            filter: drop-shadow(0 8px 10px rgba(81, 36, 21, 0.12));
            transition: transform 180ms ease;
        }
        .frappe-image {
            width: min(100%, 220px);
            height: 160px;
        }
        .product-card:hover .product-image { transform: rotate(-4deg) scale(1.04); }
        .product-info { padding: 10px 4px 3px; }
        .product-name {
            margin: 0;
            font-family: Georgia, serif;
            font-size: 1.1rem;
        }
        .product-details { min-height: 2.5em; margin: 5px 0; color: var(--muted); font-size: 0.78rem; }
        .product-price { margin: 4px 0 10px; color: var(--muted); font-size: 0.94rem; }
        .add-button {
            width: 100%;
            padding: 9px 10px;
            border: 0;
            background: var(--pink-dark);
            color: #fff;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 160ms ease;
        }
        .add-button:hover { background: #b9407b; }
        .buy-now-button {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid var(--pink-dark);
            background: #fff;
            color: var(--pink-dark);
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 160ms ease, color 160ms ease;
        }
        .buy-now-button:hover { background: var(--pink-light); }
        .checkout-choice-dialog {
            width: min(100% - 32px, 440px);
            padding: 25px;
            border: 2px solid #e58ab7;
            background: var(--paper);
            color: var(--ink);
            box-shadow: 7px 7px 0 rgba(217, 92, 153, 0.18);
        }
        .checkout-choice-dialog::backdrop { background: rgba(57, 39, 51, 0.52); }
        .checkout-choice-dialog h2 { margin: 0 0 8px; color: var(--pink-dark); font-family: Georgia, serif; }
        .checkout-choice-dialog p { margin: 0 0 20px; color: var(--muted); line-height: 1.5; }
        .checkout-choice-actions { display: grid; gap: 10px; }
        .checkout-choice-actions button {
            min-height: 44px;
            padding: 10px 14px;
            border: 1px solid var(--pink-dark);
            background: #fff;
            color: var(--pink-dark);
            cursor: pointer;
        }
        .checkout-choice-actions button[value="sucursal"] { background: var(--pink-dark); color: #fff; }
        .checkout-choice-actions button:hover { filter: brightness(0.96); }

        .promise-bar {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
            padding: 16px 12px;
            border: 2px solid #e58ab7;
            background: rgba(255, 228, 241, 0.86);
        }
        .promise {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 9px;
            color: #59404f;
            font-size: 0.87rem;
            text-align: left;
        }
        .promise-icon { font-size: 1.45rem; }
        .social-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            text-decoration: none;
        }
        .social-link:hover { color: var(--pink-dark); }
        .social-link:focus-visible { outline: 2px solid var(--pink-dark); outline-offset: 4px; }
        footer {
            padding: 23px 20px 30px;
            color: var(--muted);
            font-size: 0.85rem;
            text-align: center;
        }
        footer p { margin: 4px 0; }
        .toast {
            position: fixed;
            right: 20px;
            bottom: 20px;
            z-index: 5;
            max-width: calc(100% - 40px);
            padding: 12px 18px;
            border: 1px solid #e58ab7;
            background: #fff;
            box-shadow: 0 5px 20px rgba(57, 39, 51, 0.12);
            opacity: 0;
            pointer-events: none;
            transform: translateY(12px);
            transition: opacity 180ms ease, transform 180ms ease;
        }
        .toast.visible { opacity: 1; transform: translateY(0); }
        .empty-results { grid-column: 1 / -1; color: var(--muted); text-align: center; }

        @media (max-width: 760px) {
            .site-header { flex-wrap: wrap; padding: 16px 0; gap: 14px; }
            .main-nav { order: 3; width: 100%; justify-content: center; }
            .main-nav a { padding: 6px 10px; font-size: 0.95rem; }
            .header-actions { margin-left: auto; }
            .hero { grid-template-columns: 1fr 1fr 130px; min-height: 210px; padding: 24px; }
            .cat-doodle { width: 130px; }
            .about-banner { min-height: 190px; padding: 24px; }
            .about-banner img { width: 145px; }
            .about-story { grid-template-columns: 1fr; }
            .product-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
            .promise-bar { grid-template-columns: repeat(2, 1fr); }
            .cart-item { grid-template-columns: minmax(0, 1fr) 130px 90px 36px; gap: 10px; }
            .cart-product { grid-column: 1 / -1; }
            .cart-unit-price { display: none; }
        }
        @media (max-width: 480px) {
            .site-header, main { width: min(100% - 26px, 1120px); }
            .school-warning { padding: 11px 12px; font-size: 0.82rem; }
            .brand { font-size: 1.3rem; }
            .search-wrap { padding: 7px; }
            .search-wrap input { width: 78px; }
            .cart-button { padding: 7px 9px; }
            .cart-item { grid-template-columns: 1fr auto; gap: 9px; padding: 10px; }
            .cart-product { grid-column: 1 / -1; }
            .quantity-control { grid-column: 1; width: 126px; }
            .cart-line-total { grid-column: 2; grid-row: 2; }
            .remove-item { grid-column: 2; grid-row: 1; justify-self: end; }
            .cart-summary { padding: 15px; }
            .hero {
                grid-template-columns: 1fr 94px;
                gap: 10px;
                padding: 22px 16px;
            }
            .hero-copy { grid-column: 1 / -1; }
            .hero-copy ul { padding-left: 20px; }
            .hero-copy li { font-size: 1.45rem; }
            .hero-links { grid-column: 1; grid-row: 2; }
            .hero-links a { font-size: 0.95rem; }
            .cat-doodle { width: 100px; grid-column: 2; grid-row: 2; }
            .about-banner { min-height: 220px; padding: 24px 18px; }
            .about-banner img {
                position: absolute;
                right: -12px;
                width: 115px;
                opacity: 0.35;
            }
            .about-banner { position: relative; overflow: hidden; }
            .about-story { gap: 20px; padding: 24px 18px 28px; }
            .about-copy { font-size: 1rem; }
            .products-section { padding-top: 30px; }
            .section-title { gap: 8px; margin-bottom: 22px; }
            .section-title::before, .section-title::after { width: 30px; }
            .product-grid { gap: 12px; }
            .product-card { padding: 7px; }
            .product-art { min-height: 105px; }
            .product-emoji { font-size: 4.1rem; }
            .product-name { font-size: 0.98rem; }
            .add-button { padding: 8px 4px; font-size: 0.8rem; }
            .promise-bar { gap: 10px 6px; padding: 13px 7px; }
            .promise { gap: 5px; font-size: 0.72rem; }
            .promise-icon { font-size: 1.15rem; }
        }
    </style>
</head>
<body data-authenticated="<?= isset($_SESSION['customer_id']) ? 'true' : 'false' ?>">
    <header class="site-header" id="inicio">
        <a class="brand" href="#inicio" aria-label="Sugar Cat, inicio" data-home-view>Sugar<span>Cat</span></a>
        <nav class="main-nav" aria-label="Navegación principal">
            <a href="#inicio" data-home-view>Inicio</a>
            <a href="#nosotros" data-open-about>Nosotros</a>
            <a href="#contacto">Contacto</a>
            <a href="empleados.php">Empleados</a>
        </nav>
        <div class="header-actions">
            <label class="search-wrap" aria-label="Buscar productos">
                <span aria-hidden="true">⌕</span>
                <input id="product-search" type="search" placeholder="Buscar..." autocomplete="off">
            </label>
            <button class="cart-button" id="open-cart" type="button" aria-label="Ver carrito">
                <span aria-hidden="true">♡</span>
                <span class="cart-count" aria-live="polite">0</span>
            </button>
            <a class="account-button" href="cuentaregi.php" aria-label="<?= isset($_SESSION['customer_username']) ? 'Mi cuenta: ' . $escape($_SESSION['customer_username']) : 'Iniciar sesión o crear una cuenta' ?>">
                <span class="account-avatar"><img src="imagenes/icono-cuenta.png" alt=""></span>
                <?php if (isset($_SESSION['customer_username'])): ?>
                    <span><?= $escape($_SESSION['customer_username']) ?></span>
                <?php endif; ?>
            </a>
        </div>
    </header>

    <main>
        <p class="school-warning" role="alert">Proyecto escolar, este sitio web no es real, no puedes realizar ninguna compra, todos los datos son falsos y no puedes realizar pagos.</p>
        <section class="hero home-view" aria-label="Sobre Sugar Cat">
            <div class="hero-copy">
                <ul>
                    <li>Dulzura</li>
                    <li>hecha</li>
                    <li>con amor</li>
                </ul>
            </div>
            <div class="hero-links">
                <a href="#menu" data-open-menu>♡ Ver nuestro menú</a>
                <a href="#contacto">♡ Hacer pedido</a>
            </div>
            <img class="cat-doodle" src="cat-doodle.png" alt="Un gatito pastelero" width="266" height="230">
        </section>

        <section class="about-section" id="nosotros" aria-labelledby="about-title" hidden>
            <div class="about-banner">
                <div class="about-heading">
                    <p class="about-kicker">Nuestra historia</p>
                    <h1 id="about-title">Nosotros<span>esto lo hicimos nosotros ♡</span></h1>
                </div>
                <img src="cat-doodle.png" alt="Gatito pastelero de Sugar Cat" width="266" height="230">
            </div>

            <div class="about-story">
                <div class="about-copy">
                    <p>Nuestra pastelería nació como un proyecto escolar, pero poco a poco se convirtió en algo más especial para nosotros, Juliet, Zuemmy, Daira y Pablo. Al principio, todo parecía sencillo, pero conforme fuimos avanzando nos dimos cuenta de que crear algo desde cero requería tiempo, esfuerzo, paciencia y muchas ideas. Hubo momentos en los que no sabíamos cómo hacer algunas cosas, tuvimos que corregir errores y buscar la manera de ponernos de acuerdo, pero cada dificultad nos ayudó a aprender algo nuevo.</p>

                    <p>Para mí, este proyecto representa mucho más que una simple página web o una pastelería. Representa todo el trabajo que hay detrás, las ideas que compartimos, los detalles que fuimos creando y el esfuerzo que cada uno aportó para que esto pudiera hacerse realidad. Aunque cada quien tiene su propia forma de pensar y hacer las cosas, logramos reunir nuestras ideas para darle vida a un proyecto que lleva un poquito de nosotros.</p>

                    <p>Durante este proceso entendí que no todo tiene que salir perfecto desde el principio, porque también se aprende de los errores y de las cosas que tenemos que volver a intentar. Lo importante es seguir adelante, aportar lo mejor de nosotros y sentirnos orgullosos de lo que vamos construyendo. Cada parte de nuestra pastelería, desde su nombre hasta el diseño de la página y los productos que ofrecemos, forma parte de nuestro esfuerzo y creatividad.</p>

                    <p>Al final, quiero que nuestra pastelería sea el reflejo de lo que somos capaces de hacer cuando ponemos dedicación en algo. Tal vez comenzó como una tarea de la escuela, pero para nosotros se convirtió en una experiencia llena de aprendizajes, ideas y momentos que forman parte de este camino. Porque más allá de vender pasteles y postres, lo que buscamos es crear algo propio, algo que tenga nuestra esencia y que podamos mirar con orgullo y decir: esto lo hicimos nosotros.</p>
                </div>

                <aside class="about-side" aria-label="Equipo Sugar Cat">
                    <blockquote class="about-quote">
                        Creamos algo propio, con nuestras ideas, nuestro esfuerzo y un poco de nuestra esencia.
                    </blockquote>
                    <div class="about-team">
                        <p class="team-name">Juliet</p>
                        <p class="team-name">Zuemmy</p>
                        <p class="team-name">Daira</p>
                        <p class="team-name">Pablo</p>
                    </div>
                </aside>
            </div>
            <button class="back-home" type="button" data-home-view>Volver al inicio</button>
        </section>

        <section class="menu-view" id="menu" aria-labelledby="menu-title" hidden>
            <h1 class="section-title" id="menu-title">♡ Nuestro menú ♡</h1>
            <p class="menu-intro">Elige una categoría para explorar nuestros productos.</p>
            <div class="category-buttons" role="group" aria-label="Categorías del menú">
                <?php foreach ($categories as $index => $category): ?>
                    <button class="category-button" type="button" data-category="<?= $escape($category) ?>" aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>"><?= $escape($category) ?></button>
                <?php endforeach; ?>
            </div>
            <div class="category-panel" aria-live="polite">
                <h2 id="selected-category"><?= $escape($categories[0] ?? 'Menú') ?></h2>
                <p id="category-message" <?= $products !== [] && $databaseError === null ? 'hidden' : '' ?>><?= $databaseError !== null ? $escape($databaseError) : 'Todavía no hay productos activos en el menú.' ?></p>
                <div class="product-grid" id="category-products" <?= $products === [] || $databaseError !== null ? 'hidden' : '' ?>>
                    <?php foreach ($products as $product): ?>
                        <article class="product-card" data-menu-category="<?= $escape($product['category']) ?>" data-product="<?= $escape($product['search_terms']) ?>">
                            <div class="product-art">
                                <?php if ($product['image'] !== null): ?>
                                    <img class="product-image frappe-image" src="<?= $escape($product['image']) ?>" alt="<?= $escape($product['name'] . ' de chocolate') ?>">
                                <?php else: ?>
                                    <span class="product-emoji" role="img" aria-label="<?= $escape($product['name']) ?>"><?= $escape($product['emoji']) ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="product-info">
                                <h3 class="product-name"><?= $escape($product['name']) ?></h3>
                                <?php if ($product['details'] !== ''): ?>
                                    <p class="product-details"><?= $escape($product['details']) ?></p>
                                <?php endif; ?>
                                <p class="product-price">$<?= $escape(number_format((float) $product['price'], 2)) ?><?= in_array($product['category'], ['Galletas', 'Donas'], true) ? ' c/u' : '' ?></p>
                                <button class="add-button" type="button"
                                    data-product-id="<?= $escape($product['id']) ?>"
                                    data-category="<?= $escape($product['category']) ?>"
                                    data-name="<?= $escape($product['name']) ?>"
                                    data-price="<?= $escape(number_format((float) $product['price'], 2, '.', '')) ?>"
                                    data-details="<?= $escape($product['details']) ?>"
                                    data-emoji="<?= $escape($product['emoji']) ?>"
                                    data-image="<?= $escape($product['image'] ?? '') ?>">Agregar al carrito</button>
                                <button class="buy-now-button" type="button" data-product-id="<?= $escape($product['id']) ?>">Comprar ahora</button>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
            <button class="back-home" type="button" data-home-view>Volver al inicio</button>
        </section>

        <section class="products-section home-view" id="productos" aria-labelledby="products-title">
            <h1 class="section-title" id="products-title">♡ Productos destacados ♡</h1>
            <div class="product-grid" id="product-grid">
                <?php if ($databaseError !== null): ?>
                    <p class="empty-results"><?= $escape($databaseError) ?></p>
                <?php elseif ($products === []): ?>
                    <p class="empty-results">Todavía no hay productos activos para mostrar.</p>
                <?php else: ?>
                    <?php foreach ($products as $index => $product): ?>
                        <article class="product-card" data-featured="<?= $index < 4 ? 'true' : 'false' ?>" data-product="<?= $escape($product['search_terms']) ?>" <?= $index >= 4 ? 'hidden' : '' ?>>
                            <div class="product-art">
                                <?php if ($product['image'] !== null): ?>
                                    <img class="product-image frappe-image" src="<?= $escape($product['image']) ?>" alt="<?= $escape($product['name'] . ' de chocolate') ?>">
                                <?php else: ?>
                                    <span class="product-emoji" role="img" aria-label="<?= $escape($product['name']) ?>"><?= $escape($product['emoji']) ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="product-info">
                                <h2 class="product-name"><?= $escape($product['name']) ?></h2>
                                <?php if ($product['details'] !== ''): ?>
                                    <p class="product-details"><?= $escape($product['details']) ?></p>
                                <?php endif; ?>
                                <p class="product-price">$<?= $escape(number_format((float) $product['price'], 2)) ?></p>
                                <button class="add-button" type="button"
                                    data-product-id="<?= $escape($product['id']) ?>"
                                    data-category="<?= $escape($product['category']) ?>"
                                    data-name="<?= $escape($product['name']) ?>"
                                    data-price="<?= $escape(number_format((float) $product['price'], 2, '.', '')) ?>"
                                    data-details="<?= $escape($product['details']) ?>"
                                    data-emoji="<?= $escape($product['emoji']) ?>"
                                    data-image="<?= $escape($product['image'] ?? '') ?>">Agregar al carrito</button>
                                <button class="buy-now-button" type="button" data-product-id="<?= $escape($product['id']) ?>">Comprar ahora</button>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>

        <section class="cart-view" id="cart-view" aria-labelledby="cart-title" hidden data-csrf-token="<?= $escape($_SESSION['csrf_token']) ?>">
            <h1 class="section-title" id="cart-title">♡ Tu carrito ♡</h1>
            <p id="cart-empty" class="cart-empty" hidden>Tu carrito está vacío. Agrega algo rico del menú.</p>
            <div class="cart-items" id="cart-items"></div>
            <div class="cart-summary" id="cart-summary" hidden>
                <div class="cart-summary-row"><span>Subtotal</span><strong id="cart-subtotal">$0.00</strong></div>
                <div class="cart-summary-row cart-summary-total"><span>Total</span><strong id="cart-total">$0.00</strong></div>
                <button class="add-button register-sale" id="register-sale" type="button">Registrar venta</button>
                <p class="cart-feedback" id="cart-feedback" role="status" aria-live="polite"></p>
            </div>
            <button class="back-home" type="button" data-home-view>Seguir comprando</button>
        </section>

        <section class="promise-bar home-view" aria-label="Beneficios de Sugar Cat">
            <div class="promise"><span class="promise-icon" aria-hidden="true">🚚</span><span>Envíos locales<br>y nacionales</span></div>
            <div class="promise"><span class="promise-icon" aria-hidden="true">♡</span><span>Ingredientes<br>de calidad</span></div>
            <div class="promise"><span class="promise-icon" aria-hidden="true">🐱</span><span>Hechos con<br>amor</span></div>
            <div class="promise"><span class="promise-icon" aria-hidden="true">✓</span><span>Pagos<br>seguros</span></div>
            <div class="promise">
                <a class="social-link" href="https://www.instagram.com/sugarcats.ss/?utm_source=ig_web_button_share_sheet" target="_blank" rel="noopener noreferrer" aria-label="Síguenos en Instagram">
                    <span class="promise-icon" aria-hidden="true">◎ ♪</span>
                    <span>Síguenos en nuestras<br>redes sociales</span>
                </a>
            </div>
        </section>
    </main>

    <footer id="contacto">
        <p>¿Se te antojó algo? <a href="https://wa.me/527831464872?text=Hola%2C%20quiero%20hacer%20un%20pedido%20en%20Sugar%20Cat." target="_blank" rel="noopener noreferrer">Escríbenos para hacer tu pedido</a> ♡</p>
        <p>&copy; <?= htmlspecialchars($year, ENT_QUOTES, 'UTF-8') ?> Sugar Cat · Hecho con amor</p>
    </footer>
    <dialog class="checkout-choice-dialog" id="checkout-choice-dialog" aria-labelledby="checkout-choice-title">
        <form method="dialog">
            <h2 id="checkout-choice-title">¿Cómo deseas pagar?</h2>
            <p>Elige efectivo al recoger en sucursal o continúa con el proceso de pago en línea.</p>
            <div class="checkout-choice-actions">
                <button type="submit" value="sucursal">Efectivo en sucursal</button>
                <button type="submit" value="en-linea">Pago en línea</button>
                <button type="submit" value="cancelar">Cancelar</button>
            </div>
        </form>
    </dialog>
    <div class="toast" role="status" aria-live="polite"></div>

    <script>
        const cartCount = document.querySelector('.cart-count');
        const cartButton = document.querySelector('#open-cart');
        const cartView = document.querySelector('#cart-view');
        const cartItemsElement = document.querySelector('#cart-items');
        const cartEmpty = document.querySelector('#cart-empty');
        const cartSummary = document.querySelector('#cart-summary');
        const cartSubtotal = document.querySelector('#cart-subtotal');
        const cartTotal = document.querySelector('#cart-total');
        const registerSaleButton = document.querySelector('#register-sale');
        const cartFeedback = document.querySelector('#cart-feedback');
        const checkoutChoiceDialog = document.querySelector('#checkout-choice-dialog');
        const toast = document.querySelector('.toast');
        const searchInput = document.querySelector('#product-search');
        const menuView = document.querySelector('#menu');
        const aboutView = document.querySelector('#nosotros');
        const homeViews = document.querySelectorAll('.home-view');
        const selectedCategory = document.querySelector('#selected-category');
        const categoryMessage = document.querySelector('#category-message');
        const categoryProducts = document.querySelector('#category-products');
        const categoryButtons = document.querySelectorAll('.category-button');
        const searchWrap = searchInput.closest('.search-wrap');
        const isAuthenticated = document.body.dataset.authenticated === 'true';
        const guestCartKey = 'sugar-cat-guest-cart';
        const cart = new Map();
        let cartReady = !isAuthenticated;
        let cartSaveQueue = Promise.resolve();
        let toastTimer;
        const money = new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' });

        function showToast(message) {
            toast.textContent = message;
            toast.classList.add('visible');
            window.clearTimeout(toastTimer);
            toastTimer = window.setTimeout(() => toast.classList.remove('visible'), 3500);
        }

        function persistCart() {
            if (!isAuthenticated) {
                try {
                    localStorage.setItem(
                        guestCartKey,
                        JSON.stringify(Array.from(cart.values(), (item) => ({ id: item.id, quantity: item.quantity })))
                    );
                } catch (error) {
                    showToast('No se pudo guardar el carrito en este navegador.');
                }
                return Promise.resolve();
            }

            const items = Array.from(cart.values(), (item) => ({ id: item.id, quantity: item.quantity }));
            const save = cartSaveQueue.catch(() => {}).then(async () => {
                const response = await fetch('cuentaregi.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        action: 'save_cart',
                        csrf_token: cartView.dataset.csrfToken,
                        items,
                    }),
                });
                const result = await response.json();
                if (!response.ok) {
                    throw new Error(result.error || 'No se pudo guardar tu carrito.');
                }
            });
            cartSaveQueue = save;
            save.catch((error) => showToast(error.message || 'No se pudo guardar tu carrito.'));
            return save;
        }

        function restoreGuestCart() {
            try {
                const savedItems = JSON.parse(localStorage.getItem(guestCartKey) || '[]');
                if (!Array.isArray(savedItems)) {
                    throw new Error('El carrito guardado tiene un formato no válido.');
                }

                savedItems.forEach((savedItem) => {
                    if (
                        !savedItem
                        || typeof savedItem.id !== 'string'
                        || !/^[a-f0-9]{64}$/.test(savedItem.id)
                        || !Number.isInteger(savedItem.quantity)
                        || savedItem.quantity < 1
                        || savedItem.quantity > 99
                    ) {
                        return;
                    }

                    const button = Array.from(document.querySelectorAll('.add-button[data-product-id]'))
                        .find((candidate) => candidate.dataset.productId === savedItem.id);
                    if (!button) return;
                    cart.set(savedItem.id, {
                        id: savedItem.id,
                        category: button.dataset.category,
                        name: button.dataset.name,
                        price: Number(button.dataset.price),
                        details: button.dataset.details,
                        emoji: button.dataset.emoji,
                        image: button.dataset.image,
                        quantity: savedItem.quantity,
                    });
                });
            } catch (error) {
                showToast(error.message || 'No se pudo recuperar el carrito guardado.');
            }
        }

        function updateCartCount() {
            const count = Array.from(cart.values()).reduce((total, item) => total + item.quantity, 0);
            cartCount.textContent = String(count);
            cartButton.setAttribute('aria-label', `Ver carrito con ${count} productos`);
        }

        function renderCart() {
            const items = Array.from(cart.values());
            const isEmpty = items.length === 0;
            cartEmpty.hidden = !isEmpty;
            cartSummary.hidden = isEmpty;
            cartItemsElement.replaceChildren();

            let subtotal = 0;
            items.forEach((item) => {
                const lineTotal = Math.round(item.price * 100) * item.quantity;
                subtotal += lineTotal;

                const row = document.createElement('article');
                row.className = 'cart-item';

                const product = document.createElement('div');
                product.className = 'cart-product';
                const art = document.createElement('div');
                art.className = 'cart-product-art';
                if (item.image) {
                    const image = document.createElement('img');
                    image.src = item.image;
                    image.alt = item.name;
                    art.append(image);
                } else {
                    art.textContent = item.emoji;
                    art.setAttribute('role', 'img');
                    art.setAttribute('aria-label', item.name);
                }
                const description = document.createElement('div');
                const name = document.createElement('h2');
                name.className = 'cart-product-name';
                name.textContent = `${item.name} · ${item.category}`;
                const details = document.createElement('p');
                details.className = 'cart-product-details';
                details.textContent = item.details;
                description.append(name, details);
                product.append(art, description);

                const unitPrice = document.createElement('div');
                unitPrice.className = 'cart-unit-price';
                unitPrice.textContent = money.format(item.price);

                const quantityControl = document.createElement('div');
                quantityControl.className = 'quantity-control';
                const decrease = document.createElement('button');
                decrease.type = 'button';
                decrease.textContent = '−';
                decrease.setAttribute('aria-label', `Quitar una unidad de ${item.name}`);
                decrease.dataset.cartAction = 'decrease';
                decrease.dataset.productId = item.id;
                const quantity = document.createElement('span');
                quantity.className = 'quantity-value';
                quantity.textContent = String(item.quantity);
                const increase = document.createElement('button');
                increase.type = 'button';
                increase.textContent = '+';
                increase.setAttribute('aria-label', `Añadir una unidad de ${item.name}`);
                increase.dataset.cartAction = 'increase';
                increase.dataset.productId = item.id;
                quantityControl.append(decrease, quantity, increase);

                const total = document.createElement('div');
                total.className = 'cart-line-total';
                total.textContent = money.format(lineTotal / 100);

                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'remove-item';
                remove.textContent = '×';
                remove.setAttribute('aria-label', `Eliminar ${item.name} del carrito`);
                remove.dataset.cartAction = 'remove';
                remove.dataset.productId = item.id;

                row.append(product, unitPrice, quantityControl, total, remove);
                cartItemsElement.append(row);
            });

            cartSubtotal.textContent = money.format(subtotal / 100);
            cartTotal.textContent = money.format(subtotal / 100);
            updateCartCount();
        }

        function showHome() {
            menuView.hidden = true;
            aboutView.hidden = true;
            cartView.hidden = true;
            homeViews.forEach((view) => { view.hidden = false; });
            searchWrap.hidden = false;
        }

        function showCart() {
            homeViews.forEach((view) => { view.hidden = true; });
            menuView.hidden = true;
            aboutView.hidden = true;
            cartView.hidden = false;
            searchWrap.hidden = true;
            renderCart();
            cartView.scrollIntoView({ behavior: 'smooth' });
        }

        cartButton.addEventListener('click', () => {
            if (!cartView.hidden) {
                showHome();
                return;
            }
            showCart();
        });

        const initialCategory = categoryButtons[0]?.dataset.category;
        categoryProducts.querySelectorAll('.product-card').forEach((card) => {
            card.hidden = card.dataset.menuCategory !== initialCategory;
        });

        document.querySelectorAll('[data-open-menu]').forEach((link) => {
            link.addEventListener('click', (event) => {
                event.preventDefault();
                cartView.hidden = true;
                aboutView.hidden = true;
                homeViews.forEach((view) => { view.hidden = true; });
                menuView.hidden = false;
                searchWrap.hidden = true;
                menuView.scrollIntoView({ behavior: 'smooth' });
            });
        });

        document.querySelectorAll('[data-open-about]').forEach((link) => {
            link.addEventListener('click', (event) => {
                event.preventDefault();
                cartView.hidden = true;
                menuView.hidden = true;
                homeViews.forEach((view) => { view.hidden = true; });
                aboutView.hidden = false;
                searchWrap.hidden = true;
                aboutView.scrollIntoView({ behavior: 'smooth' });
            });
        });

        document.querySelectorAll('[data-home-view]').forEach((link) => {
            link.addEventListener('click', (event) => {
                event.preventDefault();
                showHome();
                const target = link.getAttribute('href');
                document.querySelector(target || '#inicio').scrollIntoView({ behavior: 'smooth' });
            });
        });

        categoryButtons.forEach((button) => {
            button.addEventListener('click', () => {
                categoryButtons.forEach((categoryButton) => {
                    categoryButton.setAttribute('aria-pressed', String(categoryButton === button));
                });
                selectedCategory.textContent = button.dataset.category;
                const category = button.dataset.category;
                const hasProducts = Array.from(categoryProducts.querySelectorAll('.product-card'))
                    .some((card) => card.dataset.menuCategory === category);
                categoryProducts.querySelectorAll('.product-card').forEach((card) => {
                    card.hidden = card.dataset.menuCategory !== category;
                });
                categoryProducts.hidden = !hasProducts;
                categoryMessage.hidden = hasProducts;
                categoryMessage.textContent = `Aquí aparecerán los productos de ${button.dataset.category}.`;
            });
        });

        function addProductToCart(button) {
            if (!cartReady) {
                showToast('Espera mientras se carga tu carrito.');
                return false;
            }
            const id = button.dataset.productId;
            const item = cart.get(id);
            if (item) {
                item.quantity = Math.min(item.quantity + 1, 99);
            } else {
                cart.set(id, {
                    id,
                    category: button.dataset.category,
                    name: button.dataset.name,
                    price: Number(button.dataset.price),
                    details: button.dataset.details,
                    emoji: button.dataset.emoji,
                    image: button.dataset.image,
                    quantity: 1,
                });
            }
            renderCart();
            persistCart();
            toast.textContent = `${button.dataset.name} agregado al carrito ♡`;
            toast.classList.add('visible');
            window.clearTimeout(toastTimer);
            toastTimer = window.setTimeout(() => toast.classList.remove('visible'), 2200);
            return true;
        }

        document.querySelectorAll('.add-button[data-product-id]').forEach((button) => {
            button.addEventListener('click', () => addProductToCart(button));
        });

        function chooseCheckoutMethod() {
            return new Promise((resolve) => {
                checkoutChoiceDialog.returnValue = '';
                checkoutChoiceDialog.addEventListener('close', () => resolve(checkoutChoiceDialog.returnValue), { once: true });
                checkoutChoiceDialog.showModal();
            });
        }

        function checkoutUrl(method) {
            return method === 'sucursal' ? 'pagos.php?mode=efectivo' : 'pagos.php';
        }

        document.querySelectorAll('.buy-now-button[data-product-id]').forEach((button) => {
            button.addEventListener('click', async () => {
                const method = await chooseCheckoutMethod();
                if (!['sucursal', 'en-linea'].includes(method)) return;
                button.disabled = true;
                const addButton = button.closest('.product-info').querySelector('.add-button[data-product-id]');
                if (!addProductToCart(addButton)) {
                    button.disabled = false;
                    return;
                }
                try {
                    await cartSaveQueue;
                    window.location.href = checkoutUrl(method);
                } catch (error) {
                    showToast(error.message || 'No se pudo guardar tu carrito.');
                    button.disabled = false;
                }
            });
        });

        cartItemsElement.addEventListener('click', (event) => {
            if (!cartReady) {
                showToast('Espera mientras se carga tu carrito.');
                return;
            }
            const button = event.target.closest('[data-cart-action]');
            if (!button) return;

            const item = cart.get(button.dataset.productId);
            if (!item) return;
            if (button.dataset.cartAction === 'remove') {
                cart.delete(item.id);
            } else if (button.dataset.cartAction === 'increase') {
                item.quantity = Math.min(item.quantity + 1, 99);
            } else if (button.dataset.cartAction === 'decrease') {
                item.quantity = Math.max(item.quantity - 1, 1);
            }
            renderCart();
            persistCart();
        });

        registerSaleButton.addEventListener('click', async () => {
            if (cart.size === 0) return;
            const method = await chooseCheckoutMethod();
            if (!['sucursal', 'en-linea'].includes(method)) return;
            registerSaleButton.disabled = true;
            cartFeedback.textContent = 'Preparando tu pedido…';
            try {
                await cartSaveQueue;
                window.location.href = checkoutUrl(method);
            } catch (error) {
                cartFeedback.textContent = error.message || 'No se pudo preparar tu pedido.';
                registerSaleButton.disabled = false;
            }
        });

        async function initializeCart() {
            if (!isAuthenticated) {
                restoreGuestCart();
                cartReady = true;
                renderCart();
                return;
            }

            let loaded = false;
            try {
                const response = await fetch('cuentaregi.php?action=cart', {
                    headers: { 'Accept': 'application/json' },
                });
                const result = await response.json();
                if (!response.ok) {
                    throw new Error(result.error || 'No se pudo recuperar tu carrito.');
                }

                cart.clear();
                result.items.forEach((item) => cart.set(item.id, item));
                loaded = true;
            } catch (error) {
                showToast(error.message || 'No se pudo recuperar tu carrito.');
            } finally {
                cartReady = loaded;
                renderCart();
            }
        }

        initializeCart();

        const productsTitle = document.querySelector('#products-title');
        const productGrid = document.querySelector('#product-grid');

        function normalizeSearchText(text) {
            return text
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .toLocaleLowerCase('es');
        }

        searchInput.addEventListener('input', () => {
            const query = normalizeSearchText(searchInput.value.trim());
            let visibleProducts = 0;

            if (query !== '') {
                showHome();
            }

            productGrid.querySelectorAll('.product-card').forEach((card) => {
                const matches = query === ''
                    ? card.dataset.featured === 'true'
                    : normalizeSearchText(card.dataset.product).includes(query);
                card.hidden = !matches;
                if (matches) visibleProducts += 1;
            });

            productsTitle.textContent = query === ''
                ? '♡ Productos destacados ♡'
                : '♡ Resultados de búsqueda ♡';

            let emptyMessage = productGrid.querySelector('.search-empty-results');
            if (query !== '' && visibleProducts === 0) {
                if (!emptyMessage) {
                    emptyMessage = document.createElement('p');
                    emptyMessage.className = 'empty-results search-empty-results';
                    emptyMessage.textContent = 'No encontramos productos con ese nombre.';
                    productGrid.append(emptyMessage);
                }
            } else if (emptyMessage) {
                emptyMessage.remove();
            }
        });
    </script>
</body>
</html>
