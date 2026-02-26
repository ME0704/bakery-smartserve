<?php

    namespace App\Http\Resources;

    use App\Models\Unit;
    use Illuminate\Http\Request;
    use Illuminate\Http\Resources\Json\JsonResource;

    class IngredientStockResource extends JsonResource
    {
        public function toArray(Request $request) : array
        {
            return [
                'item_id'        => $this[ 'item_id' ] ,
                'status'         => $this[ 'status' ] ,
                'product_name'   => $this[ 'product_name' ] ,
                'unit'           => new UnitResource( Unit::find( $this[ 'unit' ] ) ) ,
//                'price_currency' => AppLibrary::currencyAmountFormat($this['price']) ,
                'quantity'       => number_format( $this[ 'quantity' ] < 0 ? 0 : $this[ 'quantity' ] , 0 ) ,
                'quantity_alert' => number_format( (int) $this[ 'quantity_alert' ] , 0 ) ,
//                'item'         => $this['item'] ,
            ];
        }
    }
