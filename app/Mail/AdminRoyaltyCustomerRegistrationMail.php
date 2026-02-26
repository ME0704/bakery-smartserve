<?php

    namespace App\Mail;

    use Illuminate\Bus\Queueable;
    use Illuminate\Mail\Mailable;
    use Illuminate\Mail\Mailables\Content;
    use Illuminate\Mail\Mailables\Envelope;
    use Illuminate\Queue\SerializesModels;

    class AdminRoyaltyCustomerRegistrationMail extends Mailable
    {
        use Queueable , SerializesModels;

        public function __construct(
            public string $customer_email ,
            public string $app_email ,
            public string $name ,
            public string $link ,
            public string $qr_code ,
            public string $logo ,
        ) {}

        public function envelope() : Envelope
        {
            $app_name = config('app.name');
            return new Envelope(
                subject: "Your $app_name Loyalty Program Account is Approved!"
            );
        }

        public function content() : Content
        {
            return new Content(
                markdown: 'emails.royaltyAdminCustomerRegister' ,
            );
        }

        public function attachments() : array
        {
            return [];
        }
    }
