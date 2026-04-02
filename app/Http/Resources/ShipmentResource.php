<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ShipmentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'=>$this->id,
            'status'=>$this->status,
            'updated_at'=>$this->updated_at
        ];
    }
}
