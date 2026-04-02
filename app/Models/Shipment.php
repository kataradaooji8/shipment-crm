<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    protected $fillable = ['status','email'];

    public function canUpdateTo($new)
    {
        $flow = [
            'pending'=>['in_transit'],
            'in_transit'=>['out_for_delivery'],
            'out_for_delivery'=>['delivered'],
            'delivered'=>[]
        ];
        return in_array($new, $flow[$this->status] ?? []);
    }

    public function updateStatus($new)
    {
        if(!$this->canUpdateTo($new)){
            throw new \Exception("Invalid transition");
        }

        $old=$this->status;
        $this->status=$new;
        $this->save();

        return [$old,$new];
    }
}
