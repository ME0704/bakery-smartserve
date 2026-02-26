<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductAttributeOptionRequest extends FormRequest
{
    public function authorize() : bool
    {
        return true;
    }

    public function rules() : array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:190',
                Rule::unique("product_attribute_options", "name")->ignore(
                    $this->route('productAttributeOption.id')
                )->where('item_attributes_id', $this->route('productAttribute.id'))
            ]
        ];
    }
}
