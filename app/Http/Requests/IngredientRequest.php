<?php

    namespace App\Http\Requests;

    use Illuminate\Foundation\Http\FormRequest;

    class IngredientRequest extends FormRequest
    {
        public function authorize() : bool
        {
            return true;
        }

        public function rules() : array
        {
            return [
                'name'           => [ 'required' , 'string' , 'max:255' ] ,
                'buying_price'   => [ 'required' , 'numeric' , 'min:0' ] ,
                'unit'           => [ 'required' , 'numeric' , ] ,
                'quantity_alert' => [ 'required' , 'numeric' , 'min:0' ] ,
            ];
        }
    }
