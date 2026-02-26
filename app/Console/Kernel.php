<?php

    namespace App\Console;
    use App\Models\RoyaltyCustomer;
    use App\Models\RoyaltyPackage;
    use App\Models\Token;
    use DateTimeZone;
    use Illuminate\Console\Scheduling\Schedule;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
    use Illuminate\Support\Str;

    class Kernel extends ConsoleKernel
    {
        protected function schedule(Schedule $schedule) : void
        {
            $schedule->call(function () {
                try {
                    RoyaltyCustomer::chunkById(100 , function (Collection $customers) {
                        $customers->each(function (RoyaltyCustomer $customer) {
                            $year     = now()->year;
                            $package  = $customer->royaltyPackage ? $customer->royaltyPackage->name : "";
                            $silver   = RoyaltyPackage::where('name' , 'like' , '%Silver%')->first();
                            $gold     = RoyaltyPackage::where('name' , 'like' , '%Gold%')->first();
                            $platinum = RoyaltyPackage::where('name' , 'like' , '%Platinum%')->first();
                            $orders   = $customer->orders()->whereYear('order_datetime' , $year)->count();

                            if ( ( $customer->points >= $silver?->minimum_points || $orders >= 5 ) && Str::contains($package , 'Bronze' , true) ) {
                                $customer->update([ 'package_id' => $silver->id ]);
                            }
                            if ( ( $customer->points >= $gold?->minimum_points || $orders >= 10 ) && Str::contains($package , 'Silver' , true) ) {
                                $customer->update([ 'package_id' => $gold->id ]);
                            }
                            if ( ( $customer->points >= $platinum?->minimum_points || $orders >= 20 ) && Str::contains($package , 'Gold' , true) ) {
                                $customer->update([ 'package_id' => $platinum->id ]);
                            }
                        });
                    } , column: 'id');
                } catch ( \Exception $e ) {
                    info($e->getMessage());
                }
            })->everyMinute();

            $schedule->call(function () {
                Token::truncate();
                $logFile = storage_path('logs/laravel.log');
                if ( file_exists($logFile) ) {
                    unlink($logFile);
                }
            })->dailyAt('00:00');
        }

        protected function commands() : void
        {
            $this->load(__DIR__ . '/Commands');
            require base_path('routes/console.php');
        }

        protected function scheduleTimezone() : DateTimeZone | string | null
        {
            return 'Africa/Kampala';
        }
    }
