<?php

    namespace App\Http\Resources;


    use App\Enums\Activity;
    use App\Enums\Ask;
    use App\Libraries\AppLibrary;
    use Carbon\Carbon;
    use Illuminate\Http\Resources\Json\JsonResource;

    class SimpleProductVariationResource extends JsonResource
    {
        /**
         * Transform the resource into an array.
         *
         * @param \Illuminate\Http\Request $request
         * @return array
         */
        public function toArray($request) : array
        {
            return [
                'id'                            => $this->id ,
                'item_attributes_id'            => $this->item_attribute_id ,
                'product_attribute_option_id'   => $this->product_attribute_option_id ,
                'product_attribute_name'        => $this->productAttribute?->name ,
                'product_attribute_option'      => $this->productAttributeOption ,
                'product_attribute_option_name' => $this->productAttributeOption?->name ,
                'price'                         => AppLibrary::convertAmountFormat($this->price) ,
                'currency_price'                => AppLibrary::convertAmountFormat($this->price) ,
                'old_price'                     => AppLibrary::convertAmountFormat($this->price) ,
                'old_currency_price'            => AppLibrary::currencyAmountFormat($this->price) ,
                'discount'                      => Carbon::now()->between($this->product?->offer_start_date , $this->product?->offer_end_date) ? AppLibrary::convertAmountFormat(( $this->price / 100 ) * $this->product?->discount) : 0 ,
                'discount_percentage'           => AppLibrary::convertAmountFormat($this->product?->discount) ,
                'sku'                           => $this->sku ,
                'itemStock'                     => $this->product?->show_stock_out == Activity::DISABLE ? $this->product?->can_purchasable == Ask::NO ? (int) env('NON_PURCHASE_QUANTITY') : (int) $this->stock_items_sum_quantity : 0 ,
            ];
        }
    }
