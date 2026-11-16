{{-- Vista del formulari de reserva (R3M3).
     Mostra un formulari HTML que envia les dades per POST a /reserva.
     @error i $errors són les variables de Laravel que gestionen els errors de validació. --}}

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Reserva - R3M3</title>
    <style>
        body        { font-family: sans-serif; max-width: 560px; margin: 50px auto; background: #f8fafc; color: #1e293b; }
        .targeta    { background: white; border-radius: 10px; padding: 36px; box-shadow: 0 2px 10px rgba(0,0,0,.08); }
        h1          { margin-top: 0; color: #0f172a; }
        label       { display: block; margin-top: 18px; font-weight: 600; font-size: .9rem; }
        input, select { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; margin-top: 4px; font-size: 1rem; box-sizing: border-box; }
        input:focus, select:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,.2); }
        .error      { color: #dc2626; font-size: .85rem; margin-top: 4px; }
        .btn        { margin-top: 24px; width: 100%; padding: 12px; background: #0f172a; color: white; border: none; border-radius: 6px; font-size: 1rem; cursor: pointer; }
        .btn:hover  { background: #1e293b; }
        .flash      { background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; }
    </style>
</head>
<body>
<div class="targeta">

    <h1>🚴 Nova Reserva</h1>

    {{-- Missatge flash d'èxit: session('success') existeix només si ve d'un redirect()->with('success') --}}
    @if (session('success'))
        <div class="flash">✅ {{ session('success') }}</div>
    @endif

    {{-- action="/reserva" → envia el formulari a POST /reserva (ReservaController@store)
         @csrf afegeix un camp ocult amb un token de seguretat.
         Laravel comprova aquest token en el POST per evitar atacs CSRF
         (un altre web no pot enviar formularis en nom de l'usuari sense el token). --}}
    <form action="/reserva" method="POST">
        @csrf

        {{-- Camp: nom del ciclista --}}
        <label for="nom_ciclista">👤 Nom del ciclista</label>
        {{-- old('nom_ciclista') recupera el valor que l'usuari havia escrit si la validació falla,
             per evitar que haja de tornar-ho a escriure tot. --}}
        <input type="text"
               id="nom_ciclista"
               name="nom_ciclista"
               value="{{ old('nom_ciclista') }}"
               placeholder="Ex: Anna Martí">

        {{-- @error mostra el bloc si el camp 'nom_ciclista' ha fallat la validació --}}
        @error('nom_ciclista')
            <p class="error">⚠ {{ $message }}</p>
        @enderror

        {{-- Camp: selecció de servei --}}
        <label for="servei_id">🔧 Servei</label>
        <select id="servei_id" name="servei_id">
            <option value="">-- Selecciona un servei --</option>

            {{-- @foreach recorre la col·lecció $serveis que ens ha passat el controlador --}}
            @foreach ($serveis as $servei)
                {{-- selected si l'id coincideix amb l'old value (en cas d'error de validació) --}}
                <option value="{{ $servei->id }}"
                    {{ old('servei_id') == $servei->id ? 'selected' : '' }}>
                    {{ $servei->nom }} ({{ $servei->durada }})
                </option>
            @endforeach
        </select>

        @error('servei_id')
            <p class="error">⚠ {{ $message }}</p>
        @enderror

        <button type="submit" class="btn">Confirmar reserva</button>
    </form>

    <p style="margin-top:20px; font-size:.85rem; color:#64748b;">
        <a href="/historial-demo">← Veure historial</a>
    </p>
</div>
</body>
</html>
