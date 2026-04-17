@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-header-info">
        <h2>API de Medicamentos</h2>
        <p>Búsqueda en tiempo real vía <span style="color:var(--teal-400);font-weight:500">OpenFDA Drug API</span></p>
    </div>
    <span class="badge-mc badge-emerald" style="font-size:12px;padding:6px 14px">
        API Activa
    </span>
</div>

{{-- Buscador principal --}}
<div class="mc-card" style="margin-bottom:24px">
    <div style="padding:28px 32px">
        <div style="max-width:700px;margin:0 auto;text-align:center;margin-bottom:28px">
            <div style="width:56px;height:56px;border-radius:16px;background:linear-gradient(135deg,var(--teal-600),var(--emerald));display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 0 24px rgba(20,184,166,0.3)">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:28px;height:28px;color:#fff">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/>
                </svg>
            </div>
            <h3 style="font-size:18px;font-weight:600;color:var(--text-primary);margin:0 0 6px">Consultar base de datos FDA</h3>
            <p style="font-size:14px;color:var(--text-muted);margin:0">Busca información oficial de medicamentos en la Food and Drug Administration de EE.UU.</p>
        </div>

        <div style="position:relative;max-width:600px;margin:0 auto 16px">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"
                 style="position:absolute;left:16px;top:50%;transform:translateY(-50%);width:20px;height:20px;color:var(--text-muted);pointer-events:none">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" id="busqueda-input" class="form-control-mc"
                   style="padding:14px 120px 14px 48px;font-size:16px;border-radius:var(--radius-md)"
                   placeholder="aspirin, ibuprofen, amoxicillin...">
            <button id="btn-buscar" class="btn-mc btn-primary"
                    style="position:absolute;right:6px;top:50%;transform:translateY(-50%);padding:9px 20px">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Buscar
            </button>
        </div>

        <p style="text-align:center;font-size:12px;color:var(--text-muted);margin:0">
            Sugerencias: <button onclick="buscarRapido('aspirin')" style="background:none;border:none;color:var(--teal-400);cursor:pointer;font-size:12px;padding:0 4px">aspirin</button> ·
            <button onclick="buscarRapido('ibuprofen')" style="background:none;border:none;color:var(--teal-400);cursor:pointer;font-size:12px;padding:0 4px">ibuprofen</button> ·
            <button onclick="buscarRapido('amoxicillin')" style="background:none;border:none;color:var(--teal-400);cursor:pointer;font-size:12px;padding:0 4px">amoxicillin</button> ·
            <button onclick="buscarRapido('metformin')" style="background:none;border:none;color:var(--teal-400);cursor:pointer;font-size:12px;padding:0 4px">metformin</button>
        </p>
    </div>
</div>

{{-- Loading --}}
<div id="loading" class="d-none" style="text-align:center;padding:48px">
    <div style="width:48px;height:48px;border:3px solid var(--border-subtle);border-top-color:var(--teal-500);border-radius:50%;animation:spin 0.8s linear infinite;margin:0 auto 16px"></div>
    <p style="color:var(--text-muted);font-size:14px">Consultando OpenFDA API...</p>
</div>

{{-- Error API --}}
<div id="api-error" class="alert-mc alert-error d-none"></div>

{{-- Resultados --}}
<div id="resultados" class="d-none">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
        <div>
            <span style="font-size:14px;color:var(--text-muted)">Resultados para </span>
            <span id="termino-busqueda" style="font-weight:600;color:var(--teal-400)"></span>
        </div>
        <span id="total-resultados" class="badge-mc badge-teal" style="font-size:12px;padding:5px 12px"></span>
    </div>

    <div id="cards-container" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:16px"></div>
</div>

{{-- Estado vacío --}}
<div id="estado-vacio" class="mc-card" style="display:block">
    <div class="empty-state" style="padding:56px 24px">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <p style="margin-top:8px;font-size:15px;color:var(--text-muted)">Ingresa el nombre de un medicamento para iniciar la búsqueda</p>
    </div>
</div>

{{-- Modal importar --}}
<div class="modal fade mc-modal" id="modalImportar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:rgba(20,184,166,0.08);border-color:rgba(20,184,166,0.15)">
                <div style="display:flex;align-items:center;gap:12px">
                    <div style="width:36px;height:36px;border-radius:var(--radius-sm);background:rgba(20,184,166,0.15);display:flex;align-items:center;justify-content:center;color:var(--teal-400)">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                    </div>
                    <div>
                        <h5 class="modal-title" style="color:var(--text-primary)">Importar al inventario</h5>
                        <p style="font-size:12px;color:var(--text-muted);margin:0">El medicamento se agregará al sistema</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('api.importar') }}" method="POST">
                @csrf
                <input type="hidden" name="nombre"     id="import-nombre">
                <input type="hidden" name="fabricante" id="import-fabricante">
                <input type="hidden" name="ruta_admin" id="import-ruta">

                <div class="modal-body">
                    <div style="background:var(--bg-glass);border:1px solid var(--border-subtle);border-radius:var(--radius-md);padding:16px;margin-bottom:16px">
                        <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:10px">Vista previa</div>
                        <div style="display:grid;gap:8px;font-size:14px">
                            <div style="display:flex;gap:12px"><span style="color:var(--text-muted);min-width:90px">Nombre</span><span id="confirm-nombre" style="color:var(--text-primary);font-weight:500"></span></div>
                            <div style="display:flex;gap:12px"><span style="color:var(--text-muted);min-width:90px">Fabricante</span><span id="confirm-fabricante" style="color:var(--text-secondary)"></span></div>
                            <div style="display:flex;gap:12px"><span style="color:var(--text-muted);min-width:90px">Vía admin.</span><span id="confirm-ruta" class="badge-mc badge-blue" style="font-size:11px"></span></div>
                        </div>
                    </div>
                    <div class="alert-mc alert-info" style="font-size:13px">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px;flex-shrink:0">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Gramaje y fecha de expiración se pueden editar después desde el inventario.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-mc btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn-mc btn-primary">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Importar medicamento
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
@keyframes spin { to { transform: rotate(360deg); } }
.result-card {
    background: var(--bg-surface);
    border: 1px solid var(--border-subtle);
    border-radius: var(--radius-lg);
    overflow: hidden;
    transition: all 0.2s;
}
.result-card:hover {
    border-color: var(--border-accent);
    transform: translateY(-2px);
    box-shadow: var(--shadow-glow);
}
</style>

