@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-header-info">
        <h2>Medicamentos</h2>
        <p>{{ $medicamentos->count() }} registro(s) en el inventario</p>
    </div>
    <a href="{{ route('medicamentos.create') }}" class="btn-mc btn-primary">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Nuevo medicamento
    </a>
</div>

<div class="mc-card">
    <div class="mc-card-header">
        <h3 class="mc-card-title" style="font-size:15px">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px;display:inline;margin-right:8px;color:var(--teal-400)">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
            </svg>
            Inventario de medicamentos
        </h3>
        <div class="search-bar">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" id="searchInput" placeholder="Buscar medicamento..." oninput="filtrarTabla(this.value)">
        </div>
    </div>

    <div style="overflow-x:auto">
        <table class="mc-table" id="tablaMain">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Fabricante</th>
                    <th>Gramaje</th>
                    <th>Vía admin.</th>
                    <th>Lote</th>
                    <th>Vence</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($medicamentos as $med)
                @php
                    $dias = now()->diffInDays(\Carbon\Carbon::parse($med->fecha_expiracion), false);
                    $vencido   = $dias < 0;
                    $proximo   = $dias >= 0 && $dias <= 30;
                    $vigente   = $dias > 30;
                @endphp
                <tr>
                    <td><span class="mono" style="color:var(--text-muted)">{{ $med->id }}</span></td>
                    <td>
                        <div class="cell-primary">{{ $med->nombre }}</div>
                        <div style="font-size:12px;color:var(--text-muted);margin-top:2px">{{ $med->proveedor }}</div>
                    </td>
                    <td>{{ $med->fabricante }}</td>
                    <td><span class="mono">{{ $med->gramaje }}</span></td>
                    <td>
                        <span class="badge-mc badge-blue">{{ $med->tipo_administracion }}</span>
                    </td>
                    <td><span class="mono" style="color:var(--text-secondary)">{{ $med->lote }}</span></td>
                    <td>
                        <span style="font-size:13px; color:{{ $vencido ? 'var(--red-400)' : ($proximo ? 'var(--amber-400)' : 'var(--text-secondary)') }}">
                            {{ \Carbon\Carbon::parse($med->fecha_expiracion)->format('d/m/Y') }}
                        </span>
                    </td>
                    <td>
                        @if($vencido)
                            <span class="badge-mc badge-red">Vencido</span>
                        @elseif($proximo)
                            <span class="badge-mc badge-amber">Próximo</span>
                        @else
                            <span class="badge-mc badge-emerald">Vigente</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;align-items:center">
                            <a href="{{ route('medicamentos.show', $med->id) }}" class="btn-mc btn-secondary btn-sm" title="Ver detalle">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Ver
                            </a>
                            <a href="{{ route('medicamentos.edit', $med->id) }}" class="btn-mc btn-warning btn-sm" title="Editar">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Editar
                            </a>
                            @if(auth()->user()->role === 'gerente')
                            <form action="{{ route('medicamentos.destroy', $med->id) }}" method="POST"
                                  onsubmit="return confirmarEliminar('{{ $med->nombre }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-mc btn-danger btn-sm" title="Eliminar">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9">
                        <div class="empty-state">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                            </svg>
                            <p>No hay medicamentos registrados</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
function filtrarTabla(q) {
    const rows = document.querySelectorAll('#tablaMain tbody tr');
    q = q.toLowerCase();
    rows.forEach(r => {
        r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}
function confirmarEliminar(nombre) {
    return confirm(`¿Eliminar "${nombre}" del inventario? Esta acción no se puede deshacer.`);
}
</script>
@endsection
    