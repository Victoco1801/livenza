@extends('layouts.admin')

@section('content')
@php
    $clientLookup = $clients->map(function ($client) {
        $formattedDocument = $client->formatted_document ?? $client->id_number;

        return [
            'id' => $client->id,
            'name' => $client->name,
            'document' => $formattedDocument,
            'document_normalized' => strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $formattedDocument)),
            'id_number_normalized' => preg_replace('/\D/', '', (string) $client->id_number),
        ];
    })->values();

    $selectedClient = $clients->firstWhere('id', (int) old('client_id', $transaction->client_id));
    $initialStartDate = old('start_date', \Carbon\Carbon::parse($transaction->start_date)->format('Y-m-d'));
@endphp

<div class="panel-form-card" style="max-width: 68rem;">
    <h1 class="panel-form-title">Editar Transacción</h1>
    <p class="panel-form-subtitle">Actualiza el cierre comercial con el formato administrativo de Livenza.</p>

    @if ($errors->any())
        <div class="panel-error-box">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="livenza-transaction-property-card">
        <div>
            <p class="livenza-transaction-property-card__label">Propiedad Asociada</p>
            <h2 class="livenza-transaction-property-card__title">{{ $property?->title ?? 'Propiedad no disponible' }}</h2>
            <p class="livenza-transaction-property-card__meta">{{ $property?->city ?? 'Ciudad no registrada' }}, {{ $property?->state ?? 'Estado no registrado' }} · {{ old('transaction_type', $transaction->transaction_type) === 'sale' ? 'Venta' : 'Alquiler' }}</p>
        </div>
        <div class="livenza-transaction-property-card__price">
            <span>Precio Referencial</span>
            <strong>${{ number_format($property?->price ?? $transaction->amount, 2) }}</strong>
        </div>
    </div>

    <form action="{{ route('transactions.update', $transaction) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="hidden" name="property_id" value="{{ $property?->id ?? $transaction->property_id }}">
        <input type="hidden" name="client_id" id="client_id" value="{{ old('client_id', $transaction->client_id) }}">

        <div class="panel-form-grid">
            <div class="panel-form-group panel-form-group-full">
                <div class="livenza-transaction-client-row">
                    <div class="panel-form-group">
                        <label class="panel-form-label">
                            <i class="fa-solid fa-id-card"></i>
                            Documento del Cliente
                        </label>
                        <div class="livenza-transaction-client-search">
                            <div class="panel-input-wrapper livenza-transaction-client-search__input">
                                <i class="fa-solid fa-id-card panel-input-icon"></i>
                                <input type="text" id="client_document" class="panel-input" value="{{ old('client_document', $selectedClient?->formatted_document ?? '') }}" placeholder="Ej: V30542925 o 30542925" autocomplete="off" required>
                            </div>
                            <button type="button" class="livenza-transaction-client-search__button" id="search-client-button">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <span>Buscar</span>
                            </button>
                        </div>
                        <p class="panel-form-help">Escribe el documento y busca el cliente.</p>
                    </div>

                    <div class="panel-form-group">
                        <label class="panel-form-label">
                            <i class="fa-solid fa-user-group"></i>
                            Cliente Encontrado
                        </label>
                        <div class="panel-input-wrapper">
                            <i class="fa-solid fa-user-group panel-input-icon"></i>
                            <input type="text" id="client_name" class="panel-input" value="{{ old('client_name', $selectedClient?->name ?? '') }}" placeholder="El nombre del cliente aparecerá aquí" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-dollar-sign"></i>
                    Monto de Cierre
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-dollar-sign panel-input-icon"></i>
                    <input type="number" name="amount" step="0.01" value="{{ old('amount', $transaction->amount) }}" class="panel-input" required>
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-tags"></i>
                    Tipo de Transacción
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-tags panel-input-icon"></i>
                    <select name="transaction_type" id="transaction_type" class="panel-select" required>
                        <option value="sale" {{ old('transaction_type', $transaction->transaction_type) == 'sale' ? 'selected' : '' }}>Venta</option>
                        <option value="rent" {{ old('transaction_type', $transaction->transaction_type) == 'rent' ? 'selected' : '' }}>Alquiler</option>
                    </select>
                    <i class="fa-solid fa-chevron-down panel-select-arrow"></i>
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-file-signature"></i>
                    Nro. de Contrato
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-file-signature panel-input-icon"></i>
                    <input type="text" name="contract_number" id="contract_number" value="{{ old('contract_number', $generatedContractNumber) }}" class="panel-input" readonly>
                </div>
                <p class="panel-form-help">Se genera automaticamente con formato YYYYMMDD + secuencia diaria.</p>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-calendar-day"></i>
                    Fecha
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-calendar-day panel-input-icon"></i>
                    <input type="date" name="start_date" id="start_date" value="{{ $initialStartDate }}" class="panel-input" required>
                </div>
            </div>

            <div class="panel-form-group" id="end-date-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-calendar-check"></i>
                    Fecha de Finalización
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-calendar-check panel-input-icon"></i>
                    <input type="date" name="end_date" id="end_date" value="{{ old('end_date', $transaction->end_date ? \Carbon\Carbon::parse($transaction->end_date)->format('Y-m-d') : '') }}" class="panel-input" placeholder="Opcional">
                </div>
                <p class="panel-form-help" id="end-date-help">Solo aplica para contratos de alquiler.</p>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-bars-progress"></i>
                    Estado de la Transacción
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-bars-progress panel-input-icon"></i>
                    <select name="status" class="panel-select" required>
                        <option value="pending" {{ old('status', $transaction->status) === 'pending' ? 'selected' : '' }}>Pendiente</option>
                        <option value="completed" {{ old('status', $transaction->status) === 'completed' ? 'selected' : '' }}>Completada</option>
                        <option value="cancelled" {{ old('status', $transaction->status) === 'cancelled' ? 'selected' : '' }}>Cancelada</option>
                    </select>
                    <i class="fa-solid fa-chevron-down panel-select-arrow"></i>
                </div>
            </div>

            <div class="panel-form-group">
                <label class="panel-form-label">
                    <i class="fa-solid fa-percent"></i>
                    Comisión (%)
                </label>
                <div class="panel-input-wrapper">
                    <i class="fa-solid fa-percent panel-input-icon"></i>
                    <input type="number" name="commission" step="0.01" min="0" max="100" value="{{ old('commission', $transaction->commission) }}" class="panel-input" placeholder="Ej: 5.00">
                </div>
                <p class="panel-form-help">Ingresa el porcentaje de comisión. Ejemplo: 5 para 5%.</p>
            </div>

            <div class="panel-form-group panel-form-group-full">
                <label class="panel-form-label">
                    <i class="fa-solid fa-note-sticky"></i>
                    Notas
                </label>
                <textarea name="notes" rows="5" class="panel-input" style="padding-left: 1rem; min-height: 130px;" placeholder="Observaciones comerciales, condiciones especiales, fechas acordadas...">{{ old('notes', $transaction->notes) }}</textarea>
            </div>
        </div>

        <div class="panel-form-actions">
            <a href="{{ route('transactions.show', $transaction) }}" class="action-cancel">Cancelar</a>
            <button type="submit" class="action-submit">Guardar Cambios</button>
        </div>
    </form>
