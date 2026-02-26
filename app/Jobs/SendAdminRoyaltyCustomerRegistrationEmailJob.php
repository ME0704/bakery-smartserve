<?php

    namespace App\Jobs;

    use App\Mail\AdminRoyaltyCustomerRegistrationMail;
    use App\Models\ThemeSetting;
    use Illuminate\Bus\Queueable;
    use Illuminate\Contracts\Queue\ShouldQueue;
    use Illuminate\Foundation\Bus\Dispatchable;
    use Illuminate\Queue\InteractsWithQueue;
    use Illuminate\Queue\SerializesModels;
    use Illuminate\Support\Facades\Mail;
    use Smartisan\Settings\Facades\Settings;
    use Throwable;

    class SendAdminRoyaltyCustomerRegistrationEmailJob implements ShouldQueue
    {
        use Dispatchable , InteractsWithQueue , Queueable , SerializesModels;

        public int $tries   = 5;
        public int $timeout = 120;
        public int $backoff = 3;

        public function __construct(
            public string $email ,
            public string $name ,
            public string $link ,
            public string $qr_code ,
        ) {
            //
        }

        public function handle() : void
        {
            $settings             = Settings::group('company')->all();
            $logo                 = ThemeSetting::where([ 'key' => 'theme_logo' ])->first()->logo;
            $company_name         = $settings['company_name'];
            $company_email        = $settings['company_email'];
            $company_phone        = $settings['company_phone'];
            $company_website      = $settings['company_website'];
            $company_city         = $settings['company_city'];
            $company_state        = $settings['company_state'];
            $company_country_code = $settings['company_country_code'];
            $company_zip_code     = $settings['company_zip_code'];
            $company_address      = $settings['company_address'];

            Mail::to($this->email)->send(new AdminRoyaltyCustomerRegistrationMail(customer_email: $this->email , app_email: $company_email , name:
                $this->name , link: $this->link , qr_code: $this->qr_code,logo: $logo));
        }

        public function failed(?Throwable $exception) : void
        {
            info('Failed to send email to ' . $this->email . ' with error: ' . $exception->getMessage());
        }
    }
