<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Mail;

class SendShipmentEmailJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function __construct(public $shipment){}

    public function handle()
    {
        Mail::raw("Shipment Delivered", function($msg){
            $msg->to($this->shipment->email)->subject("Delivered");
        });
    }
}
