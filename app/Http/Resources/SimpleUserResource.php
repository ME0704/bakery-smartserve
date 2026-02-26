<?php

    namespace App\Http\Resources;


    use Illuminate\Http\Resources\Json\JsonResource;

    class SimpleUserResource extends JsonResource
    {
        public function toArray($request) : array
        {
//            return [
//                "id"        => $this->id ,
//                "name"      => $this->name ,
//                "user_type" => $this->user_type ,
//            ];
            return [
                'id'          => $this['id'] ,
                'name'        => $this['name'] ,
                'user_type'   => $this['user_type'] ,
                'customer_id' => $this['customer_id'] ,
            ];
        }
    }
