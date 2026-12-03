{{-- Vista de demostració per al R3M2.
     Mostra les dades llegides de la BBDD amb Eloquent.
     {{ }} imprimeix variables amb protecció XSS automàtica.
     @foreach ... @endforeach és la sintaxi de bucle de Blade (equivalent a foreach de PHP). --}}

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial Demo</title>
    <style>
        body       { font-family: sans-serif; max-width: 900px; margin: 40px auto; background: #f8fafc; color: #1e293b; }
        h1, h2     { color: #0f172a; }
        table      { width: 100%; border-collapse: collapse; margin-bottom: 40px; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
        th         { background: #0f172a; color: white; padding: 10px 14px; text-align: left; }
        td         { padding: 10px 14px; border-bottom: 1px solid #e2e8f0; }
        tr:last-child td { border-bottom: none; }
        .badge     { background: #dcfce7; color: #166534; padding: 2px 8px; border-radius: 999px; font-size: .8rem; }
        .badge.pendent { background: #fef9c3; color: #854d0e; }
    </style>
</head>
<body>

    {{-- Barra de sessió: @auth només es mostra si hi ha usuari connectat, @guest si no --}}
    <div style="display:flex; justify-content:flex-end; align-items:center; gap:12px; margin-bottom:16px; font-size:.9rem;">
        @auth
            {{-- auth()->user() és l'usuari de la sessió; ->name és el seu nom --}}
            <span>👤 {{ auth()->user()->name }}</span>
            {{-- Logout per POST amb @csrf (no es pot fer amb un simple enllaç) --}}
            <form action="/logout" method="POST" style="display:inline;">
                @csrf
                <button type="submit" style="padding:4px 10px; background:#64748b; color:white; border:none; border-radius:4px; cursor:pointer;">Tancar sessió</button>
            </form>
        @endauth
        @guest
            <a href="/login">Iniciar sessió</a>
        @endguest
    </div>

    <h1>📊 Historial Demo</h1>
    <p>Dades llegides directament de la base de dades amb Eloquent ORM.</p>

    {{-- Enllaç per anar al formulari de nova reserva (R3M3) --}}
    <a href="/reserva"
       style="display:inline-block; margin-bottom:20px; padding:10px 20px; background:#0f172a; color:white; border-radius:6px; text-decoration:none; font-size:.9rem;">
        ➕ Nova Reserva
    </a>

    {{-- Missatge flash: apareix quan venim d'un redirect()->with('success', '...') --}}
    @if (session('success'))
        <div style="background:#dcfce7; border:1px solid #86efac; color:#166534; padding:12px 16px; border-radius:6px; margin-bottom:20px;">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- Missatge flash d'error: apareix quan destroy() impedeix esborrar una reserva confirmada --}}
    @if (session('error'))
        <div style="background:#fee2e2; border:1px solid #fca5a5; color:#991b1b; padding:12px 16px; border-radius:6px; margin-bottom:20px;">
            ❌ {{ session('error') }}
        </div>
    @endif

    {{-- ── SECCIÓ 1: Serveis ─────────────────────────────────────────── --}}
    <h2>🔧 Serveis disponibles</h2>

    {{-- $serveis és la col·lecció que ens ha passat el controlador --}}
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Durada</th>
                <th>Prioritat</th>
                <th>Recomanacions</th>
            </tr>
        </thead>
        <tbody>
            {{-- @foreach recorre la col·lecció element per element --}}
            @foreach ($serveis as $servei)
                <tr>
                    <td>{{ $servei->id }}</td>
                    <td>{{ $servei->nom }}</td>
                    <td>{{ $servei->durada }}</td>
                    <td>{{ $servei->prioritat }}</td>
                    <td>{{ $servei->recomanacions }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ── SECCIÓ 2: Reserves ────────────────────────────────────────── --}}
    <h2>📋 Reserves registrades</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuari</th>
                <th>Correu</th>
                <th>Servei</th>
                <th>Estat</th>
                <th>Data</th>
                <th>Accions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($reserves as $reserva)
                <tr>
                    <td>{{ $reserva->id }}</td>

                    {{-- $reserva->user és la relació carregada amb eager loading.
                         Gràcies a with(['user']), ja tenim l'objecte User disponible
                         sense fer una consulta addicional. --}}
                    <td>{{ $reserva->user->name }}</td>
                    <td>{{ $reserva->user->email }}</td>

                    {{-- $reserva->servei és la relació amb el model Servei --}}
                    <td>{{ $reserva->servei->nom }}</td>

                    {{-- Substituïm el <span> manual pel component reutilitzable.
                         <x-estat-badge> és el component de resources/views/components/estat-badge.blade.php
                         :estat="..." passa la variable dinàmicament (amb : davant és PHP, sense : és text fix) --}}
                    <td><x-estat-badge :estat="$reserva->estat" /></td>

                    {{-- created_at és un objecte Carbon; format() el converteix a text llegible --}}
                    <td>{{ $reserva->created_at->format('d/m/Y H:i') }}</td>

                    {{-- Columna d'accions: editar i eliminar --}}
                    <td style="white-space:nowrap;">
                        {{-- @can mostra l'enllaç només si la policy (update) ho permet --}}
                        @can('update', $reserva)
                        {{-- Enllaç d'edició: porta al formulari reserva-editar.blade.php --}}
                        <a href="/reserva/{{ $reserva->id }}/editar"
                           style="padding:4px 10px; background:#3b82f6; color:white; border-radius:4px; text-decoration:none; font-size:.8rem; margin-right:4px;">
                            ✏️ Editar
                        </a>
                        @endcan

                        {{-- @can mostra el botó només si la policy (delete) ho permet --}}
                        @can('delete', $reserva)
                        {{-- Formulari d'eliminació.
                             Els navegadors no suporten DELETE en formularis HTML;
                             @method('DELETE') afegeix el camp ocult _method=DELETE
                             perquè Laravel el detecte i cride destroy(). --}}
                        <form action="/reserva/{{ $reserva->id }}" method="POST"
                              style="display:inline;"
                              onsubmit="return confirm('Segur que vols eliminar esta reserva?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    style="padding:4px 10px; background:#ef4444; color:white; border:none; border-radius:4px; cursor:pointer; font-size:.8rem;">
                                🗑 Eliminar
                            </button>
                        </form>
                        @endcan
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <footer style="text-align:center; padding:20px; font-weight:bold;">
    Desplegado por Carlos Teruel Sempere
</footer>

</body>
</html>
