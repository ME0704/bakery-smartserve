<?php

    namespace App\Services;

    use App\Enums\PaymentStatus;
    use App\Enums\Role as EnumRole;
    use App\Libraries\AppLibrary;
    use App\Models\Expense;
    use App\Models\Item;
    use App\Models\Order;
    use App\Models\PurchasePayment;
    use App\Models\User;
    use Carbon\Carbon;
    use Exception;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Log;

    class DashboardService
    {

        public function salesSummary(Request $request)
        {
            $order = new Order;
            if ( $request->first_date && $request->last_date ) {
                $first_date = Date('Y-m-d' , strtotime($request->first_date));
                $last_date  = Date('Y-m-d' , strtotime($request->last_date));
            } else {
                $first_date = Date('Y-m-01' , strtotime(Carbon::today()->toDateString()));
                $last_date  = Date('Y-m-t' , strtotime(Carbon::today()->toDateString()));
            }

            $date      = date_diff(date_create($first_date) , date_create($last_date) , false);
            $date_diff = (int) $date->format("%a");

            $total_sales = AppLibrary::flatAmountFormat($order->whereDate('order_datetime' , '>=' , $first_date)->whereDate('order_datetime' , '<=' , $last_date)->where('payment_status' , PaymentStatus::PAID)->sum('total'));

            $dateRangeArray = [];
            for ( $currentDate = strtotime($first_date) ; $currentDate <= strtotime($last_date) ; $currentDate += ( 86400 ) ) {

                $date             = date('Y-m-d' , $currentDate);
                $dateRangeArray[] = $date;
            }

            $dateRangeValueArray = [];
            for ( $i = 0 ; $i <= count($dateRangeArray) - 1 ; $i++ ) {
                $per_day               = AppLibrary::flatAmountFormat($order->whereDate('order_datetime' , $dateRangeArray[$i])->where('payment_status' , PaymentStatus::PAID)->sum('total'));
                $dateRangeValueArray[] = floatval($per_day);
            }


            $salesSummaryArray                = [];
            $salesSummaryArray['total_sales'] = AppLibrary::currencyAmountFormat($total_sales);
            if ( $date_diff > 0 ) {
                $salesSummaryArray['avg_per_day'] = AppLibrary::currencyAmountFormat($total_sales / $date_diff);
            } else {
                $salesSummaryArray['avg_per_day'] = AppLibrary::currencyAmountFormat($total_sales);
            }
            $salesSummaryArray['per_day_sales'] = $dateRangeValueArray;

            return $salesSummaryArray;
        }

        public function customerStates(Request $request)
        {
            $order = new Order;
            if ( $request->first_date && $request->last_date ) {
                $first_date = Date('Y-m-d' , strtotime($request->first_date));
                $last_date  = Date('Y-m-d' , strtotime($request->last_date));
            } else {
                $first_date = Date('Y-m-01' , strtotime(Carbon::today()->toDateString()));
                $last_date  = Date('Y-m-t' , strtotime(Carbon::today()->toDateString()));
            }

            $timeArray = [ "06:00" , "07:00" , "08:00" , "09:00" , "10:00" , "11:00" , "12:00" , "13:00" , "14:00" , "15:00" , "16:00" , "17:00" , "18:00" , "19:00" , "20:00" , "21:00" , "22:00" , "23:00" ];

            $customerSateArray  = [];
            $totalCustomerArray = [];
            for ( $i = 0 ; $i <= count($timeArray) - 1 ; $i++ ) {
                $first_time = date('H:i' , strtotime($timeArray[$i]));
                $last_time  = date('H:i' , strtotime($timeArray[$i] . ' +59 minutes'));

                $total_customer       = $order->whereDate('order_datetime' , '>=' , $first_date)->whereDate('order_datetime' , '<=' , $last_date)->whereTime('order_datetime' , '>=' , Carbon::parse($first_time))->whereTime('order_datetime' , '<=' , Carbon::parse($last_time))->get()->count();
                $totalCustomerArray[] = $total_customer;
            }

            $customerSateArray['total_customers'] = $totalCustomerArray;
            $customerSateArray['times']           = $timeArray;

            return $customerSateArray;
        }

        public function totalSales(Request $request)
        {
            try {
                return Order::where('payment_status' , PaymentStatus::PAID)
                            ->when($request->first_date && $request->last_date , function ($query) use ($request) {
                                $start_date = Carbon::parse($request->first_date);
                                $last_date  = Carbon::parse($request->last_date);
                                $query->whereBetween('order_datetime' , [ $start_date->copy()->startOfDay() , $last_date->copy()->endOfDay() ]);
                            })->sum('total');
            } catch ( Exception $exception ) {
                Log::info($exception->getMessage());
                throw new Exception($exception->getMessage() , 422);
            }
        }

        public function totalOrders(Request $request)
        {
            try {
                return Order::when($request->first_date && $request->last_date , function ($query) use ($request) {
                    $start_date = Carbon::parse($request->first_date);
                    $last_date  = Carbon::parse($request->last_date);
                    $query->whereBetween('order_datetime' , [ $start_date->copy()->startOfDay() , $last_date->copy()->endOfDay() ]);
                })->count();
            } catch ( Exception $exception ) {
                Log::info($exception->getMessage());
                throw new Exception($exception->getMessage() , 422);
            }
        }

        public function totalExpenses(Request $request)
        {
            try {
                return Expense::when($request->first_date && $request->last_date , function ($query) use ($request) {
                    $start_date = Carbon::parse($request->first_date);
                    $last_date  = Carbon::parse($request->last_date);
                    $query->whereBetween('date' , [ $start_date->copy()->startOfDay() , $last_date->copy()->endOfDay() ]);
                })->sum('paid');
            } catch ( Exception $exception ) {
                Log::info($exception->getMessage());
                throw new Exception($exception->getMessage() , 422);
            }
        }

        public function totalPendingExpenses(Request $request)
        {
            try {
                return Expense::when($request->first_date && $request->last_date , function ($query) use ($request) {
                    $start_date = Carbon::parse($request->first_date);
                    $last_date  = Carbon::parse($request->last_date);
                    $query->whereBetween('date' , [ $start_date->copy()->startOfDay() , $last_date->copy()->endOfDay() ]);
                })->sum(DB::raw('amount - paid'));

            } catch ( Exception $exception ) {
                Log::info($exception->getMessage());
                throw new Exception($exception->getMessage() , 422);
            }
        }

        public function totalPurchases(Request $request)
        {
            try {
                return PurchasePayment::when($request->first_date && $request->last_date , function ($query) use ($request) {
                    $start_date = Carbon::parse($request->first_date);
                    $last_date  = Carbon::parse($request->last_date);
                    $query->whereBetween('date' , [ $start_date->copy()->startOfDay() , $last_date->copy()->endOfDay() ]);
                })->sum('amount');
            } catch ( Exception $exception ) {
                Log::info($exception->getMessage());
                throw new Exception($exception->getMessage() , 422);
            }
        }

        public function totalProfits(Request $request)
        {
            try {
                $expenses = Expense::when($request->first_date && $request->last_date , function ($query) use ($request) {
                    $start_date = Carbon::parse($request->first_date);
                    $last_date  = Carbon::parse($request->last_date);
                    $query->whereBetween('date' , [ $start_date->copy()->startOfDay() , $last_date->copy()->endOfDay() ]);
                })->sum('amount');

                $purchases = PurchasePayment::when($request->first_date && $request->last_date , function ($query) use ($request) {
                    $start_date = Carbon::parse($request->first_date);
                    $last_date  = Carbon::parse($request->last_date);
                    $query->whereBetween('date' , [ $start_date->copy()->startOfDay() , $last_date->copy()->endOfDay() ]);
                })->sum('amount');
                return $expenses + $purchases;

            } catch ( Exception $exception ) {
                Log::info($exception->getMessage());
                throw new Exception($exception->getMessage() , 422);
            }
        }

        public function totalCustomers(Request $request)
        {
            try {
                return User::role(EnumRole::CUSTOMER)->when($request->first_date && $request->last_date , function ($query) use ($request) {
                    $start_date = Carbon::parse($request->first_date);
                    $last_date  = Carbon::parse($request->last_date);
                    $query->whereBetween('created_at' , [ $start_date->copy()->startOfDay() , $last_date->copy()->endOfDay() ]);
                })->count();
            } catch ( Exception $exception ) {
                Log::info($exception->getMessage());
                throw new Exception($exception->getMessage() , 422);
            }
        }

        public function totalMenuItems(Request $request)
        {
            try {
                return Item::when($request->first_date && $request->last_date , function ($query) use ($request) {
                    $start_date = Carbon::parse($request->first_date);
                    $last_date  = Carbon::parse($request->last_date);
                    $query->whereBetween('created_at' , [ $start_date->copy()->startOfDay() , $last_date->copy()->endOfDay() ]);
                })->count();
            } catch ( Exception $exception ) {
                Log::info($exception->getMessage());
                throw new Exception($exception->getMessage() , 422);
            }
        }
    }
