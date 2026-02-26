<?php

    namespace App\Http\Resources;

    use App\Libraries\AppLibrary;
    use Illuminate\Http\Resources\Json\JsonResource;

    class PurchaseResource extends JsonResource
    {
        /**
         * Transform the resource into an array.
         *
         * @return array<string, mixed>
         */
        public function toArray($request) : array
        {
            return [
                'id'                   => $this->id ,
                'supplier_id'          => $this->supplier_id ,
                'date'                 => $this->date ,
                'converted_date'       => AppLibrary::datetime($this->date) ,
                'reference_no'         => $this->reference_no ,
                'status'               => $this->status ,
                'payment_status'       => $this->payment_status ,
                'total'                => $this->total ,
                'charge'               => $this->charge ? AppLibrary::currencyAmountFormat($this->charge->amount) : '' ,
                'shipping_charges'     => $this->shipping_charges ? AppLibrary::currencyAmountFormat($this->shipping_charges) : '' ,
                'total_currency'       => AppLibrary::currencyAmountFormat($this->total_tax) ,
                'balance'              => AppLibrary::flatAmountFormat($this->balance) ,
                'balance_currency'     => AppLibrary::currencyAmountFormat(AppLibrary::flatAmountFormat($this->balance)) ,
                'total_currency_price' => AppLibrary::currencyAmountFormat($this->total) ,
                'total_flat_price'     => AppLibrary::flatAmountFormat($this->total) ,
                'note'                 => $this->note ,
                'supplier'             => $this->supplier
            ];
        }
    }
