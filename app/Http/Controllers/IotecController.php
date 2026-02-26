<?php

    namespace App\Http\Controllers;

    use App\Jobs\PaymentRequestJob;
    use Illuminate\Http\Request;

    class IotecController extends Controller
    {
        public function pay(Request $request)
        {
            PaymentRequestJob::dispatchAfterResponse($request->toArray());
            return response()->json();
        }
    }
