<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <title>Richiesta revisore</title>
</head>

<body style="font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px;">
    <div style="max-width: 560px; margin: auto; background: #171717; color: #ffe81f; padding: 24px; border-radius: 12px;">
        <h2 style="margin-top: 0;">Nuova richiesta per diventare revisore</h2>

        <p style="color: #fff;">Questi sono i dati dell'utente che vuole entrare nel team:</p>
        <ul style="color: #fff;">
            <li><strong>Nome:</strong> {{ $user->name }}</li>
            <li><strong>Email:</strong> {{ $user->email }}</li>
            <li><strong>Iscritto dal:</strong> {{ $user->created_at->format('d/m/Y') }}</li>
            <li><strong>Annunci pubblicati:</strong> {{ $user->articles()->count() }}</li>
        </ul>

        <p style="color: #fff;"><strong>Perché vuole collaborare:</strong></p>
        <p style="color: #fff; white-space: pre-line; background: #000; padding: 12px; border-radius: 8px;">{{ $motivation }}</p>

        <p style="color: #fff;">Se vuoi accettarlo, clicca qui (il link vale 7 giorni):</p>
        <a href="{{ $link }}"
            style="display: inline-block; background: #ffe81f; color: #171717; padding: 10px 20px; border-radius: 50px; text-decoration: none; font-weight: bold;">
            Rendi {{ $user->name }} revisore
        </a>
    </div>
</body>

</html>
