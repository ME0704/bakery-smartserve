<?php

    namespace App\Http\Middleware;

    use App\Models\Subscription;
    use Closure;
    use Illuminate\Http\JsonResponse;
    use Illuminate\Http\Request;
    use Smartisan\Settings\Facades\Settings;
    use Symfony\Component\HttpFoundation\Response;

    class AfterMiddleware
    {
        public function handle(Request $request , Closure $next) : Response
        {
            $response = $next($request);
            if ( $response instanceof JsonResponse ) {
                $originalData                = $response->getData(true);
                $subscription                = Subscription::where('project_id' , config('app.project_id'))
                                                           ->latest()->first();
                $originalData['app_modules'] = [
                    'currency'     => Settings::group('site')->get('site_default_currency_symbol') ,
                    'business_id'  => config('app.business_id') ,
                    'project_id'   => config('app.project_id') ,
                    'subscription' => [ 'status' => $subscription?->status , 'name' => $subscription?->plan?->name ] ,
                ];
                $response->setData($originalData);
            }
            return $response;
        }
    }
