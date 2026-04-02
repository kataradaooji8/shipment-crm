<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Shipments Table Indexes
        Schema::table('shipments', function (Blueprint $table) {

            //  Filter by status (very common)
            $table->index('status', 'idx_shipments_status');

            //  Sorting by recent updates
            $table->index('updated_at', 'idx_shipments_updated_at');

            // Lookup by email (for notifications / search)
            $table->index('email', 'idx_shipments_email');

            // Composite index (status + updated_at)
            $table->index(['status', 'updated_at'], 'idx_shipments_status_updated');
        });


        // Audit Logs Table Indexes
        Schema::table('audit_logs', function (Blueprint $table) {

            //  Relationship lookup
            $table->index('shipment_id', 'idx_audit_shipment_id');

            //  Timeline queries
            $table->index('created_at', 'idx_audit_created_at');

            //  Who changed
            $table->index('changed_by', 'idx_audit_changed_by');

            //  Composite index (shipment history)
            $table->index(
                ['shipment_id', 'created_at'],
                'idx_audit_shipment_created'
            );
        });
    }

    public function down()
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropIndex('idx_shipments_status');
            $table->dropIndex('idx_shipments_updated_at');
            $table->dropIndex('idx_shipments_email');
            $table->dropIndex('idx_shipments_status_updated');
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropIndex('idx_audit_shipment_id');
            $table->dropIndex('idx_audit_created_at');
            $table->dropIndex('idx_audit_changed_by');
            $table->dropIndex('idx_audit_shipment_created');
        });
    }
};

