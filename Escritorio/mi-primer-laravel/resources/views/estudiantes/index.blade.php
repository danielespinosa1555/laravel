@extends('layouts.app')

@section('title', 'Lista de Estudiantes')

@section('content')

<style>
.s-page * { box-sizing: border-box; }
.s-page a { text-decoration: none; }
.s-page table { border-collapse: collapse; }
.s-page {
    --g: #006633; --g2: #008844; --gpale: #edf7f2;
    --card: #ffffff; --bdr: #d4e8dc;
    --txt: #0d1f18; --muted: #6b8070;
    --r: 14px; --rs: 8px;
    font-family: 'DM Sans', 'Segoe UI', sans-serif;
    color: var(--txt);
}

/* Header */
.s-header { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:28px; gap:16px; flex-wrap:wrap; }
.s-eyebrow { font-size:11px; font-weight:700; letter-spacing:.12em; text-transform:uppercase; color:var(--g); margin-bottom:4px; }
.s-title { font-family:'Sora','Segoe UI',sans-serif; font-size:30px; font-weight:800; color:var(--txt); letter-spacing:-.03em; line-height:1.1; margin:0 0 4px; }
.s-subtitle { font-size:13.5px; color:var(--muted); margin:0; }

/* Buttons */
.s-btn-primary { display:inline-flex; align-items:center; gap:7px; background:var(--g); color:#fff !important; border:none; border-radius:var(--rs); padding:11px 22px; font-family:'Sora','Segoe UI',sans-serif; font-size:13px; font-weight:700; cursor:pointer; box-shadow:0 3px 12px rgba(0,102,51,.28); transition:background .18s,transform .12s; white-space:nowrap; }
.s-btn-primary:hover { background:var(--g2); transform:translateY(-2px); color:#fff !important; }

/* Search */
.s-search-box { background:var(--card); border:1.5px solid var(--bdr); border-radius:var(--r); padding:14px 18px; margin-bottom:16px; display:flex; gap:10px; align-items:center; box-shadow:0 2px 12px rgba(0,102,51,.10); }
.s-search-icon { font-size:15px; flex-shrink:0; }
.s-search-input { flex:1; border:none; outline:none; font-family:'DM Sans','Segoe UI',sans-serif; font-size:14px; color:var(--txt); background:transparent; min-width:0; }
.s-search-input::placeholder { color:#b0c4ba; }
.s-btn-search { background:var(--g); color:#fff; border:none; border-radius:var(--rs); padding:9px 20px; font-size:13px; font-weight:700; cursor:pointer; transition:background .18s; white-space:nowrap; }
.s-btn-search:hover { background:var(--g2); }
.s-btn-clear { background:transparent; color:var(--muted); border:1.5px solid var(--bdr); border-radius:var(--rs); padding:9px 16px; font-size:13px; font-weight:500; cursor:pointer; transition:border-color .18s,color .18s; white-space:nowrap; display:inline-block; }
.s-btn-clear:hover { border-color:#88b8a0; color:var(--g); }

/* Chips */
.s-chips { display:flex; gap:10px; margin-bottom:18px; flex-wrap:wrap; }
.s-chip { background:var(--card); border:1px solid var(--bdr); border-radius:20px; padding:5px 14px; font-size:12px; font-weight:500; color:var(--muted); display:inline-flex; align-items:center; gap:5px; box-shadow:0 1px 4px rgba(0,102,51,.06); }
.s-chip b { color:var(--g); font-weight:700; }

/* Table wrapper */
.s-table-wrap { background:var(--card); border:1.5px solid var(--bdr); border-radius:var(--r); overflow:hidden; box-shadow:0 6px 24px rgba(0,102,51,.13); }
.s-table-scroll { overflow-x:auto; }
.s-table { width:100%; border-collapse:collapse; font-size:13.5px; }
.s-table thead tr { background:var(--g); }
.s-table thead th { color:rgba(255,255,255,.88); font-family:'Sora','Segoe UI',sans-serif; font-size:11px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; padding:15px 16px; white-space:nowrap; border:none; text-align:left; }
.s-table thead th:first-child { padding-left:22px; }
.s-table thead th:last-child  { padding-right:22px; }
.s-table tbody tr { border-bottom:1px solid #edf4f0; transition:background .12s; }
.s-table tbody tr:last-child { border-bottom:none; }
.s-table tbody tr:hover { background:var(--gpale); }
.s-table tbody td { padding:14px 16px; vertical-align:middle; color:var(--txt); }
.s-table tbody td:first-child { padding-left:22px; }
.s-table tbody td:last-child  { padding-right:22px; }

/* Cell types */
.c-id   { font-family:'Sora',monospace; font-size:12px; font-weight:700; color:var(--muted); letter-spacing:.05em; }
.c-name { font-weight:600; font-size:14px; }
.c-email { color:var(--muted); font-size:13px; }
.c-phone { font-size:13px; color:var(--muted); }
.c-ficha { display:inline-block; background:var(--gpale); color:var(--g); border:1px solid #b8ddc9; border-radius:20px; padding:3px 11px; font-size:12px; font-weight:700; font-family:'Sora',monospace; white-space:nowrap; }
.c-prog  { font-size:12.5px; color:var(--muted); }

/* Action buttons */
.s-actions { display:flex; gap:6px; align-items:center; }
.s-actions form { margin:0; padding:0; display:inline; }
.ab { display:inline-flex; align-items:center; gap:4px; border:none; border-radius:7px; padding:6px 13px; font-size:12px; font-weight:700; cursor:pointer; text-decoration:none; white-space:nowrap; transition:opacity .15s,transform .1s; font-family:'DM Sans','Segoe UI',sans-serif; }
.ab:hover { opacity:.82; transform:translateY(-1px); }
.ab-view { background:#e8f4fd; color:#1a72c4; }
.ab-edit { background:#fff8e0; color:#a07000; }
.ab-del  { background:#fdecea; color:#c0392b; }

/* Empty */
.s-empty { text-align:center; padding:72px 32px; color:var(--muted); }
.s-empty-icon  { font-size:52px; margin-bottom:16px; }
.s-empty-title { font-family:'Sora',sans-serif; font-size:19px; font-weight:700; color:var(--txt); margin-bottom:6px; }
</style>

<div class="s-page">

    <div class="s-header">
        <div>
            <div class="s-eyebrow">Aprendices</div>
            <h1 class="s-title">Lista de Estudiantes</h1>
            <p class="s-subtitle">Gestiona los aprendices registrados en el sistema</p>
        </div>
        <a href="{{ route('estudiantes.create') }}" class="s-btn-primary">
            <span style="font-size:16px">+</span> Registrar Nuevo
        </a>
    </div>

    <form method="GET" action="{{ route('estudiantes.index') }}" style="margin:0">
        <div class="s-search-box">
            <span class="s-search-icon">🔍</span>
            <input class="s-search-input" type="text" name="busqueda"
                   value="{{ $busqueda ?? '' }}"
                   placeholder="Buscar por nombre, apellido o programa…">
            <button class="s-btn-search" type="submit">Buscar</button>
            <a class="s-btn-clear" href="{{ route('estudiantes.index') }}">Limpiar</a>
        </div>
    </form>

    @if(!$estudiantes->isEmpty())
    <div class="s-chips">
        <span class="s-chip">📋 Total: <b>{{ $estudiantes->count() }} estudiantes</b></span>
        @if(isset($busqueda) && $busqueda)
        <span class="s-chip">🔎 Búsqueda: <b>{{ $busqueda }}</b></span>
        @endif
    </div>
    @endif

    @if($estudiantes->isEmpty())
        <div class="s-table-wrap">
            <div class="s-empty">
                <div class="s-empty-icon">🎓</div>
                <div class="s-empty-title">Sin estudiantes registrados</div>
                <p>Comienza registrando el primer aprendiz.</p>
            </div>
        </div>
    @else
        <div class="s-table-wrap">
            <div class="s-table-scroll">
                <table class="s-table">
                    <thead>
                        <tr>
                            <th>ID</th><th>Estudiante</th><th>Email</th>
                            <th>Teléfono</th><th>Ficha</th><th>Programa</th><th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($estudiantes as $est)
                        <tr>
                            <td><span class="c-id">#{{ $est->id }}</span></td>
                            <td><span class="c-name">{{ $est->nombre }} {{ $est->apellido }}</span></td>
                            <td><span class="c-email">{{ $est->email }}</span></td>
                            <td><span class="c-phone">{{ $est->telefono ?? '—' }}</span></td>
                            <td><span class="c-ficha">{{ $est->ficha }}</span></td>
                            <td><span class="c-prog">{{ $est->programa }}</span></td>
                            <td>
                                <div class="s-actions">
                                    <a href="{{ route('estudiantes.show', $est) }}" class="ab ab-view">👁 Ver</a>
                                    <a href="{{ route('estudiantes.edit', $est) }}" class="ab ab-edit">✏️ Editar</a>
                                    <form action="{{ route('estudiantes.destroy', $est) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="ab ab-del"
                                                onclick="return confirm('¿Eliminar a {{ $est->nombre }}?')">
                                            🗑 Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>
@endsection