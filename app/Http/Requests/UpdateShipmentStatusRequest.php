<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateShipmentStatusRequest extends FormRequest
{
    public function rules()
    {
        return [
            'status'=>'required|in:pending,in_transit,out_for_delivery,delivered,failed'
        ];
    }
}
