<?php
$appName = "ÉLÉGANCE";
$year = date("Y");

$categories = [
    ["name" => "Mulher", "icon" => "♀", "count" => 128],
    ["name" => "Homem", "icon" => "♂", "count" => 94],
    ["name" => "Acessórios", "icon" => "✦", "count" => 56],
    ["name" => "Novidades", "icon" => "★", "count" => 32],
];

$products = [
  [
    "name" => "Vestido de Linho",
    "price" => 89.90,
    "old_price" => 119.90,
    "badge" => "Novo",
    "image" => "https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=600&q=80",
  ],
  [
    "name" => "Blazer Oversized",
    "price" => 129.90,
    "old_price" => null,
    "badge" => "Tendência",
    "image" => "https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=600&q=80",
  ],
  [
    "name" => "Camisa de Algodão",
    "price" => 59.90,
    "old_price" => 79.90,
    "badge" => "-25%",
    "image" => "https://images.unsplash.com/photo-1596755094514-f87e34085b2b?w=600&q=80",
  ],
  [
    "name" => "Calças Wide Leg",
    "price" => 74.90,
    "old_price" => null,
    "badge" => null,
    "image" => "https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=600&q=80",
  ],
  [
    "name" => "Casaco de Lã",
    "price" => 149.90,
    "old_price" => 189.90,
    "badge" => "Promoção",
    "image" => "https://images.unsplash.com/photo-1539533018447-63fcce2678e3?w=600&q=80",
  ],
  [
    "name" => "Saia Midi Plissada",
    "price" => 64.90,
    "old_price" => null,
    "badge" => "Bestseller",
    "image" => "https://images.unsplash.com/photo-1583496664690-2a0e4d1a49a8?w=600&q=80",
  ],
  [
    "name" => "Ténis Minimalistas",
    "price" => 99.90,
    "old_price" => null,
    "badge" => null,
    "image" => "https://images.unsplash.com/photo-1549298916-b41d501d3772?w=600&q=80",
  ],
  [
    "name" => "Mala de Couro",
    "price" => 179.90,
    "old_price" => 219.90,
    "badge" => "-18%",
    "image" => "https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=600&q=80",
  ],
];
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $appName; ?> — Moda Contemporânea</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #faf8f5;
            --bg-dark: #1a1814;
            --text: #1a1814;
            --text-muted: #6b6560;
            --accent: #c4a882;
            --accent-dark: #a68b5e;
            --white: #ffffff;
            --border: #e8e4df;
            --shadow: 0 4px 24px rgba(26, 24, 20, 0.08);
            --shadow-lg: 0 12px 48px rgba(26, 24, 20, 0.12);
            --radius: 2px;
            --transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
        }

        img {
            display: block;
            max-width: 100%;
            height: auto;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* ── Announcement Bar ── */
        .announcement {
            background: var(--bg-dark);
            color: var(--white);
            text-align: center;
            padding: 10px 20px;
            font-size: 13px;
            font-weight: 400;
            letter-spacing: 0.5px;
        }

        .announcement strong {
            color: var(--accent);
            font-weight: 500;
        }

        /* ── Header ── */
        .header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(250, 248, 245, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
        }

        .header-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px;
            font-weight: 600;
            letter-spacing: 4px;
            text-transform: uppercase;
        }

        .nav {
            display: flex;
            gap: 32px;
        }

        .nav a {
            font-size: 14px;
            font-weight: 400;
            letter-spacing: 0.5px;
            position: relative;
            transition: color var(--transition);
        }

        .nav a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--text);
            transition: width var(--transition);
        }

        .nav a:hover::after {
            width: 100%;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .icon-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px;
            color: var(--text);
            transition: color var(--transition);
            position: relative;
        }

        .icon-btn:hover {
            color: var(--accent-dark);
        }

        .icon-btn svg {
            width: 22px;
            height: 22px;
        }

        .cart-count {
            position: absolute;
            top: 2px;
            right: 2px;
            background: var(--accent-dark);
            color: var(--white);
            font-size: 10px;
            font-weight: 600;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .menu-toggle {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px;
        }

        .menu-toggle svg {
            width: 24px;
            height: 24px;
        }

        /* ── Hero ── */
        .hero {
            position: relative;
            min-height: 85vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
        }

        .hero-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 80px 64px 80px max(24px, calc((100vw - 1280px) / 2 + 24px));
        }

        .hero-tag {
            display: inline-block;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--accent-dark);
            margin-bottom: 24px;
        }

        .hero h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(48px, 6vw, 80px);
            font-weight: 400;
            line-height: 1.05;
            margin-bottom: 24px;
        }

        .hero h1 em {
            font-style: italic;
            color: var(--accent-dark);
        }

        .hero-desc {
            font-size: 17px;
            color: var(--text-muted);
            max-width: 420px;
            margin-bottom: 40px;
            font-weight: 300;
        }

        .hero-buttons {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 16px 32px;
            font-family: 'Outfit', sans-serif;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
            border: none;
            cursor: pointer;
            transition: all var(--transition);
        }

        .btn-primary {
            background: var(--bg-dark);
            color: var(--white);
        }

        .btn-primary:hover {
            background: var(--accent-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .btn-outline {
            background: transparent;
            color: var(--text);
            border: 1px solid var(--border);
        }

        .btn-outline:hover {
            border-color: var(--text);
            background: var(--white);
        }

        .hero-image {
            position: relative;
            overflow: hidden;
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
        }

        .hero-image::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, var(--bg) 0%, transparent 30%);
        }

        /* ── Categories ── */
        .section {
            max-width: 1280px;
            margin: 0 auto;
            padding: 80px 24px;
        }

        .section-header {
            text-align: center;
            margin-bottom: 48px;
        }

        .section-header h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(32px, 4vw, 48px);
            font-weight: 400;
            margin-bottom: 12px;
        }

        .section-header p {
            color: var(--text-muted);
            font-size: 16px;
            font-weight: 300;
        }

        .categories {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .category-card {
            background: var(--white);
            border: 1px solid var(--border);
            padding: 32px 24px;
            text-align: center;
            cursor: pointer;
            transition: all var(--transition);
        }

        .category-card:hover {
            border-color: var(--accent);
            transform: translateY(-4px);
            box-shadow: var(--shadow);
        }

        .category-icon {
            font-size: 28px;
            margin-bottom: 12px;
            color: var(--accent-dark);
        }

        .category-card h3 {
            font-size: 16px;
            font-weight: 500;
            margin-bottom: 4px;
        }

        .category-card span {
            font-size: 13px;
            color: var(--text-muted);
        }

        /* ── Products ── */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }

        .product-card {
            cursor: pointer;
        }

        .product-image {
            position: relative;
            aspect-ratio: 3/4;
            overflow: hidden;
            background: #f0ece7;
            margin-bottom: 16px;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .product-card:hover .product-image img {
            transform: scale(1.06);
        }

        .product-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: var(--bg-dark);
            color: var(--white);
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            padding: 6px 12px;
        }

        .product-badge.sale {
            background: #8b3a3a;
        }

        .product-actions {
            position: absolute;
            bottom: 12px;
            left: 12px;
            right: 12px;
            display: flex;
            gap: 8px;
            opacity: 0;
            transform: translateY(8px);
            transition: all var(--transition);
        }

        .product-card:hover .product-actions {
            opacity: 1;
            transform: translateY(0);
        }

        .product-action-btn {
            flex: 1;
            padding: 12px;
            background: var(--white);
            border: none;
            font-family: 'Outfit', sans-serif;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background var(--transition);
        }

        .product-action-btn:hover {
            background: var(--bg-dark);
            color: var(--white);
        }

        .product-info h3 {
            font-size: 15px;
            font-weight: 400;
            margin-bottom: 6px;
        }

        .product-price {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .price-current {
            font-size: 15px;
            font-weight: 500;
        }

        .price-old {
            font-size: 13px;
            color: var(--text-muted);
            text-decoration: line-through;
        }

        /* ── Banner ── */
        .promo-banner {
            background: var(--bg-dark);
            color: var(--white);
            margin: 0 24px;
            max-width: calc(1280px - 0px);
            margin-left: auto;
            margin-right: auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            min-height: 400px;
        }

        .promo-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 64px;
        }

        .promo-content h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(36px, 4vw, 56px);
            font-weight: 400;
            line-height: 1.1;
            margin-bottom: 16px;
        }

        .promo-content h2 em {
            font-style: italic;
            color: var(--accent);
        }

        .promo-content p {
            color: rgba(255,255,255,0.7);
            font-weight: 300;
            margin-bottom: 32px;
            max-width: 380px;
        }

        .promo-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ── Features ── */
        .features {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 32px;
            padding: 64px 24px;
            max-width: 1280px;
            margin: 0 auto;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .feature {
            text-align: center;
            padding: 16px;
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            margin: 0 auto 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border);
            border-radius: 50%;
            color: var(--accent-dark);
        }

        .feature h4 {
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }

        .feature p {
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 300;
        }

        /* ── Newsletter ── */
        .newsletter {
            background: #f0ece7;
            padding: 80px 24px;
            text-align: center;
        }

        .newsletter h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(28px, 3vw, 40px);
            font-weight: 400;
            margin-bottom: 12px;
        }

        .newsletter p {
            color: var(--text-muted);
            margin-bottom: 32px;
            font-weight: 300;
        }

        .newsletter-form {
            display: flex;
            max-width: 480px;
            margin: 0 auto;
            gap: 0;
        }

        .newsletter-form input {
            flex: 1;
            padding: 16px 20px;
            border: 1px solid var(--border);
            border-right: none;
            font-family: 'Outfit', sans-serif;
            font-size: 14px;
            background: var(--white);
            outline: none;
        }

        .newsletter-form input:focus {
            border-color: var(--accent);
        }

        .newsletter-form button {
            padding: 16px 28px;
            background: var(--bg-dark);
            color: var(--white);
            border: none;
            font-family: 'Outfit', sans-serif;
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background var(--transition);
        }

        .newsletter-form button:hover {
            background: var(--accent-dark);
        }

        /* ── Footer ── */
        .footer {
            background: var(--bg-dark);
            color: var(--white);
            padding: 64px 24px 32px;
        }

        .footer-inner {
            max-width: 1280px;
            margin: 0 auto;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 48px;
            margin-bottom: 48px;
        }

        .footer-brand .logo {
            color: var(--white);
            margin-bottom: 16px;
            display: inline-block;
        }

        .footer-brand p {
            color: rgba(255,255,255,0.6);
            font-size: 14px;
            font-weight: 300;
            max-width: 280px;
            line-height: 1.7;
        }

        .footer-col h4 {
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 20px;
            color: var(--accent);
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col li {
            margin-bottom: 10px;
        }

        .footer-col a {
            font-size: 14px;
            color: rgba(255,255,255,0.6);
            font-weight: 300;
            transition: color var(--transition);
        }

        .footer-col a:hover {
            color: var(--white);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }

        .footer-bottom p {
            font-size: 13px;
            color: rgba(255,255,255,0.4);
        }

        .social-links {
            display: flex;
            gap: 16px;
        }

        .social-links a {
            width: 36px;
            height: 36px;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255,255,255,0.6);
            font-size: 14px;
            transition: all var(--transition);
        }

        .social-links a:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        /* ── Mobile Nav ── */
        .mobile-nav {
            display: none;
            position: fixed;
            inset: 0;
            background: var(--bg);
            z-index: 200;
            flex-direction: column;
            padding: 24px;
        }

        .mobile-nav.active {
            display: flex;
        }

        .mobile-nav-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 48px;
        }

        .mobile-nav-links {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .mobile-nav-links a {
            font-family: 'Cormorant Garamond', serif;
            font-size: 32px;
            font-weight: 400;
        }

        /* ── Responsive ── */
        @media (max-width: 1024px) {
            .products-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .categories {
                grid-template-columns: repeat(2, 1fr);
            }

            .features {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .nav {
                display: none;
            }

            .menu-toggle {
                display: block;
            }

            .hero {
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .hero-content {
                padding: 48px 24px;
                order: 2;
            }

            .hero-image {
                height: 50vh;
                order: 1;
            }

            .hero-image::after {
                background: linear-gradient(to bottom, transparent 60%, var(--bg) 100%);
            }

            .products-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 16px;
            }

            .promo-banner {
                grid-template-columns: 1fr;
            }

            .promo-content {
                padding: 48px 32px;
            }

            .promo-image {
                height: 300px;
            }

            .features {
                grid-template-columns: 1fr 1fr;
                gap: 24px;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 32px;
            }

            .newsletter-form {
                flex-direction: column;
            }

            .newsletter-form input {
                border-right: 1px solid var(--border);
            }
        }

        @media (max-width: 480px) {
            .categories {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }

            .category-card {
                padding: 20px 16px;
            }

            .products-grid {
                grid-template-columns: 1fr 1fr;
            }

            .product-actions {
                opacity: 1;
                transform: translateY(0);
            }

            .hero-buttons {
                flex-direction: column;
            }

            .btn {
                text-align: center;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

    <!-- Announcement -->
    <div class="announcement">
        <strong>Envio grátis</strong> em compras acima de 75€ &nbsp;·&nbsp; Devoluções gratuitas em 30 dias
    </div>

    <!-- Header -->
    <header class="header">
        <div class="header-inner">
            <button class="menu-toggle" id="menuToggle" aria-label="Menu">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
            </button>

            <a href="#" class="logo"><?= $appName; ?></a>

            <nav class="nav">
                <a href="#colecao">Coleção</a>
                <a href="#categorias">Categorias</a>
                <a href="#novidades">Novidades</a>
                <a href="#sobre">Sobre</a>
            </nav>

            <div class="header-actions">
                <button class="icon-btn" aria-label="Pesquisar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>
                    </svg>
                </button>
                <button class="icon-btn" aria-label="Conta">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                    </svg>
                </button>
                <button class="icon-btn" aria-label="Carrinho">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M6 6h15l-1.5 9H7.5L6 6z"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/>
                    </svg>
                    <span class="cart-count">2</span>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Nav -->
    <div class="mobile-nav" id="mobileNav">
        <div class="mobile-nav-header">
            <span class="logo"><?= $appName; ?></span>
            <button class="icon-btn" id="menuClose" aria-label="Fechar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M6 6l12 12M18 6L6 18"/>
                </svg>
            </button>
        </div>
        <nav class="mobile-nav-links">
            <a href="#colecao">Coleção</a>
            <a href="#categorias">Categorias</a>
            <a href="#novidades">Novidades</a>
            <a href="#sobre">Sobre</a>
        </nav>
    </div>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-content">
            <span class="hero-tag">Coleção Primavera / Verão 2026</span>
            <h1>Estilo que <em>inspira</em> confiança</h1>
            <p class="hero-desc">
                Peças atemporais com tecidos sustentáveis, desenhadas para quem valoriza elegância sem compromissos.
            </p>
            <div class="hero-buttons">
                <a href="#colecao" class="btn btn-primary">Explorar Coleção</a>
                <a href="#novidades" class="btn btn-outline">Ver Novidades</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=1200&q=80" alt="Modelo com roupa elegante">
        </div>
    </section>

    <!-- Categories -->
    <section class="section" id="categorias">
        <div class="section-header">
            <h2>Comprar por Categoria</h2>
            <p>Encontre o seu estilo perfeito</p>
        </div>
        <div class="categories">
            <?php foreach ($categories as $cat): ?>
            <div class="category-card">
                <div class="category-icon"><?= $cat['icon']; ?></div>
                <h3><?= $cat['name']; ?></h3>
                <span><?= $cat['count']; ?> peças</span>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Products -->
    <section class="section" id="colecao">
        <div class="section-header">
            <h2>Coleção em Destaque</h2>
            <p>As peças mais procuradas desta temporada</p>
        </div>
        <div class="products-grid" id="novidades">
            <?php foreach ($products as $product): ?>
            <article class="product-card">
                <div class="product-image">
                    <img src="<?= $product['image']; ?>" alt="<?= htmlspecialchars($product['name']); ?>" loading="lazy">
                    <?php if ($product['badge']): ?>
                    <span class="product-badge <?= str_contains($product['badge'], '%') ? 'sale' : ''; ?>">
                        <?= htmlspecialchars($product['badge']); ?>
                    </span>
                    <?php endif; ?>
                    <div class="product-actions">
                        <button class="product-action-btn">Adicionar</button>
                        <button class="product-action-btn">♡</button>
                    </div>
                </div>
                <div class="product-info">
                    <h3><?= htmlspecialchars($product['name']); ?></h3>
                    <div class="product-price">
                        <span class="price-current"><?= number_format($product['price'], 2, ',', '.'); ?>€</span>
                        <?php if ($product['old_price']): ?>
                        <span class="price-old"><?= number_format($product['old_price'], 2, ',', '.'); ?>€</span>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Promo Banner -->
    <div class="promo-banner">
        <div class="promo-content">
            <h2>Até <em>40% de desconto</em> na coleção de inverno</h2>
            <p>Aproveite preços especiais em casacos, malhas e acessórios. Oferta por tempo limitado.</p>
            <a href="#colecao" class="btn btn-primary">Comprar Agora</a>
        </div>
        <div class="promo-image">
            <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=800&q=80" alt="Promoção de inverno">
        </div>
    </div>

    <!-- Features -->
    <div class="features">
        <div class="feature">
            <div class="feature-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
            </div>
            <h4>Pagamento Seguro</h4>
            <p>SSL e encriptação total</p>
        </div>
        <div class="feature">
            <div class="feature-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="1" y="6" width="22" height="14" rx="2"/><path d="M1 10h22"/>
                </svg>
            </div>
            <h4>Envio Rápido</h4>
            <p>Entrega em 2-4 dias úteis</p>
        </div>
        <div class="feature">
            <div class="feature-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/>
                </svg>
            </div>
            <h4>Devoluções Grátis</h4>
            <p>30 dias para trocar ou devolver</p>
        </div>
        <div class="feature">
            <div class="feature-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M21 15a4 4 0 01-4 4H8l-5 3V7a4 4 0 014-4h10a4 4 0 014 4z"/>
                </svg>
            </div>
            <h4>Suporte 24/7</h4>
            <p>Estamos sempre disponíveis</p>
        </div>
    </div>

    <!-- Newsletter -->
    <section class="newsletter" id="sobre">
        <h2>Junte-se à nossa comunidade</h2>
        <p>Receba novidades, ofertas exclusivas e inspiração de estilo diretamente no seu email.</p>
        <form class="newsletter-form" onsubmit="event.preventDefault(); alert('Obrigado por subscrever!');">
            <input type="email" placeholder="O seu email" required>
            <button type="submit">Subscrever</button>
        </form>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-inner">
            <div class="footer-grid">
                <div class="footer-brand">
                    <span class="logo"><?= $appName; ?></span>
                    <p>Moda contemporânea com alma portuguesa. Peças cuidadosamente selecionadas para quem aprecia qualidade e design atemporal.</p>
                </div>
                <div class="footer-col">
                    <h4>Loja</h4>
                    <ul>
                        <li><a href="#">Novidades</a></li>
                        <li><a href="#">Mulher</a></li>
                        <li><a href="#">Homem</a></li>
                        <li><a href="#">Acessórios</a></li>
                        <li><a href="#">Saldos</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Ajuda</h4>
                    <ul>
                        <li><a href="#">Contactos</a></li>
                        <li><a href="#">Envios</a></li>
                        <li><a href="#">Devoluções</a></li>
                        <li><a href="#">Tamanhos</a></li>
                        <li><a href="#">FAQ</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Empresa</h4>
                    <ul>
                        <li><a href="#">Sobre Nós</a></li>
                        <li><a href="#">Sustentabilidade</a></li>
                        <li><a href="#">Carreiras</a></li>
                        <li><a href="#">Privacidade</a></li>
                        <li><a href="#">Termos</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= $year; ?> <?= $appName; ?>. Todos os direitos reservados.</p>
                <div class="social-links">
                    <a href="#" aria-label="Instagram">Ig</a>
                    <a href="#" aria-label="Facebook">Fb</a>
                    <a href="#" aria-label="Pinterest">Pt</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        const menuToggle = document.getElementById('menuToggle');
        const menuClose = document.getElementById('menuClose');
        const mobileNav = document.getElementById('mobileNav');

        menuToggle.addEventListener('click', () => mobileNav.classList.add('active'));
        menuClose.addEventListener('click', () => mobileNav.classList.remove('active'));

        mobileNav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => mobileNav.classList.remove('active'));
        });
    </script>

</body>
</html>
