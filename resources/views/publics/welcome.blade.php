<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Livenza | Catalogo publico</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
        <link rel="icon" type="image/x-icon" href="{{ asset('icono/livenza_icono.png') }}">

    <style>
        body.livenza-public-home {
            background:
                radial-gradient(circle at top left, rgba(232, 93, 103, 0.12), transparent 22%),
                radial-gradient(circle at top right, rgba(120, 201, 163, 0.14), transparent 26%),
                linear-gradient(180deg, #f4f7f6 0%, #eef3f2 100%);
            color: var(--livenza-navy);
        }

        .livenza-public-home a {
            text-decoration: none;
        }

        .livenza-public-shell {
            width: min(1180px, calc(100% - 32px));
            margin: 0 auto;
        }

        .livenza-public-topbar {
            position: sticky;
            top: 0;
            z-index: 30;
            background: rgba(244, 247, 246, 0.88);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(27, 38, 59, 0.08);
        }

        .livenza-public-topbar__inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
            padding: 1rem 0;
        }

        .livenza-public-brand img {
            width: 148px;
            height: auto;
        }

        .livenza-public-nav {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .livenza-public-nav a {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0.75rem 1.1rem;
            border-radius: 999px;
            color: #475569;
            font-size: 0.92rem;
            font-weight: 600;
            border: 1px solid transparent;
            overflow: hidden;
            transition: background 0.28s cubic-bezier(0.22, 1, 0.36, 1), color 0.28s cubic-bezier(0.22, 1, 0.36, 1), transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .livenza-public-nav a::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: linear-gradient(135deg, rgba(232, 93, 103, 0.12), rgba(243, 148, 70, 0.08));
            opacity: 0;
            transform: scale(0.96);
            transition: opacity 0.28s cubic-bezier(0.22, 1, 0.36, 1), transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
        }

        .livenza-public-nav a > * {
            position: relative;
            z-index: 1;
        }

        .livenza-public-nav a:hover {
            transform: translateY(-1px) scale(1.01);
            color: var(--livenza-navy);
            border-color: rgba(27, 38, 59, 0.1);
            background: rgba(255, 255, 255, 0.78);
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.08);
        }

        .livenza-public-nav a:hover::before,
        .livenza-public-nav a:focus-visible::before {
            opacity: 1;
            transform: scale(1);
        }

        .livenza-public-nav a:focus-visible {
            outline: none;
            color: var(--livenza-navy);
            border-color: rgba(27, 38, 59, 0.16);
            box-shadow: 0 0 0 3px rgba(243, 148, 70, 0.12);
        }

        .livenza-public-nav__cta {
            color: #fff !important;
            background: linear-gradient(135deg, var(--livenza-coral) 0%, var(--livenza-orange) 100%);
            box-shadow: 0 14px 30px rgba(232, 93, 103, 0.22);
        }

        .livenza-public-nav__cta::before {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), rgba(255, 255, 255, 0.05));
        }

        .livenza-public-hero {
            padding: 2.25rem 0 1.4rem;
        }

        .livenza-public-hero__grid {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(320px, 0.85fr);
            gap: 1.5rem;
        }

        .livenza-public-hero__copy,
        .livenza-public-hero__visual,
        .livenza-public-info-card,
        .livenza-public-cta {
            background: rgba(255, 255, 255, 0.82);
            border: 1px solid rgba(27, 38, 59, 0.08);
            box-shadow: 0 20px 48px rgba(15, 23, 42, 0.08);
            border-radius: 28px;
        }

        .livenza-public-hero__copy {
            padding: 2rem;
        }

        .livenza-public-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.55rem 0.9rem;
            border-radius: 999px;
            background: rgba(243, 148, 70, 0.14);
            color: #b45309;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .livenza-public-title {
            margin: 1rem 0 0.9rem;
            font-size: clamp(2.2rem, 5vw, 4.35rem);
            line-height: 0.95;
            letter-spacing: -0.05em;
            max-width: 10ch;
        }

        .livenza-public-text {
            margin: 0;
            max-width: 58ch;
            color: #64748b;
            line-height: 1.8;
            font-size: 1rem;
        }

        .livenza-public-actions {
            display: flex;
            gap: 0.85rem;
            flex-wrap: wrap;
            margin-top: 1.5rem;
        }

        .livenza-public-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 48px;
            padding: 0.85rem 1.2rem;
            border-radius: 999px;
            font-weight: 700;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .livenza-public-button:hover {
            transform: translateY(-1px);
        }

        .livenza-public-button--primary {
            color: #fff;
            background: linear-gradient(135deg, var(--livenza-coral) 0%, var(--livenza-orange) 100%);
            box-shadow: 0 16px 32px rgba(232, 93, 103, 0.2);
        }

        .livenza-public-button--secondary {
            color: var(--livenza-navy);
            background: rgba(27, 38, 59, 0.05);
            border: 1px solid rgba(27, 38, 59, 0.08);
        }

        .livenza-public-hero__visual {
            position: relative;
            min-height: 100%;
            overflow: hidden;
            background:
                linear-gradient(180deg, rgba(15, 23, 42, 0.08), rgba(15, 23, 42, 0.48)),
                url("{{ asset('fondo/fondo_auth.png') }}") center/cover no-repeat;
            display: flex;
            align-items: flex-end;
        }

        .livenza-public-hero__note {
            margin: 1.25rem;
            padding: 1.1rem 1.2rem;
            background: rgba(15, 23, 42, 0.74);
            color: #fff;
            border-radius: 22px;
            position: relative;
            z-index: 1;
        }

        .livenza-public-hero__note strong {
            display: block;
            margin-bottom: 0.35rem;
            font-size: 1rem;
        }

        .livenza-public-hero__note p {
            margin: 0;
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.65;
            font-size: 0.92rem;
        }

        .livenza-public-section {
            padding: 1rem 0;
        }

        .livenza-public-section__head {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        .livenza-public-section__head h2 {
            margin: 0;
            font-size: clamp(1.85rem, 4vw, 2.8rem);
            letter-spacing: -0.05em;
        }

        .livenza-public-section__head p {
            margin: 0;
            max-width: 54ch;
            color: #64748b;
            line-height: 1.75;
        }

        .livenza-public-info-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
        }

        .livenza-public-info-card {
            padding: 1.4rem;
        }

        .livenza-public-info-card span {
            display: inline-flex;
            padding: 0.42rem 0.75rem;
            border-radius: 999px;
            background: rgba(120, 201, 163, 0.14);
            color: #176247;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 0.9rem;
        }

        .livenza-public-info-card h3 {
            margin: 0 0 0.55rem;
            font-size: 1.12rem;
        }

        .livenza-public-info-card p {
            margin: 0;
            color: #64748b;
            line-height: 1.72;
            font-size: 0.94rem;
        }

        .livenza-public-home .livenza-property-grid {
            grid-template-columns: repeat(auto-fill, minmax(220px, 220px));
            justify-content: flex-start;
            gap: 0.9rem;
        }

        .livenza-public-home .livenza-property-filters {
            margin-bottom: 1.35rem;
            background: rgba(255, 255, 255, 0.82);
            border: 1px solid rgba(27, 38, 59, 0.08);
            box-shadow: 0 20px 48px rgba(15, 23, 42, 0.08);
        }

        .livenza-public-home .livenza-property-filters__actions {
            align-items: center;
            justify-content: space-between;
            gap: 0.85rem;
            flex-wrap: wrap;
        }

        .livenza-public-home .livenza-property-filters__buttons {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .livenza-public-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0.72rem 1rem;
            border-radius: 999px;
            color: var(--livenza-navy);
            font-size: 0.88rem;
            font-weight: 700;
            background: rgba(27, 38, 59, 0.05);
            border: 1px solid rgba(27, 38, 59, 0.08);
        }

        .livenza-public-home .livenza-property-card__media,
        .livenza-public-home .livenza-property-card__title-link {
            text-decoration: none;
        }

        .livenza-public-home .livenza-property-card__body {
            gap: 0.7rem;
            padding: 1rem;
        }

        .livenza-public-home .livenza-property-card__media {
            height: 12rem;
        }

        .livenza-public-home .livenza-property-card__heading {
            margin-bottom: 0;
        }

        .livenza-public-home .livenza-property-card__location {
            margin: 0.35rem 0 0.55rem;
            font-size: 0.76rem;
        }

        .livenza-public-home .livenza-property-card__stats {
            margin-bottom: 0.55rem;
            padding: 0.7rem 0;
        }

        .livenza-public-home .livenza-property-card__footer {
            margin-top: auto;
        }

        .livenza-public-home .livenza-property-card__meta-row {
            margin-bottom: 0;
        }

        .livenza-public-home .livenza-property-card__category {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            margin-top: 0.2rem;
            color: #64748b;
            font-size: 0.76rem;
            font-weight: 600;
        }

        .livenza-public-home .livenza-property-card__category i {
            color: var(--livenza-orange);
        }

        .livenza-public-home .livenza-property-card__title {
            font-size: 1rem;
            line-height: 1.25;
        }

        .livenza-public-price-block {
            margin-top: auto;
            padding-top: 0.75rem;
            border-top: 1px solid rgba(148, 163, 184, 0.22);
        }

        .livenza-public-price-block span {
            display: block;
            margin-bottom: 0.35rem;
            color: #94a3b8;
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .livenza-public-price-block strong {
            color: #0f4c75;
            font-size: 1.2rem;
            font-weight: 900;
        }

        .livenza-public-home .livenza-property-card__badges {
            top: 0.65rem;
        }

        .livenza-public-home .livenza-property-card__badges.left {
            left: 0.65rem;
        }

        .livenza-public-home .livenza-property-card__badges.right {
            right: 0.65rem;
        }

        .livenza-public-home .livenza-property-card__badges .livenza-role-badge,
        .livenza-public-home .livenza-property-card__badges .livenza-status-badge {
            min-width: 0;
            padding: 0.3rem 0.55rem;
            font-size: 0.66rem;
        }

        .livenza-public-home .livenza-property-stat p {
            font-size: 0.95rem;
        }

        .livenza-public-home .livenza-property-stat span {
            font-size: 0.62rem;
        }

        .livenza-public-empty {
            padding: 2.5rem 1.2rem;
            text-align: center;
            background: rgba(255, 255, 255, 0.8);
            border: 1px dashed rgba(27, 38, 59, 0.18);
            border-radius: 24px;
            color: #64748b;
            font-weight: 600;
        }

        .livenza-public-cta {
            margin: 1.6rem 0 2.6rem;
            padding: 1.7rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            background:
                linear-gradient(135deg, rgba(232, 93, 103, 0.08), rgba(243, 148, 70, 0.12));
        }

        .livenza-public-cta h2 {
            margin: 0 0 0.5rem;
            font-size: 1.7rem;
            letter-spacing: -0.04em;
        }

        .livenza-public-cta p {
            margin: 0;
            color: #64748b;
            line-height: 1.75;
            max-width: 56ch;
        }

        .livenza-public-footer {
            padding: 0 0 2rem;
        }

        .livenza-public-footer__inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(27, 38, 59, 0.08);
            color: #64748b;
            font-size: 0.9rem;
        }

        @media (max-width: 1080px) {
            .livenza-public-hero__grid,
            .livenza-public-info-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .livenza-public-home .livenza-property-grid {
                grid-template-columns: repeat(auto-fill, minmax(220px, 220px));
            }
        }

        @media (max-width: 780px) {
            .livenza-public-shell {
                width: min(100% - 24px, 100%);
            }

            .livenza-public-topbar__inner,
            .livenza-public-section__head,
            .livenza-public-cta,
            .livenza-public-footer__inner {
                flex-direction: column;
                align-items: flex-start;
            }

            .livenza-public-hero__grid,
            .livenza-public-info-grid,
            .livenza-public-home .livenza-property-grid {
                grid-template-columns: 1fr;
            }

            .livenza-public-hero__copy {
                padding: 1.5rem;
            }

            .livenza-public-title {
                max-width: none;
            }
        }
    </style>
