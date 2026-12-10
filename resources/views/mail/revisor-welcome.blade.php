<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <title>Benvenuto nel team</title>
</head>

<body style="font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px;">
    <div style="max-width: 560px; margin: auto; background: #171717; color: #ffe81f; padding: 24px; border-radius: 12px;">
        <h2 style="margin-top: 0;">Benvenuto nel team, {{ $user->name }}!</h2>

        <p style="color: #fff;">La tua richiesta è stata accettata: da ora sei un revisore di Presto.it.</p>
        <p style="color: #fff;">Accedi al sito e apri la <strong>Zona revisore</strong> dal menu: troverai gli annunci da controllare,
            uno alla volta. Puoi lavorare quando vuoi.</p>

        <a href="{{ route('revisor.index') }}"
            style="display: inline-block; background: #ffe81f; color: #171717; padding: 10px 20px; border-radius: 50px; text-decoration: none; font-weight: bold;">
            Vai alla zona revisore
        </a>
    </div>
</body>

</html>