</div>

<script type="application/json" id="transaction-clients-data">@json($clientLookup)</script>
<script type="application/json" id="transaction-client-create-url">@json(route('clients.create'))</script>
<script type="application/json" id="transaction-contract-numbers">@json($contractNumbers)</script>
<script type="application/json" id="transaction-current-contract">@json($transaction->contract_number)</script>
<script type="application/json" id="transaction-current-start-date">@json(\Carbon\Carbon::parse($transaction->start_date)->format('Y-m-d'))</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var dataElement = document.getElementById('transaction-clients-data');
        var createUrlElement = document.getElementById('transaction-client-create-url');
        var contractNumbersElement = document.getElementById('transaction-contract-numbers');
        var currentContractElement = document.getElementById('transaction-current-contract');
        var currentStartDateElement = document.getElementById('transaction-current-start-date');
        var transactionTypeSelect = document.getElementById('transaction_type');
        var endDateGroup = document.getElementById('end-date-group');
        var endDateInput = document.getElementById('end_date');
        var startDateInput = document.getElementById('start_date');
        var contractNumberInput = document.getElementById('contract_number');
        var documentInput = document.getElementById('client_document');
        var nameInput = document.getElementById('client_name');
        var clientIdInput = document.getElementById('client_id');
        var searchButton = document.getElementById('search-client-button');

        if (!dataElement || !createUrlElement || !contractNumbersElement || !currentContractElement || !currentStartDateElement || !transactionTypeSelect || !endDateGroup || !endDateInput || !startDateInput || !contractNumberInput || !documentInput || !nameInput || !clientIdInput || !searchButton) {
            return;
        }

        var clients = JSON.parse(dataElement.textContent || '[]');
        var clientCreateUrl = JSON.parse(createUrlElement.textContent || '""');
        var contractNumbers = JSON.parse(contractNumbersElement.textContent || '[]');
        var currentContractNumber = JSON.parse(currentContractElement.textContent || 'null');
        var currentStartDate = JSON.parse(currentStartDateElement.textContent || 'null');

        function normalizeDocument(value) {
            return (value || '').toString().toUpperCase().replace(/[^A-Z0-9]/g, '');
        }

        function normalizeDigits(value) {
            return (value || '').toString().replace(/\D/g, '');
        }

        function fillClient(client) {
            clientIdInput.value = client.id;
            nameInput.value = client.name;
            documentInput.value = client.document;
        }

        function clearClient() {
            clientIdInput.value = '';
            nameInput.value = '';
        }

        function findClient() {
            var rawValue = documentInput.value.trim();

            if (!rawValue) {
                clearClient();
                return null;
            }

            var normalized = normalizeDocument(rawValue);
            var digits = normalizeDigits(rawValue);

            return clients.find(function (client) {
                return client.document_normalized === normalized || (digits && client.id_number_normalized === digits);
            }) || null;
        }

        function promptClientRegistration() {
            if (typeof Swal === 'undefined') {
                window.location.href = clientCreateUrl;
                return;
            }

            Swal.fire({
                icon: 'warning',
                title: 'Cliente no encontrado',
                text: 'Primero debes registrar el cliente antes de actualizar la transacción.',
                confirmButtonText: 'Ir a registrar cliente',
                showCancelButton: true,
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#e85d67',
                cancelButtonColor: '#94a3b8'
            }).then(function (result) {
                if (result.isConfirmed) {
                    window.location.href = clientCreateUrl;
                }
            });
        }

        function handleSearch() {
            var client = findClient();

            if (client) {
                fillClient(client);
                return true;
            }

            clearClient();
            promptClientRegistration();
            return false;
        }

        function syncEndDateVisibility() {
            var isRent = transactionTypeSelect.value === 'rent';

            endDateGroup.classList.toggle('is-hidden', !isRent);
            endDateInput.disabled = !isRent;
            endDateInput.required = isRent;

            if (!isRent) {
                endDateInput.value = '';
            }
        }

        function generateContractNumber(dateValue) {
            if (!dateValue) {
                return '';
            }

            var prefix = dateValue.replace(/-/g, '');

            if (
                currentContractNumber
                && currentStartDate === dateValue
                && currentContractNumber.indexOf(prefix) === 0
            ) {
                return currentContractNumber;
            }

            var maxSequence = 0;

            contractNumbers.forEach(function (contractNumber) {
                if (typeof contractNumber !== 'string' || contractNumber.indexOf(prefix) !== 0) {
                    return;
                }

                var suffix = contractNumber.slice(prefix.length);
                var sequence = parseInt(suffix, 10);

                if (!Number.isNaN(sequence) && sequence > maxSequence) {
                    maxSequence = sequence;
                }
            });

            return prefix + String(maxSequence + 1).padStart(2, '0');
        }

        function syncContractNumber() {
            contractNumberInput.value = generateContractNumber(startDateInput.value);
        }

        searchButton.addEventListener('click', handleSearch);
        transactionTypeSelect.addEventListener('change', syncEndDateVisibility);
        startDateInput.addEventListener('change', syncContractNumber);

        documentInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                handleSearch();
            }
        });

        documentInput.addEventListener('input', function () {
            if (!documentInput.value.trim()) {
                clearClient();
            }
        });

        documentInput.form.addEventListener('submit', function (event) {
            if (!clientIdInput.value && !handleSearch()) {
                event.preventDefault();
            }
        });

        syncEndDateVisibility();
        syncContractNumber();
    });
</script>
@endsection