</head>
<body class="livenza-public-home">
    <header class="livenza-public-topbar">
        <div class="livenza-public-shell livenza-public-topbar__inner">
            <a href="{{ url('/') }}" class="livenza-public-brand" aria-label="Inicio Livenza">
                <img src="{{ asset('logo/livenza_negro.png') }}" alt="Livenza">
            </a>

            <nav class="livenza-public-nav" aria-label="Navegacion publica">
                <a href="#que-es-livenza">Que es Livenza?</a>
                <a href="#propiedades">Propiedades</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="livenza-public-nav__cta">Abrir panel</a>
                @else
                    <a href="{{ route('login') }}" class="livenza-public-nav__cta">Iniciar Sesión</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="livenza-public-shell">
        <section class="livenza-public-hero">
            <div class="livenza-public-hero__grid">
                <article class="livenza-public-hero__copy">
                    <span class="livenza-public-eyebrow">Catalogo publico de Livenza</span>
                    <h1 class="livenza-public-title">Propiedades activas, mostradas con sobriedad y claridad.</h1>
                    <p class="livenza-public-text">
                        Esta pagina publica de Livenza funciona como vitrina abierta del inventario disponible. El enfoque es simple: una presentacion limpia de las propiedades activas,
                        sin exponer informacion interna ni datos sensibles del sistema.
                    </p>

                    <div class="livenza-public-actions">
                        <a href="#propiedades" class="livenza-public-button livenza-public-button--primary">Ver propiedades</a>
                        <a href="#que-es-livenza" class="livenza-public-button livenza-public-button--secondary">Que es Livenza?</a>
                    </div>
                </article>

                <aside class="livenza-public-hero__visual">
                    <div class="livenza-public-hero__note">
                        <strong>Una vitrina controlada</strong>
                        <p>
                            Solo se publican inmuebles activos y visibles. El visitante ve una seleccion clara con imagen, nombre y costo, mientras la gestion completa queda reservada al panel interno.
                        </p>
                    </div>
                </aside>
            </div>
        </section>

        <section id="que-es-livenza" class="livenza-public-section">
            <div class="livenza-public-section__head">
                <div>
                    <h2>Que es Livenza?</h2>
                </div>
                <p>
                    Livenza es una propuesta inmobiliaria orientada a mostrar propiedades activas con una presentacion clara, sobria y profesional, sin exponer informacion interna del negocio.
                </p>
            </div>

            <div class="livenza-public-info-grid">
                <article class="livenza-public-info-card">
                    <span>Propiedades</span>
                    <h3>Inventario visible y depurado</h3>
                    <p>
                        Las propiedades que aparecen aqui pertenecen al inventario activo y a categorias habilitadas dentro del sistema.
                    </p>
                </article>

                <article class="livenza-public-info-card">
                    <span>Livenza</span>
                    <h3>Una marca con criterio comercial</h3>
                    <p>
                        El lenguaje visual conserva la identidad de Livenza: limpio, elegante y orientado a lectura rapida para visitantes.
                    </p>
                </article>

                <article class="livenza-public-info-card">
                    <span>Acceso</span>
                    <h3>Login separado del catalogo publico</h3>
                    <p>
                        La parte publica sirve para explorar propiedades, mientras el login da acceso al entorno interno de gestion de Livenza.
                    </p>
                </article>
            </div>
        </section>

        <section id="propiedades" class="livenza-public-section">
            <div class="livenza-public-section__head">
                <div>
                    <h2>Propiedades activas</h2>
                </div>
                <p>
                    Vista publica del inventario disponible. Solo se muestran la propiedad y su costo referencial.
                </p>
            </div>

            <form action="{{ route('public.home') }}#propiedades" method="GET" class="livenza-property-filters">
                <div class="livenza-property-filters__grid">
                    <div class="livenza-property-filters__field">
                        <label class="panel-form-label" for="public-filter-state">
                            <i class="fa-solid fa-map"></i>
                            Estado
                        </label>
                        <div class="panel-input-wrapper">
                            <i class="fa-solid fa-map panel-input-icon"></i>
                            <select name="state" id="public-filter-state" class="panel-select" onchange="this.form.requestSubmit()">
                                <option value="">Todos los estados</option>
                                @foreach($venezuelanStates as $venezuelanState)
                                    <option value="{{ $venezuelanState }}" {{ ($filters['state'] ?? '') === $venezuelanState ? 'selected' : '' }}>{{ $venezuelanState }}</option>
                                @endforeach
                            </select>
                            <i class="fa-solid fa-chevron-down panel-select-arrow"></i>
                        </div>
                    </div>

                    <div class="livenza-property-filters__field">
                        <label class="panel-form-label" for="public-filter-category">
                            <i class="fa-solid fa-building"></i>
                            Categoria
                        </label>
                        <div class="panel-input-wrapper">
                            <i class="fa-solid fa-building panel-input-icon"></i>
                            <select name="category_id" id="public-filter-category" class="panel-select" onchange="this.form.requestSubmit()">
                                <option value="">Todas las categorias</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ (string) ($filters['category_id'] ?? '') === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <i class="fa-solid fa-chevron-down panel-select-arrow"></i>
                        </div>
                    </div>

                    <div class="livenza-property-filters__field">
                        <label class="panel-form-label" for="public-filter-operation">
                            <i class="fa-solid fa-tags"></i>
                            Tipo
                        </label>
                        <div class="panel-input-wrapper">
                            <i class="fa-solid fa-tags panel-input-icon"></i>
                            <select name="operation_type" id="public-filter-operation" class="panel-select" onchange="this.form.requestSubmit()">
                                <option value="">Todos los tipos</option>
                                <option value="sale" {{ ($filters['operation_type'] ?? '') === 'sale' ? 'selected' : '' }}>Venta</option>
                                <option value="rent" {{ ($filters['operation_type'] ?? '') === 'rent' ? 'selected' : '' }}>Alquiler</option>
                            </select>
                            <i class="fa-solid fa-chevron-down panel-select-arrow"></i>
                        </div>
                    </div>
                </div>

                <div class="livenza-property-filters__actions">
                    <p class="livenza-property-filters__summary">{{ $publicProperties->count() }} {{ $publicProperties->count() === 1 ? 'propiedad encontrada' : 'propiedades encontradas' }}</p>
                    <div class="livenza-property-filters__buttons">
                        @if(!empty($filters['state']) || !empty($filters['category_id']) || !empty($filters['operation_type']))
                            <a href="{{ route('public.home') }}#propiedades" class="livenza-public-reset">Limpiar filtros</a>
                        @endif
                    </div>
                </div>
            </form>

            @if($publicProperties->isEmpty())
                <div class="livenza-public-empty">
                    En este momento no hay propiedades activas publicadas.
                </div>
            @else
                <div class="livenza-property-grid">
                    @foreach($publicProperties as $property)
                        @php
                            $operationLabel = $property->operation_type === 'sale' ? 'Venta' : 'Alquiler';
                            $statusLabel = $property->property_status === 'available'
                                ? 'Disponible'
                                : ($property->property_status === 'reserved'
                                    ? 'Reservada'
                                    : ($property->property_status === 'sold' ? 'Vendida' : 'Alquilada'));
                            $statusClass = $property->property_status === 'available'
                                ? 'is-active'
                                : ($property->property_status === 'reserved' ? 'is-blocked' : 'is-inactive');
                        @endphp
                        <article class="livenza-property-card">
                            <a href="{{ route('public.properties.show', $property) }}" class="livenza-property-card__media">
                                <div class="livenza-property-card__badges left">
                                    <span class="livenza-role-badge">{{ $operationLabel }}</span>
                                </div>

                                <div class="livenza-property-card__badges right">
                                    <span class="livenza-status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                                </div>

                                @if($property->mainImage)
                                    <img src="{{ asset('storage/' . $property->mainImage->image_path) }}" alt="{{ $property->title }}" class="livenza-property-card__image">
                                @else
                                    <div class="livenza-property-card__image is-empty">Sin imagen</div>
                                @endif
                            </a>

                            <div class="livenza-property-card__body">
                                <div class="livenza-property-card__heading">
                                    <a href="{{ route('public.properties.show', $property) }}" class="livenza-property-card__title-link">
                                        <h3 class="livenza-property-card__title">{{ $property->title }}</h3>
                                    </a>
                                </div>

                                <p class="livenza-property-card__location">
                                    <i class="fa-solid fa-location-dot"></i>
                                    {{ $property->city }}, {{ $property->state }}
                                </p>

                                <div class="livenza-property-card__stats">
                                    <div class="livenza-property-stat">
                                        <p>{{ $property->bedrooms }}</p>
                                        <span>Habitaciones</span>
                                    </div>
                                    <div class="livenza-property-stat has-divider">
                                        <p>{{ $property->bathrooms }}</p>
                                        <span>Banos</span>
                                    </div>
                                    <div class="livenza-property-stat">
                                        <p>{{ $property->area_sqm ? number_format($property->area_sqm, 0, ',', '.') : 'N/D' }}</p>
                                        <span>m2</span>
                                    </div>
                                </div>

                                <div class="livenza-property-card__category">
                                    <i class="fa-solid fa-building"></i>
                                    <span>{{ $property->category?->name ?? 'Sin categoria' }}</span>
                                </div>

                                <div class="livenza-public-price-block">
                                    <span>Costo referencial</span>
                                    <strong>${{ number_format($property->price, 0, ',', '.') }}</strong>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

    </main>

    <footer class="livenza-public-footer">
        <div class="livenza-public-shell livenza-public-footer__inner">
            <span>Livenza. Catalogo publico conectado al inventario activo.</span>
            <span>Sin exposicion de datos internos.</span>
        </div>
    </footer>
</body>
</html>
