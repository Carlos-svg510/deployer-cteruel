{{-- Cos del correu "reserva actualitzada" (R3M6).
     $reserva ens arriba del Mailable (propietat pública). --}}
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Reserva actualitzada</title>
</head>
<body style="font-family: sans-serif; color:#1e293b; background:#f8fafc; padding:24px;">
    <div style="max-width:520px; margin:0 auto; background:white; border-radius:8px; padding:28px;">

        <h2 style="margin-top:0; color:#0f172a;">Reserva actualitzada</h2>

        {{-- Nom de l'usuari: relació belongsTo user del model Reserva --}}
        <p>Hola, <strong>{{ $reserva->user->name }}</strong>!</p>

        <p>La teua reserva s'ha actualitzat amb estes dades:</p>

        <ul>
            {{-- Nom del servei: relació belongsTo servei --}}
            <li><strong>Servei:</strong> {{ $reserva->servei->nom }}</li>
            {{-- Nou estat de la reserva --}}
            <li><strong>Estat:</strong> {{ $reserva->estat }}</li>
        </ul>

        <p style="color:#64748b; font-size:.85rem;">Centre de Biomecànica Ciclista</p>
    </div>
</body>
</html>
