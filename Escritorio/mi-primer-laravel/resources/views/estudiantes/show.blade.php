@extends('layouts.app')

@section('title', 'Detalle del Estudiante')

@section('content')
<style>
.s-page * { box-sizing: border-box; }
.s-page a { text-decoration: none; }
.s-page {
    --g: #006633; --g2: #008844; --gpale: #edf7f2;
    --acc: #FFD100; --card: #ffffff; --bdr: #d4e8dc;
    --txt: #0d1f18; --muted: #6b8070;
    --r: 14px; --rs: 8px;
    font-family: 'DM Sans','Segoe UI',sans-serif; color:var(--txt);
}
.s-bc { display:flex; align-items:center; gap:6px; font-size:13px; color:var(--muted); margin-bottom:26px; }
.s-bc a { color:var(--g); font-weight:600; }
.s-bc a:hover { text-decoration:underline; }
.s-bc-sep { color:#c0d4c8; }

/* Hero */
.s-hero { background:linear-gradient(135deg,var(--g) 0%,#004d26 100%); border-radius:var(--r); padding:32px 34px; display:flex; align-items:center; gap:22px; margin-bottom:22px; box-shadow:0 12px 40px rgba(0,102,51,.20); position:relative; overflow:hidden; flex-wrap:wrap; }
.s-hero::before { content:''; position:absolute; top:-40px; right:-40px; width:200px; height:200px; background:rgba(255,255,255,.04); border-radius:50%; }
.s-hero::after  { content:''; position:absolute; bottom:-60px; right:80px; width:260px; height:260px; background:rgba(255,255,255,.03); border-radius:50%; }
.s-avatar { width:68px; height:68px; background:var(--acc); border-radius:18px; display:flex; align-items:center; justify-content:center; font-size:30px; flex-shrink:0; box-shadow:0 6px 20px rgba(0,0,0,.25); position:relative; z-index:1; }
.s-hero-info { flex:1; position:relative; z-index:1; min-width:200px; }
.s-hero-name { font-family:'Sora','Segoe UI',sans-serif; font-size:26px; font-weight:800; color:#fff; letter-spacing:-.02em; margin-bottom:7px; }
.s-hero-meta { display:flex; gap:14px; flex-wrap:wrap; }
.s-meta-chip { font-size:13px; color:rgba(255,255,255,.75); display:flex; align-items:center; gap:5px; }
.s-meta-chip b { color:rgba(255,255,255,.95); font-weight:700; }
.s-hero-badge { background:rgba(255,209,0,.18); border:1px solid rgba(255,209,0,.38); color:#FFD100; font-family:'Sora','Segoe UI',sans-serif; font-size:11px; font-weight:800; letter-spacing:.08em; text-transform:uppercase; padding:7px 18px; border-radius:20px; align-self:flex-start; position:relative; z-index:1; white-space:nowrap; }

/* Detail grid */
.s-detail-grid { display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:20px; }
@media(max-width:700px){ .s-detail-grid { grid-template-columns:1fr; } }
.s-dc { background:var(--card); border:1.5px solid var(--bdr); border-radius:var(--r); padding:18px 20px; box-shadow:0 2px 10px rgba(0,102,51,.08); transition:box-shadow .18s,transform .15s; }
.s-dc:hover { box-shadow:0 6px 20px rgba(0,102,51,.12); transform:translateY(-2px); }
.s-dc.span2 { grid-column:span 2; }
@media(max-width:700px){ .s-dc.span2 { grid-column:span 1; } }
.s-dc-icon  { font-size:20px; margin-bottom:8px; display:block; }
.s-dc-label { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.08em; color:var(--muted); margin-bottom:4px; }
.s-dc-value { font-family:'Sora','Segoe UI',sans-serif; font-size:16px; font-weight:700; color:var(--txt); word-break:break-word; }
.s-dc-value.email { font-family:'DM Sans','Segoe UI',sans-serif; font-size:14px; font-weight:500; color:#1a72c4; }
.s-dc-value.ficha { color:var(--g); font-size:22px; }
.s-dc-value.muted { color:var(--muted); font-weight:500; }

/* Actions bar */
.s-actions-bar { background:var(--card); border:1.5px solid var(--bdr); border-radius:var(--r); padding:16px 20px; display:flex; gap:12px; align-items:center; box-shadow:0 2px 8px rgba(0,102,51,.08); flex-wrap:wrap; }
.s-btn-back { display:inline-flex; align-items:center; gap:7px; background:var(--g); color:#fff !important; border:none; border-radius:var(--rs); padding:10px 22px; font-family:'Sora','Segoe UI',sans-serif; font-size:13px; font-weight:700; cursor:pointer; text-decoration:none !important; box-shadow:0 2px 8px rgba(0,102,51,.22); transition:background .18s,transform .1s; }
.s-btn-back:hover { background:var(--g2); transform:translateY(-1px); color:#fff !important; }
.s-btn-edit { display:inline-flex; align-items:center; gap:7px; background:#fff8d6; color:#a07000; border:1.5px solid #ffe066; border-radius:var(--rs); padding:10px 22px; font-family:'DM Sans','Segoe UI',sans-serif; font-size:13px; font-weight:700; cursor:pointer; text-decoration:none; transition:background .15s; }
.s-btn-edit:hover { background:#FFD100; color:#1a1200; border-color:#FFD100; }
.s-actions-sep { flex:1; }
.s-note { font-size:12px; color:var(--muted); font-style:italic; }
</style>

<div class="s-page">

    <div class="s-bc">
        <a href="{{ route('estudiantes.index') }}">Estudiantes</a>
        <span class="s-bc-sep">›</span>
        <span>{{ $estudiante->nombre }} {{ $estudiante->apellido }}</span>
    </div>

    {{-- Hero --}}
    <div class="s-hero">
        <div class="s-avatar">🧑‍🎓</div>
        <div class="s-hero-info">
            <div class="s-hero-name">{{ $estudiante->nombre }} {{ $estudiante->apellido }}</div>
            <div class="s-hero-meta">
                <span class="s-meta-chip">🆔 ID: <b>#{{ $estudiante->id }}</b></span>
                <span class="s-meta-chip">📋 Ficha: <b>{{ $estudiante->ficha }}</b></span>
                <span class="s-meta-chip">📅 <b>{{ $estudiante->created_at->format('d/m/Y') }}</b></span>
            </div>
        </div>
        <div class="s-hero-badge">Aprendiz</div>
    </div>

    {{-- Detail grid --}}
    <div class="s-detail-grid">
        <div class="s-dc">
            <span class="s-dc-icon">📧</span>
            <div class="s-dc-label">Correo Electrónico</div>
            <div class="s-dc-value email">{{ $estudiante->email }}</div>
        </div>
        <div class="s-dc">
            <span class="s-dc-icon">📞</span>
            <div class="s-dc-label">Teléfono</div>
            <div class="s-dc-value {{ $estudiante->telefono ? '' : 'muted' }}">{{ $estudiante->telefono ?? 'No registrado' }}</div>
        </div>
        <div class="s-dc">
            <span class="s-dc-icon">🔢</span>
            <div class="s-dc-label">Número de Ficha</div>
            <div class="s-dc-value ficha">{{ $estudiante->ficha }}</div>
        </div>
        <div class="s-dc">
            <span class="s-dc-icon">🕐</span>
            <div class="s-dc-label">Fecha de Registro</div>
            <div class="s-dc-value" style="font-size:15px">{{ $estudiante->created_at->format('d/m/Y H:i') }}</div>
        </div>
        <div class="s-dc span2">
            <span class="s-dc-icon">📚</span>
            <div class="s-dc-label">Programa de Formación</div>
            <div class="s-dc-value">{{ $estudiante->programa }}</div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="s-actions-bar">
        <a href="{{ route('estudiantes.index') }}" class="s-btn-back">← Volver a la Lista</a>
        <a href="{{ route('estudiantes.edit', $estudiante) }}" class="s-btn-edit">✏️ Editar Estudiante</a>
        <span class="s-actions-sep"></span>
        <span class="s-note">Registrado el {{ $estudiante->created_at->format('d \d\e F \d\e Y') }}</span>
    </div>

</div>
@endsection