{{-- Vista del formulari de login (R3M5).
     Envia email i contrasenya per POST a /login (AuthController@login). --}}

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sessió</title>
    <style>
        body     { font-family: sans-serif; max-width: 420px; margin: 60px auto; background: #f8fafc; color: #1e293b; }
        .targeta { background: white; border-radius: 10px; padding: 36px; box-shadow: 0 2px 10px rgba(0,0,0,.08); }
        h1       { margin-top: 0; color: #0f172a; }
        label    { display: block; margin-top: 18px; font-weight: 600; font-size: .9rem; }
        input    { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; margin-top: 4px; font-size: 1rem; box-sizing: border-box; }
        .error   { color: #dc2626; font-size: .85rem; margin-top: 4px; }
        .btn     { margin-top: 24px; width: 100%; padding: 12px; background: #0f172a; color: white; border: none; border-radius: 6px; font-size: 1rem; cursor: pointer; }
        .info    { margin-top: 24px; background: #eff6ff; border: 1px solid #bfdbfe; color: #1e3a8a; padding: 12px 16px; border-radius: 6px; font-size: .85rem; }
    </style>
</head>
<body>
<div class="targeta">

    <h1>🔐 Iniciar sessió</h1>

    {{-- @csrf afegeix el token de seguretat; sense ell Laravel rebutja el POST (error 419) --}}
    <form action="/login" method="POST">
        @csrf

        <label for="email">📧 Correu</label>
        {{-- old('email') recupera l'email escrit si el login falla (la contrasenya mai) --}}
        <input type="email" id="email" name="email" value="{{ old('email') }}">
        {{-- @error mostra el missatge d'error d'este camp (p.ex. "Credencials incorrectes.") --}}
        @error('email')
            <p class="error">⚠ {{ $message }}</p>
        @enderror

        <label for="password">🔑 Contrasenya</label>
        <input type="password" id="password" name="password">
        @error('password')
            <p class="error">⚠ {{ $message }}</p>
        @enderror

        <button type="submit" class="btn">Entrar</button>
    </form>

    {{-- Recuadre informatiu amb els usuaris de prova (creats pel seeder) --}}
    <div class="info">
        <strong>Usuaris demo</strong><br>
        anna@exemple.com<br>
        pere@exemple.com<br>
        Contrasenya: <code>password123</code>
    </div>
</div>
</body>
</html>
