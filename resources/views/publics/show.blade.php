<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $property->title }} | Livenza</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
        <link rel="icon" type="image/x-icon" href="{{ asset('icono/livenza_icono.png') }}">

    <style>
        body.livenza-public-show {
            background:
                radial-gradient(circle at top left, rgba(232, 93, 103, 0.12), transparent 22%),
                radial-gradient(circle at top right, rgba(120, 201, 163, 0.14), transparent 26%),
                linear-gradient(180deg, #f4f7f6 0%, #eef3f2 100%);
            color: var(--livenza-navy);
        }

        .livenza-public-show a {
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

        .livenza-public-detail {
            padding: 2rem 0 2.6rem;
        }

        .livenza-public-detail__hero {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(320px, 0.85fr);
            gap: 1.4rem;
        }

        .livenza-public-detail__gallery,
        .livenza-public-detail__summary,
        .livenza-public-detail__notice,
        .livenza-public-detail__thumbs {
            background: rgba(255, 255, 255, 0.82);
            border: 1px solid rgba(27, 38, 59, 0.08);
            box-shadow: 0 20px 48px rgba(15, 23, 42, 0.08);
            border-radius: 28px;
        }

        .livenza-public-detail__gallery {
            overflow: hidden;
        }

        .livenza-public-detail__gallery img {
            width: 100%;
            height: 100%;
            min-height: 440px;
            object-fit: cover;
            display: block;
        }

        .livenza-public-detail__gallery-empty {
            min-height: 440px;
            display: grid;
            place-items: center;
            color: #94a3b8;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            background: linear-gradient(145deg, #e5e7eb, #cbd5e1);
        }

        .livenza-public-detail__summary {
            padding: 1.8rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .livenza-public-breadcrumb {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            font-size: 0.85rem;
            color: #64748b;
        }

        .livenza-public-breadcrumb a {
            color: var(--livenza-navy);
            font-weight: 700;
        }

        .livenza-public-detail__eyebrow {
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

        .livenza-public-detail__title {
            margin: 0;
            font-size: clamp(2rem, 5vw, 3.6rem);
            line-height: 0.98;
            letter-spacing: -0.05em;
        }

        .livenza-public-detail__copy {
            margin: 0;
            color: #64748b;
            line-height: 1.8;
        }

        .livenza-public-detail__price {
            padding: 1rem 1.1rem;
            border-radius: 22px;
            background: linear-gradient(135deg, rgba(27, 117, 161, 0.08), rgba(120, 201, 163, 0.12));
        }

        .livenza-public-detail__price span {
            display: block;
            color: #64748b;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 0.35rem;
        }

        .livenza-public-detail__price strong {
            color: #0f4c75;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 900;
        }

        .livenza-public-detail__actions {
            display: flex;
            gap: 0.85rem;
            flex-wrap: wrap;
            margin-top: auto;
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

        .livenza-public-detail__thumbs {
            margin-top: 1rem;
            padding: 1rem;
        }

        .livenza-public-detail__thumb-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0.75rem;
        }

        .livenza-public-detail__thumb {
            appearance: none;
            border: 1px solid rgba(27, 38, 59, 0.08);
            cursor: pointer;
            padding: 0;
            width: 100%;
            overflow: hidden;
            border-radius: 18px;
            aspect-ratio: 4 / 3;
            background: #e5e7eb;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, opacity 0.2s ease;
        }

        .livenza-public-detail__thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .livenza-public-detail__thumb:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.1);
        }

        .livenza-public-detail__thumb.is-active {
            border-color: rgba(27, 117, 161, 0.45);
            box-shadow: 0 0 0 3px rgba(27, 117, 161, 0.12);
        }

        .livenza-public-detail__thumb:not(.is-active) {
            opacity: 0.86;
        }

        .livenza-public-detail__notice {
            margin-top: 1.2rem;
            padding: 1.25rem;
        }

        .livenza-public-detail__facts {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.8rem;
        }

        .livenza-public-detail__fact {
            padding: 0.9rem 1rem;
            border-radius: 18px;
            background: rgba(27, 38, 59, 0.04);
            border: 1px solid rgba(27, 38, 59, 0.06);
        }

        .livenza-public-detail__fact span {
            display: block;
            margin-bottom: 0.28rem;
            color: #64748b;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .livenza-public-detail__fact strong {
            color: var(--livenza-navy);
            font-size: 0.96rem;
            line-height: 1.45;
        }

        .livenza-public-detail__description {
            padding: 1.1rem 1.15rem;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.66);
            border: 1px solid rgba(27, 38, 59, 0.08);
        }

        .livenza-public-detail__description span {
            display: block;
            margin-bottom: 0.45rem;
            color: #64748b;
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .livenza-public-detail__description p {
            margin: 0;
            color: #475569;
            line-height: 1.8;
        }

        .livenza-public-detail__notice h2 {
            margin: 0 0 0.55rem;
            font-size: 1.15rem;
        }

        .livenza-public-detail__notice p {
            margin: 0;
            color: #64748b;
            line-height: 1.72;
        }

        @media (max-width: 920px) {
            .livenza-public-detail__hero,
            .livenza-public-detail__thumb-grid {
                grid-template-columns: 1fr;
            }

            .livenza-public-detail__facts {
                grid-template-columns: 1fr;
            }

            .livenza-public-detail__gallery img,
            .livenza-public-detail__gallery-empty {
                min-height: 320px;
            }
        }

        @media (max-width: 780px) {
            .livenza-public-shell {
                width: min(100% - 24px, 100%);
            }

            .livenza-public-topbar__inner {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body class="livenza-public-show">
    @php
        $operationLabel = $property->operation_type === 'sale' ? 'Venta' : 'Alquiler';
        $statusLabel = $property->property_status === 'available'
            ? 'Disponible'
            : ($property->property_status === 'reserved'
                ? 'Reservada'
                : ($property->property_status === 'sold' ? 'Vendida' : 'Alquilada'));
        $galleryImages = $property->images->isNotEmpty()
            ? $property->images
            : ($property->mainImage ? collect([$property->mainImage]) : collect());
        $primaryImage = $property->mainImage ?? $galleryImages->first();
    @endphp

    <header class="livenza-public-topbar">
        <div class="livenza-public-shell livenza-public-topbar__inner">
            <a href="{{ route('public.home') }}" class="livenza-public-brand" aria-label="Inicio Livenza">
                <img src="{{ asset('logo/livenza_negro.png') }}" alt="Livenza">
            </a>

            <nav class="livenza-public-nav" aria-label="Navegacion publica">
                <a href="{{ route('public.home') }}#que-es-livenza">Que es Livenza?</a>
                <a href="{{ route('public.home') }}#propiedades">Propiedades</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="livenza-public-nav__cta">Abrir panel</a>
                @else
                    <a href="{{ route('login') }}" class="livenza-public-nav__cta">Iniciar Sesión</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="livenza-public-shell livenza-public-detail">
        <div class="livenza-public-detail__hero">
            <div>
                <section class="livenza-public-detail__gallery">
                    @if($primaryImage)
                        <img
                            id="public-main-image"
                            src="{{ asset('storage/' . $primaryImage->image_path) }}"
                            alt="{{ $property->title }}"
                        >
                    @else
                        <div class="livenza-public-detail__gallery-empty">Sin imagen</div>
                    @endif
                </section>

                @if($galleryImages->count() > 1)
                    <section class="livenza-public-detail__thumbs">
                        <div class="livenza-public-detail__thumb-grid">
                            @foreach($galleryImages as $image)
                                <button
                                    type="button"
                                    class="livenza-public-detail__thumb {{ $loop->first ? 'is-active' : '' }}"
                                    data-image-src="{{ asset('storage/' . $image->image_path) }}"
                                    data-image-alt="{{ $property->title }}"
                                    aria-label="Ver imagen {{ $loop->iteration }} de {{ $property->title }}"
                                >
                                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $property->title }}">
                                </button>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>

            <section class="livenza-public-detail__summary">
                <div class="livenza-public-breadcrumb">
                    <a href="{{ route('public.home') }}">Inicio</a>
                    <span>/</span>
                    <span>Propiedad</span>
                </div>

                <span class="livenza-public-detail__eyebrow">Detalle publico</span>
                <h1 class="livenza-public-detail__title">{{ $property->title }}</h1>

                <p class="livenza-public-detail__copy">{{ $property->description ?: 'Descripcion no disponible.' }}</p>

                <div class="livenza-public-detail__price">
                    <span>Costo referencial</span>
                    <strong>${{ number_format($property->price, 0, ',', '.') }}</strong>
                </div>

                <div class="livenza-public-detail__facts">
                    <div class="livenza-public-detail__fact">
                        <span>Categoria</span>
                        <strong>{{ $property->category?->name ?? 'No especificada' }}</strong>
                    </div>
                    <div class="livenza-public-detail__fact">
                        <span>Tipo de operacion</span>
                        <strong>{{ $operationLabel }}</strong>
                    </div>
                    <div class="livenza-public-detail__fact">
                        <span>Disponibilidad</span>
                        <strong>{{ $statusLabel }}</strong>
                    </div>
                    <div class="livenza-public-detail__fact">
                        <span>Ubicacion general</span>
                        <strong>{{ $property->city }}, {{ $property->state }}</strong>
                    </div>
                    <div class="livenza-public-detail__fact">
                        <span>Habitaciones</span>
                        <strong>{{ $property->bedrooms }}</strong>
                    </div>
                    <div class="livenza-public-detail__fact">
                        <span>Banos</span>
                        <strong>{{ $property->bathrooms }}</strong>
                    </div>
                    <div class="livenza-public-detail__fact">
                        <span>Area</span>
                        <strong>{{ $property->area_sqm ? number_format($property->area_sqm, 0, ',', '.') . ' m2' : 'No especificada' }}</strong>
                    </div>
                    <div class="livenza-public-detail__fact">
                        <span>Codigo postal</span>
                        <strong>{{ $property->zip_code ?: 'No especificado' }}</strong>
                    </div>
                </div>

                <div class="livenza-public-detail__actions">
                    <a href="{{ route('public.home') }}#propiedades" class="livenza-public-button livenza-public-button--secondary">Volver al catalogo</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="livenza-public-button livenza-public-button--primary">Abrir panel</a>
                    @else
                        <a href="{{ route('login') }}" class="livenza-public-button livenza-public-button--primary">Iniciar Sesión</a>
                    @endauth
                </div>
            </section>
        </div>

        <section class="livenza-public-detail__notice">
            <h2>Publicacion controlada</h2>
            <p>
                La vista publica solo comparte el nombre del inmueble, sus imagenes visibles y el costo referencial. Los datos operativos y administrativos se mantienen dentro del sistema interno de Livenza.
            </p>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mainImage = document.getElementById('public-main-image');
            const thumbnails = Array.from(document.querySelectorAll('.livenza-public-detail__thumb'));

            if (!mainImage || thumbnails.length === 0) {
                return;
            }

            thumbnails.forEach((thumbnail) => {
                thumbnail.addEventListener('click', () => {
                    const nextSrc = thumbnail.getAttribute('data-image-src');
                    const nextAlt = thumbnail.getAttribute('data-image-alt') || mainImage.alt;

                    if (!nextSrc) {
                        return;
                    }

                    mainImage.src = nextSrc;
                    mainImage.alt = nextAlt;

                    thumbnails.forEach((item) => item.classList.remove('is-active'));
                    thumbnail.classList.add('is-active');
                });
            });
        });
    </script>
</body>
</html>