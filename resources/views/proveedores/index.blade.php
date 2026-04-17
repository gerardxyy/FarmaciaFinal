{{-- ═══════════════════════════════════════════════
     FILE: proveedores/index.blade.php
═══════════════════════════════════════════════ --}}
@extends('layouts.app')
@section('content')
<div class="page-header">
    <div class="page-header-info">
        <h2>Proveedores</h2>
        <p>{{ $proveedores->count() }} proveedor(es) registrado(s)</p>
    </div>
    <a href="{{ route('proveedores.create') }}" class="btn-mc btn-primary">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Nuevo proveedor
    </a>
</div>
<div class="mc-card">
    <div style="overflow-x:auto">
        <table class="mc-table">
            <thead>
                <tr>
                    <th>#</th><th>Nombre</th><th>Teléfono</th><th>Dirección</th><th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($proveedores as $p)
                <tr>
                    <td><span class="mono" style="color:var(--text-muted)">{{ $p->id }}</span></td>
                    <td><span class="cell-primary">{{ $p->nombre }}</span></td>
                    <td><span class="mono" style="font-size:13px">{{ $p->telefono ?? '—' }}</span></td>
                    <td style="max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $p->direccion ?? '—' }}</td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="{{ route('proveedores.edit', $p->id) }}" class="btn-mc btn-warning btn-sm">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Editar
                            </a>
                            <form action="{{ route('proveedores.destroy', $p->id) }}" method="POST" onsubmit="return confirm('¿Eliminar proveedor?')">
                                @csrf @method('DELETE')
                                <button class="btn-mc btn-danger btn-sm">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5"><div class="empty-state"><p>No hay proveedores registrados</p></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
