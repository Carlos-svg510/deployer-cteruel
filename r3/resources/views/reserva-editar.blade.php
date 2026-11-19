{{-- Vista del formulari d'edició d'una reserva existent (R3M4).
     Usem @method('PATCH') perquè els navegadors només suporten GET i POST.
     Laravel detecta el camp ocult _method=PATCH i redirigeix la petició correctament. --}}

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Reserva #{{ $reserva->id }}</title>
    <style>
        body     { font-family: sans-serif; max-width: 560px; margin: 50px auto; background: #f8fafc; color: #1e293b; }
        .targeta { background: white; border-radius: 10px; padding: 36px; box-shadow: 0 2px 10px rgba(0,0,0,.08); }
        h1       { margin-top: 0; color: #0f172a; }
        label    { display: block; margin-top: 18px; font-weight: 600; font-size: .9rem; }
        select   { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; margin-top: 4px; font-size: 1rem; box-sizing: border-box; }
        .error   { color: #dc2626; font-size: .85rem; margin-top: 4px; }
        .btn     { margin-top: 24px; width: 100%; padding: 12px; background: #0f172a; color: white; border: none; border-radius: 6px; font-size: 1rem; cursor: pointer; }
    </style>
</head>
<body>
<div class="targeta">

    <h1>✏️ Editar Reserva #{{ $reserva->id }}</h1>

    {{-- Mostrem l'estat actual usant el component <x-estat-badge>.
         :estat="$reserva->estat" passa la variable com a prop dinàmica (amb : davant).
         El component decideix el color automàticament segons el valor de $estat. --}}
    <p>Estat actual: <x-estat-badge :estat="$reserva->estat" /></p>

    {{-- action apunta a /reserva/{id} (sense /editar).
         @method('PATCH') afegeix el camp ocult _method=PATCH perquè Laravel
         enrute la petició al mètode update() del controlador. --}}
    <form action="/reserva/{{ $reserva->id }}" method="POST">
        @csrf
        @method('PATCH')

        {{-- Selecció de servei --}}
        <label for="servei_id">🔧 Servei</label>
        <select id="servei_id" name="servei_id">
            @foreach ($serveis as $servei)
                {{-- old('servei_id', $reserva->servei_id):
                     - Primer intenta recuperar el valor vell (si hi ha error de validació)
                     - Si no n'hi ha, usa el valor actual de la reserva --}}
                <option value="{{ $servei->id }}"
                    {{ old('servei_id', $reserva->servei_id) == $servei->id ? 'selected' : '' }}>
                    {{ $servei->nom }} ({{ $servei->durada }})
                </option>
            @endforeach
        </select>
        @error('servei_id')
            <p class="error">⚠ {{ $message }}</p>
        @enderror

        {{-- Selecció d'estat --}}
        <label for="estat">📌 Estat</label>
        <select id="estat" name="estat">
            {{-- Generem les opcions manualment; selected si coincideix amb el valor actual --}}
            @foreach (['Pendent', 'Confirmada', 'Cancel·lada'] as $opcio)
                <option value="{{ $opcio }}"
                    {{ old('estat', $reserva->estat) === $opcio ? 'selected' : '' }}>
                    {{ $opcio }}
                </option>
            @endforeach
        </select>
        @error('estat')
            <p class="error">⚠ {{ $message }}</p>
        @enderror

        <button type="submit" class="btn">💾 Guardar canvis</button>
    </form>

    <p style="margin-top:20px; font-size:.85rem; color:#64748b;">
        <a href="/historial-demo">← Tornar a l'historial</a>
    </p>
</div>
</body>
</html>
