{{-- ═══════════════════════════════════════════════
     FILE: lotes/index.blade.php
═══════════════════════════════════════════════ --}}
@extends('layouts.app')
@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h2>Lotes</h2>
        <p>{{ $lotes->count() }} lote(s) registrado(s)</p>
    </div>
    <a href="{{ route('lotes.create') }}" class="btn-mc btn-primary">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Nuevo lote
    </a>
</div>
<div class="mc-card">
    <div style="overflow-x:auto">
        <table class="mc-table">
            <thead>
                <tr><th>#</th><th>Código</th><th>Descripción</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @forelse($lotes as $l)
                <tr>
                    <td><span class="mono" style="color:var(--text-muted)">{{ $l->id }}</span></td>
                    <td><span class="mono cell-primary">{{ $l->codigo }}</span></td>
                    <td style="max-width:300px">{{ $l->descripcion ?? '—' }}</td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="{{ route('lotes.edit', $l->id) }}" class="btn-mc btn-warning btn-sm">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Editar
                            </a>
                            <form action="{{ route('lotes.destroy', $l->id) }}" method="POST" onsubmit="return confirm('¿Eliminar lote?')">
                                @csrf @method('DELETE')
                                <button class="btn-mc btn-danger btn-sm">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4"><div class="empty-state"><p>No hay lotes registrados</p></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection


{{-- ═══════════════════════════════════════════════
     FILE: lotes/create.blade.php  (y edit.blade.php)
═══════════════════════════════════════════════
@extends('layouts.app')
@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h2>@isset($lote) Editar lote @else Nuevo lote @endisset</h2>
    </div>
    <a href="{{ route('lotes.index') }}" class="btn-mc btn-secondary">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Volver
    </a>
</div>
<div class="mc-card" style="max-width:480px">
    <div class="mc-card-header"><h3 class="mc-card-title" style="font-size:15px">Datos del lote</h3></div>
    <div class="mc-card-body">
        <form action="{{ isset($lote) ? route('lotes.update',$lote->id) : route('lotes.store') }}" method="POST">
            @csrf
            @isset($lote) @method('PUT') @endisset
            <div class="form-group">
                <label class="form-label-mc">Código de lote <span class="required">*</span></label>
                <input type="text" name="codigo" class="form-control-mc"
                       value="{{ old('codigo', $lote->codigo ?? '') }}"
                       style="font-family:'JetBrains Mono',monospace"
                       placeholder="Ej: LOT-2024-001" required>
            </div>
            <div class="form-group">
                <label class="form-label-mc">Descripción</label>
                <textarea name="descripcion" class="form-control-mc" rows="3">{{ old('descripcion', $lote->descripcion ?? '') }}</textarea>
            </div>
            <div style="display:flex;gap:10px;padding-top:8px;border-top:1px solid var(--border-subtle)">
                <button type="submit" class="btn-mc btn-primary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    @isset($lote) Actualizar @else Registrar @endisset
                </button>
                <a href="{{ route('lotes.index') }}" class="btn-mc btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
--}}
