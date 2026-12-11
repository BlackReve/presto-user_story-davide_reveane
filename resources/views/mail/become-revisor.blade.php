<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <title>{{ __('ui.mail_request_title') }}</title>
</head>

<body style="font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px;">
    <div style="max-width: 560px; margin: auto; background: #171717; color: #ffe81f; padding: 24px; border-radius: 12px;">
        <h2 style="margin-top: 0;">{{ __('ui.mail_request_title') }}</h2>

        <p style="color: #fff;">{{ __('ui.mail_request_intro') }}</p>
        <ul style="color: #fff;">
            <li><strong>{{ __('ui.name') }}:</strong> {{ $user->name }}</li>
            <li><strong>{{ __('ui.email') }}:</strong> {{ $user->email }}</li>
            <li><strong>{{ __('ui.mail_since') }}:</strong> {{ $user->created_at->format('d/m/Y') }}</li>
            <li><strong>{{ __('ui.mail_articles') }}:</strong> {{ $user->articles()->count() }}</li>
        </ul>

        <p style="color: #fff;"><strong>{{ __('ui.mail_why') }}</strong></p>
        <p style="color: #fff; white-space: pre-line; background: #000; padding: 12px; border-radius: 8px;">{{ $motivation }}</p>

        <p style="color: #fff;">{{ __('ui.mail_accept_intro') }}</p>
        <a href="{{ $link }}"
            style="display: inline-block; background: #ffe81f; color: #171717; padding: 10px 20px; border-radius: 50px; text-decoration: none; font-weight: bold;">
            {{ __('ui.mail_make_revisor', ['name' => $user->name]) }}
        </a>
    </div>
</body>

</html>
