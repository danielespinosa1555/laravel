@extends('layouts.app')

@section('title', 'Registrar Estudiante')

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

/* Breadcrumb */
.s-bc { display:flex; align-items:center; gap:6px; font-size:13px; color:var(--muted); margin-bottom:24px; }
.s-bc a { color:var(--g); font-weight:600; }
.s-bc a:hover { text-decoration:underline; }
.s-bc-sep { color:#c0d4c8; }

/* Layout */
.s-layout { display:grid; grid-template-columns:1fr 320px; gap:24px; align-items:start; }
@media(max-width:900px){ .s-layout { grid-template-columns:1fr; } .s-sidebar { order:-1; } }

/* Error box */
.s-errors { background:#fdf2f2; border:1px solid #f5c6c6; border-left:4px solid #e74c3c; border-radius:var(--rs); padding:14px 18px; margin-bottom:20px; }
.s-errors ul { margin:0; padding-left:16px; }
.s-errors li { font-size:13px; color:#c0392b; margin-bottom:2px; }

/* Form card */
.s-card { background:var(--card); border:1.5px solid var(--bdr); border-radius:var(--r); overflow:hidden; box-shadow:0 6px 24px rgba(0,102,51,.13); }
.s-card-head { padding:22px 26px 18px; border-bottom:1px solid var(--bdr); background:linear-gradient(135deg,#f7faf8,#edf5f0); display:flex; align-items:center; gap:14px; }
.s-card-icon { width:46px; height:46px; background:var(--g); border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:22px; flex-shrink:0; box-shadow:0 4px 12px rgba(0,102,51,.25); }
.s-card-title { font-family:'Sora','Segoe UI',sans-serif; font-size:19px; font-weight:800; color:var(--txt); letter-spacing:-.02em; margin-bottom:2px; }
.s-card-desc { font-size:13px; color:var(--muted); }
.s-card-body { padding:26px; }

/* Fields */
.s-row { display:grid; grid-template-columns:1fr 1fr; gap:18px; }
@media(max-width:600px){ .s-row { grid-template-columns:1fr; } }
.s-field { margin-bottom:18px; }
.s-label { display:block; font-size:11.5px; font-weight:700; letter-spacing:.06em; text-transform:uppercase; color:var(--txt); margin-bottom:7px; }
.s-label .req { color:#e74c3c; }
.s-input { width:100%; border:1.5px solid var(--bdr); border-radius:var(--rs); padding:10px 14px; font-family:'DM Sans','Segoe UI',sans-serif; font-size:14px; color:var(--txt); background:#fff; transition:border-color .18s,box-shadow .18s; outline:none; display:block; }
.s-input::placeholder { color:#b8cfc5; }
.s-input:focus { border-color:var(--g); box-shadow:0 0 0 3px rgba(0,102,51,.10); }
.s-input.err { border-color:#e74c3c; box-shadow:0 0 0 3px rgba(231,76,60,.10); }

/* Actions */
.s-form-actions { display:flex; gap:12px; padding-top:20px; border-top:1px solid var(--bdr); margin-top:6px; flex-wrap:wrap; }
.s-btn-submit { background:var(--g); color:#fff; border:none; border-radius:var(--rs); padding:11px 28px; font-family:'Sora','Segoe UI',sans-serif; font-size:14px; font-weight:700; cursor:pointer; box-shadow:0 3px 10px rgba(0,102,51,.25); transition:background .18s,transform .1s; }
.s-btn-submit:hover { background:var(--g2); transform:translateY(-1px); }
.s-btn-cancel { background:transparent; color:#e74c3c; border:1.5px solid #fca5a5; border-radius:var(--rs); padding:11px 22px; font-family:'DM Sans','Segoe UI',sans-serif; font-size:14px; font-weight:600; cursor:pointer; text-decoration:none; transition:background .15s; display:inline-block; }
.s-btn-cancel:hover { background:#fdf2f2; }

/* Sidebar */
.s-sb-card { background:var(--card); border:1.5px solid var(--bdr); border-radius:var(--r); overflow:hidden; box-shadow:0 2px 8px rgba(0,102,51,.08); margin-bottom:14px; }
.s-sb-head { padding:12px 16px; border-bottom:1px solid var(--bdr); font-family:'Sora','Segoe UI',sans-serif; font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:.09em; color:var(--muted); background:#fafcfb; }
.s-sb-body { padding:14px 16px; }
.s-tip { display:flex; gap:10px; font-size:13px; color:var(--muted); margin-bottom:11px; line-height:1.5; }
.s-tip:last-child { margin-bottom:0; }
.s-tip-icon { flex-shrink:0; font-size:15px; margin-top:1px; }
</style>

<div class="s-page">

    <div class="s-bc">
        <a href="{{ route('estudiantes.index') }}">Estudiantes</a>
        <span class="s-bc-sep">›</span>
        <span>Registrar Nuevo</span>
    </div>

    <div class="s-layout">
        <div>
            @if($errors->any())
            <div class="s-errors">
                <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
            @endif

            <div class="s-card">
                <div class="s-card-head">
                    <div class="s-card-icon">🧑‍🎓</div>
                    <div>
                        <div class="s-card-title">Registrar Nuevo Estudiante</div>
                        <div class="s-card-desc">Completa todos los campos del aprendiz</div>
                    </div>
                </div>
                <div class="s-card-body">
                    <form action="{{ route('estudiantes.store') }}" method="POST" style="margin:0">
                        @csrf
                        <div class="s-row">
                            <div class="s-field">
                                <label class="s-label">Nombre <span class="req">*</span></label>
                                <input class="s-input @error('nombre') err @enderror" type="text" name="nombre" value="{{ old('nombre') }}" placeholder="Ej: Juan">
                            </div>
                            <div class="s-field">
                                <label class="s-label">Apellido <span class="req">*</span></label>
                                <input class="s-input @error('apellido') err @enderror" type="text" name="apellido" value="{{ old('apellido') }}" placeholder="Ej: Pérez">
                            </div>
                        </div>
                        <div class="s-field">
                            <label class="s-label">Email <span class="req">*</span></label>
                            <input class="s-input @error('email') err @enderror" type="email" name="email" value="{{ old('email') }}" placeholder="juan.perez@correo.com">
                        </div>
                        <div class="s-row">
                            <div class="s-field">
                                <label class="s-label">Teléfono</label>
                                <input class="s-input" type="text" name="telefono" value="{{ old('telefono') }}" placeholder="3001234567">
                            </div>
                            <div class="s-field">
                                <label class="s-label">Número de Ficha <span class="req">*</span></label>
                                <input class="s-input @error('ficha') err @enderror" type="text" name="ficha" value="{{ old('ficha') }}" placeholder="Ej: 2883614">
                            </div>
                        </div>
                        <div class="s-field">
                            <label class="s-label">Programa <span class="req">*</span></label>
                            <input class="s-input @error('programa') err @enderror" type="text" name="programa" value="{{ old('programa') }}" placeholder="Análisis y Desarrollo de Software">
                        </div>
                        <div class="s-form-actions">
                            <button type="submit" class="s-btn-submit">Guardar Estudiante</button>
                            <a href="{{ route('estudiantes.index') }}" class="s-btn-cancel">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="s-sidebar">
            <div class="s-sb-card">
                <div class="s-sb-head">💡 Indicaciones</div>
                <div class="s-sb-body">
                    <div class="s-tip"><span class="s-tip-icon">📧</span><span>El email debe ser único; no puede estar ya registrado.</span></div>
                    <div class="s-tip"><span class="s-tip-icon">🔢</span><span>La ficha es el número de grupo asignado por SENA.</span></div>
                    <div class="s-tip"><span class="s-tip-icon">📞</span><span>El teléfono es opcional.</span></div>
                    <div class="s-tip"><span class="s-tip-icon">📚</span><span>Escribe el nombre completo del programa.</span></div>
                </div>
            </div>
            <div class="s-sb-card">
                <div class="s-sb-head">🏷️ Campos obligatorios</div>
                <div class="s-sb-body">
                    <div class="s-tip"><span class="s-tip-icon">✅</span><span>Nombre, apellido, email, ficha y programa son requeridos.</span></div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection