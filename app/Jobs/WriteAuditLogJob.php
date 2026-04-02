<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Models\AuditLog;

class WriteAuditLogJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public $tries = 3;

    public function __construct(public $shipmentId, public $old, public $new, public $userId, public $ip){}

    public function handle()
    {
        AuditLog::create([
            'shipment_id'=>$this->shipmentId,
            'old_status'=>$this->old,
            'new_status'=>$this->new,
            'changed_by'=>$this->userId,
            'ip_address'=>$this->ip
        ]);
    }
}
