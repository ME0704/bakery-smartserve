@component('mail::message')
    #  Congratulations!

    Your registration for the {{ config('app.name') }} Loyalty Program has been approved, and your account is now active.

    Here’s how to get started:
    Access Your Dashboard:
    View your points, rewards, and exclusive offers using your unique dashboard link below:

    Use Your QR Code:
    Present this QR code at checkout to easily earn and redeem points:

    <img src="{{ $message->embed( $qr_code) }}" alt="QR Code" width="100" height="100">

    Enjoy Your Perks:
    Earn points on every purchase.
    Redeem exciting rewards.
    Access exclusive offers and benefits.
    If you have any questions, feel free to reach us at {{$app_email}}
    We’re thrilled to have you onboard and look forward to rewarding your loyalty!

    Warm regards,
    {{ config('app.name') }} Loyalty Team
@endcomponent

