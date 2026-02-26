@component('mail::message')
    #  Congratulations!

    Dear {{ $name }},

    Thank you for joining the {{ config('app.name') }} Loyalty Program!
    Once verified, you can start earning points on purchases, redeeming rewards, and enjoying exclusive member benefits.
    We’ll notify you as soon as your account is activated.

    For any questions, reach us at {{$app_email}}.
    Thank you for choosing {{ config('app.name') }}!

    Warm regards,
    {{ config('app.name') }} Loyalty Team
@endcomponent

