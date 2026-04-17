@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-header-info">
        <h2>
            @isset($medicamento)
                Editar medicamento
            @else
                Nuevo medicamento
            @endisset
        </h2>
        <p>
            @isset($medicamento)
                Actualiza los datos de <strong style="color:var(--teal-400)">{{ $medicamento->nombre }}</strong>
            @else
                Registra un nuevo medicamento en el inventario
            @endisset
        </p>
    </div>
    <a href="{{ route('medicamentos.index') }}" class="btn-mc btn-secondary">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Volver
    </a>
</div>

<div class="mc-card" style="max-width:720px">
    <div class="mc-card-header">
        <h3 class="mc-card-title" style="font-size:15px">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px;display:inline;margin-right:8px;color:var(--teal-400)">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Información del medicamento
        </h3>
    </div>
    <div class="mc-card-body">

        @if ($errors->any())
        <div class="alert-mc alert-error" style="margin-bottom:24px">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px;flex-shrink:0">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <div style="font-weight:600;margin-bottom:4px">Corrige los siguientes errores:</div>
                <ul style="margin:0;padding-left:16px;font-size:13px">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif

        <form action="{{ isset($medicamento) ? route('medicamentos.update', $medicamento->id) : route('medicamentos.store') }}"
              method="POST" autocomplete="off">
            @csrf
            @isset($medicamento) @method('PUT') @endisset

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0 20px">

                <div class="form-group">
                    <label class="form-label-mc" for="nombre">
                        Nombre del medicamento <span class="required">*</span>
                    </label>
                    <input type="text" id="nombre" name="nombre" class="form-control-mc"
                           value="{{ old('nombre', $medicamento->nombre ?? '') }}"
                           placeholder="Ej: Paracetamol" required>
                </div>

                <div class="form-group">
                    <label class="form-label-mc" for="fabricante">
                        Fabricante <span class="required">*</span>
                    </label>
                    <input type="text" id="fabricante" name="fabricante" class="form-control-mc"
                           value="{{ old('fabricante', $medicamento->fabricante ?? '') }}"
                           placeholder="Ej: Bayer" required>
                </div>

                <div class="form-group">
                    <label class="form-label-mc" for="gramaje">
                        Gramaje / Concentración <span class="required">*</span>
                    </label>
                    <input type="text" id="gramaje" name="gramaje" class="form-control-mc"
                           value="{{ old('gramaje', $medicamento->gramaje ?? '') }}"
                           placeholder="Ej: 500mg, 10ml" required>
                </div>

                <div class="form-group">
                    <label class="form-label-mc" for="tipo_administracion">
                        Vía de administración <span class="required">*</span>
                    </label>
                    <select id="tipo_administracion" name="tipo_administracion" class="form-control-mc" required>
                        <option value="">Seleccionar vía...</option>
                        @foreach(['Oral','Intravenosa','Intramuscular','Tópica','Sublingual','Inhalada','Subcutánea','Rectal'] as $tipo)
                        <option value="{{ $tipo }}"
                            {{ old('tipo_administracion', $medicamento->tipo_administracion ?? '') === $tipo ? 'selected' : '' }}>
                            {{ $tipo }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label-mc" for="proveedor">
                        Proveedor <span class="required">*</span>
                    </label>
                    <input type="text" id="proveedor" name="proveedor" class="form-control-mc"
                           value="{{ old('proveedor', $medicamento->proveedor ?? '') }}"
                           placeholder="Nombre del proveedor" required>
                </div>

                <div class="form-group">
                    <label class="form-label-mc" for="lote">
                        Código de lote <span class="required">*</span>
                    </label>
                    <input type="text" id="lote" name="lote" class="form-control-mc mono-input"
                           value="{{ old('lote', $medicamento->lote ?? '') }}"
                           placeholder="Ej: LOT-2024-001" required
                           style="font-family:'JetBrains Mono',monospace">
                </div>

            </div>

            <div class="form-group">
                <label class="form-label-mc" for="fecha_expiracion">
                    Fecha de expiración <span class="required">*</span>
                </label>
                <input type="date" id="fecha_expiracion" name="fecha_expiracion" class="form-control-mc"
                       value="{{ old('fecha_expiracion', isset($medicamento) ? $medicamento->fecha_expiracion : '') }}"
                       style="max-width:240px" required>
                <p class="form-helper">Selecciona la fecha de vencimiento del medicamento</p>
            </div>

            <div style="display:flex;gap:10px;padding-top:8px;border-top:1px solid var(--border-subtle);margin-top:8px">
                <button type="submit" class="btn-mc btn-primary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    @isset($medicamento) Actualizar medicamento @else Registrar medicamento @endisset
                </button>
                <a href="{{ route('medicamentos.index') }}" class="btn-mc btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
