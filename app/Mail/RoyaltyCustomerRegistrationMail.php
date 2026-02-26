<?php

    namespace App\Mail;

    use Illuminate\Bus\Queueable;
    use Illuminate\Mail\Mailable;
    use Illuminate\Mail\Mailables\Content;
    use Illuminate\Mail\Mailables\Envelope;
    use Illuminate\Queue\SerializesModels;

    class RoyaltyCustomerRegistrationMail extends Mailable
    {
        use Queueable , SerializesModels;

        public function __construct(
            public string $customer_email ,
            public string $app_email ,
            public string $name ,
            public string $logo ,
        ) {}

        public function envelope() : Envelope
        {
            $app_name = config('app.name');
            return new Envelope(
                subject: "Welcome to the $app_name Loyalty Program!"
            );
        }

        public function content() : Content
        {
            return new Content(
                markdown: 'emails.royaltyCustomerRegister' ,
            );
        }

        public function attachments() : array
        {
            return [];
        }
    }
