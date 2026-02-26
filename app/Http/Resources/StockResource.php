<?php

    namespace App\Http\Resources;


    use Illuminate\Http\Resources\Json\JsonResource;

    class StockResource extends JsonResource
    {
        public function toArray($request) : array
        {
            return [
                'item_id'         => $this[ 'product_id' ] ,
                'product_name'    => $this[ 'product_name' ] ,
                'status'          => $this[ 'status' ] ,
                'variation_names' => $this[ 'variation_names' ] ,
//                'stock'           => number_format( $this[ 'stock' ] < 0 ? 0 : $this[ 'stock' ] , 2 )
                'stock'           => $this[ 'stock' ]
            ];
        }
    }
