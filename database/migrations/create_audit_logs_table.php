<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('audit_logs', function(Blueprint $table){
            $table->id();
            $table->foreignId('shipment_id');
            $table->string('old_status');
            $table->string('new_status');
            $table->unsignedBigInteger('changed_by')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });
    }
    public function down(){ Schema::dropIfExists('audit_logs'); }
};
