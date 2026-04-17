{{-- ═══════════════════════════════════════════════
     FILE: proveedores/create.blade.php
     (y edit.blade.php — reemplaza $proveedor por la variable)
═══════════════════════════════════════════════ --}}
@extends('layouts.app')
@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h2>@isset($proveedor) Editar proveedor @else Nuevo proveedor @endisset</h2>
        <p>@isset($proveedor) Actualiza los datos de <strong style="color:var(--teal-400)">{{ $proveedor->nombre }}</strong> @else Registra un nuevo proveedor en el sistema @endisset</p>
    </div>
    <a href="{{ route('proveedores.index') }}" class="btn-mc btn-secondary">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Volver
    </a>
</div>

<div class="mc-card" style="max-width:520px">
    <div class="mc-card-header">
        <h3 class="mc-card-title" style="font-size:15px">Datos del proveedor</h3>
    </div>
    <div class="mc-card-body">
        @if($errors->any())
        <div class="alert-mc alert-error" style="margin-bottom:20px">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px;flex-shrink:0"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <ul style="margin:0;padding-left:16px;font-size:13px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
        @endif

        <form action="{{ isset($proveedor) ? route('proveedores.update',$proveedor->id) : route('proveedores.store') }}" method="POST">
            @csrf
            @isset($proveedor) @method('PUT') @endisset

            <div class="form-group">
                <label class="form-label-mc" for="nombre">Nombre del proveedor <span class="required">*</span></label>
                <input type="text" id="nombre" name="nombre" class="form-control-mc"
                       value="{{ old('nombre', $proveedor->nombre ?? '') }}"
                       placeholder="Ej: Distribuidora Médica del Norte" required>
            </div>
            <div class="form-group">
                <label class="form-label-mc" for="telefono">Teléfono</label>
                <input type="tel" id="telefono" name="telefono" class="form-control-mc"
                       value="{{ old('telefono', $proveedor->telefono ?? '') }}"
                       placeholder="Ej: 777-123-4567">
            </div>
            <div class="form-group">
                <label class="form-label-mc" for="direccion">Dirección</label>
                <textarea id="direccion" name="direccion" class="form-control-mc" rows="3"
                          placeholder="Calle, número, colonia, ciudad">{{ old('direccion', $proveedor->direccion ?? '') }}</textarea>
            </div>

            <div style="display:flex;gap:10px;padding-top:8px;border-top:1px solid var(--border-subtle);margin-top:8px">
                <button type="submit" class="btn-mc btn-primary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    @isset($proveedor) Actualizar @else Registrar @endisset
                </button>
                <a href="{{ route('proveedores.index') }}" class="btn-mc btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
