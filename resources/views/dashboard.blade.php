@extends('layouts.admin')

@section('content')
<div class="livenza-dashboard-shell">
    <section class="livenza-dashboard-hero">
        <div>
            <p class="livenza-dashboard-kicker">Panel de control</p>
            <h1 class="livenza-dashboard-title">Bienvenid@, {{ explode(' ', auth()->user()->name)[0] }}</h1>
            <p class="livenza-dashboard-subtitle">Un resumen operativo de propiedades, clientes y cierres recientes en Livenza.</p>
        </div>

        <div class="livenza-dashboard-hero-actions">
            <a href="{{ route('properties.create') }}" class="livenza-action-button">
                <i class="fa-solid fa-building-circle-arrow-right"></i>
                <span>Publicar Propiedad</span>
            </a>
            <a href="{{ route('clients.create') }}" class="livenza-action-button is-outline">
                <i class="fa-solid fa-user-plus"></i>
                <span>Registrar Cliente</span>
            </a>
        </div>
    </section>

    <section class="livenza-dashboard-stats-grid">
        <article class="livenza-stat-card accent-coral">
            <div class="livenza-stat-icon"><i class="fa-solid fa-building"></i></div>
            <p class="livenza-stat-label">Propiedades activas</p>
            <p class="livenza-stat-value">{{ number_format($stats['availableProperties']) }}</p>
            <p class="livenza-stat-meta">De {{ number_format($stats['totalProperties']) }} registradas</p>
        </article>

        <article class="livenza-stat-card accent-blue">
            <div class="livenza-stat-icon"><i class="fa-solid fa-users"></i></div>
            <p class="livenza-stat-label">Clientes</p>
            <p class="livenza-stat-value">{{ number_format($stats['totalClients']) }}</p>
            <p class="livenza-stat-meta">Base activa de seguimiento comercial</p>
        </article>

        <article class="livenza-stat-card accent-mint">
            <div class="livenza-stat-icon"><i class="fa-solid fa-user-tie"></i></div>
            <p class="livenza-stat-label">Agentes activos</p>
            <p class="livenza-stat-value">{{ number_format($stats['activeAgents']) }}</p>
            <p class="livenza-stat-meta">Equipo comercial con acceso vigente</p>
        </article>

        <article class="livenza-stat-card accent-orange">
            <div class="livenza-stat-icon"><i class="fa-solid fa-file-signature"></i></div>
            <p class="livenza-stat-label">Negocios cerrados</p>
            <p class="livenza-stat-value">{{ number_format($stats['totalTransactions']) }}</p>
            <p class="livenza-stat-meta">Histórico total de transacciones</p>
        </article>
    </section>

    <section class="livenza-dashboard-insights-grid">
        <article class="livenza-dashboard-panel">
            <div class="livenza-panel-head">
                <div>
                    <h2 class="livenza-panel-title">Ingresos del Mes</h2>
                    <p class="livenza-panel-subtitle">Seguimiento de cierres de venta y alquiler</p>
                </div>
            </div>

            <div class="livenza-insight-stack">
                <div class="livenza-insight-row">
                    <span class="livenza-insight-chip accent-coral">Ventas</span>
                    <strong>${{ number_format($stats['salesThisMonth'], 0, ',', '.') }}</strong>
                </div>
                <div class="livenza-insight-row">
                    <span class="livenza-insight-chip accent-blue">Alquileres</span>
                    <strong>${{ number_format($stats['rentsThisMonth'], 0, ',', '.') }}</strong>
                </div>
                <div class="livenza-insight-row total-row">
                    <span>Total del mes</span>
                    <strong>${{ number_format($stats['salesThisMonth'] + $stats['rentsThisMonth'], 0, ',', '.') }}</strong>
                </div>
            </div>
        </article>

        <article class="livenza-dashboard-panel">
            <div class="livenza-panel-head">
                <div>
                    <h2 class="livenza-panel-title">Estado del Inventario</h2>
                    <p class="livenza-panel-subtitle">Distribución rápida del portafolio</p>
                </div>
            </div>

            <div class="livenza-status-grid">
                <div class="livenza-status-card available">
                    <span>Disponibles</span>
                    <strong>{{ $propertyStatus['available'] }}</strong>
                </div>
                <div class="livenza-status-card reserved">
                    <span>Reservadas</span>
                    <strong>{{ $propertyStatus['reserved'] }}</strong>
                </div>
                <div class="livenza-status-card sold">
                    <span>Vendidas</span>
                    <strong>{{ $propertyStatus['sold'] }}</strong>
                </div>
                <div class="livenza-status-card rented">
                    <span>Alquiladas</span>
                    <strong>{{ $propertyStatus['rented'] }}</strong>
                </div>
            </div>
        </article>

        <article class="livenza-dashboard-panel accent-featured">
            <div class="livenza-panel-head">
                <div>
                    <h2 class="livenza-panel-title">Destacadas</h2>
                    <p class="livenza-panel-subtitle">Propiedades priorizadas en vitrina</p>
                </div>
            </div>

            <div class="livenza-featured-count">{{ number_format($stats['featuredProperties']) }}</div>
            <p class="livenza-featured-copy">Usa este número para revisar si el inventario premium está suficientemente visible.</p>
        </article>
    </section>

    <section class="livenza-dashboard-bottom-grid">
        <article class="livenza-dashboard-panel">
            <div class="livenza-panel-head">
                <div>
                    <h2 class="livenza-panel-title">Propiedades Recientes</h2>
                    <p class="livenza-panel-subtitle">Últimas publicaciones agregadas al sistema</p>
                </div>
                <a href="{{ route('properties.index') }}" class="livenza-panel-link">Ver todas</a>
            </div>

            <div class="livenza-dashboard-list">
                @forelse ($recentProperties as $property)
                    <a href="{{ route('properties.show', $property) }}" class="livenza-list-item">
                        <div class="livenza-list-media">
                            @if ($property->mainImage)
                                <img src="{{ asset('storage/' . $property->mainImage->image_path) }}" alt="{{ $property->title }}">
                            @else
                                <span><i class="fa-solid fa-image"></i></span>
                            @endif
                        </div>
                        <div class="livenza-list-copy">
                            <strong>{{ $property->title }}</strong>
                            <span>{{ $property->city }}, {{ $property->state }} · {{ $property->category->name ?? 'Sin categoría' }}</span>
                        </div>
                        <div class="livenza-list-side">
                            <span class="pill {{ $property->operation_type === 'sale' ? 'sale' : 'rent' }}">{{ $property->operation_type === 'sale' ? 'Venta' : 'Alquiler' }}</span>
                            <small>${{ number_format($property->price, 0, ',', '.') }}</small>
                        </div>
                    </a>
                @empty
                    <div class="livenza-empty-state">Aún no hay propiedades registradas.</div>
                @endforelse
            </div>
        </article>

        <article class="livenza-dashboard-panel">
            <div class="livenza-panel-head">
                <div>
                    <h2 class="livenza-panel-title">Actividad de Transacciones</h2>
                    <p class="livenza-panel-subtitle">Últimos negocios cerrados o actualizados</p>
                </div>
                <a href="{{ route('transactions.index') }}" class="livenza-panel-link">Ver historial</a>
            </div>

            <div class="livenza-dashboard-list compact">
                @forelse ($recentTransactions as $transaction)
                    <div class="livenza-list-item compact">
                        <div class="livenza-list-media icon-only">
                            <i class="fa-solid {{ $transaction->transaction_type === 'sale' ? 'fa-key' : 'fa-file-contract' }}"></i>
                        </div>
                        <div class="livenza-list-copy">
                            <strong>{{ $transaction->property->title ?? 'Propiedad eliminada' }}</strong>
                            <span>{{ $transaction->client->name ?? 'Cliente no disponible' }} · {{ $transaction->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="livenza-list-side">
                            <span class="pill {{ $transaction->transaction_type === 'sale' ? 'sale' : 'rent' }}">{{ $transaction->transaction_type === 'sale' ? 'Venta' : 'Alquiler' }}</span>
                            <small>${{ number_format($transaction->amount, 0, ',', '.') }}</small>
                        </div>
                    </div>
                @empty
                    <div class="livenza-empty-state">Todavía no hay transacciones registradas.</div>
                @endforelse
            </div>
        </article>
    </section>
</div>
@endsection