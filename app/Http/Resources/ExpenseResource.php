<?php

    namespace App\Http\Resources;

    use App\Libraries\AppLibrary;
    use Illuminate\Http\Request;
    use Illuminate\Http\Resources\Json\JsonResource;

    class ExpenseResource extends JsonResource
    {
        public function toArray(Request $request) : array
        {
            $balance = $this->amount - $this->paid;
            return [
                'id'            => $this->id ,
                'name'          => $this->name ,
                'amount'        => AppLibrary::currencyAmountFormat($this->amount) ,
                'date'          => $this->date ? AppLibrary::datetime2($this->date) : '' ,
                'category'      => $this->category ,
                'paymentMethod' => $this->paymentMethod ,
                'referenceNo'   => $this->referenceNo ,
                'recurs'        => $this->recurs ,
                'balance'       => AppLibrary::currencyAmountFormat($balance) ,
                'status'        => ( $balance == 0 ) ? 'Paid' : 'Unpaid' ,
                'repeatsOn'     => $this->repeatsOn ? AppLibrary::datetime2($this->repeatsOn) : '' ,
                'paymentAmount' => AppLibrary::currencyAmountFormat($this->paymentAmount) ,
                'paidOn'        => $this->paidOn ? AppLibrary::datetime2($this->paidOn) : '' ,
                'charge'        => $this->charge ? AppLibrary::currencyAmountFormat($this->charge->amount) : '' ,
                'paid'          => $this->paid ? AppLibrary::currencyAmountFormat($this->paid) : '' ,
            ];
        }
    }
