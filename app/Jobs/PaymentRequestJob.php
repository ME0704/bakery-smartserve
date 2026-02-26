<?php

    namespace App\Jobs;

    use Illuminate\Bus\Queueable;
    use Illuminate\Contracts\Queue\ShouldQueue;
    use Illuminate\Foundation\Bus\Dispatchable;
    use Illuminate\Queue\InteractsWithQueue;
    use Illuminate\Queue\SerializesModels;
    use Illuminate\Support\Facades\Http;

    class PaymentRequestJob implements ShouldQueue
    {
        use Dispatchable , InteractsWithQueue , Queueable , SerializesModels;

        /**
         * Create a new job instance.
         */
        public function __construct(public array $request) {}

        /**
         * Execute the job.
         */
        public function handle() : void
        {
            Http::post( 'https://shopdemo.smartduuka.com/api/pay' , $this->request );
        }
    }