<script>
const isGerente = {{ auth()->user()->role === 'gerente' ? 'true' : 'false' }};

document.getElementById('btn-buscar').addEventListener('click', buscar);
document.getElementById('busqueda-input').addEventListener('keydown', e => { if(e.key==='Enter') buscar(); });

function buscarRapido(term) {
    document.getElementById('busqueda-input').value = term;
    buscar();
}

function buscar() {
    const t = document.getElementById('busqueda-input').value.trim();
    if (!t) return;
    document.getElementById('loading').classList.remove('d-none');
    document.getElementById('resultados').classList.add('d-none');
    document.getElementById('api-error').classList.add('d-none');
    document.getElementById('estado-vacio').style.display = 'none';

    fetch(`{{ route('api.buscar') }}?nombre=${encodeURIComponent(t)}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').content : ''
            }
        })
        .then(r => {
            if (!r.ok) throw new Error('HTTP ' + r.status);
            return r.json();
        })
        .then(data => {
            document.getElementById('loading').classList.add('d-none');
            if (data.error || !data.datos || data.datos.length === 0) {
                const msg = data.mensaje || ('Sin resultados para: ' + t + '. Intenta en inglés (aspirin, ibuprofen).');
                document.getElementById('api-error').textContent = msg;
                document.getElementById('api-error').classList.remove('d-none');
                document.getElementById('estado-vacio').style.display = 'block';
                return;
            }
            document.getElementById('termino-busqueda').textContent = '"' + data.busqueda + '"';
            document.getElementById('total-resultados').textContent = data.total + ' resultado(s)';
            const c = document.getElementById('cards-container');
            c.innerHTML = '';
            data.datos.forEach(m => c.insertAdjacentHTML('beforeend', cardHTML(m)));
            document.getElementById('resultados').classList.remove('d-none');
        })
        .catch(err => {
            document.getElementById('loading').classList.add('d-none');
            document.getElementById('api-error').textContent = 'Error de conexión con OpenFDA. Verifica tu internet e intenta de nuevo. (' + err.message + ')';
            document.getElementById('api-error').classList.remove('d-none');
            document.getElementById('estado-vacio').style.display = 'block';
        });
}

function cardHTML(m) {
    const imp = isGerente ? `
        <button onclick="abrirImportar('${esc(m.nombre_marca)}','${esc(m.fabricante)}','${esc(m.ruta_admin)}')"
                class="btn-mc btn-primary btn-sm" style="width:100%;justify-content:center;margin-top:4px">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:14px;height:14px">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
            </svg>
            Importar al inventario
        </button>` : '';
    return `
    <div class="result-card">
        <div style="height:2px;background:linear-gradient(90deg,var(--teal-500),transparent)"></div>
        <div style="padding:18px 20px">
            <div style="margin-bottom:14px">
                <div style="font-weight:600;color:var(--text-primary);font-size:15px;margin-bottom:3px">${m.nombre_marca}</div>
                <div style="font-size:12px;color:var(--text-muted)">${m.nombre_generico}</div>
            </div>
            <div style="display:grid;gap:8px;font-size:13px;margin-bottom:14px">
                <div style="display:flex;gap:10px">
                    <span style="color:var(--text-muted);min-width:80px">Fabricante</span>
                    <span style="color:var(--text-secondary);font-weight:500">${m.fabricante}</span>
                </div>
                <div style="display:flex;gap:10px;align-items:center">
                    <span style="color:var(--text-muted);min-width:80px">Vía admin.</span>
                    <span class="badge-mc badge-blue" style="font-size:10px">${m.ruta_admin}</span>
                </div>
                <div style="background:var(--bg-glass);border:1px solid var(--border-subtle);border-radius:8px;padding:10px 12px">
                    <div style="font-size:10px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px">Propósito</div>
                    <div style="font-size:12px;color:var(--text-secondary);line-height:1.5">${m.proposito}</div>
                </div>
            </div>
            ${imp}
        </div>
    </div>`;
}

function esc(s) { return (s||'').replace(/'/g,"\\'"); }

function abrirImportar(nombre, fab, ruta) {
    document.getElementById('import-nombre').value     = nombre;
    document.getElementById('import-fabricante').value = fab;
    document.getElementById('import-ruta').value       = ruta;
    document.getElementById('confirm-nombre').textContent    = nombre;
    document.getElementById('confirm-fabricante').textContent= fab;
    document.getElementById('confirm-ruta').textContent      = ruta;
    new bootstrap.Modal(document.getElementById('modalImportar')).show();
}
</script>
@endsection
