{{-- Les vistes Blade (.blade.php) són plantilles HTML amb sintaxi especial de Laravel.
     {{ $variable }} imprimeix el valor de la variable amb protecció XSS automàtica
     (escapa caràcters perillosos com < > & per evitar atacs d'injecció HTML).
     Els comentaris Blade {{-- ... --}} no arriben mai al navegador. --}}

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- <title> mostra el nom de la pàgina a la pestanya del navegador --}}
    <title>Recorregut d'una petició - R3M1</title>

    <style>
        /* Estils mínims per fer la pàgina llegible sense frameworks externs */
        body        { font-family: sans-serif; max-width: 600px; margin: 60px auto; background: #f8fafc; color: #1e293b; }
        .targeta    { background: white; border-radius: 8px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        h1          { color: #0f172a; margin-top: 0; }
        .etiqueta   { font-size: .8rem; color: #64748b; text-transform: uppercase; letter-spacing: .05em; }
        .valor      { font-size: 1.25rem; font-weight: 600; margin-bottom: 20px; }
        .recorregut { margin-top: 28px; border-top: 1px solid #e2e8f0; padding-top: 20px; font-size: .88rem; color: #475569; }
        code        { background: #f1f5f9; padding: 2px 6px; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="targeta">
        <h1>🚦 Recorregut d'una petició HTTP</h1>

        {{-- {{ $salutacio }} imprimeix la variable $salutacio que va enviar el controlador --}}
        <div class="etiqueta">Salutació</div>
        <div class="valor">{{ $salutacio }}</div>

        {{-- {{ $hora_actual }} mostra l'hora generada al servidor pel servei --}}
        <div class="etiqueta">Hora del servidor</div>
        <div class="valor">{{ $hora_actual }}</div>

        {{-- Secció educativa: explica el recorregut complet de la petició --}}
        <div class="recorregut">
            <strong>📌 Recorregut complet d'aquesta petició:</strong>
            <ol>
                <li><code>routes/web.php</code> → rep la petició <code>GET /recorregut</code> i la dirigeix al controlador.</li>
                <li><code>RecorregutController@index</code> → llegeix el paràmetre <code>?nom=</code> de la URL.</li>
                <li><code>RecorregutService::prepararDades()</code> → calcula la salutació i l'hora.</li>
                <li><code>recorregut.blade.php</code> (esta pàgina) → mostra les dades a l'usuari.</li>
            </ol>
        </div>
    </div>
</body>
</html>
