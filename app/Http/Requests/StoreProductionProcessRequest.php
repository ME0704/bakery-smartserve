<?php

    namespace App\Http\Requests;

    use App\Enums\ProductionProcessStatus;
    use Illuminate\Foundation\Http\FormRequest;

    class StoreProductionProcessRequest extends FormRequest
    {
        public function authorize() : bool
        {
            return true;
        }

        public function rules() : array
        {
            return [
                'setup_id'            => 'required' ,
                'quantity'            => 'required|integer' ,
                'status'              => 'required|integer' ,
                'schedule_start_date' => 'required_if:status,' . ProductionProcessStatus::SCHEDULED . '|date' ,
            ];
        }
    }
