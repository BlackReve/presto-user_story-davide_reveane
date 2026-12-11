<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <title>{{ __('ui.mail_welcome_subject') }}</title>
</head>

<body style="font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px;">
    <div style="max-width: 560px; margin: auto; background: #171717; color: #ffe81f; padding: 24px; border-radius: 12px;">
        <h2 style="margin-top: 0;">{{ __('ui.mail_welcome_title', ['name' => $user->name]) }}</h2>

        <p style="color: #fff;">{{ __('ui.mail_welcome_text1') }}</p>
        <p style="color: #fff;">{{ __('ui.mail_welcome_text2') }}</p>

        <a href="{{ route('revisor.index') }}"
            style="display: inline-block; background: #ffe81f; color: #171717; padding: 10px 20px; border-radius: 50px; text-decoration: none; font-weight: bold;">
            {{ __('ui.wwu_go_zone') }}
        </a>
    </div>
</body>

</html>
