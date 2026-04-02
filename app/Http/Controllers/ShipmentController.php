<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Jobs\WriteAuditLogJob;
use App\Jobs\SendShipmentEmailJob;
use App\Http\Requests\UpdateShipmentStatusRequest;
use App\Http\Resources\ShipmentResource;
use Illuminate\Support\Facades\DB;

class ShipmentController extends Controller
{
    public function updateStatus(UpdateShipmentStatusRequest $request, $id)
    {
        $shipment = Shipment::findOrFail($id);

        DB::beginTransaction();

        try {
            [$old, $new] = $shipment->updateStatus($request->status);
            DB::commit();

            WriteAuditLogJob::dispatch($shipment->id, $old, $new, auth()->id(), request()->ip());

            if ($new === 'delivered') {
                SendShipmentEmailJob::dispatch($shipment);
            }

            return new ShipmentResource($shipment);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error'=>$e->getMessage()],400);
        }
    }
}
