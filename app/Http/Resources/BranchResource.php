<?php

    namespace App\Http\Resources;


    use Illuminate\Http\Resources\Json\JsonResource;

    class BranchResource extends JsonResource
    {
        /**
         * Transform the resource into an array.
         *
         * @param \Illuminate\Http\Request $request
         *
         * @return array
         */
        public function toArray($request) : array
        {
            return [
                "id"         => $this->id ,
                "name"       => $this->name ,
                "is_default" => $this->is_default ,
                "email"      => $this->email === NULL ? '' : $this->email ,
                "phone"      => $this->phone === NULL ? '' : $this->phone ,
                "phone2"     => $this->phone2 === NULL ? '' : $this->phone2 ,
                "latitude"   => $this->latitude === NULL ? '' : $this->latitude ,
                "longitude"  => $this->longitude === NULL ? '' : $this->longitude ,
                "city"       => $this->city ,
                "state"      => $this->state ,
                "zip_code"   => $this->zip_code ,
                "address"    => $this->address ,
                "status"     => $this->status

            ];
        }
    }
